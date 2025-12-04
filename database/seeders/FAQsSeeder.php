<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\Service;
use Illuminate\Database\Seeder;

class FAQsSeeder extends Seeder
{
    public function run(): void
    {
        $faqs = [

            // ENGINEERING
            [
                'service_slug' => 'engineering-and-design',
                'question' => [
                    'ar' => 'ما هي مدة إعداد التصميم؟',
                    'en' => 'How long does the design process take?',
                ],
                'answer' => [
                    'ar' => 'تعتمد مدة التصميم على حجم المشروع، عادة من 2 إلى 6 أسابيع.',
                    'en' => 'It depends on project size, typically 2–6 weeks.',
                ],
            ],

            // HANGARS
            [
                'service_slug' => 'hangars-manufacturing',
                'question' => [
                    'ar' => 'هل الهناجر مقاومة للحرارة والرياح؟',
                    'en' => 'Are steel hangars resistant to heat and wind?',
                ],
                'answer' => [
                    'ar' => 'نعم، يتم تصنيعها من صاج مجلفن وعزل عالي.',
                    'en' => 'Yes, they are built from galvanized steel and insulated panels.',
                ],
            ],

            // PREFAB
            [
                'service_slug' => 'prefab-houses',
                'question' => [
                    'ar' => 'هل يمكن نقل البيت الجاهز بعد تركيبه؟',
                    'en' => 'Can prefab houses be moved after installation?',
                ],
                'answer' => [
                    'ar' => 'نعم الوحدات قابلة للفك والتركيب عدة مرات.',
                    'en' => 'Yes, units are fully detachable and relocatable.',
                ],
            ],

            // FIRE SYSTEMS
            [
                'service_slug' => 'sprinkler-system',
                'question' => [
                    'ar' => 'هل نظام الرش يحتاج صيانة؟',
                    'en' => 'Does the sprinkler system require maintenance?',
                ],
                'answer' => [
                    'ar' => 'نعم، صيانة شهرية روتينية.',
                    'en' => 'Yes, routine monthly maintenance is required.',
                ],
            ],
        ];

        foreach ($faqs as $f) {
            $service = Service::where('slug', $f['service_slug'])->first();

            if (!$service) {
                $this->command->warn("Service not found: {$f['service_slug']}");
                continue;
            }

            Faq::updateOrCreate(
                [
                    'service_id' => $service->id,
                    'question->en' => $f['question']['en'],
                ],
                [
                    'question' => $f['question'],
                    'answer' => $f['answer'],
                ]
            );
        }

        $this->command->info('FAQsSeeder: تم إدخال الأسئلة الشائعة بنجاح.');
    }
}
