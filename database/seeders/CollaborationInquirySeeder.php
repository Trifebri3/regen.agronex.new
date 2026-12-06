<?php

namespace Database\Seeders;

use App\Models\CollaborationInquiry;
use Illuminate\Database\Seeder;

class CollaborationInquirySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CollaborationInquiry::factory()->count(3)->create();
    }
}
