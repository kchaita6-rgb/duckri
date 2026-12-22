<?php

namespace App\Console\Commands;

use App\Services\Drd\ExcelScheduleImporter;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Artisan Command: นำเข้าไฟล์ Excel "SCHEDULE PLAN-DUCK RIDERS PROJECT.xlsx" เข้าสู่ระบบ DRD Backend
 * ใช้งาน:
 *   php artisan drd:import-schedule-excel "path/to/file.xlsx" --dry-run
 *   php artisan drd:import-schedule-excel "path/to/file.xlsx" --commit
 */
class ImportScheduleExcelCommand extends Command
{
    protected $signature = 'drd:import-schedule-excel
                            {file : Path ไปยังไฟล์ .xlsx}
                            {--dry-run : แสดงผลวิเคราะห์และ Anomaly Report โดยไม่เขียนลงฐานข้อมูล}
                            {--commit : ยืนยันการเขียนข้อมูลลงฐานข้อมูล (Idempotent Upsert)}
                            {--json : แสดงผลลัพธ์เป็น JSON}';

    protected $description = 'วิเคราะห์และนำเข้าไฟล์ Excel Schedule Plan (20 ชีต) เข้าสู่ระบบหลังบ้าน DRD';

    public function handle()
    {
        $file = (string) $this->argument('file');
        $commit = (bool) $this->option('commit');
        $importer = new ExcelScheduleImporter();

        try {
            $parsed = $importer->parse($file);
        } catch (\Throwable $e) {
            $this->error('อ่านไฟล์ไม่สำเร็จ: ' . $e->getMessage());
            return 1;
        }

        if ($this->option('json')) {
            $this->line(json_encode($parsed['summary'], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
            if (!$commit) {
                return 0;
            }
        } else {
            $sum = $parsed['summary'];
            $this->info('=== สรุปผลวิเคราะห์ไฟล์ Excel: ' . $parsed['file'] . ' ===');
            $this->line('ชีตที่พบ: ' . count($parsed['sheetsFound']) . ' ชีต');
            $this->table(
                ['หมวดหมู่', 'จำนวนรายการ', 'มูลค่ารวมจริง (บาท)'],
                [
                    ['PROJECT (P)', $sum['byCategory']['PROJECT']['count'], number_format($sum['byCategory']['PROJECT']['value'], 2)],
                    ['MACHINE_PART (M)', $sum['byCategory']['MACHINE_PART']['count'], number_format($sum['byCategory']['MACHINE_PART']['value'], 2)],
                    ['TRADING (T)', $sum['byCategory']['TRADING']['count'], number_format($sum['byCategory']['TRADING']['value'], 2)],
                    ['รวมทั้งหมด', $sum['totalJobs'], number_format($sum['totalValue'], 2)],
                ]
            );
            $this->line('ลูกค้า (หลังจัดมาตรฐาน): ' . $sum['customerCount'] . ' ราย | Foreman: ' . implode(', ', $parsed['foremen']));
            $this->line('Machine Serials: ' . count($parsed['serials']) . ' | ร้านค้า/ซับฯ เงินสด: ' . count($parsed['suppliers']) . ' | ฉลากที่อยู่: ' . count($parsed['addressLabels']));
            $this->warn('พบรายการผิดปกติ/ข้อสังเกต (Anomalies): ' . $sum['anomalyCount'] . ' รายการ');
            foreach (array_slice($parsed['anomalies'], 0, 20) as $a) {
                $this->line('  [' . $a['type'] . '] ' . $a['sheet'] . ($a['row'] ? '!R' . $a['row'] : '') . ' ' . $a['code'] . ': ' . $a['detail']);
            }
            if (count($parsed['anomalies']) > 20) {
                $this->line('  ... และอีก ' . (count($parsed['anomalies']) - 20) . ' รายการ');
            }
        }

        if (!$commit) {
            $this->info('โหมด --dry-run เสร็จสิ้น (ยังไม่มีการเขียนลงฐานข้อมูล) ใช้ --commit เพื่อนำเข้าจริง');
            return 0;
        }

        $pdo = DB::connection()->getPdo();
        $result = $importer->import($pdo, $parsed);
        $this->info('นำเข้าข้อมูลเสร็จสิ้น:');
        $this->line(json_encode($result['stats'], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
        return 0;
    }
}
