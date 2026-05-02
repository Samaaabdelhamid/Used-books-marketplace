<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Book;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. إنشاء حساب مستخدم لتجربة تسجيل الدخول به
        $user = User::factory()->create([
            'name' => 'samaa',
            'email' => 'samaa@example.com',
            'password' => Hash::make('12345678'), // الباسورد هيكون من 1 لـ 8
            'phone' => '01234567890'
        ]);

        // 2. إنشاء التصنيفات الأساسية للموقع
        $categories = [
            ['name' => 'Programming'],
            ['name' => 'Literature & Novels'],
            ['name' => 'History'],
            ['name' => 'Science'],
            ['name' => 'Self-Development'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // 3. إنشاء 50 كتاب عشوائي مرتبطين بالحساب والتصنيفات اللي فوق
        Book::factory()->count(50)->create([
            'user_id' => $user->id,
            'category_id' => 1, // هيربطهم مبدئياً بأول تصنيف "Programming"
            'is_sold' => false
        ]);
    }
}