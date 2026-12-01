<?php

namespace Tests\Feature;

use App\Mail\AbuseReport;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/** The Report Abuse form: every type shows, sends, validates and refuses bots. */
class AbuseReportTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();
        $this->withoutMiddleware(\Illuminate\Routing\Middleware\ThrottleRequests::class);
    }

    private function answers(string $type): array
    {
        $answers = ['type' => $type, 'name' => 'Test Person', 'email' => 'test@example.com', 'signature' => 'Test Person', 'confirm' => '1'];
        foreach (config("abuse.types.{$type}.fields") as [$field]) {
            $answers[$field] = "Answer for {$field} <b>";
        }

        return $answers;
    }

    public function test_every_type_shows_its_form_and_sends_an_email(): void
    {
        foreach (array_keys(config('abuse.types')) as $type) {
            $page = $this->get('/abuse?type=' . $type)->assertOk()->assertSee(config("abuse.types.{$type}.name"));
            foreach (config("abuse.types.{$type}.fields") as [$field]) {
                $page->assertSee('name="' . $field . '"', false);
            }

            $this->post('/abuse', $this->answers($type))->assertSessionHas('abuse', 'sent');
        }

        Mail::assertSent(AbuseReport::class, count(config('abuse.types')));
        Mail::assertSent(AbuseReport::class, fn ($mail) => $mail->hasTo(config('abuse.to')) && $mail->hasReplyTo('test@example.com')
            && str_contains($mail->render(), 'Answer for evidence <b>'));
    }

    public function test_missing_answers_are_refused_and_kept(): void
    {
        $this->post('/abuse', ['type' => 'spam', 'name' => 'Kept name', 'email' => 'not-an-email'])
            ->assertSessionHasErrors(['email', 'headers', 'message', 'evidence', 'signature', 'confirm'])
            ->assertSessionHasInput('name', 'Kept name');
        $this->post('/abuse', ['type' => 'nonsense'])->assertStatus(422);

        Mail::assertNothingSent();
    }

    public function test_bots_are_ignored(): void
    {
        $this->post('/abuse', $this->answers('spam') + ['website' => 'http://spam.example']);

        Mail::assertNothingSent();
    }

    public function test_a_live_server_without_mail_says_the_report_was_not_sent(): void
    {
        $this->app['env'] = 'production';
        config(['mail.default' => 'log']);
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);

        $this->post('/abuse', $this->answers('spam'))->assertSessionHas('abuse', 'failed');

        Mail::assertNothingSent();
    }
}
