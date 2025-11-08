<?php

namespace Database\Seeders;
// database/seeders/PostSeeder.php

use Illuminate\Database\Seeder;
use App\Models\Post; // Import Model Post
use Illuminate\Support\Str;
use Faker\Factory as Faker;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        
        // 1. Data Science
        Post::create([
            'title' => 'Machine Learning: Konsep dan Implementasi',
            'slug' => 'machine-learning-konsep',
            'category' => 'Data Science',
            'writer' => 'Budi Santoso',
            'excerpt' => 'Materi ini membahas dasar-dasar Machine Learning, termasuk algoritma supervised dan unsupervised, serta tools yang digunakan.',
            'body' => 'Machine Learning (ML) adalah cabang dari kecerdasan buatan (AI) yang berfokus pada pengembangan program komputer yang dapat mengakses data dan menggunakannya untuk belajar sendiri. Metode yang dibahas mencakup Regresi Linier, Support Vector Machine, dan Random Forest.',
        ]);

        Post::create([
            'title' => 'Deep Learning dan Jaringan Saraf Tiruan',
            'slug' => 'deep-learning-jaringan',
            'category' => 'Data Science',
            'writer' => 'Budi Santoso',
            'excerpt' => 'Pelajari arsitektur Deep Learning seperti CNN dan RNN yang digunakan untuk pengolahan gambar dan teks.',
            'body' => 'Deep Learning merupakan bagian dari Machine Learning yang menggunakan Artificial Neural Networks (ANN) dengan banyak lapisan (layer). Ini sangat efektif untuk tugas-tugas kompleks seperti pengenalan wajah dan terjemahan bahasa.',
        ]);

        // 2. Network Security
        Post::create([
            'title' => 'Dasar-dasar Kriptografi Modern (AES & RSA)',
            'slug' => 'kriptografi-modern-aes-rsa',
            'category' => 'Network Security',
            'writer' => 'Rini Amelia',
            'excerpt' => 'Memahami teknik enkripsi dan dekripsi simetris (AES) dan asimetris (RSA) untuk mengamankan komunikasi data.',
            'body' => 'Kriptografi adalah fondasi keamanan jaringan. Materi ini menjelaskan perbedaan antara enkripsi simetris (cepat, menggunakan satu kunci) dan asimetris (lebih lambat, menggunakan pasangan kunci privat dan publik).',
        ]);
        
        Post::create([
            'title' => 'Pengantar Ethical Hacking dan Penetration Testing',
            'slug' => 'ethical-hacking-penetration-testing',
            'category' => 'Network Security',
            'writer' => 'Rini Amelia',
            'excerpt' => 'Mengenal metodologi Penetration Testing (Pentest) sebagai upaya legal untuk menemukan kerentanan pada sistem.',
            'body' => 'Ethical Hacking adalah tindakan meretas sistem dengan izin dari pemiliknya untuk tujuan keamanan. Tahapan Pentest meliputi Reconnaissance, Scanning, Gaining Access, Maintaining Access, dan Clearing Tracks.',
        ]);

        $faker = Faker::create('id_ID');

        $ds_keywords = ['Machine Learning', 'Deep Learning', 'Analisis Data', 'Big Data', 'Algoritma Prediktif', 'Regresi Linier', 'Visualisasi Data'];
        $ns_keywords = ['Kriptografi', 'Ethical Hacking', 'Firewall', 'Keamanan Jaringan', 'Penetration Testing', 'Sertifikat Digital', 'Cyber Attack'];

        for ($i = 0; $i < 10; $i++) {
            $category = $i % 2 == 0 ? 'Data Science' : 'Network Security';
            $writer = $i % 2 == 0 ? 'Budi Santoso' : 'Rini Amelia';
            
            // Tentukan kata kunci berdasarkan kategori
            $keyword = $category == 'Data Science' 
                       ? $faker->randomElement($ds_keywords)
                       : $faker->randomElement($ns_keywords);

            // Buat judul: Gabungan Keyword + Kalimat Acak dari Faker
            $title_suffix = $faker->sentence(mt_rand(3, 6));
            $final_title = $keyword . ': ' . rtrim($title_suffix, '.'); 
            
            Post::create([
                'title' => $final_title . ' (' . Str::random(4) . ')', 
                'slug' => Str::slug($final_title . '-' . Str::random(4)),
                'category' => $category,
                'writer' => $writer,
                
                // Konten acak/Lorem Ipsum dari Faker
                'excerpt' => $faker->sentence(mt_rand(15, 25)), 
                'body' => $faker->paragraphs(mt_rand(5, 10), true), 
            ]);
        }
    }
}