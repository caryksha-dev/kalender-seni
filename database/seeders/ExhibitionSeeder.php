<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Exhibition;
use Carbon\Carbon;

class ExhibitionSeeder extends Seeder
{
    public function run(): void
    {
        Exhibition::create([
            'title' => 'Pameran Lukisan Kontemporer',
            'description' => 'Pameran karya seni kontemporer dari berbagai seniman Indonesia dengan tema modern dan inovatif.',
            'start_date' => Carbon::now()->addDays(5),
            'end_date' => Carbon::now()->addDays(10),
            'start_time' => '10:00:00',
            'end_time' => '18:00:00',
            'location' => 'Galeri Seni Nasional, Jakarta',
            'artist_name' => 'Budi Santoso',
            'artist_bio' => 'Seniman kontemporer dengan 20 tahun pengalaman, pemenang berbagai penghargaan seni internasional.',
            'category' => 'lukisan',
            'ticket_price' => 50000,
            'capacity' => 200,
            'registered_participants' => 150,
            'status' => 'upcoming',
            'is_featured' => true,
            'additional_info' => 'Pameran ini didukung oleh Kementerian Pendidikan dan Kebudayaan.'
        ]);

        Exhibition::create([
            'title' => 'Patung Modern & Instalasi',
            'description' => 'Karya patung modern dan instalasi seni dari seniman muda Indonesia yang penuh kreativitas.',
            'start_date' => Carbon::now()->addDays(15),
            'end_date' => Carbon::now()->addDays(20),
            'start_time' => '09:00:00',
            'end_time' => '17:00:00',
            'location' => 'Museum Seni Rupa, Bandung',
            'artist_name' => 'Sari Dewi',
            'artist_bio' => 'Seniman instalasi dengan pendekatan ekologi dan keberlanjutan.',
            'category' => 'patung',
            'ticket_price' => 35000,
            'capacity' => 150,
            'registered_participants' => 80,
            'status' => 'upcoming',
            'is_featured' => false,
        ]);

        Exhibition::create([
            'title' => 'Fotografi Urban',
            'description' => 'Karya fotografi yang mengabadikan kehidupan urban di kota-kota besar Indonesia.',
            'start_date' => Carbon::now(),
            'end_date' => Carbon::now()->addDays(7),
            'start_time' => '11:00:00',
            'end_time' => '19:00:00',
            'location' => 'Galeri Foto Kota, Surabaya',
            'artist_name' => 'Rudi Hartono',
            'artist_bio' => 'Fotografer profesional spesialisasi fotografi urban dan street photography.',
            'category' => 'fotografi',
            'ticket_price' => 25000,
            'capacity' => 100,
            'registered_participants' => 75,
            'status' => 'ongoing',
            'is_featured' => true,
        ]);
    }
}