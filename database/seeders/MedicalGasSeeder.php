<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class MedicalGasSeeder extends Seeder
{
    public function run(): void
    {
        $parent = Service::where('slug', 'medical-gas-systems')->firstOrFail();

        $gases = [
            [
                'slug' => 'oxygen-gas',
                'ar' => 'غاز الأكسجين',
                'en' => 'Oxygen Gas',
                'desc_ar' => 'أنظمة غاز الأكسجين للمستشفيات وفق معايير HTM.',
                'desc_en' => 'Medical oxygen gas systems compliant with HTM standards.',
            ],
            [
                'slug' => 'vacuum-system',
                'ar' => 'نظام الفاكيوم الطبي',
                'en' => 'Medical Vacuum System',
                'desc_ar' => 'شبكات فاكيوم مركزي لغرف العمليات والعناية المركزة.',
                'desc_en' => 'Central vacuum systems for operating rooms and ICUs.',
            ],
            [
                'slug' => 'medical-air-system',
                'ar' => 'نظام الهواء الطبي',
                'en' => 'Medical Air System',
                'desc_ar' => 'توريد هواء طبي نقي مضغوط حسب المواصفات الطبية.',
                'desc_en' => 'Compressed medical-grade clean air systems.',
            ],
            [
                'slug' => 'nitrous-oxide-system',
                'ar' => 'غاز N2O',
                'en' => 'Nitrous Oxide System',
                'desc_ar' => 'غاز التخدير المستخدم في غرف العمليات.',
                'desc_en' => 'Nitrous oxide gas used in operating theaters.',
            ],
        ];

        foreach ($gases as $g) {
            Service::updateOrCreate(
                ['slug' => $g['slug']],
                [
                    'title' => ['ar' => $g['ar'], 'en' => $g['en']],
                    'description' => ['ar' => $g['desc_ar'], 'en' => $g['desc_en']],
                    'parent_id' => $parent->id,
                ]
            );
        }

        $this->command->info('MedicalGasSeeder: تم إنشاء أنظمة الغازات الطبية.');
    }
}
