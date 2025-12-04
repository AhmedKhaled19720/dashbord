<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\ServiceMethodology;
use Illuminate\Database\Seeder;

class MethodologySeeder extends Seeder
{
    public function run(): void
    {
        // ----------------------
        // METHODOLOGY DATA
        // ----------------------
        $methodologies = [

            // ENGINEERING
            'engineering-and-design' => [
                [
                    'step_number' => 1,
                    'title' => ['ar' => 'دراسة المتطلبات', 'en' => 'Requirements Study'],
                    'description' => ['ar' => 'تحديد نطاق ومدخلات المشروع.', 'en' => 'Define project scope and inputs.'],
                ],
                [
                    'step_number' => 2,
                    'title' => ['ar' => 'التصميم الأولي', 'en' => 'Preliminary Design'],
                    'description' => ['ar' => 'إعداد تصور أولي للهيكل والخدمات.', 'en' => 'Initial concept for structure and systems.'],
                ],
                [
                    'step_number' => 3,
                    'title' => ['ar' => 'تطوير التصميم', 'en' => 'Design Development'],
                    'description' => ['ar' => 'تحسين الرسومات وإضافة التفاصيل.', 'en' => 'Detailed development of drawings & specs.'],
                ],
                [
                    'step_number' => 4,
                    'title' => ['ar' => 'وثائق التنفيذ', 'en' => 'Execution Documents'],
                    'description' => ['ar' => 'إعداد مخططات التنفيذ والمطابقة.', 'en' => 'Prepare execution-compliant documents.'],
                ],
            ],

            // HANGARS DESIGN
            'hangars-design' => [
                [
                    'step_number' => 1,
                    'title' => ['ar' => 'زيارة الموقع', 'en' => 'Site Visit'],
                    'description' => ['ar' => 'تحليل الأرض والاتجاهات والرياح.', 'en' => 'Site assessment and wind direction analysis.'],
                ],
                [
                    'step_number' => 2,
                    'title' => ['ar' => 'النمذجة', 'en' => 'Modeling'],
                    'description' => ['ar' => 'تحليل العناصر الهيكلية عبر برامج هندسية.', 'en' => 'Structural modeling using engineering software.'],
                ],
                [
                    'step_number' => 3,
                    'title' => ['ar' => 'التصنيع', 'en' => 'Fabrication'],
                    'description' => ['ar' => 'تجهيز القطع وفق Shop drawings.', 'en' => 'Fabrication based on shop drawings.'],
                ],
                [
                    'step_number' => 4,
                    'title' => ['ar' => 'التركيب', 'en' => 'Installation'],
                    'description' => ['ar' => 'رفع وتركيب الهيكل بالكامل.', 'en' => 'On-site erection of the steel structure.'],
                ],
            ],

            // PREFAB HOUSES
            'prefab-houses' => [
                [
                    'step_number' => 1,
                    'title' => ['ar' => 'تصميم الوحدة', 'en' => 'Unit Design'],
                    'description' => ['ar' => 'إعداد تصميم الوحدة حسب الاستخدام.', 'en' => 'Designing the unit according to purpose.'],
                ],
                [
                    'step_number' => 2,
                    'title' => ['ar' => 'تصنيع الهيكل', 'en' => 'Structural Fabrication'],
                    'description' => ['ar' => 'إنشاء الهيكل المعدني داخل المصنع.', 'en' => 'Fabricating the steel frame in the factory.'],
                ],
                [
                    'step_number' => 3,
                    'title' => ['ar' => 'MEP داخل المصنع', 'en' => 'Factory MEP'],
                    'description' => ['ar' => 'تركيب الكهرباء والسباكة والتكييف.', 'en' => 'Install electrical, plumbing, HVAC in factory.'],
                ],
                [
                    'step_number' => 4,
                    'title' => ['ar' => 'النقل والتركيب', 'en' => 'Transport & Installation'],
                    'description' => ['ar' => 'نقل الوحدة وتركيبها في الموقع.', 'en' => 'Transporting and installing the unit on-site.'],
                ],
            ],

        ];

        // ----------------------
        // SEEDING ENGINE
        // ----------------------
        foreach ($methodologies as $service_slug => $items) {
            $service = Service::where('slug', $service_slug)->first();

            if (!$service) {
                $this->command->warn("Service not found: {$service_slug}");
                continue;
            }

            foreach ($items as $m) {
                ServiceMethodology::updateOrCreate(
                    [
                        'service_id' => $service->id,
                        'step_number' => $m['step_number'],
                    ],
                    [
                        'title' => $m['title'],
                        'description' => $m['description'],
                    ]
                );
            }
        }

        $this->command->info('MethodologySeeder: تم إدخال كامل خطوات العمل بنجاح.');
    }
}
