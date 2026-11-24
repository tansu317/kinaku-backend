<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\AssessmentInstrument;
use App\Models\Puskesmas;
use App\Models\Testimonial;
use App\Models\User;
use App\Support\PuskesmasCatalog;
use Illuminate\Database\Seeder;

class KinakuSeeder extends Seeder
{
    public function run(): void
    {
        $slugs = [];
        $puskesmas = collect(PuskesmasCatalog::all())->map(function (array $row) use (&$slugs) {
            $slugs[] = $row['slug'];

            return Puskesmas::query()->updateOrCreate(
                ['slug' => $row['slug']],
                [...$row, 'is_active' => true],
            );
        });
        Puskesmas::query()->whereNotIn('slug', $slugs)->delete();

        User::query()->updateOrCreate(
            ['email' => 'admin@kinaku.local'],
            [
                'name' => 'Admin Kinaku',
                'password' => 'password',
                'role' => 'super_admin',
                'puskesmas_id' => null,
            ],
        );

        User::query()->updateOrCreate(
            ['email' => 'pkm01@kinaku.local'],
            [
                'name' => 'Petugas UPT Puskesmas Lawawoi',
                'password' => 'password',
                'role' => 'puskesmas_admin',
                'puskesmas_id' => $puskesmas->first()->id,
            ],
        );

        $articles = [
            [
                'slug' => 'latihan-otot-dan-pergelangan-kaki',
                'title' => 'Latihan Otot & Pergelangan Kaki Terhadap Fungsional, Sirkulasi Perifer Neuropati',
                'category' => 'Video edukasi',
                'excerpt' => 'Program latihan online untuk menjaga fungsi kaki dan membantu mengendalikan gejala neuropati diabetes.',
                'body' => 'Latihan dinamis seperti rotasi pergelangan dan kontraksi otot membantu merangsang aliran darah ke ekstremitas bawah. Gerakan dan peregangan ringan yang dilakukan konsisten dapat membantu mengurangi nyeri, kesemutan, dan rasa kebas.',
                'published_at' => '2025-07-21',
            ],
            [
                'slug' => 'gaya-hidup-sehat-saraf',
                'title' => 'Gaya Hidup Sehat Menyeluruh untuk Kesehatan Saraf',
                'category' => 'Informasi',
                'excerpt' => 'Pencegahan neuropati perifer juga bergantung pada nutrisi, aktivitas, dan kebiasaan yang mendukung saraf.',
                'body' => 'Pastikan asupan vitamin dan mineral yang cukup, termasuk vitamin B12 bila direkomendasikan dokter. Batasi alkohol, berhenti merokok, kelola stres, dan tetap bergerak.',
                'published_at' => '2025-07-16',
            ],
            [
                'slug' => 'perawatan-kaki',
                'title' => 'Jaga Kaki Anda: Perawatan Rutin untuk Mencegah Neuropati',
                'category' => 'Tips',
                'excerpt' => 'Perawatan kaki setiap hari adalah pertahanan pertama terhadap luka pada penderita diabetes.',
                'body' => 'Periksa seluruh permukaan kaki, termasuk sela jari dan telapak. Keringkan kaki dengan baik, gunakan sepatu tertutup yang pas, dan rawat kuku dengan hati-hati.',
                'published_at' => '2025-07-16',
            ],
            [
                'slug' => 'kendalikan-gula-darah',
                'title' => 'Kendalikan Gula Darah, Kunci Pencegahan Neuropati Diabetik',
                'category' => 'Informasi',
                'excerpt' => 'Gula darah tinggi yang berlangsung lama dapat merusak saraf, terutama di kaki dan tangan.',
                'body' => 'Jaga kadar gula darah dalam kisaran yang disepakati bersama dokter, perhatikan pola makan, dan tetap aktif sesuai kemampuan.',
                'published_at' => '2025-07-16',
            ],
        ];

        foreach ($articles as $article) {
            Article::query()->updateOrCreate(['slug' => $article['slug']], $article);
        }

        $testimonials = [
            ['Siti Aisyah', 'Guru', 'Dulu, kaki saya sering kesemutan hebat sampai susah tidur. Setelah rutin ikut panduan latihan di Kinaku.id, sekarang jauh lebih baik.'],
            ['Syahruddin', 'Pedagang', 'Program di Kinaku.id mudah diikuti. Sirkulasi darah di kaki terasa membaik, dan nyeri seperti tersengat listrik jarang muncul lagi.'],
            ['Burhanuddin', 'Pengusaha', 'Edukasi Kinaku mudah dicerna, dan latihannya membantu meningkatkan keseimbangan yang tadinya sering goyah.'],
        ];

        foreach ($testimonials as $index => [$name, $role, $quote]) {
            Testimonial::query()->updateOrCreate(
                ['name' => $name],
                ['role' => $role, 'quote' => $quote, 'sort_order' => $index + 1, 'is_published' => true],
            );
        }

        $this->instrument(
            'gejala-neuropati',
            'Penilaian Risiko Neuropati',
            'Kuesioner gejala neuropati pada kaki.',
            [
                'Saya sering merasa kesemutan atau geli di kaki, terutama saat malam hari.',
                'Saya merasakan nyeri tajam atau seperti tersengat listrik di kaki.',
                'Saya merasa kebas (mati rasa) di jari kaki atau telapak kaki.',
                'Saya merasa panas berlebihan atau terbakar di kaki padahal suhu normal.',
                'Saya merasa dingin ekstrem di kaki meskipun suhu lingkungan tidak dingin.',
                'Saya sering terjatuh atau kehilangan keseimbangan saat berjalan.',
                'Saya merasa kaki saya lemah atau sulit mengangkat telapak saat berjalan.',
                'Saya kesulitan membedakan suhu panas dan dingin di kaki.',
                'Saya mengalami perubahan bentuk kaki (misal bengkok, penebalan kulit).',
                'Saya tidak merasakan sakit saat kaki terluka atau melepuh.',
            ],
            [
                'Rendah' => 'Pertahankan gaya hidup sehat dan ulangi skrining sesuai jadwal.',
                'Sedang' => 'Jadwalkan evaluasi tenaga kesehatan dan anjurkan latihan Kinaku.',
                'Tinggi' => 'Rujuk untuk evaluasi klinis dan lanjutkan pemantauan.',
            ],
        );

        $this->instrument(
            'fungsi-kaki',
            'Penilaian Fungsi Kaki',
            'Kuesioner fungsi dan keseimbangan kaki.',
            [
                'Saya bisa berdiri tegak tanpa bantuan selama minimal 1 menit.',
                'Saya bisa berjalan minimal 50 meter tanpa rasa nyeri atau kaku.',
                'Saya tidak merasa lelah atau berat saat menaiki tangga 1–2 lantai.',
                'Saya bisa mengangkat tumit (berjinjit) minimal 5 detik.',
                'Saya bisa menggerakkan pergelangan kaki ke atas dan bawah tanpa nyeri.',
                'Saya bisa berdiri dengan satu kaki selama minimal 10 detik.',
                'Saya tidak mengalami kesulitan saat memakai/melepas kaus kaki atau sepatu.',
                'Saya tidak merasa nyeri atau kekakuan saat berjalan di pagi hari.',
                'Saya tidak mudah tersandung atau kehilangan keseimbangan.',
                'Saya tidak memerlukan alat bantu (tongkat/tembok) untuk berjalan di rumah.',
            ],
            [
                'Buruk' => 'Konsultasikan ke tenaga kesehatan dan ikuti latihan Kinaku.',
                'Cukup' => 'Tingkatkan latihan dan pantau gejala.',
                'Baik' => 'Pertahankan aktivitas dan lanjutkan latihan.',
            ],
        );
    }

    private function instrument(string $slug, string $title, string $description, array $questions, array $rules): void
    {
        $instrument = AssessmentInstrument::query()->updateOrCreate(
            ['slug' => $slug],
            ['title' => $title, 'description' => $description],
        );

        foreach ($questions as $index => $prompt) {
            $instrument->questions()->updateOrCreate(
                ['position' => $index + 1],
                ['prompt' => $prompt],
            );
        }

        foreach ($rules as $band => $body) {
            $instrument->rules()->updateOrCreate(
                ['band' => $band],
                ['title' => $band, 'body' => $body],
            );
        }
    }
}
