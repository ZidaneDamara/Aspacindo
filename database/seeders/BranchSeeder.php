<?php

namespace Database\Seeders;

use App\Models\Branch;
use Illuminate\Database\Seeder;

class BranchSeeder extends Seeder
{
    public function run(): void
    {
        $branches = [
            [
                'name' => 'Aspacindo Kedaton Motor Riau 1 (Pekanbaru)',
                'slug' => 'aspacindo-kedaton-motor-riau-1-pekanbaru',
                'region' => 'Pekanbaru',
                'dealer_type' => '3S',
                'full_address' => 'Jl. Riau Ujung No.88 A-E, Tampan, Payung Sekaki, Kota Pekanbaru, Riau 28291',
                'latitude' => 0.54040000,
                'longitude' => 101.42410000,
                'google_maps_url' => 'https://maps.app.goo.gl/KEg7AKyv4n3y7Adh7',
                'operating_hours' => [
                    'Senin - Sabtu' => '08:00 - 17:00 WIB',
                    'Minggu' => '09:00 - 14:00 WIB',
                ],
                'social_media' => [
                    'instagram' => 'https://www.instagram.com/aspacindopekanbaru?utm_source=ig_web_button_share_sheet&obrf=ZDNlZDc0MzIxNw==',
                    'facebook' => 'https://www.facebook.com/share/1CaH6NVEMd/',
                    'tiktok' => 'https://www.tiktok.com/@aspacindopekanbaru?_r=1&_t=ZS-9AhpzW7gbAq',
                ],
                'whatsapp_number' => 'https://wa.me/message/EPGP67RFURADH1',
                'has_service_center' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Aspacindo Kedaton Motor Sorek (Pelalawan)',
                'slug' => 'aspacindo-kedaton-motor-sorek-pelalawan',
                'region' => 'Pelalawan',
                'dealer_type' => '3S',
                'full_address' => 'Jl. Lintas Sumatera, Engkolan, Sorek Satu, Kec. Pangkalan Kuras, Kabupaten Pelalawan, Riau 28383',
                'latitude' => 0.14654120,
                'longitude' => 102.06725670,
                'google_maps_url' => 'https://maps.app.goo.gl/pyGnMYDyniRJR45o9',
                'operating_hours' => [
                    'Senin - Sabtu' => '08:00 - 17:00 WIB',
                    'Minggu' => '09:00 - 14:00 WIB',
                ],
                'social_media' => [
                    'instagram' => 'https://www.instagram.com/aspacindosorek?exln=MXZiMTJobm9teXVuOQ%3D%3D&utm_source=qr',
                    'facebook' => 'https://www.facebook.com/share/1BYVa5CbEp/?mibextid=wwXIfr',
                    'tiktok' => 'https://www.tiktok.com/@aspacindosorek',
                ],
                'whatsapp_number' => 'https://wa.me/message/FLBM3H5RVWOWF1',
                'has_service_center' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Aspacindo Kedaton Motor Sungai Pagar (Kampar)',
                'slug' => 'aspacindo-kedaton-motor-sungai-pagar-kampar',
                'region' => 'Kampar',
                'dealer_type' => '3S',
                'full_address' => 'Jl. Raya Sungai Petai, Sungai Pagar, Kec. Kampar Kiri Hilir, Kabupaten Kampar, Riau 28462',
                'latitude' => 0.22104950,
                'longitude' => 101.36902450,
                'google_maps_url' => 'https://maps.app.goo.gl/KuizEcag9ynrCWas7',
                'operating_hours' => [
                    'Senin - Sabtu' => '08:00 - 17:00 WIB',
                    'Minggu' => '09:00 - 14:00 WIB',
                ],
                'whatsapp_number' => '6281270003333',
                'has_service_center' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Aspacindo Kedaton Motor Tembilahan (Indragiri Hilir)',
                'slug' => 'aspacindo-kedaton-motor-tembilahan-indragiri-hilir',
                'region' => 'Indragiri Hilir',
                'dealer_type' => '3S',
                'full_address' => 'JL. H. Said No.79 RT. 001/ RW. 007 KEL. Tembilahan Kota - Indragiri Hilir',
                'latitude' => -0.32280000,
                'longitude' => 103.15540000,
                'google_maps_url' => 'https://maps.google.com/?q=JL.+H.+Said+No.79+RT.+001+RW.+007+Kel.+Tembilahan+Kota,+Indragiri+Hilir,+Riau',
                'operating_hours' => [
                    'Senin - Sabtu' => '08:00 - 17:00 WIB',
                    'Minggu' => '09:00 - 14:00 WIB',
                ],
                'whatsapp_number' => '6281270004444',
                'has_service_center' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Aspacindo Kedaton Motor Air Molek (Indragiri Hulu)',
                'slug' => 'aspacindo-kedaton-motor-air-molek-indragiri-hulu',
                'region' => 'Indragiri Hulu',
                'dealer_type' => '3S',
                'full_address' => 'Air Molek I, Kec. Pasir Penyu, Kabupaten Indragiri Hulu, Riau 29353',
                'latitude' => -0.37628500,
                'longitude' => 102.27859660,
                'google_maps_url' => 'https://maps.app.goo.gl/Yzz2q8tyb3chKtPp6',
                'operating_hours' => [
                    'Senin - Sabtu' => '08:00 - 17:00 WIB',
                    'Minggu' => '09:00 - 14:00 WIB',
                ],
                'social_media' => [
                    'instagram' => 'https://www.instagram.com/aspacindoairmolek?dlrf=MTBueWhrdDZuNGlxaw%3D%3D&utm_source=qr',
                    'facebook' => 'https://www.facebook.com/share/1DzRj8DBhX/?mibextid=wwXIfr',
                    'tiktok' => 'https://www.tiktok.com/@aspacindoairmolek?_r=1&_t=ZS-9AhnKxLEdUq',
                ],
                'whatsapp_number' => '6285199547759',
                'has_service_center' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Aspacindo Kedaton Motor Kandis (Siak)',
                'slug' => 'aspacindo-kedaton-motor-kandis-siak',
                'region' => 'Siak',
                'dealer_type' => '3S',
                'full_address' => 'Jl. Raya Pekanbaru - Duri Km. 72, Telaga Sam Sam, Kec. Kandis, Kabupaten Siak, Riau 28686',
                'latitude' => 0.96320000,
                'longitude' => 101.24120000,
                'google_maps_url' => 'https://maps.app.goo.gl/km6wEvBVEFXyWinX9',
                'operating_hours' => [
                    'Senin - Sabtu' => '08:00 - 17:00 WIB',
                    'Minggu' => '09:00 - 14:00 WIB',
                ],
                'social_media' => [
                    'instagram' => 'https://www.instagram.com/aspacindokandis?psln=bmRqMGY1OXN1OWp4y',
                    'facebook' => 'https://www.facebook.com/yamaha.aspacindo.kandis',
                    'tiktok' => 'https://tiktok.com/@aspacindokandis',
                ],
                'whatsapp_number' => 'https://wa.me/message/RQ2KOOYUDDUAH1',
                'has_service_center' => true,
                'is_active' => true,
            ],
            [
                'name' => 'ASPACINDO KEDATON MOTOR MEDAN',
                'slug' => 'aspacindo-kedaton-motor-medan',
                'region' => 'Medan',
                'dealer_type' => '3S',
                'full_address' => 'Jl. Williem Iskandar No. 327 A-D, Sidorejo Hilir, Kec. Medan Tembung, Kota Medan, Sumatera Utara 20222',
                'latitude' => 3.58520000,
                'longitude' => 98.66450000,
                'google_maps_url' => 'https://share.google/foXmdNxIQtmXQztJB',
                'operating_hours' => [
                    'Senin - Sabtu' => '08:00 - 17:00 WIB',
                    'Minggu' => '09:00 - 14:00 WIB',
                ],
                'social_media' => [
                    'tiktok' => 'https://www.tiktok.com/@aspacindokedatonmedan?_r=1&_t=ZS-99Hc3GdbYhO',
                    'instagram' => 'https://www.instagram.com/aspacindokedatonmedan?igsi=MTNuN2gzbjRjb3FxdA==',
                    'facebook' => 'https://www.facebook.com/share/19FTbhKD5L/?mibextid=wwXIfr',
                ],
                'whatsapp_number' => '085290906680',
                'has_service_center' => true,
                'is_active' => true,
            ],
        ];

        // Update existing branches by slug to preserve branch IDs and foreign key relations
        foreach ($branches as $branchData) {
            Branch::updateOrCreate(['slug' => $branchData['slug']], $branchData);
        }
    }
}
