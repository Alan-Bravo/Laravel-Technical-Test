<?php

namespace Database\Seeders;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $user = User::updateOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'Alicia Usuario',
                'password' => Hash::make('user123'),
                'role' => 'user',
                'email_verified_at' => now(),
            ]
        );

        $agent = User::updateOrCreate(
            ['email' => 'agent@example.com'],
            [
                'name' => 'Bruno Agente',
                'password' => Hash::make('agent123'),
                'role' => 'agent',
                'email_verified_at' => now(),
            ]
        );

        Ticket::query()->firstOrCreate(
            ['title' => 'Demo importación'],
            [
                'user_id' => $user->id,
                'agent_id' => $agent->id,
                'ticket_type' => '1',
                'transport_mode' => 'air',
                'product' => 'Componentes electrónicos',
                'country_origin' => 'México',
                'country_destination' => 'Argentina',
                'status' => 'in_progress',
            ]
        );
    }
}
