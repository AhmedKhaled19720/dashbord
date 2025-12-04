<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class VRFSeeder extends Seeder
{
    public function run(): void
    {
        $parent = Service::where('slug', 'vrf-systems')->firstOrFail();

        $types = [
            [
                'slug' => 'vrf-cooling-only',
                'ar' => 'VRF تبريد فقط',
                'en' => 'VRF Cooling Only',
                'desc_ar' => 'نظام VRF للتبريد فقط مناسب للمباني الإدارية والتجارية.',
                'desc_en' => 'VRF cooling-only systems for commercial and administrative buildings.',
            ],
            [
                'slug' => 'vrf-heat-pump',
                'ar' => 'VRF تبريد وتدفئة',
                'en' => 'VRF Heat Pump',
                'desc_ar' => 'نظام VRF يعمل بالتبريد والتدفئة بكفاءة عالية.',
                'desc_en' => 'High-efficiency VRF systems for cooling and heating.',
            ],
            [
                'slug' => 'vrf-heat-recovery',
                'ar' => 'VRF استرجاع حرارة',
                'en' => 'VRF Heat Recovery',
                'desc_ar' => 'تشغيل تبريد وتدفئة في نفس الوقت مع استرجاع الطاقة.',
                'desc_en' => 'Simultaneous cooling and heating with energy recovery.',
            ],
        ];

        foreach ($types as $t) {
            Service::updateOrCreate(
                ['slug' => $t['slug']],
                [
                    'title' => ['ar' => $t['ar'], 'en' => $t['en']],
                    'description' => ['ar' => $t['desc_ar'], 'en' => $t['desc_en']],
                    'parent_id' => $parent->id,
                ]
            );
        }

        $this->command->info('VRFSeeder: تم إنشاء أنظمة VRF.');
    }
}
