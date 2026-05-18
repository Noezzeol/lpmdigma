<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DivisionImageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $divisions = [
            [
                'division' => 'fotografer-videografi',
                'title' => 'Fotografer dan Videografi',
                'description' => 'Mendokumentasikan setiap momen berharga dan menciptakan konten visual berkualitas tinggi untuk publikasi LPM DIGMA.',
                'image_path' => null,
            ],
            [
                'division' => 'berita',
                'title' => 'Berita',
                'description' => 'Garda terdepan dalam mencari, mengolah, dan menyajikan informasi terkini serta faktual bagi civitas akademika.',
                'image_path' => null,
            ],
            [
                'division' => 'desain',
                'title' => 'Desain',
                'description' => 'Menciptakan identitas visual yang kreatif dan menarik untuk menunjang estetika setiap produk jurnalistik kami.',
                'image_path' => null,
            ],
            [
                'division' => 'onliner',
                'title' => 'Onliner',
                'description' => 'Mengelola kehadiran LPM DIGMA di dunia digital melalui website dan platform media sosial secara dinamis.',
                'image_path' => null,
            ],
            [
                'division' => 'humas',
                'title' => 'Humas',
                'description' => 'Menghubungkan LPM DIGMA dengan khalayak luas dan menjalin kemitraan strategis dengan berbagai pihak.',
                'image_path' => null,
            ],
        ];

        foreach ($divisions as $div) {
            \App\Models\DivisionImage::updateOrCreate(['division' => $div['division']], $div);
        }
    }
}
