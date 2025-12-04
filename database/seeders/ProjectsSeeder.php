<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Service;
use Illuminate\Database\Seeder;

class ProjectsSeeder extends Seeder
{
    public function run(): void
    {
        // Projects Data
        $projects = [

            // مثال جاهز من الهندسة والتصميم
            [
                'service_slug' => 'engineering-and-design',
                'project_id' => 'TCH-AIRBASE-001',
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
                    'ar' => 'قاعدة جوية كاملة قابلة للفك والتركيب.',
                    'en' => 'A fully detachable and re-installable airbase.',
                ],
                'description' => [
                    'ar' => 'مهابط، غرف عمليات، سكنات طيران، قابلية الفك والتركيب.',
                    'en' => 'Runways, operations rooms, crew housing, modular relocation.',
                ],
                'project_details' => 'تصميم وتنفيذ قاعدة جوية بنظام معدني قابل للنقل.',
            ],

            // Project for Hangars Manufacturing
            [
                'service_slug' => 'hangars-manufacturing',
                'project_id' => 'HANGAR-MFG-001',
                'title' => [
                    'ar' => 'هناجر تخزين بضائع – جدة',
                    'en' => 'Goods Storage Hangars – Jeddah',
                ],
                'client' => [
                    'ar' => 'شركة لوجستية كبرى',
                    'en' => 'Major Logistics Company',
                ],
                'location' => [
                    'ar' => 'جدة',
                    'en' => 'Jeddah',
                ],
                'short_description' => [
                    'ar' => 'إنشاء هنجر تخزين بضائع بمساحة 12,000 م².',
                    'en' => 'Construction of a 12,000 m² goods storage hangar.',
                ],
                'description' => [
                    'ar' => 'هيكل معدني كامل، عزل حراري، نظام ميست، وأرضيات خرسانية.',
                    'en' => 'Steel structure, thermal insulation, mist system, concrete flooring.',
                ],
                'project_details' => 'التنفيذ خلال 75 يوم وتسليم مفتاح.',
            ],

            // Project for Prefab
            [
                'service_slug' => 'prefab-houses',
                'project_id' => 'PREFAB-HOUSE-001',
                'title' => [
                    'ar' => 'قرية سكنية جاهزة للعمال – ينبع',
                    'en' => 'Prefab Workers Village – Yanbu',
                ],
                'client' => [
                    'ar' => 'شركة مقاولات كبرى',
                    'en' => 'Construction Contractor',
                ],
                'location' => [
                    'ar' => 'ينبع الصناعية',
                    'en' => 'Yanbu Industrial',
                ],
                'short_description' => [
                    'ar' => 'تنفيذ 80 وحدة سكنية قابلة للنقل.',
                    'en' => 'Construction of 80 modular relocatable housing units.',
                ],
                'description' => [
                    'ar' => 'بيوت جاهزة، تكييف، كهرباء، عزل، تصنيع وتسليم خلال 40 يوم.',
                    'en' => 'Prefabs with HVAC, MEP, insulation; delivered within 40 days.',
                ],
                'project_details' => 'تم التنفيذ بالكامل داخل المصنع ثم النقل والتركيب.',
            ],

            // Metal Works Project
            [
                'service_slug' => 'metal-fences',
                'project_id' => 'METAL-FENCE-001',
                'title' => [
                    'ar' => 'سور معدني لمصنع أغذية',
                    'en' => 'Metal Fence for Food Factory',
                ],
                'client' => [
                    'ar' => 'مصنع ألبان',
                    'en' => 'Dairy Factory',
                ],
                'location' => [
                    'ar' => 'الرياض',
                    'en' => 'Riyadh',
                ],
                'short_description' => [
                    'ar' => 'تنفيذ سور معدني بطول 900 متر.',
                    'en' => 'Installed a 900m metal fence.',
                ],
                'description' => [
                    'ar' => 'سور معدني شبكي مع قواعد خرسانية، مقاوم للصدأ.',
                    'en' => 'Mesh fence with concrete footings, anti-rust coated.',
                ],
                'project_details' => 'تصنيع في المصنع + تركيب خلال 12 يوم.',
            ],

            // Firefighting Project
            [
                'service_slug' => 'sprinkler-system',
                'project_id' => 'FF-SPR-001',
                'title' => [
                    'ar' => 'شبكة رشاشات لمستودع أدوية',
                    'en' => 'Sprinkler System for Pharmaceutical Warehouse',
                ],
                'client' => [
                    'ar' => 'شركة أدوية',
                    'en' => 'Pharma Company',
                ],
                'location' => [
                    'ar' => 'الدمام',
                    'en' => 'Dammam',
                ],
                'short_description' => [
                    'ar' => 'شبكة رش آلي NFPA مع مضخات.',
                    'en' => 'NFPA-compliant sprinkler network with pumps.',
                ],
                'description' => [
                    'ar' => 'رشاشات عالي الحساسية + نظام إنذار + غرفة مضخات.',
                    'en' => 'High-sensitivity sprinklers + alarm system + pump room.',
                ],
                'project_details' => 'تشغيل واختبار واعتماد الدفاع المدني.',
            ],
        ];

        foreach ($projects as $p) {
            $service = Service::where('slug', $p['service_slug'])->first();

            if (!$service) {
                $this->command->warn("Service not found: {$p['service_slug']}");
                continue;
            }

            // Remove service_slug from data before saving
            $projectData = $p;
            unset($projectData['service_slug']);
            $projectData['service_id'] = $service->id;

            Project::updateOrCreate(
                ['project_id' => $p['project_id']],
                $projectData
            );
        }

        $this->command->info('ProjectsSeeder: تم إدخال جميع المشاريع بنجاح.');
    }
}
