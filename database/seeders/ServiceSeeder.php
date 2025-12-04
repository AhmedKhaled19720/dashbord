<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // هندسة وتصميم (القديم)
        Service::updateOrCreate(
            ['slug' => 'engineering-and-design'],
            [
                'title' => [
                    'ar' => 'الهندسة والتصميم',
                    'en' => 'Engineering and Design',
                ],
                'description' => [
                    'ar' => 'خدمات هندسية شاملة تشمل الدراسات الأولية، التخطيط، التصميم، الرسومات التنفيذية، الجداول الزمنية، تقدير التكاليف، وحصر الكميات.',
                    'en' => 'Comprehensive engineering services including initial studies, planning, design, executive drawings, timelines, cost estimation, and quantity surveying.',
                ],
                'parent_id' => null,
            ]
        );

        // هناجر ومستودعات ومصانع (تصنيع + تصميم)
        Service::updateOrCreate(
            ['slug' => 'hangars'],
            [
                'title' => [
                    'ar' => 'الهناجر والمستودعات والمصانع المعدنية',
                    'en' => 'Steel Hangars, Warehouses & Factories',
                ],
                'description' => [
                    'ar' => 'تنفيذ وتصميم هناجر ومستودعات ومصانع بهياكل معدنية بنظام تسليم المفتاح شاملاً الأعمال المدنية والكهروميكانيكية.',
                    'en' => 'Design and construction of steel hangars, warehouses and factories on a turnkey basis including civil and MEP works.',
                ],
                'parent_id' => null,
            ]
        );

        // البيوت الجاهزة والكونتينر
        Service::updateOrCreate(
            ['slug' => 'prefab-and-containers'],
            [
                'title' => [
                    'ar' => 'البيوت الجاهزة والكونتينر',
                    'en' => 'Prefabricated Buildings & Containers',
                ],
                'description' => [
                    'ar' => 'وحدات سكنية ومكتبية جاهزة، كونتينرات سكنية ومكتبية ومتعددة الأغراض، وحلول سكنية نمطية قابلة للفك والتركيب.',
                    'en' => 'Prefabricated residential and office units, residential/office/multipurpose containers and modular relocatable housing solutions.',
                ],
                'parent_id' => null,
            ]
        );

        // مشغولات معدنية
        Service::updateOrCreate(
            ['slug' => 'metal-works'],
            [
                'title' => [
                    'ar' => 'مشغولات معدنية',
                    'en' => 'Metal Works',
                ],
                'description' => [
                    'ar' => 'أسوار، حواجز، جلسات وسواتر، مظلات، واجهات معدنية، سلالم، شبكات، وأبراج معدنية.',
                    'en' => 'Metal works including fences, barriers, seating and screens, pergolas, facades, stairs, gratings and metal towers.',
                ],
                'parent_id' => null,
            ]
        );

        // أنظمة الأبواب المعدنية
        Service::updateOrCreate(
            ['slug' => 'metal-door-systems'],
            [
                'title' => [
                    'ar' => 'أنظمة الأبواب المعدنية',
                    'en' => 'Metal Door Systems',
                ],
                'description' => [
                    'ar' => 'أبواب معدنية كلاسيكية ومودرن، أبواب فنادق ومستشفيات وطوارئ، وأبواب مقاومة للحريق مع إكسسوارات معتمدة.',
                    'en' => 'Classic and modern metal doors, hotel and hospital doors, emergency and fire-rated doors with certified accessories.',
                ],
                'parent_id' => null,
            ]
        );

        // أنظمة الدفاع المدني ومكافحة الحريق
        Service::updateOrCreate(
            ['slug' => 'firefighting-systems'],
            [
                'title' => [
                    'ar' => 'أنظمة الدفاع المدني ومكافحة الحريق',
                    'en' => 'Firefighting & Civil Defense Systems',
                ],
                'description' => [
                    'ar' => 'أنظمة رش آلي، فوم، غازات نظيفة، أيروسول، ميست، وأنظمة المطابخ للمصانع والمستودعات.',
                    'en' => 'Automatic sprinkler, foam, clean agent gas, aerosol, mist and kitchen fire suppression systems for factories and warehouses.',
                ],
                'parent_id' => null,
            ]
        );

        // أنظمة تكييف مركزي
        Service::updateOrCreate(
            ['slug' => 'central-hvac-systems'],
            [
                'title' => [
                    'ar' => 'أنظمة التكييف المركزي',
                    'en' => 'Central HVAC Systems',
                ],
                'description' => [
                    'ar' => 'أنظمة تكييف مركزي للمصانع والمستودعات باستخدام AHU، شيلرات، Ducting، و Package Units وفق كود ASHRAE.',
                    'en' => 'Central air conditioning systems using AHUs, chillers, ducting and package units according to ASHRAE standards.',
                ],
                'parent_id' => null,
            ]
        );

        // أنظمة VRF
        Service::updateOrCreate(
            ['slug' => 'vrf-systems'],
            [
                'title' => [
                    'ar' => 'أنظمة VRF / VRV',
                    'en' => 'VRF / VRV Systems',
                ],
                'description' => [
                    'ar' => 'تصميم وتركيب أنظمة VRF/VRV تبريد فقط أو تبريد وتدفئة واسترجاع حرارة مع تحكم مستقل لكل منطقة.',
                    'en' => 'Design and installation of VRF/VRV systems (cooling only, heat pump and heat recovery) with independent zone control.',
                ],
                'parent_id' => null,
            ]
        );

        // أنظمة الغازات الطبية
        Service::updateOrCreate(
            ['slug' => 'medical-gas-systems'],
            [
                'title' => [
                    'ar' => 'أنظمة الغازات الطبية',
                    'en' => 'Medical Gas Systems',
                ],
                'description' => [
                    'ar' => 'تصميم وتنفيذ أنظمة الغازات الطبية للمستشفيات وفق معايير NFPA و HTM واستخدام أنابيب نحاس و أجهزة تحكم وإنذار معتمدة.',
                    'en' => 'Design and installation of medical gas systems for hospitals according to NFPA and HTM using certified copper piping, control and alarm units.',
                ],
                'parent_id' => null,
            ]
        );

        $this->command->info('ServicesSeeder: تم إنشاء الخدمات الرئيسية بنجاح.');
    }
}
