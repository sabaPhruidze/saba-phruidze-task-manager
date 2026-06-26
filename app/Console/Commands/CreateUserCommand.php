<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CreateUserCommand extends Command
{
    protected $signature = 'user:create {email} {password}';
    protected $description = 'create user for authentification';
    public function handle()
    {
        $validator = Validator::make($this->arguments(), [
            'email' => ['required','email','unique:users,email'],
            'password' => ['string','required','min:4']
        ]);

        // validation fail case
        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }
            return self::FAILURE;
        }
        $validated = $validator->validate();

        // validation success case
        User::query()->create([
            // for example saba@gmail.com => saba (before @)
            'name' => explode('@', $validated['email'])[0],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);
        $this->info('User created successfully');
        return self::SUCCESS;
    }
}
