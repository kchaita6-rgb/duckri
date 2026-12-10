<?php

namespace Tests\Feature;

use App\Mail\RequestQuoteMail;
use App\Models\solution;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class FrontendSolutionsPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_solutions_page_renders_capabilities_catalog_and_showcases(): void
    {
        solution::create([
            'name' => 'Auto Brazing 3 Way',
            'price' => 0,
            'about' => 'เครื่องเชื่อมอัตโนมัติ 3 ช่องทาง',
            'description' => '<p>รายละเอียดเครื่อง</p>',
            'status' => 1,
        ]);

        $response = $this->get('/solutions');

        $response->assertStatus(200);
        $response->assertSee('Industrial Automation');
        $response->assertSee('Machine Design');
        $response->assertSee('Helium Leak Test');
        $response->assertSee('Auto Brazing 3 Way');
        $response->assertSee('CNC Pipe Bender Machine');
        $response->assertSee('https://www.facebook.com/DuckRiders/');
        $response->assertSee('/request-quote');
        $response->assertSee('https://www.duckriders.co.th/solutions', false);
        $response->assertSee('<link rel="canonical" href="https://www.duckriders.co.th/solutions" />', false);
        $response->assertSee('application/ld+json', false);
        $response->assertSee('AI Vision');
        $response->assertSee('Auto Inspection');
        $response->assertSee('Quality Control');
        $response->assertSee('Pallet Return Lifter');
        $response->assertSee('Turnkey Build');
        $response->assertSee('ออกแบบและสร้างเครื่องจักรอัตโนมัติครบวงจร');
        $response->assertSee('drShowcaseModal');
        $response->assertSee('Wiper Die');
        $response->assertDontSee('YAMASHITA');
        $response->assertDontSee('THACOM');
        $response->assertDontSee('THAI HASHINARY');
        $response->assertDontSee('S.Y. TECH');
    }

    public function test_request_quote_includes_solutions_and_accepts_solution_quote_submission(): void
    {
        $sol = solution::create([
            'name' => 'Auto Brazing 3 Way',
            'price' => 0,
            'about' => 'เครื่องเชื่อมอัตโนมัติ 3 ช่องทาง',
            'description' => '<p>รายละเอียดเครื่อง</p>',
            'status' => 1,
        ]);

        $page = $this->get('/request-quote');
        $page->assertStatus(200);
        $page->assertSee('value="solution:' . $sol->id . '"', false);
        $page->assertSee('white-space: nowrap;', false);

        $submit = $this->post('/request-quote', [
            'name' => 'สมชาย ทดสอบ',
            'email' => 'somchai@example.com',
            'phone' => '0812345678',
            'company' => 'บริษัท ทดสอบ จำกัด',
            'detail' => 'ขอใบเสนอราคาเครื่องเชื่อม',
            'items' => [
                ['id' => $sol->id, 'item_type' => 'solution', 'amount' => 2],
            ],
        ]);

        $submit->assertRedirect('/request-quote');
        $this->assertDatabaseHas('quatation', [
            'email' => 'somchai@example.com',
            'solution_id' => $sol->id,
            'quote_type' => 'solution',
        ]);
    }

    public function test_submit_quote_sends_email_only_to_test_recipient_in_non_production(): void
    {
        Mail::fake();

        $sol = solution::create([
            'name' => 'Auto Brazing 3 Way',
            'price' => 0,
            'about' => 'เครื่องเชื่อมอัตโนมัติ 3 ช่องทาง',
            'description' => '<p>รายละเอียดเครื่อง</p>',
            'status' => 1,
        ]);

        $response = $this->post('/request-quote', [
            'name' => 'สมชาย ทดสอบ',
            'email' => 'somchai@example.com',
            'phone' => '0812345678',
            'company' => 'บริษัท ทดสอบ จำกัด',
            'detail' => 'ขอใบเสนอราคาเครื่องเชื่อม',
            'items' => [
                ['id' => $sol->id, 'item_type' => 'solution', 'amount' => 2],
            ],
        ]);

        $response->assertRedirect('/request-quote');
        $response->assertSessionHas('quote_success');

        Mail::assertSent(RequestQuoteMail::class, function (RequestQuoteMail $mail) {
            $mail->build();
            $rendered = view('emails.request_quote', ['quoteData' => $mail->quoteData])->render();
            return $mail->hasTo('kchaita6@gmail.com')
                && !$mail->hasTo('Center@duckriders.co.th')
                && $mail->hasReplyTo('somchai@example.com')
                && ($mail->quoteData['name'] ?? '') === 'สมชาย ทดสอบ'
                && strpos($rendered, 'Auto Brazing 3 Way') !== false
                && strpos($rendered, 'QT-') !== false;
        });
    }

    public function test_submit_quote_sends_email_to_center_and_kchaita6_in_production(): void
    {
        Mail::fake();

        $originalEnv = $this->app['env'];
        $this->app['env'] = 'production';

        try {
            $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class);

            $sol = solution::create([
                'name' => 'CNC Pipe Bender Machine',
                'price' => 0,
                'about' => 'เครื่องดัดท่ออัตโนมัติ',
                'description' => '<p>รายละเอียด</p>',
                'status' => 1,
            ]);

            $response = $this->post('/request-quote', [
                'name' => 'ลูกค้า จริง',
                'email' => 'customer@company.co.th',
                'phone' => '0899999999',
                'company' => 'บจก. ลูกค้า',
                'detail' => 'ขอราคาด่วน',
                'items' => [
                    ['id' => $sol->id, 'item_type' => 'solution', 'amount' => 1],
                ],
            ]);

            $response->assertRedirect('/request-quote');

            Mail::assertSent(RequestQuoteMail::class, function (RequestQuoteMail $mail) {
                $mail->build();
                return $mail->hasTo('Center@duckriders.co.th')
                    && $mail->hasTo('kchaita6@gmail.com')
                    && !$mail->hasTo('lirawan@duckriders.co.th')
                    && $mail->hasReplyTo('customer@company.co.th');
            });
        } finally {
            $this->app['env'] = $originalEnv;
        }
    }

    public function test_submit_product_quote_sends_email_including_lirawan_in_production_and_only_test_to_in_non_production(): void
    {
        Mail::fake();

        $nonProdResponse = $this->post('/request-quote', [
            'name' => 'ผู้ทดสอบ สินค้า',
            'email' => 'tester@example.com',
            'phone' => '0811112222',
            'items' => [
                ['id' => 101, 'item_type' => 'product', 'amount' => 3],
            ],
        ]);
        $nonProdResponse->assertRedirect('/request-quote');

        Mail::assertSent(RequestQuoteMail::class, function (RequestQuoteMail $mail) {
            return $mail->hasTo('kchaita6@gmail.com')
                && !$mail->hasTo('Center@duckriders.co.th')
                && !$mail->hasTo('lirawan@duckriders.co.th');
        });

        Mail::fake();
        $originalEnv = $this->app['env'];
        $this->app['env'] = 'production';

        try {
            $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class);

            $prodResponse = $this->post('/request-quote', [
                'name' => 'ลูกค้า สินค้า',
                'email' => 'buyer@company.co.th',
                'phone' => '0833334444',
                'items' => [
                    ['id' => 101, 'item_type' => 'product', 'amount' => 2],
                ],
            ]);
            $prodResponse->assertRedirect('/request-quote');

            Mail::assertSent(RequestQuoteMail::class, function (RequestQuoteMail $mail) {
                $mail->build();
                return $mail->hasTo('Center@duckriders.co.th')
                    && $mail->hasTo('kchaita6@gmail.com')
                    && $mail->hasTo('lirawan@duckriders.co.th')
                    && $mail->hasReplyTo('buyer@company.co.th');
            });
        } finally {
            $this->app['env'] = $originalEnv;
        }
    }

    public function test_submit_quote_still_saves_and_redirects_when_mail_throws_exception(): void
    {
        Mail::shouldReceive('to')->once()->andThrow(new \RuntimeException('SMTP connection failed'));

        $sol = solution::create([
            'name' => 'Helium Leak Test',
            'price' => 0,
            'about' => 'ระบบทดสอบรอยรั่ว',
            'description' => '<p>รายละเอียด</p>',
            'status' => 1,
        ]);

        $response = $this->post('/request-quote', [
            'name' => 'สมหญิง ทดสอบ',
            'email' => 'somying@example.com',
            'phone' => '0822223333',
            'items' => [
                ['id' => $sol->id, 'item_type' => 'solution', 'amount' => 1],
            ],
        ]);

        $response->assertRedirect('/request-quote');
        $response->assertSessionHas('quote_success');
        $this->assertDatabaseHas('quatation', [
            'email' => 'somying@example.com',
            'solution_id' => $sol->id,
        ]);
    }
}
