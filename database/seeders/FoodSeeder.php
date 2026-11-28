<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FoodSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name_ar' => 'الأطباق الرئيسية',
                'name_en' => 'Main Dishes',
                'name_jp' => '主菜',
            ],
            [
                'name_ar' => 'الحلويات',
                'name_en' => 'Desserts',
                'name_jp' => 'デザート',
            ],
            [
                'name_ar' => 'المشروبات',
                'name_en' => 'Drinks',
                'name_jp' => 'ドリンク',
            ],
        ];

        foreach ($categories as $category) {
            DB::table('categories')->updateOrInsert(
                ['name_en' => $category['name_en']],
                [
                    'name_ar' => $category['name_ar'],
                    'name_jp' => $category['name_jp'],
                    'updated_at' => now(),
                ]
            );
        }
        $mainDishesId = DB::table('categories')
             ->where('name_en', 'Main Dishes')
             ->value('id');

        DB::table('products')->updateOrInsert(
             ['name_en' => 'Sushi'],
             [
                 'category_id' => $mainDishesId,
                 'name_ar' => 'سوشي',
                 'name_jp' => '寿司',
                 'description' => 'وجبة سوشي يابانية',
                 'price' => 28.00,
                 'ingredients_ar' => 'أرز، سمك، أعشاب بحرية',
                 'ingredients_en' => 'Rice, Fish, Seaweed',
                 'updated_at' => now(),
             ]
         );
        DB::table('products')->updateOrInsert(
             ['name_en' => 'Ramen'],
             [
                 'category_id' => $mainDishesId,
                 'name_ar' => 'رامن',
                 'name_jp' => 'ラーメン',
                 'description' => 'شوربة نودلز يابانية',
                 'price' => 32.00,
                 'ingredients_ar' => 'نودلز، مرق، بيض',
                 'ingredients_en' => 'Noodles, Broth, Egg',
                 'updated_at' => now(),
             ]
         );
        DB::table('products')->updateOrInsert(
             ['name_en' => 'Teriyaki Chicken'],
             [
                 'category_id' => $mainDishesId,
                 'name_ar' => 'دجاج ترياكي',
                 'name_jp' => '照り焼きチキン',
                 'description' => 'دجاج ياباني بصوص الترياكي',
                 'price' => 35.00,
                 'ingredients_ar' => 'دجاج، صوص ترياكي، أرز',
                 'ingredients_en' => 'Chicken, Teriyaki Sauce, Rice',
                 'updated_at' => now(),
             ]
         );
        DB::table('products')->updateOrInsert(
             ['name_en' => 'Bento Box'],
             [
                 'category_id' => $mainDishesId,
                 'name_ar' => 'صندوق بنتو',
                 'name_jp' => '弁当',
                 'description' => 'وجبة يابانية متكاملة',
                 'price' => 42.00,
                 'ingredients_ar' => 'أرز، دجاج، خضروات',
                 'ingredients_en' => 'Rice, Chicken, Vegetables',
                 'updated_at' => now(),
             ]
         );
        $dessertsId = DB::table('categories')
             ->where('name_en', 'Desserts')
             ->value('id');

        DB::table('products')->updateOrInsert(
             ['name_en' => 'Matcha Cake'],
             [
                 'category_id' => $dessertsId,
                 'name_ar' => 'كيكة الماتشا',
                 'name_jp' => '抹茶ケーキ',
                 'description' => 'كيكة بنكهة الشاي الأخضر الياباني',
                 'price' => 22.00,
                 'ingredients_ar' => 'ماتشا، دقيق، حليب، سكر',
                 'ingredients_en' => 'Matcha, Flour, Milk, Sugar',
                 'updated_at' => now(),
             ]
         );
        DB::table('products')->updateOrInsert(
             ['name_en' => 'Matcha Ice Cream'],
             [
                 'category_id' => $dessertsId,
                 'name_ar' => 'آيس كريم الماتشا',
                 'name_jp' => '抹茶アイス',
                 'description' => 'آيس كريم بنكهة الماتشا اليابانية',
                 'price' => 18.00,
                 'ingredients_ar' => 'ماتشا، حليب، كريمة، سكر',
                 'ingredients_en' => 'Matcha, Milk, Cream, Sugar',
                 'updated_at' => now(),
             ]
         );
        DB::table('products')->updateOrInsert(
             ['name_en' => 'Dorayaki'],
             [
                 'category_id' => $dessertsId,
                 'name_ar' => 'دوراياكي',
                 'name_jp' => 'どら焼き',
                 'description' => 'فطائر يابانية بحشوة الفاصوليا الحلوة',
                 'price' => 20.00,
                 'ingredients_ar' => 'دقيق، بيض، سكر، فاصوليا حمراء',
                 'ingredients_en' => 'Flour, Eggs, Sugar, Red Beans',
                 'updated_at' => now(),
             ]
         );
        $drinksId = DB::table('categories')
             ->where('name_en', 'Drinks')
             ->value('id');

        DB::table('products')->updateOrInsert(
             ['name_en' => 'Matcha Tea'],
             [
                 'category_id' => $drinksId,
                 'name_ar' => 'شاي الماتشا',
                 'name_jp' => '抹茶',
                 'description' => 'شاي أخضر ياباني بنكهة الماتشا',
                 'price' => 15.00,
                 'ingredients_ar' => 'ماتشا، ماء',
                 'ingredients_en' => 'Matcha, Water',
                 'updated_at' => now(),
             ]
         );
        DB::table('products')->updateOrInsert(
             ['name_en' => 'Iced Coffee'],
             [
                 'category_id' => $drinksId,
                 'name_ar' => 'قهوة مثلجة',
                 'name_jp' => 'アイスコーヒー',
                 'description' => 'قهوة باردة مع مكعبات الثلج',
                 'price' => 17.00,
                 'ingredients_ar' => 'قهوة، ماء، ثلج',
                 'ingredients_en' => 'Coffee, Water, Ice',
                 'updated_at' => now(),
             ]
         );
        DB::table('products')->updateOrInsert(
             ['name_en' => 'Lemon Juice'],
             [
                 'category_id' => $drinksId,
                 'name_ar' => 'عصير الليمون',
                 'name_jp' => 'レモンジュース',
                 'description' => 'عصير ليمون طازج ومنعش',
                 'price' => 12.00,
                 'ingredients_ar' => 'ليمون، ماء، سكر',
                 'ingredients_en' => 'Lemon, Water, Sugar',
                 'updated_at' => now(),
             ]
         );
    }
}
