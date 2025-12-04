<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\Faq;
use App\Models\Project;
use App\Models\Service;
use App\Models\ServiceMethodology;
use App\Models\ServiceOutput;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class EngineeringAndDesignSeeder extends Seeder
{
    public function run(): void
    {
        $service = Service::where('slug', 'engineering-and-design')->firstOrFail();

        // المخرجات
        $outputs = [
            [
                'title' => [
                    'ar' => 'دراسة المتطلبات ونطاق العمل',
                    'en' => 'Requirements and Scope Study',
                ],
                'description' => [
                    'ar' => 'تحليل أهداف المشروع وتحديد المسؤوليات بدقة.',
                    'en' => 'Analyze project objectives and accurately define responsibilities.',
                ],
                'number' => 1,
            ],
            [
                'title' => [
                    'ar' => 'مخططات ورسومات تنفيذية',
                    'en' => 'Executive Plans and Drawings',
                ],
                'description' => [
                    'ar' => 'مع جداول زمنية مرتبطة بخطة إنجاز واضحة المراحل.',
                    'en' => 'With timelines linked to a clear phased completion plan.',
                ],
                'number' => 2,
            ],
            [
                'title' => [
                    'ar' => 'تقدير تكاليف وحصر كميات',
                    'en' => 'Cost Estimation and Quantity Surveying',
                ],
                'description' => [
                    'ar' => 'وفق المعايير بحسابات دقيقة تضمن تقليل الهدر.',
                    'en' => 'According to standards with accurate calculations to ensure waste reduction.',
                ],
                'number' => 3,
            ],
            [
                'title' => [
                    'ar' => 'وثائق مطابقة التصميم للتنفيذ',
                    'en' => 'Design Compliance Documents for Execution',
                ],
                'description' => [
                    'ar' => 'Quality & Compliance',
                    'en' => 'Quality & Compliance',
                ],
                'number' => 4,
            ],
        ];

        foreach ($outputs as $output) {
            ServiceOutput::updateOrCreate(
                [
                    'service_id' => $service->id,
                    'number' => $output['number'],
                ],
                [
                    'title' => $output['title'],
                    'description' => $output['description'],
                ]
            );
        }

        // منهجية العمل
        $methodology = [
            [
                'title' => [
                    'ar' => 'اكتشاف وتحليل الاحتياج',
                    'en' => 'Discovery and Needs Analysis',
                ],
                'description' => [
                    'ar' => 'تحديد نطاق واضح ومتطلبات المشروع',
                    'en' => 'Define clear scope and project requirements',
                ],
                'step_number' => 1,
            ],
            [
                'title' => [
                    'ar' => 'تصميم أولي',
                    'en' => 'Preliminary Design',
                ],
                'description' => [
                    'ar' => 'بدائل تصميمية متوافقة مع الأكواد',
                    'en' => 'Design alternatives compliant with codes',
                ],
                'step_number' => 2,
            ],
            [
                'title' => [
                    'ar' => 'تطوير التصميم',
                    'en' => 'Design Development',
                ],
                'description' => [
                    'ar' => 'رسومات تنفيذية جداول زمنية وتقدير تكاليف',
                    'en' => 'Executive drawings, timelines, and cost estimation',
                ],
                'step_number' => 3,
            ],
            [
                'title' => [
                    'ar' => 'ضمان المطابقة والتسليم',
                    'en' => 'Compliance and Delivery Assurance',
                ],
                'description' => [
                    'ar' => 'وثائق مطابقة التصميم للتنفيذ',
                    'en' => 'Design compliance documents for execution',
                ],
                'step_number' => 4,
            ],
        ];

        foreach ($methodology as $step) {
            ServiceMethodology::updateOrCreate(
                [
                    'service_id' => $service->id,
                    'step_number' => $step['step_number'],
                ],
                [
                    'title' => $step['title'],
                    'description' => $step['description'],
                ]
            );
        }

        // مشروع
        Project::updateOrCreate(
            ['project_id' => 'TCH-AIRBASE-001'],
            [
                'service_id' => $service->id,
                'title' => [
                    'ar' => 'قاعدة جوية - شركة TCH',
                    'en' => 'Airbase - TCH Company',
                ],
                'client' => [
                    'ar' => 'شركة TCH',
                    'en' => 'TCH Company',
                ],
                'location' => [
                    'ar' => 'مدينة نيوم',
                    'en' => 'NEOM City',
                ],
                'short_description' => [
                    'ar' => 'قاعدة جوية تشمل مهابط الطائرات وغرف العمليات وسكنات أطقم الطائرات. المشروع بالكامل قابل للفك والتركيب وإعادة الاستخدام.',
                    'en' => 'An airbase including aircraft landing strips, operations rooms, and crew accommodation. The entire project is detachable, re-installable, and reusable.',
                ],
                'project_details' => 'قاعدة جوية متكاملة تشمل جميع المرافق اللازمة للعمليات الجوية مع إمكانية الفك والتركيب.',
                'description' => [
                    'ar' => 'مشروع قاعدة جوية متكاملة في مدينة نيوم يشمل مهابط طائرات متعددة، غرف عمليات مجهزة بأحدث التقنيات، وسكنات مريحة لأطقم الطائرات. تم تصميم المشروع ليكون قابلاً للفك والتركيب بالكامل مما يجعله مثالياً للمشاريع المؤقتة أو القابلة للنقل.',
                    'en' => 'An integrated airbase project in NEOM City including multiple aircraft landing strips, operations rooms equipped with the latest technologies, and comfortable accommodation for flight crews. The project is designed to be fully detachable and re-installable, making it ideal for temporary or transportable projects.',
                ],
            ]
        );

        // مقالات
        $blogs = [
            [
                'title' => [
                    'ar' => 'أهمية التصميم الهندسي في نجاح المشاريع الحديثة',
                    'en' => 'The Importance of Engineering Design in the Success of Modern Projects',
                ],
                'slug' => Str::slug('أهمية التصميم الهندسي في نجاح المشاريع الحديثة'),
                'content' => [
                    'ar' => 'التصميم الهندسي هو العمود الفقري لأي مشروع ناجح. في هذا المقال، نستكشف كيف يمكن للتصميم الجيد أن يحدث فرقاً كبيراً في نجاح المشاريع الحديثة.',
                    'en' => 'Engineering design is the backbone of any successful project. In this article, we explore how good design can make a huge difference in the success of modern projects.',
                ],
            ],
            [
                'title' => [
                    'ar' => 'التقنيات الحديثة في البناء والإنشاءات',
                    'en' => 'Modern Technologies in Construction and Building',
                ],
                'slug' => Str::slug('التقنيات الحديثة في البناء والإنشاءات'),
                'content' => [
                    'ar' => 'استكشف أحدث التقنيات المستخدمة في مجال البناء والإنشاءات وكيف تساهم في تحسين الكفاءة وجودة المشاريع.',
                    'en' => 'Explore the latest technologies used in construction and building and how they contribute to improving efficiency and project quality.',
                ],
            ],
            [
                'title' => [
                    'ar' => 'دور التخطيط المسبق في تقليل التكاليف',
                    'en' => 'The Role of Advance Planning in Cost Reduction',
                ],
                'slug' => Str::slug('دور التخطيط المسبق في تقليل التكاليف'),
                'content' => [
                    'ar' => 'التخطيط المسبق الدقيق يمكن أن يساعد في تقليل التكاليف بشكل كبير. نناقش في هذا المقال أفضل الممارسات في التخطيط.',
                    'en' => 'Accurate advance planning can help significantly reduce costs. In this article, we discuss best practices in planning.',
                ],
            ],
        ];

        foreach ($blogs as $blog) {
            Blog::updateOrCreate(
                ['slug' => $blog['slug']],
                [
                    'service_id' => $service->id,
                    'title' => $blog['title'],
                    'content' => $blog['content'],
                ]
            );
        }

        // FAQs
        $faqs = [
            [
                'question' => [
                    'ar' => 'ما الذي تتضمنه خدمة الهندسة والتصميم؟',
                    'en' => 'What does the Engineering and Design service include?',
                ],
                'answer' => [
                    'ar' => 'تشمل الدراسات الأولية التخطيط التصميم. الرسومات التنفيذية الجداول الزمنية تقدير التكاليف وحصر الكميات.',
                    'en' => 'It includes initial studies, planning, design. Executive drawings, timelines, cost estimation, and quantity surveying.',
                ],
            ],
            [
                'question' => [
                    'ar' => 'هل تلتزمون بالأكواد والمعايير؟',
                    'en' => 'Do you adhere to codes and standards?',
                ],
                'answer' => [
                    'ar' => 'نعم، نلتزم بالكامل بجميع الأكواد والمعايير المحلية والدولية المعتمدة.',
                    'en' => 'Yes, we fully comply with all approved local and international codes and standards.',
                ],
            ],
            [
                'question' => [
                    'ar' => 'كم تستغرق عملية التصميم عادة؟',
                    'en' => 'How long does the design process usually take?',
                ],
                'answer' => [
                    'ar' => 'مدة التصميم تعتمد على حجم وتعقيد المشروع. عادة ما تستغرق المشاريع الصغيرة من 2-4 أسابيع، بينما المشاريع الكبيرة قد تستغرق من 2-6 أشهر.',
                    'en' => 'Design duration depends on the size and complexity of the project. Small projects usually take 2-4 weeks, while large projects may take 2-6 months.',
                ],
            ],
        ];

        foreach ($faqs as $faq) {
            $existingFaq = Faq::where('service_id', $service->id)
                ->whereJsonContains('question->ar', $faq['question']['ar'])
                ->first();

            if ($existingFaq) {
                $existingFaq->update([
                    'question' => $faq['question'],
                    'answer' => $faq['answer'],
                ]);
            } else {
                Faq::create([
                    'service_id' => $service->id,
                    'question' => $faq['question'],
                    'answer' => $faq['answer'],
                ]);
            }
        }

        $this->command->info('EngineeringAndDesignSeeder: تم تحديث خدمة الهندسة والتصميم بالكامل.');
    }
}
