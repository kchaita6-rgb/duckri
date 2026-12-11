<?php

namespace Tests\Feature;

use App\Mail\RequestQuoteMail;
use App\Models\solution;
use App\Services\AntiBotService;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response as GuzzleResponse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class FrontendSolutionsPageTest extends TestCase
{
    use RefreshDatabase;

    private function validAntiBotFields(): array
    {
        return [
            AntiBotService::TIMESTAMP_FIELD => app(AntiBotService::class)->generateTimestampToken(time() - 5),
        ];
    }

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

        $submit = $this->post('/request-quote', array_merge([
            'name' => 'สมชาย ทดสอบ',
            'email' => 'somchai@example.com',
            'phone' => '0812345678',
            'company' => 'บริษัท ทดสอบ จำกัด',
            'detail' => 'ขอใบเสนอราคาเครื่องเชื่อม',
            'items' => [
                ['id' => $sol->id, 'item_type' => 'solution', 'amount' => 2],
            ],
        ], $this->validAntiBotFields()));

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

        $response = $this->post('/request-quote', array_merge([
            'name' => 'สมชาย ทดสอบ',
            'email' => 'somchai@example.com',
            'phone' => '0812345678',
            'company' => 'บริษัท ทดสอบ จำกัด',
            'detail' => 'ขอใบเสนอราคาเครื่องเชื่อม',
            'items' => [
                ['id' => $sol->id, 'item_type' => 'solution', 'amount' => 2],
            ],
        ], $this->validAntiBotFields()));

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

            $response = $this->post('/request-quote', array_merge([
                'name' => 'ลูกค้า จริง',
                'email' => 'customer@company.co.th',
                'phone' => '0899999999',
                'company' => 'บจก. ลูกค้า',
                'detail' => 'ขอราคาด่วน',
                'items' => [
                    ['id' => $sol->id, 'item_type' => 'solution', 'amount' => 1],
                ],
            ], $this->validAntiBotFields()));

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

        $nonProdResponse = $this->post('/request-quote', array_merge([
            'name' => 'ผู้ทดสอบ สินค้า',
            'email' => 'tester@example.com',
            'phone' => '0811112222',
            'items' => [
                ['id' => 101, 'item_type' => 'product', 'amount' => 3],
            ],
        ], $this->validAntiBotFields()));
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

            $prodResponse = $this->post('/request-quote', array_merge([
                'name' => 'ลูกค้า สินค้า',
                'email' => 'buyer@company.co.th',
                'phone' => '0833334444',
                'items' => [
                    ['id' => 101, 'item_type' => 'product', 'amount' => 2],
                ],
            ], $this->validAntiBotFields()));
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

        $response = $this->post('/request-quote', array_merge([
            'name' => 'สมหญิง ทดสอบ',
            'email' => 'somying@example.com',
            'phone' => '0822223333',
            'items' => [
                ['id' => $sol->id, 'item_type' => 'solution', 'amount' => 1],
            ],
        ], $this->validAntiBotFields()));

        $response->assertRedirect('/request-quote');
        $response->assertSessionHas('quote_success');
        $this->assertDatabaseHas('quatation', [
            'email' => 'somying@example.com',
            'solution_id' => $sol->id,
        ]);
    }

    public function test_submit_quote_blocks_honeypot_submission(): void
    {
        Mail::fake();

        $response = $this->from('/request-quote')->post('/request-quote', array_merge([
            'name' => 'jngOSObKbqybrgFNw',
            'company' => 'Vczsz LLC',
            'email' => 'ale.x.bur.so.v@gmail.com',
            'phone' => '2235649242',
            'detail' => 'yRvztRvvfbNyQNoflSWrKaT',
            AntiBotService::HONEYPOT_FIELD => 'https://spam-bot.example',
            'items' => [
                ['id' => 5, 'item_type' => 'solution', 'amount' => 49],
            ],
        ], $this->validAntiBotFields()));

        $response->assertRedirect('/request-quote');
        $response->assertSessionHasErrors('anti_bot');
        $this->assertDatabaseMissing('quatation', [
            'email' => 'ale.x.bur.so.v@gmail.com',
        ]);
        Mail::assertNothingSent();
    }

    public function test_submit_quote_blocks_missing_or_too_fast_timestamp(): void
    {
        Mail::fake();

        $missingTs = $this->from('/request-quote')->post('/request-quote', [
            'name' => 'Bot Missing TS',
            'email' => 'bot1@example.com',
            'phone' => '0811111111',
            'items' => [
                ['id' => 5, 'item_type' => 'solution', 'amount' => 10],
            ],
        ]);
        $missingTs->assertRedirect('/request-quote');
        $missingTs->assertSessionHasErrors('anti_bot');

        $tooFastToken = app(AntiBotService::class)->generateTimestampToken(time());
        $tooFast = $this->from('/request-quote')->post('/request-quote', [
            'name' => 'Bot Too Fast',
            'email' => 'bot2@example.com',
            'phone' => '0822222222',
            AntiBotService::TIMESTAMP_FIELD => $tooFastToken,
            'items' => [
                ['id' => 5, 'item_type' => 'solution', 'amount' => 10],
            ],
        ]);
        $tooFast->assertRedirect('/request-quote');
        $tooFast->assertSessionHasErrors('anti_bot');

        $this->assertDatabaseMissing('quatation', ['email' => 'bot1@example.com']);
        $this->assertDatabaseMissing('quatation', ['email' => 'bot2@example.com']);
        Mail::assertNothingSent();
    }

    public function test_submit_quote_blocks_when_turnstile_configured_and_invalid(): void
    {
        Mail::fake();

        config([
            'services.turnstile.site_key' => 'test-site-key',
            'services.turnstile.secret_key' => 'test-secret-key',
        ]);

        $mock = new MockHandler([
            new GuzzleResponse(200, [], json_encode(['success' => false])),
        ]);
        $this->app->instance(Client::class, new Client(['handler' => HandlerStack::create($mock)]));

        $response = $this->from('/request-quote')->post('/request-quote', array_merge([
            'name' => 'Bot Turnstile Fail',
            'email' => 'bot-ts@example.com',
            'phone' => '0833333333',
            AntiBotService::TURNSTILE_FIELD => 'invalid-token',
            'items' => [
                ['id' => 5, 'item_type' => 'solution', 'amount' => 1],
            ],
        ], $this->validAntiBotFields()));

        $response->assertRedirect('/request-quote');
        $response->assertSessionHasErrors('anti_bot');
        $this->assertDatabaseMissing('quatation', ['email' => 'bot-ts@example.com']);
        Mail::assertNothingSent();
    }

    public function test_submit_quote_rate_limits_excessive_requests(): void
    {
        Mail::fake();

        for ($i = 0; $i < 5; $i++) {
            $res = $this->post('/request-quote', array_merge([
                'name' => 'Rate User ' . $i,
                'email' => "rate{$i}@example.com",
                'phone' => '0812345678',
                'items' => [
                    ['id' => 101, 'item_type' => 'product', 'amount' => 1],
                ],
            ], $this->validAntiBotFields()));
            $res->assertRedirect('/request-quote');
        }

        $blocked = $this->post('/request-quote', array_merge([
            'name' => 'Rate User Blocked',
            'email' => 'rate-blocked@example.com',
            'phone' => '0812345678',
            'items' => [
                ['id' => 101, 'item_type' => 'product', 'amount' => 1],
            ],
        ], $this->validAntiBotFields()));

        $blocked->assertStatus(429);
        $this->assertDatabaseMissing('quatation', ['email' => 'rate-blocked@example.com']);
    }

    public function test_request_solution_blocks_honeypot_and_too_fast_submission(): void
    {
        $honeypotRes = $this->from('/solution/5')->post('/request_solution', array_merge([
            'id' => 5,
            'name' => 'Bot Solution',
            'email' => 'bot-sol@example.com',
            'phone' => '0899998888',
            'detail' => 'spam',
            AntiBotService::HONEYPOT_FIELD => 'http://spam.test',
        ], $this->validAntiBotFields()));

        $honeypotRes->assertRedirect('/solution/5');
        $honeypotRes->assertSessionHasErrors('anti_bot');
        $this->assertDatabaseMissing('quatation', ['email' => 'bot-sol@example.com']);

        $validRes = $this->from('/solution/5')->post('/request_solution', array_merge([
            'id' => 5,
            'name' => 'ลูกค้า ทดสอบ',
            'email' => 'real-sol@example.com',
            'phone' => '0899997777',
            'detail' => 'ขอรายละเอียดเพิ่มเติม',
        ], $this->validAntiBotFields()));

        $validRes->assertRedirect('/solution/5');
        $validRes->assertSessionHas('success');
        $this->assertDatabaseHas('quatation', [
            'email' => 'real-sol@example.com',
            'solution_id' => 5,
            'quote_type' => 'solution',
        ]);
    }
}
