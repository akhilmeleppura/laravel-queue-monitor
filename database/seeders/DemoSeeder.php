<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Support\Str;

class DemoSeeder extends Seeder
{
    public function run()
    {
        $tenant = Tenant::create([
            'name' => 'Acme Corp',
            'api_token' => Str::random(40),
        ]);

        User::create([
            'name' => 'Demo Admin',
            'email' => 'admin@acme.com',
            'password' => bcrypt('password'),
            'tenant_id' => $tenant->id,
        ]);
    }
}

