<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // حسابات تجريبية، كلمة المرور لكل الحسابات: password
        // يجب تغييرها قبل نشر المشروع
        $users = [
            ['مشرف تدوير', 'admin@tadweer.test', '0590000001', 'admin'],
            ['ورشة تجريبية 1', 'owner1@tadweer.test', '0590000002', 'owner'],
            ['عارض تجريبي 2', 'owner2@tadweer.test', '0590000003', 'owner'],
            ['جمعية تجريبية 3', 'owner3@tadweer.test', '0590000004', 'owner'],
            ['زبون تجريبي 1', 'customer1@tadweer.test', '0590000005', 'customer'],
            ['زبون تجريبي 2', 'customer2@tadweer.test', '0590000006', 'customer'],
        ];

        foreach ($users as [$name, $email, $phone, $role]) {
            User::create([
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'password' => 'password',
                'role' => $role,
            ]);
        }
    }
}
