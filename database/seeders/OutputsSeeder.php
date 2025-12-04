<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\ServiceOutput;
use Illuminate\Database\Seeder;

class OutputsSeeder extends Seeder
{
    public function run(): void
    {
        // ----------------------
        // Outputs Data
        // ----------------------
        $outputs = [

            // ENGINEERING
            'engineering-and-design' => [
                [
                    'number' => 1,
                    'title' => [
                        'ar' => 'دراسة المتطلبات ونطاق العمل',
                        'en' => 'Requirements and Scope Study',
                    ],
                    'description' => [
                        'ar' => 'تحليل شامل لأهداف المشروع وتحديد نطاق العمل.',
                        'en' => 'Detailed analysis of project goals and scope definition.',
                    ],
                ],
                [
                    'number' => 2,
                    'title' => [
                        'ar' => 'المخططات التنفيذية',
                        'en' => 'Executive Drawings',
                    ],
                    'description' => [
                        'ar' => 'مخططات معمارية وإنشائية وكهروميكانيكية كاملة.',
                        'en' => 'Complete architectural, structural, and MEP drawings.',
                    ],
                ],
                [
                    'number' => 3,
                    'title' => [
                        'ar' => 'تقدير التكاليف',
                        'en' => 'Cost Estimation',
                    ],
                    'description' => [
                        'ar' => 'تحليل كميات وتقدير تكاليف وفق المعايير.',
                        'en' => 'Quantity take-off and standardized cost estimation.',
                    ],
                ],
                [
                    'number' => 4,
                    'title' => [
                        'ar' => 'وثائق المطابقة',
                        'en' => 'Compliance Documents',
                    ],
                    'description' => [
                        'ar' => 'ملفات مطابقة التنفيذ للتصميم.',
                        'en' => 'Document set ensuring design/execution compliance.',
                    ],
                ],
            ],

            // HANGARS DESIGN
            'hangars-design' => [
                [
                    'number' => 1,
                    'title' => ['ar' => 'تحليل الأحمال', 'en' => 'Load Analysis'],
                    'description' => ['ar' => 'تحليل أحمال الرياح والحرارة والحمولات التشغيلية.', 'en' => 'Wind, thermal and operational loads analysis.'],
                ],
                [
                    'number' => 2,
                    'title' => ['ar' => 'نمذجة الهيكل المعدني', 'en' => 'Steel Structure Modeling'],
                    'description' => ['ar' => 'نمذجة الهيكل عبر SAP2000 و Tekla.', 'en' => 'Modeling using SAP2000 & Tekla.'],
                ],
                [
                    'number' => 3,
                    'title' => ['ar' => 'تفاصيل التصنيع', 'en' => 'Fabrication Details'],
                    'description' => ['ar' => 'Shop drawings كاملة للهياكل.', 'en' => 'Complete steel structure shop drawings.'],
                ],
            ],

            // PREFAB
            'prefab-houses' => [
                [
                    'number' => 1,
                    'title' => ['ar' => 'تصميم الوحدة', 'en' => 'Unit Design'],
                    'description' => ['ar' => 'تصميم معتمد للوحدة القابلة للنقل.', 'en' => 'Certified modular unit design.'],
                ],
                [
                    'number' => 2,
                    'title' => ['ar' => 'عزل حراري وصوتي', 'en' => 'Thermal & Acoustic Insulation'],
                    'description' => ['ar' => 'استخدام ساندويتش بانل عالي العزل.', 'en' => 'High-performance insulated sandwich panels.'],
                ],
                [
                    'number' => 3,
                    'title' => ['ar' => 'MEP كامل', 'en' => 'Full MEP Integration'],
                    'description' => ['ar' => 'كهرباء وسباكة وتكييف داخل المصنع.', 'en' => 'Fully integrated HVAC, electrical, and plumbing.'],
                ],
            ],

        ];

        // ----------------------
        // SEEDING ENGINE
        // ----------------------
        foreach ($outputs as $service_slug => $items) {
            $service = Service::where('slug', $service_slug)->first();

            if (!$service) {
                $this->command->warn("Service not found: {$service_slug}");
                continue;
            }

            foreach ($items as $o) {
                ServiceOutput::updateOrCreate(
                    [
                        'service_id' => $service->id,
                        'number' => $o['number'],
                    ],
                    [
                        'title' => $o['title'],
                        'description' => $o['description'],
                    ]
                );
            }
        }

        $this->command->info('OutputsSeeder: تم إدخال كل المخرجات بنجاح.');
    }
}
