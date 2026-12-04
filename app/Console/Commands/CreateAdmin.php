<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class CreateAdmin extends Command
{
    protected $signature = 'app:create-admin {email} {--name=Administrator}';

    protected $description = 'Membuat administrator dengan password yang dimasukkan secara tersembunyi';

    public function handle(): int
    {
        $data = ['email' => $this->argument('email'), 'name' => $this->option('name'), 'password' => $this->secret('Password (minimal 12 karakter)')];
        $validator = Validator::make($data, ['email' => 'required|email|max:255|unique:users', 'name' => 'required|string|max:100', 'password' => 'required|string|min:12']);
        if ($validator->fails()) {
            $this->error($validator->errors()->first());

            return self::FAILURE;
        }
        User::create($validator->validated());
        $this->info('Administrator berhasil dibuat.');

        return self::SUCCESS;
    }
}
