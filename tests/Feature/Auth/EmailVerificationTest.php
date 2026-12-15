<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class EmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_sends_verification_email(): void
    {
        Notification::fake();

        $this->post('/register', [
            'name' => 'Jane',
            'email' => 'jane@example.com',
            'password' => 'password-123',
            'password_confirmation' => 'password-123',
        ]);

        Notification::assertSentTo(User::firstWhere('email', 'jane@example.com'), VerifyEmail::class);
    }

    public function test_unverified_user_cannot_see_dashboard(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)->get('/dashboard')->assertRedirect(route('verification.notice'));
        $this->actingAs($user)->get('/email/verify')->assertOk();
    }

    public function test_verified_user_can_see_dashboard(): void
    {
        $this->actingAs(User::factory()->create())->get('/dashboard')->assertOk();
    }

    public function test_email_can_be_verified_with_signed_link(): void
    {
        Event::fake([Verified::class]);
        $user = User::factory()->unverified()->create();

        $url = URL::temporarySignedRoute('verification.verify', now()->addMinutes(60), [
            'id' => $user->id,
            'hash' => sha1($user->email),
        ]);

        $this->actingAs($user)->get($url)->assertRedirect(route('dashboard'));

        Event::assertDispatched(Verified::class);
        $this->assertTrue($user->refresh()->hasVerifiedEmail());
    }

    public function test_email_is_not_verified_with_wrong_hash_or_unsigned_link(): void
    {
        $user = User::factory()->unverified()->create();

        $bad = URL::temporarySignedRoute('verification.verify', now()->addMinutes(60), [
            'id' => $user->id,
            'hash' => sha1('wrong'),
        ]);

        $this->actingAs($user)->get($bad)->assertForbidden();
        $this->actingAs($user)->get("/email/verify/{$user->id}/".sha1($user->email))->assertForbidden();
        $this->assertFalse($user->refresh()->hasVerifiedEmail());
    }

    public function test_verification_email_can_be_resent(): void
    {
        Notification::fake();
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)->post('/email/verification-notification')->assertSessionHas('success');

        Notification::assertSentTo($user, VerifyEmail::class);
    }
}
