<?php

namespace Database\Seeders;

use App\Models\Profile;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Profile::create([
            'description' => 'Kami adalah komunitas belajar teknologi yang percaya bahwa setiap anak bisa menjadi kreator digital sejak dini. Dengan pendekatan bermain interaktif, kami membuat belajar coding dan robotik jadi menyenangkan!',

            'vision' => 'Menjadi pusat pendidikan teknologi anak yang unggul dalam mencetak generasi kreator digital yang berkarakter, inovatif, dan siap menghadapi masa depan.',

            'mission' => "Menyediakan kurikulum STEM dan coding yang menyenangkan.\nMengembangkan logika berpikir komputasional anak.\nMemfasilitasi kreativitas melalui teknologi robotik."
        ]);
    }
}
