<?php

namespace Database\Seeders;

use App\Models\Folder;
use Illuminate\Database\Seeder;

class FolderSeeder extends Seeder
{
    public function run(): void
    {
        Folder::create(['name' => '개발', 'color' => '#3B82F6']);
        Folder::create(['name' => '디자인', 'color' => '#EC4899']);
        Folder::create(['name' => '뉴스/커뮤니티', 'color' => '#10B981']);
        Folder::create(['name' => '학습', 'color' => '#F97316']);
        Folder::create(['name' => '도구', 'color' => '#8B5CF6']);
    }
}
