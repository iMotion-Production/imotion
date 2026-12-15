<?php

use App\Models\Provider;
use App\Models\User;
use App\Notifications\ResetProviderPassword;
use App\Notifications\SetAdminPassword;
use App\Notifications\VerifyProviderEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;

uses(RefreshDatabase::class);

function portal(string $path = '/'): string
{
    return 'http://'.config('providers.host').$path;
}

function signUp(array $overrides = []): array
{
    return $overrides + [
        'business_name' => 'Cetak Jaya', 'contact_name' => 'Aina', 'ssm_number' => '201901000005',
        'whatsapp' => '+60 12-345 6789', 'address' => '1 Jalan Contoh, Cyberjaya', 'state' => 'Selangor',
        'email' => 'owner@cetakjaya.test', 'password' => 'long-password-1', 'password_confirmation' => 'long-password-1',
    ];
}

function profile(Provider $p, array $overrides = []): array
{
    return $overrides + [
        'business_name' => $p->business_name, 'contact_name' => $p->contact_name, 'ssm_number' => $p->ssm_number,
        'whatsapp' => $p->whatsapp, 'address' => $p->address, 'state' => $p->state,
        'products' => ['cartons'], 'min_quantity' => 100, 'lead_days' => 7, 'is_available' => '1',
    ];
}

function admin(): User
{
    return User::factory()->create()->forceFill(['is_admin' => true]);
}

beforeEach(fn () => Notification::fake());

test('sign up creates a hidden, pending provider and asks to confirm email', function () {
    $this->post(portal('/register'), signUp(['status' => 'approved']))->assertRedirect(portal('/email/verify'));

    $p = Provider::sole();
    expect($p->status)->toBe('pending')->and($p->whatsapp)->toBe('+60123456789')->and(Provider::listable()->count())->toBe(0);
    Notification::assertSentTo($p, VerifyProviderEmail::class);
    $this->get(portal('/dashboard'))->assertRedirect(portal('/email/verify'));
});

test('sign up needs the business proof fields', function () {
    $this->post(portal('/register'), signUp(['ssm_number' => '', 'whatsapp' => '12', 'address' => '', 'state' => 'Nowhere']))
        ->assertSessionHasErrors(['ssm_number', 'whatsapp', 'address', 'state']);
    expect(Provider::count())->toBe(0);
});

test('honeypot submissions create nothing', function () {
    $this->post(portal('/register'), signUp(['website' => 'spam']));
    expect(Provider::count())->toBe(0);
});

test('the signed link confirms the email, and only for its owner', function () {
    $p = Provider::factory()->create(['email_verified_at' => null]);
    $other = Provider::factory()->create(['email_verified_at' => null]);
    URL::forceRootUrl(portal(''));
    $url = (new VerifyProviderEmail)->toMail($p)->actionUrl;

    $this->actingAs($other, 'provider')->get($url)->assertForbidden();
    $this->actingAs($p, 'provider')->get($url)->assertRedirect(portal('/dashboard'));
    expect($p->fresh()->hasVerifiedEmail())->toBeTrue();
});

test('every page renders', function () {
    foreach (['/privacy', '/register', '/login', '/forgot-password', '/reset-password/abc', '/admin/login'] as $path) {
        $this->get(portal($path))->assertOk();
    }
    $p = Provider::factory()->create(['products' => ['bags']]);
    $this->actingAs($p, 'provider')->get(portal('/dashboard'))->assertOk()->assertSee('Paper bags')->assertSee('Waiting for approval');
    $this->actingAs($p, 'provider')->get(portal('/profile'))->assertOk();
    $this->actingAs(admin(), 'web')->get(portal('/admin'))->assertOk()->assertSee($p->business_name);
});

test('log in and log out', function () {
    $p = Provider::factory()->create();
    $this->post(portal('/login'), ['email' => $p->email, 'password' => 'wrong-password'])->assertSessionHasErrors('email');
    $this->post(portal('/login'), ['email' => $p->email, 'password' => 'secret-password-1'])->assertRedirect(portal('/dashboard'));
    $this->assertAuthenticatedAs($p, 'provider');
    $this->post(portal('/logout'))->assertRedirect(portal('/login'));
    $this->assertGuest('provider');
});

