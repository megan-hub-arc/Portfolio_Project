<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->createOwner();

        $this->call(ProjectSeeder::class);
    }

    /**
     * Create (or reset) the single portfolio owner from the OWNER_* settings.
     */
    private function createOwner(): void
    {
        $password = config('portfolio.owner.password');

        if (! is_string($password) || $password === '') {
            if (app()->isProduction()) {
                throw new RuntimeException('Set OWNER_PASSWORD in your environment before seeding the owner account.');
            }

            // Demo password for local development only.
            $password = 'password';
        }

        $owner = User::firstOrNew(['email' => (string) config('portfolio.owner.email')]);

        $owner->forceFill([
            'name' => (string) config('portfolio.owner.name'),
            'password' => $password,
            'email_verified_at' => now(),
            'is_owner' => true,
        ])->save();
    }
}
