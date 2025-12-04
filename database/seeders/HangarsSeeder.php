<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class HangarsSeeder extends Seeder
{
    public function run(): void
    {
        $parent = Service::where('slug', 'hangars')->firstOrFail();

        // تصنيع الهناجر
        $manufacturing = Service::updateOrCreate(
            ['slug' => 'hangars-manufacturing'],
            [
                'title' => [
                    'ar' => 'تصنيع الهناجر',
                    'en' => 'Hangar Manufacturing',
                ],
                'description' => [
                    'ar' => 'تنفيذ وتسليم المستودعات والمصانع بنظام تسليم المفتاح، يشمل التصميم الهندسي، الهياكل المعدنية، الأعمال المدنية، والأعمال الكهربائية والميكانيكية، مع الالتزام بأعلى معايير الجودة والسلامة وسرعة التنفيذ وتقليل التكاليف.',
                    'en' => 'Turnkey execution and delivery of warehouses and factories, including engineering design, steel structures, civil, electrical and mechanical works, with high quality, safety, fast execution and cost efficiency.',
                ],
                'parent_id' => $parent->id,
            ]
        );

        // تصميم الهناجر
        $design = Service::updateOrCreate(
            ['slug' => 'hangars-design'],
            [
                'title' => [
                    'ar' => 'تصميم هناجر',
                    'en' => 'Hangar Design',
                ],
                'description' => [
                    'ar' => 'تصميم الهناجر باستخدام برامج التحليل والتصميم مثل SAP و Tekla مع الالتزام بالأكواد والمعايير السعودية والعالمية، والاستغلال الأمثل للمساحات، وخفة الوزن، وجمال التصاميم وسرعة التنفيذ.',
                    'en' => 'Hangar design using analysis and design software such as SAP and Tekla, complying with Saudi and international codes, optimizing space usage, lightweight structures, aesthetics and fast execution.',
                ],
                'parent_id' => $parent->id,
            ]
        );

        // Sub-disciplines / boxes داخل صفحة تصميم الهناجر
        $sub = [
            [
                'slug' => 'hangars-infrastructure',
                'title' => [
                    'ar' => 'بنية تحتية',
                    'en' => 'Infrastructure',
                ],
                'description' => [
                    'ar' => 'تصميم وتنفيذ أعمال البنية التحتية للهناجر والمستودعات بما يشمل الطرق الداخلية، شبكات الصرف، المياه، والكهرباء.',
                    'en' => 'Design and execution of infrastructure works for hangars and warehouses including internal roads, drainage, water and power networks.',
                ],
            ],
            [
                'slug' => 'hangars-civil-works',
                'title' => [
                    'ar' => 'أعمال خرسانية',
                    'en' => 'Civil Works',
                ],
                'description' => [
                    'ar' => 'أعمال الأساسات والقواعد والخرسانات المسلحة لتهيئة الموقع لحمل الهياكل المعدنية والأحمال التشغيلية.',
                    'en' => 'Foundations, footings and reinforced concrete works to prepare the site for steel structures and operational loads.',
                ],
            ],
            [
                'slug' => 'hangars-steel-structure',
                'title' => [
                    'ar' => 'هيكل معدني',
                    'en' => 'Steel Structure',
                ],
                'description' => [
                    'ar' => 'تصميم وتصنيع وتركيب الهياكل المعدنية للهناجر باستخدام فولاذ عالي الجودة مع معالجة ضد الصدأ والتآكل.',
                    'en' => 'Design, fabrication and installation of steel structures for hangars using high-quality steel with anti-corrosion treatment.',
                ],
            ],
            [
                'slug' => 'hangars-mep',
                'title' => [
                    'ar' => 'أعمال كهروميكانيكال',
                    'en' => 'MEP Works',
                ],
                'description' => [
                    'ar' => 'تنفيذ أنظمة الكهرباء، الإنارة، التهوية، أنظمة مكافحة الحريق والتكييف داخل الهناجر والمستودعات.',
                    'en' => 'Installation of electrical, lighting, ventilation, fire-fighting and HVAC systems inside hangars and warehouses.',
                ],
            ],
            [
                'slug' => 'hangars-finishing',
                'title' => [
                    'ar' => 'تشطيبات',
                    'en' => 'Finishing',
                ],
                'description' => [
                    'ar' => 'تشطيبات داخلية وخارجية للهناجر والمستودعات بما يتوافق مع طبيعة الاستخدام ومتطلبات العميل.',
                    'en' => 'Internal and external finishing for hangars and warehouses according to usage and client requirements.',
                ],
            ],
            [
                'slug' => 'hangars-applications',
                'title' => [
                    'ar' => 'تطبيقات الهناجر',
                    'en' => 'Hangar Applications',
                ],
                'description' => [
                    'ar' => 'تطبيقات للهناجر تشمل المصانع، المستودعات، حظائر الطيران، الشلترات، وغيرها من الاستخدامات الصناعية والتجارية.',
                    'en' => 'Hangar applications including factories, warehouses, aircraft shelters, shelters and other industrial and commercial uses.',
                ],
            ],
        ];

        foreach ($sub as $item) {
            Service::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'title' => $item['title'],
                    'description' => $item['description'],
                    'parent_id' => $design->id, // ربطها بتصميم الهناجر
                ]
            );
        }

        $this->command->info('HangarsSeeder: تم إنشاء خدمات الهناجر وتصميمها وتفريعاتها.');
    }
}
