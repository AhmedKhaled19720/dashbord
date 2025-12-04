<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class PrefabSeeder extends Seeder
{
    public function run(): void
    {
        $parent = Service::where('slug', 'prefab-and-containers')->firstOrFail();

        // الكونتينر
        $containers = Service::updateOrCreate(
            ['slug' => 'containers'],
            [
                'title' => [
                    'ar' => 'الكونتينر',
                    'en' => 'Containers',
                ],
                'description' => [
                    'ar' => 'تصنيع كونتينرات معدنية مخصصة للسكن والمكاتب والتخزين، بهياكل فولاذية قوية وجدران وأرضيات معدنية مع عزل حراري وصوتي وأنظمة كهرباء وسباكة متكاملة.',
                    'en' => 'Manufacturing custom metal containers for residential, office and storage uses with strong steel frames, metal walls and floors, thermal/acoustic insulation and integrated MEP systems.',
                ],
                'parent_id' => $parent->id,
            ]
        );

        // أنواع الكونتينر كـ خدمات فرعية
        $containerTypes = [
            [
                'slug' => 'residential-containers',
                'title' => [
                    'ar' => 'كونتينر سكني',
                    'en' => 'Residential Containers',
                ],
                'description' => [
                    'ar' => 'كونتينرات سكنية للاستخدام المؤقت أو الدائم مقاومة للظروف المناخية القاسية مع تجهيز كامل داخلي.',
                    'en' => 'Residential containers for temporary or permanent housing, resistant to harsh climates and fully fitted internally.',
                ],
            ],
            [
                'slug' => 'office-containers',
                'title' => [
                    'ar' => 'كونتينر مكتبي',
                    'en' => 'Office Containers',
                ],
                'description' => [
                    'ar' => 'كونتينرات مجهزة للاستخدام كمكاتب ثابتة أو متنقلة بمستوى تشطيب عالي.',
                    'en' => 'Containers equipped as fixed or mobile offices with high finishing quality.',
                ],
            ],
            [
                'slug' => 'multipurpose-containers',
                'title' => [
                    'ar' => 'كونتينر متعدد الأغراض',
                    'en' => 'Multipurpose Containers',
                ],
                'description' => [
                    'ar' => 'كونتينرات للاستخدامات التجارية أو التخزين أو المشاريع الخاصة حسب متطلبات العميل.',
                    'en' => 'Multipurpose containers for commercial use, storage or special projects customized to client needs.',
                ],
            ],
        ];

        foreach ($containerTypes as $item) {
            Service::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'title' => $item['title'],
                    'description' => $item['description'],
                    'parent_id' => $containers->id,
                ]
            );
        }

        // Roof Container Shelters
        Service::updateOrCreate(
            ['slug' => 'roof-container-shelters'],
            [
                'title' => [
                    'ar' => 'Roof Container Shelters',
                    'en' => 'Roof Container Shelters',
                ],
                'description' => [
                    'ar' => 'ملاجئ ووحدات معيارية مبنية على كونتينرات شحن مع سقف متقدم يوفر حماية من العوامل الجوية والحرارة والرياح، قابلة للنقل والتركيب السريع للاستخدامات المدنية والعسكرية والسياحية.',
                    'en' => 'Modular shelters built on shipping containers with advanced roofs for protection from weather, heat and wind, easily transportable and rapidly deployable for civil, military and tourism uses.',
                ],
                'parent_id' => $parent->id,
            ]
        );

        // البيوت الجاهزة (Parent داخلي)
        $prefabHouses = Service::updateOrCreate(
            ['slug' => 'prefab-houses'],
            [
                'title' => [
                    'ar' => 'البيوت الجاهزة',
                    'en' => 'Prefabricated Houses',
                ],
                'description' => [
                    'ar' => 'بيوت جاهزة سكنية أو خدمية يتم تصنيعها في المصنع كوحدات متكاملة ثم نقلها وتركيبها في الموقع مع عزل حراري وصوتي عالي.',
                    'en' => 'Prefabricated residential and service houses manufactured as complete modules then transported and assembled on-site with high thermal and acoustic insulation.',
                ],
                'parent_id' => $parent->id,
            ]
        );

        // Apple House
        Service::updateOrCreate(
            ['slug' => 'apple-house'],
            [
                'title' => [
                    'ar' => 'أبل هاوس',
                    'en' => 'Apple House',
                ],
                'description' => [
                    'ar' => 'منزل معياري جاهز يتم تصنيعه في المصنع كوحدات متكاملة، بإطار هيكلي من الصلب أو الألمنيوم، جدران ساندويتش بانل معزولة، وأرضيات وأسقف معزولة، مع أنظمة تكييف وكهرباء وسباكة جاهزة.',
                    'en' => 'A modular prefabricated house manufactured as complete units with a steel or aluminum frame, insulated sandwich panel walls, insulated floors and roofs, and pre-integrated HVAC, electrical and plumbing systems.',
                ],
                'parent_id' => $prefabHouses->id,
            ]
        );

        // الكبسولة
        Service::updateOrCreate(
            ['slug' => 'capsule-units'],
            [
                'title' => [
                    'ar' => 'الكبسولة',
                    'en' => 'Capsule Units',
                ],
                'description' => [
                    'ar' => 'وحدات سكنية صغيرة مدمجة مناسبة للمخيمات، المشاريع السياحية، أو إسكان العمال بمساحة مضغوطة وعزل عالٍ وسرعة تركيب.',
                    'en' => 'Compact small housing units suitable for camps, tourism projects or worker housing with optimized space, high insulation and quick installation.',
                ],
                'parent_id' => $prefabHouses->id,
            ]
        );

        $this->command->info('PrefabSeeder: تم إنشاء خدمات الكونتينر والبيوت الجاهزة و Apple House والكبسولة.');
    }
}
