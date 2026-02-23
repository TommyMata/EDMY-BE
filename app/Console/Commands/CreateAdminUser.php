<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateAdminUser extends Command
{
    protected $signature = 'admin:create';
    protected $description = 'Crear usuario admin';

    public function handle()
    {
        $user = User::updateOrCreate(
            ['email' => 'admin@travelagency.com'],
            [
                'name' => 'Admin Agencia',
                'password' => Hash::make('password123'),
                'email_verified_at' => now()
            ]
        );

        $this->info('Usuario admin creado/actualizado:');
        $this->info('Email: ' . $user->email);
        $this->info('Password: password123 (hasheada)');
        $this->info('ID: ' . $user->id);
    }
}
