<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Panel super admin, taken from ADMIN_NAME / ADMIN_MOBILE / ADMIN_PASSWORD in .env.
     * Re-running it resets that admin's password to the one in .env.
     */
    public function run(): void
    {
        $mobile = env('ADMIN_MOBILE');
        $password = env('ADMIN_PASSWORD');

        if(! $mobile || ! $password){
            $this->command->warn('AdminSeeder skipped: set ADMIN_MOBILE and ADMIN_PASSWORD in .env');
            return;
        }

        $admin = Admin::firstOrNew(['mobile' => $mobile]);
        $admin->name = env('ADMIN_NAME', 'مدیر سایت');
        $admin->password = Hash::make($password);
        $admin->status = 1;
        $admin->full_access = 1;
        $admin->save();
    }
}
