<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SocialLinksSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $links = [
            'facebook' => 'https://www.facebook.com/ahmed9112004',
            'instagram' => 'https://www.instagram.com/medo200411/',
            'linkedin' => 'https://www.linkedin.com/in/ahmedhossam9114/',
            'github' => 'https://github.com/AhmedHossam911',
            'phone' => '01008770195',
            'whatsapp' => 'https://wa.me/+201008770195',
            'telegram' => 'https://t.me/Medo911hossam',
            'youtube' => 'https://www.youtube.com/@BIS_Summary',
        ];

        foreach ($links as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
