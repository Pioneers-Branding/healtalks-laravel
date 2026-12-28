<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

class CreateAdmin extends Command
{
    protected $signature = 'healtalks:admin';

    protected $description = 'Create an admin login for the booking dashboard';

    public function handle(): int
    {
        $data = [
            'name' => text('Your name', required: true),
            'email' => strtolower(trim(text('Your email', required: true))),
            'password' => password('Password (10 characters or more)', required: true),
        ];
        $check = Validator::make($data, ['name' => 'required|max:120', 'email' => 'required|email|max:190|unique:users', 'password' => 'required|min:10|max:72'], ['email.unique' => 'That email already has a login.']);
        if ($check->fails()) {
            foreach ($check->errors()->all() as $e) {
                $this->error($e);
            }

            return self::FAILURE;
        }
        User::create(['role' => 'admin'] + $data);
        $this->info('Admin created. Sign in at '.route('login'));

        return self::SUCCESS;
    }
}
