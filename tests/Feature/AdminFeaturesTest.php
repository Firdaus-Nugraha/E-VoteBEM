<?php

namespace Tests\Feature;

use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminFeaturesTest extends TestCase
{
    public function test_admin_can_open_jadwal_page(): void
    {
        $admin = new Admin([
            'username' => 'admin',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->actingAs($admin, 'admin')->get('/admin/jadwal');

        $response->assertStatus(200);
    }
}