test('guests are sent to the right login page', function () {
    $this->get(portal('/dashboard'))->assertRedirect(portal('/login'));
    $this->get(portal('/admin'))->assertRedirect(portal('/admin/login'));
});

test('provider pages do not exist on the main site, and the site does not exist on the provider host', function () {
    $this->get('http://localhost/register')->assertNotFound();
    $this->get('http://localhost/admin')->assertNotFound();
    $this->get(portal('/about'))->assertNotFound();
    $this->get(portal('/mailbox/login'))->assertNotFound();
    $this->get(portal('/'))->assertRedirect('/dashboard');
    $this->get('http://localhost/')->assertOk();
});

test('a provider account cannot reach admin pages or approve itself', function () {
    $p = Provider::factory()->create();
    $this->actingAs($p, 'provider');
    $this->app['auth']->shouldUse('web');
    $this->get(portal('/admin'))->assertRedirect(portal('/admin/login'));
    $this->post(portal("/admin/providers/{$p->id}/approve"))->assertRedirect(portal('/admin/login'));
    expect($p->fresh()->status)->toBe('pending');
});

test('a mailbox client cannot log in as admin', function () {
    $client = User::factory()->create(['password' => 'client-password-1', 'mail_domain' => 'example.test']);
    $this->post(portal('/admin/login'), ['email' => $client->email, 'password' => 'client-password-1'])->assertSessionHasErrors('email');
    $this->assertGuest('web');
    $this->actingAs($client, 'web')->get(portal('/admin'))->assertForbidden();
});

test('admin logs in, approves and suspends', function () {
    $boss = User::factory()->create(['password' => 'admin-password-1']);
    $boss->forceFill(['is_admin' => true])->save();
    $p = Provider::factory()->create();

    $this->post(portal('/admin/login'), ['email' => $boss->email, 'password' => 'admin-password-1'])->assertRedirect(portal('/admin'));
    $this->post(portal("/admin/providers/{$p->id}/approve"));
    expect(Provider::listable()->count())->toBe(1);

    $this->post(portal("/admin/providers/{$p->id}/suspend"), ['review_note' => 'SSM not found']);
    expect($p->fresh()->status)->toBe('suspended')->and(Provider::listable()->count())->toBe(0);
});

test('an unconfirmed email cannot be approved', function () {
    $p = Provider::factory()->create(['email_verified_at' => null]);
    $this->actingAs(admin(), 'web')->post(portal("/admin/providers/{$p->id}/approve"));
    expect($p->fresh()->status)->toBe('pending');
});

test('changing business details after approval sends the provider back for checking', function () {
    $p = Provider::factory()->create();
    $p->forceFill(['status' => 'approved', 'approved_at' => now()])->save();
    $this->actingAs($p, 'provider');

    $this->post(portal('/profile'), profile($p))->assertSessionHasNoErrors();
    expect($p->fresh()->status)->toBe('approved')->and($p->fresh()->products)->toBe(['cartons']);

    $this->post(portal('/profile'), profile($p, ['ssm_number' => '202001999999', 'status' => 'approved']));
    expect($p->fresh()->status)->toBe('pending');
});

test('password reset sends a link on the provider host and changes the password', function () {
    $p = Provider::factory()->create();
    $this->post('http://'.config('providers.host').'/forgot-password', ['email' => $p->email])->assertSessionHas('status');

    Notification::assertSentTo($p, ResetProviderPassword::class, function ($n) use ($p) {
        expect($n->toMail($p)->actionUrl)->toContain('://'.config('providers.host').'/reset-password/');
        $this->post(portal('/reset-password'), [
            'token' => $n->token, 'email' => $p->email,
            'password' => 'brand-new-password', 'password_confirmation' => 'brand-new-password',
        ])->assertRedirect(portal('/login'));

        return true;
    });
    $this->post(portal('/login'), ['email' => $p->email, 'password' => 'brand-new-password'])->assertRedirect(portal('/dashboard'));
});

