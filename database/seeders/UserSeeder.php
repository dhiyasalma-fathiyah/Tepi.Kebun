<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin (ubah lewat ADMIN_EMAIL / ADMIN_PASSWORD di .env).
        $admin = User::firstOrNew(['email' => config('tepikebun.admin_email')]);
        $admin->name = 'Admin Tepi Kebun';
        $admin->password = env('ADMIN_PASSWORD', 'password123'); // otomatis di-hash oleh cast
        $admin->role = User::ROLE_ADMIN;
        $admin->save();

        // Akun customer demo — untuk mencoba area customer & membuat pesanan.
        $customer = User::firstOrNew(['email' => 'customer@tepikebun.test']);
        $customer->name = 'Budi Santoso';
        $customer->password = 'password123';
        $customer->role = User::ROLE_CUSTOMER;
        $customer->phone = '081234567890';
        $customer->company = 'Kafe Kebun Kita';
        $customer->address = 'Jl. Braga No. 21, Sumur Bandung';
        $customer->city = 'Bandung';
        $customer->postal_code = '40111';
        $customer->save();
    }
}
