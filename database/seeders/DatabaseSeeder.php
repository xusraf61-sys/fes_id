<?php

namespace Database\Seeders;

use App\Models\Group;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Default Admin
        User::create([
            'name' => 'Tizim Admini',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // 2. Create Default Teacher
        User::create([
            'name' => 'Rustamov Davron (O\'qituvchi)',
            'email' => 'teacher@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'teacher',
        ]);

        // 3. Create Default Groups
        $group1 = Group::create([
            'name' => 'F-101 (Kompyuter muhandisligi)',
            'description' => 'Kompyuter muhandisligi yo\'nalishi 1-kurs talabalari'
        ]);

        $group2 = Group::create([
            'name' => 'F-102 (Dasturiy injiniring)',
            'description' => 'Dasturiy injiniring yo\'nalishi 1-kurs talabalari'
        ]);

        // 4. Create Default Student User
        $studentUser = User::create([
            'name' => 'Aliyev Sardor',
            'email' => 'student@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'student',
        ]);

        // Link student profile
        Student::create([
            'user_id' => $studentUser->id,
            'group_id' => $group1->id,
            'student_number' => 'ST98765'
        ]);
    }
}
