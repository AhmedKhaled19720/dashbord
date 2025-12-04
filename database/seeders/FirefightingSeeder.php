<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class FirefightingSeeder extends Seeder
{
    public function run(): void
    {
        $parent = Service::where('slug', 'firefighting-systems')->firstOrFail();

        $systems = [
            [
                'slug' => 'sprinkler-system',
                'ar' => 'نظام الرش الآلي',
                'en' => 'Automatic Sprinkler System',
                'desc_ar' => 'شبكات رشاشات مائية للحماية من الحريق وفق NFPA مع مضخات وتانك.',
                'desc_en' => 'Water sprinkler systems according to NFPA with pumps and tank.',
            ],
            [
                'slug' => 'foam-system',
                'ar' => 'نظام الفوم',
                'en' => 'Foam System',
                'desc_ar' => 'أنظمة فوم لمكافحة الحرائق النفطية والصناعية.',
                'desc_en' => 'Foam systems for industrial and oil fire protection.',
            ],
            [
                'slug' => 'fm200-system',
                'ar' => 'غازات نظيفة FM200',
                'en' => 'FM200 Clean Agent',
                'desc_ar' => 'أنظمة غازية لإطفاء الحرائق بدون إضرار بالأجهزة الإلكترونية.',
                'desc_en' => 'Clean agent gas systems for fire protection without damaging electronics.',
            ],
            [
                'slug' => 'aerosol-system',
                'ar' => 'نظام الأيروسول',
                'en' => 'Aerosol System',
                'desc_ar' => 'نظام إطفاء خالٍ من الأنابيب مناسب لغرف الكهربا والسيرفر.',
                'desc_en' => 'Tubeless aerosol fire suppression system for electrical and server rooms.',
            ],
            [
                'slug' => 'mist-system',
                'ar' => 'نظام الميست',
                'en' => 'Water Mist System',
                'desc_ar' => 'نظام ضباب مائي عالي الضغط لتقليل الحرارة ومنع انتشار الحريق.',
                'desc_en' => 'High-pressure water mist system to reduce heat and prevent fire spread.',
            ],
            [
                'slug' => 'kitchen-hood-system',
                'ar' => 'نظام إطفاء المطابخ',
                'en' => 'Kitchen Hood Fire System',
                'desc_ar' => 'نظام إطفاء للمطابخ التجارية مزود بحساسات حرارية.',
                'desc_en' => 'Commercial kitchen fire suppression system with thermal sensors.',
            ],
        ];

        foreach ($systems as $s) {
            Service::updateOrCreate(
                ['slug' => $s['slug']],
                [
                    'title' => ['ar' => $s['ar'], 'en' => $s['en']],
                    'description' => ['ar' => $s['desc_ar'], 'en' => $s['desc_en']],
                    'parent_id' => $parent->id,
                ]
            );
        }

        $this->command->info('FirefightingSeeder: تم إنشاء أنظمة مكافحة الحريق.');
    }
}
