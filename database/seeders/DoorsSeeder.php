<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class DoorsSeeder extends Seeder
{
    public function run(): void
    {
        $parent = Service::where('slug', 'metal-door-systems')->firstOrFail();

        $doors = [
            [
                'slug' => 'classic-metal-doors',
                'ar' => 'أبواب كلاسيكية معدنية',
                'en' => 'Classic Metal Doors',
                'desc_ar' => 'أبواب معدنية كلاسيكية عالية المتانة للاستخدامات السكنية والتجارية مع خيارات متعددة للتشطيب.',
                'desc_en' => 'Durable classic metal doors for residential and commercial uses with multiple finishing options.',
            ],
            [
                'slug' => 'modern-metal-doors',
                'ar' => 'أبواب معدنية مودرن',
                'en' => 'Modern Metal Doors',
                'desc_ar' => 'أبواب معدنية حديثة بتصاميم هندسية عصرية مع مقاومة عالية للعوامل الجوية.',
                'desc_en' => 'Modern metal doors with contemporary designs and high weather resistance.',
            ],
            [
                'slug' => 'double-metal-doors',
                'ar' => 'أبواب معدنية مزدوجة',
                'en' => 'Double Metal Doors',
                'desc_ar' => 'أبواب مزدوجة للمستودعات والمباني الخدمية والمخارج الكبيرة مع إمكانية الإغلاق الذاتي.',
                'desc_en' => 'Double metal doors for warehouses, service buildings and large exits with self-closing options.',
            ],
            [
                'slug' => 'fire-rated-doors',
                'ar' => 'أبواب مقاومة للحريق',
                'en' => 'Fire Rated Doors',
                'desc_ar' => 'أبواب مقاومة للحريق معتمدة لمدة 60–120 دقيقة وفق NFPA ومجهزة بإكسسوارات متوافقة.',
                'desc_en' => 'Certified fire-rated doors (60–120 minutes) compliant with NFPA and equipped with compatible hardware.',
            ],
            [
                'slug' => 'acoustic-metal-doors',
                'ar' => 'أبواب عازلة للصوت',
                'en' => 'Acoustic Metal Doors',
                'desc_ar' => 'أبواب معدنية عازلة للصوت للمسرح، الاستوديوهات، وقاعات الاجتماعات.',
                'desc_en' => 'Soundproof metal doors for theaters, studios and meeting rooms.',
            ],
            [
                'slug' => 'hospital-metal-doors',
                'ar' => 'أبواب مستشفيات',
                'en' => 'Hospital Metal Doors',
                'desc_ar' => 'أبواب طبية معزولة وسهلة التعقيم للمستشفيات والعيادات.',
                'desc_en' => 'Medical-grade metal doors suitable for hospitals and clinics with hygienic surface.',
            ],
            [
                'slug' => 'hotel-metal-doors',
                'ar' => 'أبواب فنادق',
                'en' => 'Hotel Metal Doors',
                'desc_ar' => 'أبواب فندقية مقاومة للحريق مزودة بأنظمة قفل إلكترونية.',
                'desc_en' => 'Fire-rated hotel doors equipped with electronic lock systems.',
            ],
            [
                'slug' => 'emergency-exit-doors',
                'ar' => 'أبواب طوارئ',
                'en' => 'Emergency Exit Doors',
                'desc_ar' => 'أبواب طوارئ مجهزة ببانك بار، فتح سريع، وإنارة إرشادية.',
                'desc_en' => 'Emergency exit doors equipped with panic bars, quick opening and guidance lighting.',
            ],
        ];

        foreach ($doors as $d) {
            Service::updateOrCreate(
                ['slug' => $d['slug']],
                [
                    'title' => ['ar' => $d['ar'], 'en' => $d['en']],
                    'description' => ['ar' => $d['desc_ar'], 'en' => $d['desc_en']],
                    'parent_id' => $parent->id,
                ]
            );
        }

        // Accessories
        $accessories = Service::updateOrCreate(
            ['slug' => 'door-accessories'],
            [
                'title' => [
                    'ar' => 'إكسسوارات الأبواب',
                    'en' => 'Door Accessories',
                ],
                'description' => [
                    'ar' => 'مفصلات – مقابض – أقفال – بانك بار – closing arm – سيستم التحكم في الأبواب.',
                    'en' => 'Hinges, handles, locks, panic bars, door closers and access control systems.',
                ],
                'parent_id' => $parent->id,
            ]
        );

        $this->command->info('DoorsSeeder: تم إنشاء جميع أنواع الأبواب وإكسسواراتها.');
    }
}
