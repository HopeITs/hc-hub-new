<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class OpenAccessTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_the_home_page_opens_as_the_default_user(): void
    {
        $this->withoutVite()->get('/')->assertOk()->assertSee('Default User');

        $this->assertSame(User::DEFAULT_EMAIL, auth()->user()?->email);
    }

    public function test_a_page_behind_a_login_and_a_permission_opens(): void
    {
        Route::middleware(['web', 'auth', 'can:anything.view'])->get('/guarded', fn (): string => 'open');

        $this->get('/guarded')->assertOk()->assertSee('open');
    }

    public function test_nobody_is_signed_in_automatically_in_production(): void
    {
        $this->app['env'] = 'production';

        $this->withoutVite()->get('/')->assertOk()->assertDontSee('Default User');

        $this->assertGuest();
    }
}
