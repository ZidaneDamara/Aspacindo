<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Update branch addresses and Google Maps URLs to official verified data.
     */
    public function up(): void
    {
        $updates = [
            'aspacindo-kedaton-motor-riau-1-pekanbaru' => [
                'full_address' => 'Jl. Riau Ujung No.88 A-E, Tampan, Payung Sekaki, Kota Pekanbaru, Riau 28291',
                'latitude' => 0.54040000,
                'longitude' => 101.42410000,
                'google_maps_url' => 'https://maps.app.goo.gl/KEg7AKyv4n3y7Adh7',
            ],
            'aspacindo-kedaton-motor-sorek-pelalawan' => [
                'full_address' => 'Jl. Lintas Sumatera, Engkolan, Sorek Satu, Kec. Pangkalan Kuras, Kabupaten Pelalawan, Riau 28383',
                'latitude' => 0.14654120,
                'longitude' => 102.06725670,
                'google_maps_url' => 'https://maps.app.goo.gl/pyGnMYDyniRJR45o9',
            ],
            'aspacindo-kedaton-motor-sungai-pagar-kampar' => [
                'full_address' => 'Jl. Raya Sungai Petai, Sungai Pagar, Kec. Kampar Kiri Hilir, Kabupaten Kampar, Riau 28462',
                'latitude' => 0.22104950,
                'longitude' => 101.36902450,
                'google_maps_url' => 'https://maps.app.goo.gl/KuizEcag9ynrCWas7',
            ],
            'aspacindo-kedaton-motor-tembilahan-indragiri-hilir' => [
                'full_address' => 'JL. H. Said No.79 RT. 001/ RW. 007 KEL. Tembilahan Kota - Indragiri Hilir',
                'google_maps_url' => 'https://maps.google.com/?q=JL.+H.+Said+No.79+RT.+001+RW.+007+Kel.+Tembilahan+Kota,+Indragiri+Hilir,+Riau',
            ],
            'aspacindo-kedaton-motor-air-molek-indragiri-hulu' => [
                'full_address' => 'Air Molek I, Kec. Pasir Penyu, Kabupaten Indragiri Hulu, Riau 29353',
                'latitude' => -0.37628500,
                'longitude' => 102.27859660,
                'google_maps_url' => 'https://maps.app.goo.gl/Yzz2q8tyb3chKtPp6',
            ],
            'aspacindo-kedaton-motor-kandis-siak' => [
                'full_address' => 'Jl. Raya Pekanbaru - Duri Km. 72, Telaga Sam Sam, Kec. Kandis, Kabupaten Siak, Riau 28686',
                'google_maps_url' => 'https://maps.app.goo.gl/km6wEvBVEFXyWinX9',
            ],
            'aspacindo-kedaton-motor-medan' => [
                'full_address' => 'Jl. Williem Iskandar No. 327 A-D, Sidorejo Hilir, Kec. Medan Tembung, Kota Medan, Sumatera Utara 20222',
                'google_maps_url' => 'https://share.google/foXmdNxIQtmXQztJB',
            ],
        ];

        $now = now();
        foreach ($updates as $slug => $data) {
            DB::table('branches')
                ->where('slug', $slug)
                ->update(array_merge($data, ['updated_at' => $now]));
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No destructive rollback needed for corrected address data
    }
};

