<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role; // أضف هذا السطر

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // --- التعديل البسيط لإنشاء الأدوار ---

        // إنشاء الأدوار في قاعدة البيانات
        Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'trainer']);

        // User::factory(10)->create();

        // إنشاء مستخدم تجريبي
        $user = User::factory()->create([
            'name' => 'Test Trainer',
            'email' => 'trainer@example.com',
            'password' => bcrypt('password'), // كلمة سر ثابتة للتجربة
        ]);

        // --- تعيين دور المدرب لهذا المستخدم ---
        $user->assignRole('trainer');
    }
}