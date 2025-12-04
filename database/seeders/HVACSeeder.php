<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class HVACSeeder extends Seeder
{
    public function run(): void
    {
        $parent = Service::where('slug', 'central-hvac-systems')->firstOrFail();

        $systems = [
            [
                'slug' => 'ahu-systems',
                'ar' => 'وحدات مناولة الهواء AHU',
                'en' => 'AHU Systems',
                'desc_ar' => 'وحدات معالجة الهواء للمصانع والمستودعات وفق معايير ASHRAE.',
                'desc_en' => 'Air handling units designed according to ASHRAE standards.',
            ],
            [
                'slug' => 'chiller-systems',
                'ar' => 'الشيلرات',
                'en' => 'Chiller Systems',
                'desc_ar' => 'أنظمة تبريد صناعية باستخدام الشيلرات للتطبيقات الكبيرة.',
                'desc_en' => 'Industrial cooling systems using chillers for large applications.',
            ],
            [
                'slug' => 'ducting-systems',
                'ar' => 'أنظمة مجاري الهواء Ducting',
                'en' => 'Ducting Systems',
                'desc_ar' => 'توريد وتركيب دكت GI و PIR معزول بالكامل.',
                'desc_en' => 'Supply and installation of fully insulated GI & PIR ductwork.',
            ],
            [
                'slug' => 'package-unit-systems',
                'ar' => 'وحدات التكييف المجزأة (باكيدج)',
                'en' => 'Package Unit Systems',
                'desc_ar' => 'وحدات تبريد كبيرة مناسبة للمستودعات والمباني التجارية.',
                'desc_en' => 'Large capacity package units suitable for warehouses and commercial buildings.',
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

        $this->command->info('HVACSeeder: تم إنشاء أنظمة التكييف المركزي.');
    }
}
