<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $people = [
            ['Rina Putri', '2211020011'], ['Dimas Pratama', '2211020022'],
            ['Siti Aisyah', '2311020033'], ['Bagas Saputra', '2311020044'],
            ['Nadia Rahma', '2411020055'], ['Fajar Nugroho', '2411020066'],
        ];

        $users = [];
        foreach ($people as $i => [$name, $npm]) {
            $users[] = User::create([
                'name' => $name, 'npm' => $npm,
                'email' => 'demo' . ($i + 1) . '@demo.test',
                'address' => 'Kota Malang', 'phone' => '08123456780' . $i,
                'password' => 'password123', 'role' => 'user', 'is_active' => true,
            ]);
        }

        $categories = Category::all();
        $titles = [
            'Menikmati Pagi di Coban Rondo', 'Kuliner Malam di Kota Malang', 'Tiga Spot Foto di Jodipan',
            'Review Singkat Museum Angkut', 'Kafe Nyaman untuk Mengerjakan Tugas', 'Itinerary Sehari di Kota Batu',
        ];

        foreach ($titles as $i => $title) {
            Article::create([
                'user_id' => $users[$i % count($users)]->id,
                'category_id' => $categories[$i % $categories->count()]->id,
                'title' => $title,
                'slug' => Str::slug($title),
                'content' => 'Ini contoh isi artikel demo untuk keperluan pengujian dashboard admin. Silakan hapus data demo sebelum website dipublikasikan.',
                'views' => rand(3, 40),
            ]);
        }
    }
}