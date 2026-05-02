<?php

namespace Database\Factories;

use App\Models\Book;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Book>
 */
class BookFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {

    $photosPath = storage_path('app/public/books');
    
    // بنبحث عن كل الملفات (الصور) اللي جوه المجلد ده
    $files = glob($photosPath . '/*.*'); 

    // بنختار صورة عشوائية من الصور الموجودة، ولو المجلد فاضي هيرجع null
    $randomPhoto = $files ? basename($files[array_rand($files)]) : null;
        return [
         'title' => fake()->sentence(3),
        'author' => fake()->name(),
        'description' => fake()->paragraph(),
        'price' => fake()->randomFloat(2, 10, 100),
        
        // هنا بنخزن المسار اللي هيروح للداتابيز (مثلاً: books/1.jpg)
        'image' => $randomPhoto ? 'books/' . $randomPhoto : null, 
        
        'user_id' => 1,       // الـ ID بتاع حسابك في جدول الـ users
        'category_id' => 1,   // الـ ID بتاع التصنيف في جدول الـ categories
        'is_sold' => false,
        ];
    }
}
