<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Create the one default user. The password is random: nobody signs in
     * with it while SignInDefaultUser is in place.
     */
    public function run(): void
    {
        User::query()->firstOrCreate(
            ['email' => User::DEFAULT_EMAIL],
            ['name' => 'Default User', 'password' => Str::password(32)],
        );
    }
}
