<?php

namespace App\Http\Controllers\NewBackend;

use App\Http\Controllers\Controller;
use App\Mail\DuckMail;
use App\Services\NewBackend\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class MailController extends Controller
{
    public function index()
    {
        return view('new-backend.settings.mail');
    }

    public function send(Request $request)
    {
        $usesEmailField = !$request->has('tomail') && $request->has('email');
        $recipientField = $usesEmailField ? 'email' : 'tomail';

        $validator = Validator::make($request->all(), [
            $recipientField => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'title' => 'nullable|string|max:255',
            'body' => 'required|string|max:10000',
        ], [
            $recipientField . '.required' => 'กรุณากรอกอีเมลผู้รับ',
            $recipientField . '.email' => 'รูปแบบอีเมลผู้รับไม่ถูกต้อง',
            'subject.required' => 'กรุณากรอกหัวข้ออีเมล (Subject)',
            'body.required' => 'กรุณากรอกเนื้อหาอีเมล',
        ]);

        $validated = $validator->validate();
        $recipient = trim((string) $validated[$recipientField]);
        $subject = trim((string) $validated['subject']);
        $title = trim((string) ($validated['title'] ?? ''));
        if ($title === '') {
            $title = $subject;
        }
        $body = (string) $validated['body'];

        try {
            Mail::to($recipient)->send(new DuckMail([
                'title' => $title,
                'body' => $body,
            ], $subject));

            $failures = Mail::failures();
            if (!empty($failures)) {
                AuditLogger::log('mail_failed', 'mail', null, [
                    'subject' => $subject,
                    'email' => $recipient,
                    'reason' => 'mail_failures',
                ], $request);

                return redirect()
                    ->route('new-backend.settings.mail')
                    ->withInput()
                    ->with('fail_status', 'ไม่สามารถส่งอีเมลไปยังปลายทางได้ กรุณาตรวจสอบการตั้งค่าอีเมล');
            }
        } catch (\Throwable $e) {
            AuditLogger::log('mail_failed', 'mail', null, [
                'subject' => $subject,
                'email' => $recipient,
                'error' => substr($e->getMessage(), 0, 200),
            ], $request);

            return redirect()
                ->route('new-backend.settings.mail')
                ->withInput()
                ->with('fail_status', 'เกิดข้อผิดพลาดในการส่งอีเมล: ' . $e->getMessage());
        }

        AuditLogger::log('mail_sent', 'mail', null, [
            'subject' => $subject,
            'email' => $recipient,
            'title' => $title,
            'body' => $body,
        ], $request);

        return redirect()
            ->route('new-backend.settings.mail')
            ->with('red_status', 'ส่งอีเมลเรียบร้อยแล้ว');
    }
}
