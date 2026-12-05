<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products =[
            [1, 'Nintendo Switch 2 The Legend of Zelda 40th Anniversary Edition', 'Special Zelda-themed Nintendo Switch 2 console made to celebrate the 40th anniversary of the series. A collectible edition for fans and players alike.', 10000000, 40, 'zelda_ns2.jpg'],
            [1, 'Nintendo Switch The Legend of Zelda Tears of The Kingdom Edition', 'Nintendo Switch console with a Tears of the Kingdom design. Play at home on the TV or take it on the go.', 5000000, 30, 'totk.jpg'],
            [1, 'Nintendo 3DS The Legend of Zelda Majora\'s Mask Edition', 'Handheld Nintendo 3DS with a Majora\'s Mask design, a collector\'s item for fans of the classic Zelda adventure.', 2000000, 0, 'mm.jpg'],
            [2, 'The Legend of Zelda Ocarina of Time', 'The classic adventure where Link travels through time to stop Ganondorf and save Hyrule. One of the most celebrated games in the series.', 900000, 90, 'oot.jpg'],
            [2, 'The Legend of Zelda Breath of The Wild', 'An open-world adventure where Link wakes up in a ruined Hyrule. Explore freely, solve puzzles and take on Calamity Ganon.', 750000, 43, 'botw.jpg'],
            [2, 'The Legend of Zelda a Link Between Worlds', 'A top-down Zelda adventure where Link can merge into walls as a painting to explore the kingdoms of Hyrule and Lorule.', 300000, 3, 'albw.jpg'],
            [3, 'Zelda & Loftwing Amiibo', 'Collectible Amiibo figure of Zelda with her Loftwing, ready to display on your shelf or use with compatible games.', 400000, 25, 'loftwing.jpg'],
            [3, 'Toon Link Amiibo', 'Collectible Amiibo figure of Toon Link in his cartoon-style look from the Wind Waker era. A great addition to any Zelda collection.', 400000, 23, 'toon_link.jpg'],
            [3, 'Ganondorf (Tears of The Kingdom) Amiibo', 'Collectible Amiibo figure of Ganondorf as he appears in Tears of the Kingdom, for collectors and fans of the villain.', 400000, 27, 'ganondorf.jpg'],
            [4, 'Korok T-Shirt', 'Comfortable cotton t-shirt with a cheerful Korok design from the Zelda series. Perfect for everyday wear.', 150000, 40, 'korok.jpg'],
            [4, 'Tears of The Kingdom T-Shirt', 'Cotton t-shirt with Tears of the Kingdom artwork. Soft, comfortable and made for fans of the game.', 150000, 35, 'totk_shirt.jpg'],
            [4, 'Sages T-Shirt', 'Cotton t-shirt featuring the Sages of Hyrule. A simple, comfortable way to show your love for Zelda.', 150000, 47, 'sages.jpg'],
        ];

        foreach ($products as [$categoryId, $name, $desc, $price, $stock, $image]) {
            Product::create([
                'category_id' => $categoryId,
                'name'        => $name,
                'description' => $desc,
                'price'       => $price,
                'stock'       => $stock,
                'image'       => 'images/products/' . $image,
            ]);
        }
    }
}
