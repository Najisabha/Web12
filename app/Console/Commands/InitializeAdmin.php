<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class InitializeAdmin extends Command
{
    protected $signature = 'web12:admin';

    protected $description = 'Initialize or update the Web12 administrator';

    public function handle(): int
    {
        $settings = config('admin');
        $settings['username'] = strtolower(trim((string) $settings['username']));
        $password = $settings['password'];
        $validator = Validator::make($settings, [
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'regex:/\A[a-z0-9_]{3,40}\z/'],
            'password' => ['bail', 'required', 'string', Password::min(14)->mixedCase()->numbers()->symbols()],
        ]);

        if ($validator->fails() || strlen($password) > 72 || str_contains($password, "\0")
            || str_contains(strtolower($password), $settings['username'])) {
            $this->error('Invalid administrator configuration. Use a strong password of 14–72 bytes without the username.');

            return self::FAILURE;
        }

        $admin = User::query()->where('role', User::ADMIN)->first() ?? new User;
        $admin->name = $settings['name'];
        $admin->username = $settings['username'];
        $admin->role = User::ADMIN;

        if (! $admin->exists || ! Hash::check($password, $admin->password) || Hash::needsRehash($admin->password)) {
            $admin->password = Hash::make($password);
        }

        try {
            $admin->save();
        } catch (UniqueConstraintViolationException) {
            $this->error('The username is occupied or the administrator was created concurrently.');

            return self::FAILURE;
        }

        $this->info('Administrator configuration applied.');

        return self::SUCCESS;
    }
}
