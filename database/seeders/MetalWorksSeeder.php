<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class MetalWorksSeeder extends Seeder
{
    public function run(): void
    {
        $parent = Service::where('slug', 'metal-works')->firstOrFail();

        $services = [
            [
                'slug' => 'metal-fences',
                'title_ar' => 'أسوار وحواجز معدنية',
                'title_en' => 'Metal Fences & Barriers',
                'desc_ar' => 'تصنيع وتركيب أسوار معدنية متنوعة تشمل الأسوار الشبكية، أسوار الأمان، الأسوار الديكورية، والأسوار الصناعية.',
                'desc_en' => 'Manufacturing and installation of metal fences including mesh fences, security fences, decorative fences and industrial fencing.',
            ],
            [
                'slug' => 'metal-bollards',
                'title_ar' => 'الأعمدة الواقية',
                'title_en' => 'Bollards',
                'desc_ar' => 'أعمدة معدنية لحماية المنشآت والممرات ومواقف السيارات، مقاومة للصدمات ومصنوعة من مواد عالية الجودة.',
                'desc_en' => 'Metal bollards for protecting facilities, walkways and parking areas, impact-resistant and fabricated from high-quality materials.',
            ],
            [
                'slug' => 'metal-pergolas',
                'title_ar' => 'جلسات ومظلات معدنية',
                'title_en' => 'Metal Pergolas & Outdoor Structures',
                'desc_ar' => 'مظلات وجلسات معدنية بتصاميم حديثة مقاومة للصدأ والعوامل الجوية، مناسبة للحدائق والمشاريع التجارية.',
                'desc_en' => 'Metal pergolas and outdoor structures resistant to corrosion and weather, suitable for gardens and commercial projects.',
            ],
            [
                'slug' => 'cnc-facades',
                'title_ar' => 'واجهات CNC',
                'title_en' => 'CNC Facades',
                'desc_ar' => 'واجهات معدنية مزخرفة باستخدام تقنيات CNC لتوفير تصميمات دقيقة وعصرية للمباني.',
                'desc_en' => 'Decorative metal facades produced with CNC technology for modern and precise exterior designs.',
            ],
            [
                'slug' => 'metal-handrails',
                'title_ar' => 'درابزين معدني',
                'title_en' => 'Metal Handrails',
                'desc_ar' => 'درابزين داخلي وخارجي مقاوم للصدمات والصدأ، مناسب للسلالم والشرفات والمنحدرات.',
                'desc_en' => 'Indoor and outdoor metal handrails resistant to impact and corrosion, suitable for stairs, balconies and ramps.',
            ],
            [
                'slug' => 'spiral-stairs',
                'title_ar' => 'سلالم حلزونية',
                'title_en' => 'Spiral Stairs',
                'desc_ar' => 'تصميم وتصنيع سلالم حلزونية معدنية عالية الجمالية والمتانة للاستخدام السكني والتجاري.',
                'desc_en' => 'Design and fabrication of elegant and durable spiral metal stairs for residential and commercial use.',
            ],
            [
                'slug' => 'metal-ladders',
                'title_ar' => 'سلالم معدنية',
                'title_en' => 'Metal Ladders',
                'desc_ar' => 'سلالم معدنية ثابتة ومتحركة مصممة وفق معايير السلامة الصناعية.',
                'desc_en' => 'Fixed and mobile metal ladders designed according to industrial safety standards.',
            ],
            [
                'slug' => 'metal-hatches',
                'title_ar' => 'فتحات وصول معدنية',
                'title_en' => 'Metal Access Hatches',
                'desc_ar' => 'أبواب وفتحات وصول معدنية للأسقف والخزانات وأنظمة الخدمات.',
                'desc_en' => 'Metal hatches for roofs, tanks and service systems.',
            ],
            [
                'slug' => 'metal-gratings',
                'title_ar' => 'شبكات معدنية',
                'title_en' => 'Metal Gratings',
                'desc_ar' => 'شبكات معدنية صناعية للأرضيات والممرات والأحواض مقاومة للأحمال العالية.',
                'desc_en' => 'Industrial metal gratings for floors, walkways and pits, designed for heavy loads.',
            ],
        ];

        foreach ($services as $s) {
            Service::updateOrCreate(
                ['slug' => $s['slug']],
                [
                    'title' => ['ar' => $s['title_ar'], 'en' => $s['title_en']],
                    'description' => ['ar' => $s['desc_ar'], 'en' => $s['desc_en']],
                    'parent_id' => $parent->id,
                ]
            );
        }

        $this->command->info('MetalWorksSeeder: تم إنشاء خدمات المشغولات المعدنية.');
    }
}
