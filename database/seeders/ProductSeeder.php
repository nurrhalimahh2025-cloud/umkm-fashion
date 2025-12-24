<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure we have a user to assign products to
        $admin = User::where('role', 'admin')->first();
        
        if (!$admin) {
             $admin = User::first();
        }

        if (!$admin) {
            $this->command->error('No user found to assign products to. Please seed users first.');
            return;
        }

        $categories = [
            'Atasan' => ['Blouse', 'Kemeja', 'Kaos', 'Tunik', 'Sweater'],
            'Bawahan' => ['Rok', 'Celana Kulot', 'Jeans', 'Legging', 'Shorts'],
            'Dress' => ['Maxi Dress', 'Midi Dress', 'Mini Dress', 'Gamis', 'Overall'],
            'Outerwear' => ['Cardigan', 'Jaket Denim', 'Blazer', 'Hoodie', 'Vest'],
            'Aksesoris' => ['Kalung', 'Anting', 'Tas Selempang', 'Topi', 'Ikat Pinggang']
        ];

        // Translation map for better image search results
        $keywordMap = [
            'Blouse' => 'blouse', 'Kemeja' => 'shirt', 'Kaos' => 't-shirt,women', 'Tunik' => 'tunic', 'Sweater' => 'sweater',
            'Rok' => 'skirt', 'Celana Kulot' => 'wide leg pants', 'Jeans' => 'jeans,women', 'Legging' => 'leggings', 'Shorts' => 'shorts,women',
            'Maxi Dress' => 'maxi dress', 'Midi Dress' => 'midi dress', 'Mini Dress' => 'mini dress', 'Gamis' => 'modest dress', 'Overall' => 'overalls,women',
            'Cardigan' => 'cardigan', 'Jaket Denim' => 'denim jacket', 'Blazer' => 'blazer', 'Hoodie' => 'hoodie,women', 'Vest' => 'vest,women',
            'Kalung' => 'necklace', 'Anting' => 'earrings', 'Tas Selempang' => 'handbag', 'Topi' => 'hat,fashion', 'Ikat Pinggang' => 'belt,fashion'
        ];

        $colors = ['Pink', 'Putih', 'Hitam', 'Cream', 'Lilac', 'Merah', 'Biru'];
        $colorMap = [
            'Pink' => 'pink', 'Putih' => 'white', 'Hitam' => 'black', 'Cream' => 'beige', 
            'Lilac' => 'purple', 'Merah' => 'red', 'Biru' => 'blue'
        ];

        foreach ($categories as $category => $items) {
            $this->command->info("Seeding category: $category");
            
            for ($i = 1; $i <= 10; $i++) {
                // Pick a random item type from the category
                $itemType = $items[array_rand($items)];
                $name = "$itemType Aesthetic " . ($i);
                
                $color = $colors[array_rand($colors)];
                $englishColor = $colorMap[$color];
                $englishItem = $keywordMap[$itemType] ?? 'fashion';
                
                // Construct LoremFlickr URL
                // Format: https://loremflickr.com/{width}/{height}/{keywords}
                // We add lock to ensure consistent images per reloading if we wanted, 
                // but random is okay here. Using a unique lock per item ensures they look different but valid.
                // NOTE: LoremFlickr sometimes is slow or down, but usually reliable for mockups.
                $lock = rand(1, 10000);
                $imageUrl = "https://loremflickr.com/400/400/$englishItem,$englishColor?lock=$lock";

                Product::create([
                    'name' => $name,
                    'description' => "Produk $name berwarna $color yang sangat cocok untuk gaya fashion kamu. Terbuat dari bahan berkualitas tinggi dan nyaman dipakai sehari-hari.",
                    'price' => rand(50, 500) * 1000, // 50k to 500k
                    'stock' => rand(10, 100),
                    'category' => $category,
                    'size' => collect(['S', 'M', 'L', 'XL'])->random(),
                    'color' => $color,
                    'material' => collect(['Katun', 'Rayon', 'Denim', 'Polyester'])->random(),
                    'image' => $imageUrl,
                    'user_id' => $admin->id,
                ]);
            }
        }
    }
}
