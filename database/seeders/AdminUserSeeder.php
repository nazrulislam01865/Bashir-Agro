<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use InvalidArgumentException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $name = trim((string) config('admin.credentials.name'));
        $username = trim((string) config('admin.credentials.username'));
        $email = trim((string) config('admin.credentials.email'));
        $password = (string) config('admin.credentials.password');

        $this->validateCredentials($name, $username, $email, $password);

        $admin = User::query()
            ->where('is_admin', true)
            ->orderBy('id')
            ->first()
            ?? User::query()
                ->where(function ($query) use ($username, $email): void {
                    $query->where('username', $username)->orWhere('email', $email);
                })
                ->first()
            ?? new User;

        $hasConflict = User::query()
            ->when(
                $admin->exists,
                fn ($query) => $query->where($admin->getKeyName(), '!=', $admin->getKey()),
            )
            ->where(function ($query) use ($username, $email): void {
                $query->where('username', $username)->orWhere('email', $email);
            })
            ->exists();

        if ($hasConflict) {
            throw new InvalidArgumentException(
                'ADMIN_USERNAME or ADMIN_EMAIL is already assigned to another user.'
            );
        }

        $admin->forceFill([
            'name' => $name,
            'username' => $username,
            'email' => $email,
            'email_verified_at' => now(),
            'password' => Hash::make($password),
            'is_admin' => true,
        ])->save();
    }

    private function validateCredentials(
        string $name,
        string $username,
        string $email,
        string $password,
    ): void {
        if ($name === '') {
            throw new InvalidArgumentException('ADMIN_NAME cannot be empty.');
        }

        if ($username === '' || mb_strlen($username) > 50 || ! preg_match('/^[A-Za-z0-9._-]+$/', $username)) {
            throw new InvalidArgumentException('ADMIN_USERNAME must be 1-50 characters and contain only letters, numbers, dots, underscores or hyphens.');
        }

        if (mb_strlen($name) > 100) {
            throw new InvalidArgumentException('ADMIN_NAME may not be greater than 100 characters.');
        }

        if (! filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 255) {
            throw new InvalidArgumentException('ADMIN_EMAIL must be a valid email address.');
        }

        if (mb_strlen($password) < 8) {
            throw new InvalidArgumentException('ADMIN_PASSWORD must contain at least 8 characters.');
        }
    }
}