test('on the live server sign-up stays closed while email only goes to a log', function () {
    $this->app['env'] = 'production';
    config(['mail.default' => 'log']);
    $secure = 'https://'.config('providers.host');
    $this->get($secure.'/register')->assertStatus(503);
    $this->get($secure.'/forgot-password')->assertStatus(503);
    $this->get($secure.'/login')->assertOk();
    $this->artisan('provider:admin', ['email' => 'boss@example.test', '--send-link' => true])->assertFailed();
    Notification::assertNothingSent();
});

test('provider:admin does not change an existing password', function () {
    $user = User::factory()->create(['password' => 'keep-this-password']);
    $hash = $user->password;
    $this->artisan('provider:admin', ['email' => $user->email])->assertSuccessful();
    expect($user->fresh()->is_admin)->toBeTruthy()->and($user->fresh()->password)->toBe($hash);
});

test('the live server sends plain http provider pages to https', function () {
    $this->app['env'] = 'production';
    $this->get(portal('/login?x=1'))->assertStatus(301)->assertRedirect('https://'.config('providers.host').'/login?x=1');
    $this->get('http://localhost/')->assertOk();
});

test('provider:admin can email a set-password link instead of asking for a password', function () {
    $this->artisan('provider:admin', ['email' => 'Boss@Example.test', '--send-link' => true])->assertSuccessful();
    $boss = User::where('email', 'boss@example.test')->sole();
    expect($boss->is_admin)->toBeTruthy();

    Notification::assertSentTo($boss, SetAdminPassword::class, function ($n) use ($boss) {
        expect($n->toMail($boss)->actionUrl)->toStartWith('http://localhost/mailbox/');
        $this->post('http://localhost/mailbox/reset-password', [
            'token' => $n->token, 'email' => $boss->email,
            'password' => 'chosen-admin-password', 'password_confirmation' => 'chosen-admin-password',
        ])->assertSessionHasNoErrors();

        return true;
    });
    $this->post(portal('/admin/login'), ['email' => $boss->email, 'password' => 'chosen-admin-password'])->assertRedirect(portal('/admin'));
});

test('the dashboard shows real zeros, never made-up figures, outside a local test PC', function () {
    $this->actingAs(Provider::factory()->create(), 'provider')->get(portal('/dashboard'))->assertOk()
        ->assertSee('Dashboard Overview')->assertSee('Late orders')->assertDontSee('Ready to deliver')->assertSee('No orders yet.')->assertDontSee('Example figures');

    $this->app['env'] = 'local';
    $this->get(portal('/dashboard?range=last_7_days&chart=nonsense'))->assertOk()->assertSee('Example figures')->assertDontSee('No orders yet.');
});

test('dashboard figures download as CSV', function () {
    $this->actingAs(Provider::factory()->create(), 'provider');
    $csv = $this->get(portal('/dashboard/export?type=daily&range=last_7_days'))->assertOk()->assertDownload()->streamedContent();
    expect(substr_count(trim($csv), "\n"))->toBe(7)->and($csv)->toStartWith('Date,Orders');
    $this->get(portal('/dashboard/export?range[]=x'))->assertOk();
});

test('every side menu entry opens a page, and only for a signed-in provider', function () {
    $paths = collect(config('providers.menu'))->flatMap(fn (array $item) => $item['children'] ?? [$item])->pluck('path');
    foreach ($paths as $path) {
        $this->get(portal('/'.$path))->assertRedirect(portal('/login'));
    }
    $this->actingAs(Provider::factory()->create(), 'provider');
    foreach ($paths as $path) {
        $this->get(portal('/'.$path))->assertOk()->assertSee('Point Of Sale')->assertSee('Log out');
    }
    $this->get('http://localhost/orders')->assertNotFound();
});
