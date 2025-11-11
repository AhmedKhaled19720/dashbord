<?php

namespace Database\Seeders;

use App\Models\DashSetting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DashSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            // Logos
            [
                'key' => 'logo.sidebar',
                'value' => 'img/default.png',
                'type' => 'image',
                'group' => 'logos',
                'description' => 'Logo displayed in the sidebar',
            ],
            [
                'key' => 'logo.auth',
                'value' => 'img/default.png',
                'type' => 'image',
                'group' => 'logos',
                'description' => 'Logo displayed on authentication pages',
            ],
            [
                'key' => 'favicon',
                'value' => 'img/default.png',
                'type' => 'image',
                'group' => 'logos',
                'description' => 'Favicon icon for the website',
            ],
            // General
            [
                'key' => 'project_name',
                'value' => config('app.name', 'Laravel'),
                'type' => 'text',
                'group' => 'general',
                'description' => 'Project name displayed in page titles',
            ],
            // Colors
            [
                'key' => 'color.primary',
                'value' => '#696cff',
                'type' => 'color',
                'group' => 'colors',
                'description' => 'Primary color',
            ],
            [
                'key' => 'color.secondary',
                'value' => '#8592a3',
                'type' => 'color',
                'group' => 'colors',
                'description' => 'Secondary color',
            ],
            [
                'key' => 'color.success',
                'value' => '#71dd37',
                'type' => 'color',
                'group' => 'colors',
                'description' => 'Success color',
            ],
            [
                'key' => 'color.info',
                'value' => '#03c3ec',
                'type' => 'color',
                'group' => 'colors',
                'description' => 'Info color',
            ],
            [
                'key' => 'color.warning',
                'value' => '#ffab00',
                'type' => 'color',
                'group' => 'colors',
                'description' => 'Warning color',
            ],
            [
                'key' => 'color.danger',
                'value' => '#ff3e1d',
                'type' => 'color',
                'group' => 'colors',
                'description' => 'Danger color',
            ],
            // Copyright
            [
                'key' => 'copyright.link',
                'value' => 'https://inote-tech.com/',
                'type' => 'url',
                'group' => 'copyright',
                'description' => 'Copyright link in footer',
            ],
            [
                'key' => 'copyright.text',
                'value' => 'Inote',
                'type' => 'text',
                'group' => 'copyright',
                'description' => 'Copyright text in footer',
            ],
        ];

        foreach ($settings as $setting) {
            DashSetting::set(
                $setting['key'],
                $setting['value'],
                $setting['type'],
                $setting['group'],
                $setting['description']
            );
        }
    }
}
