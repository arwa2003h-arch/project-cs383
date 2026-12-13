<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // name, email, phone, password, role
        $users = [
            ['Admin','admin@freshlaundry.test','0500000000','Admin12345','admin'],
            ['Test Customer','customer@freshlaundry.test', '0511111111', 'Customer12345', 'customer'],
            ['Test Staff','staff@freshlaundry.test','0522222222','Staff12345','staff'],
            ['Sara Alharbi','sara@freshlaundry.test','0551000001','Customer12345','customer'],
            ['Lama Alotaibi','lama@freshlaundry.test','0551000002','Customer12345','customer'],
            ['Reem Alqahtani','reem@freshlaundry.test','0551000003','Customer12345','customer'],
            ['Huda Alshehri','huda@freshlaundry.test','0551000004','Staff12345','staff'],
            ['Noor Aldosari','noor@freshlaundry.test','0551000005','Staff12345','staff'],
        ];

        foreach ($users as [$name, $email, $phone, $password, $role]) {
            // firstOrNew = runseeder again noduplicates
            $user = User::firstOrNew(['email' => $email]);
            $user->fill(['name' => $name, 'phone' => $phone, 'password' => $password]);
            $user->role = $role; //role is not fillable set it directly
            $user->save();
        }
    }
}