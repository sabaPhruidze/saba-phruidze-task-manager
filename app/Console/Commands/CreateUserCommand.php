<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class CreateUserCommand extends Command
{
    protected $signature = 'user:create {email} {password}';

    protected $description = 'create user for authentification';

    public function handle(): int
    {
        $validator = Validator::make($this->arguments(), [
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['string', 'required', 'min:4'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }
        $validated = $validator->validated();

        User::query()->create([
            'name' => Str::before($validated['email'], '@'),
            'email' => $validated['email'],
            'password' => $validated['password'],
        ]);
        $this->info('User created successfully');

        return self::SUCCESS;
    }
}
