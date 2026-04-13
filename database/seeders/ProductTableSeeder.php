<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'title' => 'Fumetto Solo Leveling Vol. 1',
                'description' => 'Un fumetto ispirato alla serie Solo Leveling, perfetto per i fan che vogliono mostrare il loro amore per la serie.',
                'price' => 19.99,
                'rating' => 4.5,
                'stock' => 100,
                'slug' => 'fumetto-solo-leveling-vol-1',
            ],
            [
                'title' => 'Fumetto Solo Leveling Vol. 2',
                'description' => 'Un fumetto ispirato alla serie Solo Leveling, perfetto per i fan che vogliono mostrare il loro amore per la serie.',
                'price' => 19.99,
                'rating' => 4.5,
                'stock' => 100,
                'slug' => 'fumetto-solo-leveling-vol-2',
            ],
            [
                'title' => 'Fumetto Solo Leveling Vol. 3',
                'description' => 'Un fumetto ispirato alla serie Solo Leveling, perfetto per i fan che vogliono mostrare il loro amore per la serie.',
                'price' => 19.99,
                'rating' => 4.5,
                'stock' => 100,
                'slug' => 'fumetto-solo-leveling-vol-3',
            ],
            [
                'title' => 'Fumetto Solo Leveling Vol. 4',
                'description' => 'Un fumetto ispirato alla serie Solo Leveling, perfetto per i fan che vogliono mostrare il loro amore per la serie.',
                'price' => 19.99,
                'rating' => 4.5,
                'stock' => 100,
                'slug' => 'fumetto-solo-leveling-vol-4',
            ],
            [
                'title' => 'Fumetto Solo Leveling Vol. 5',
                'description' => 'Un fumetto ispirato alla serie Solo Leveling, perfetto per i fan che vogliono mostrare il loro amore per la serie.',
                'price' => 19.99,
                'rating' => 4.5,
                'stock' => 100,
                'slug' => 'fumetto-solo-leveling-vol-5',
            ],
            [
                'title' => 'Fumetto Solo Leveling Vol. 6',
                'description' => 'Un fumetto ispirato alla serie Solo Leveling, perfetto per i fan che vogliono mostrare il loro amore per la serie.',
                'price' => 19.99,
                'rating' => 4.5,
                'stock' => 100,
                'slug' => 'fumetto-solo-leveling-vol-6',
            ],
            [
                'title' => 'Fumetto Solo Leveling Vol. 18',
                'description' => 'Un fumetto ispirato alla serie Solo Leveling, perfetto per i fan che vogliono mostrare il loro amore per la serie.',
                'price' => 19.99,
                'rating' => 4.5,
                'stock' => 100,
                'slug' => 'fumetto-solo-leveling-vol-18',
            ],
            [
                'title' => 'Fumetto Solo Leveling Vol. 19',
                'description' => 'Un fumetto ispirato alla serie Solo Leveling, perfetto per i fan che vogliono mostrare il loro amore per la serie.',
                'price' => 19.99,
                'rating' => 4.5,
                'stock' => 100,
                'slug' => 'fumetto-solo-leveling-vol-19',
            ],
            [
                'title' => 'Fumetto Solo Leveling Vol. 26',
                'description' => 'Un fumetto ispirato alla serie Solo Leveling, perfetto per i fan che vogliono mostrare il loro amore per la serie.',
                'price' => 19.99,
                'rating' => 4.5,
                'stock' => 100,
                'slug' => 'fumetto-solo-leveling-vol-26',
            ],
            [
                'title' => 'Action Figure Sung Jin-Woo',
                'description' => 'Una action figure dettagliata di Sung Jin-Woo, il protagonista di Solo Leveling, ideale per collezionisti e fan della serie.',
                'price' => 49.99,
                'rating' => 4.8,
                'stock' => 50,
                'slug' => 'action-figure-sung-jin-woo',
            ],
            [
                'title' => 'Funko Pop Sung Jin-Woo',
                'description' => 'Un Funko Pop dettagliato di Sung Jin-Woo, il protagonista di Solo Leveling, ideale per collezionisti e fan della serie.',
                'price' => 49.99,
                'rating' => 4.8,
                'stock' => 50,
                'slug' => 'funko-pop-sung-jin-woo',
            ],
            [
                'title' => 'Videogioco Solo Leveling Arise',
                'description' => 'Un videogioco basato sulla serie Solo Leveling, ideale per i fan che vogliono vivere le avventure di Sung Jin-Woo.',
                'price' => 59.99,
                'rating' => 4.7,
                'stock' => 30,
                'slug' => 'videogioco-solo-leveling-arise',
            ],
            [
                'title' => 'Videogioco Solo Leveling Overdriver',
                'description' => 'Una versione deluxe del videogioco basato sulla serie Solo Leveling, con contenuti extra e bonus esclusivi.',
                'price' => 79.99,
                'rating' => 4.9,
                'stock' => 20,
                'slug' => 'videogioco-solo-leveling-overdriver',
            ]

        ];

        foreach ($products as $product) {
            Product::create([
                'title' => $product['title'],
                'description' => $product['description'],
                'price' => $product['price'],
                'rating' => $product['rating'],
                'stock' => $product['stock'],
            ]);
        }
    }
}
