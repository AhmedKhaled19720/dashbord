<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BlogsSeeder extends Seeder
{
    public function run(): void
    {
        $blogs = [

            // ENGINEERING BLOGS
            [
                'service_slug' => 'engineering-and-design',
                'title' => [
                    'ar' => 'كيف يساهم التصميم الهندسي في خفض التكاليف؟',
                    'en' => 'How Engineering Design Reduces Project Cost',
                ],
                'content' => [
                    'ar' => 'التصميم الهندسي الدقيق يقلل الهدر في المواد...',
                    'en' => 'Accurate engineering design reduces material waste...',
                ],
            ],

            // HANGARS BLOG
            [
                'service_slug' => 'hangars-manufacturing',
                'title' => [
                    'ar' => 'مميزات الهناجر المعدنية مقارنة بالخرسانية',
                    'en' => 'Advantages of Steel Hangars Over Concrete Structures',
                ],
                'content' => [
                    'ar' => 'الهياكل المعدنية أسرع في التنفيذ وأقل تكلفة...',
                    'en' => 'Steel structures are faster to build and more cost-effective...',
                ],
            ],

            // PREFAB BLOG
            [
                'service_slug' => 'prefab-houses',
                'title' => [
                    'ar' => 'لماذا تعتبر البيوت الجاهزة الحل الأمثل؟',
                    'en' => 'Why Prefab Houses Are the Ideal Solution',
                ],
                'content' => [
                    'ar' => 'البيوت الجاهزة توفر وقت، تكلفة، وعزل أفضل...',
                    'en' => 'Prefabs save time, money and offer better insulation...',
                ],
            ],
        ];

        foreach ($blogs as $b) {
            $service = Service::where('slug', $b['service_slug'])->first();

            if (!$service) {
                $this->command->warn("Service not found: {$b['service_slug']}");
                continue;
            }

            Blog::updateOrCreate(
                ['slug' => Str::slug($b['title']['en'])],
                [
                    'service_id' => $service->id,
                    'title' => $b['title'],
                    'content' => $b['content'],
                ]
            );
        }

        $this->command->info('BlogsSeeder: تم إدخال المدونات بنجاح.');
    }
}
