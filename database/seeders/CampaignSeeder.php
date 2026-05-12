<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CampaignSeeder extends Seeder
{
    public function run(): void
    {
        $now    = Carbon::now();
        $userId = DB::table('users')->value('id') ?? 1;
        $orgId  = DB::table('organizations')->value('id') ?? 1;

        DB::table('campaigns')->insert([
            [
                'user_id'         => $userId,
                'organization_id' => $orgId,
                'title'           => 'Emergency Medical Aid',
                'description'     => 'Providing critical surgeries, essential medical supplies, and local clinics to vulnerable families.',
                'target_amount'   => 500000,
                'raised_amount'   => 120000,
                'status'          => 'active',
                'end_date'        => $now->copy()->addMonths(3),
                'image'           => 'https://images.unsplash.com/photo-1584515933487-779824d29309?w=600&q=80',
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'user_id'         => $userId,
                'organization_id' => $orgId,
                'title'           => 'Pure Water Initiative',
                'description'     => 'Installing water filtration systems and digging clean water wells for remote villages.',
                'target_amount'   => 350000,
                'raised_amount'   => 85000,
                'status'          => 'active',
                'end_date'        => $now->copy()->addMonths(4),
                'image'           => 'https://images.unsplash.com/photo-1541544537156-7627a7a4aa1c?w=600&q=80',
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'user_id'         => $userId,
                'organization_id' => $orgId,
                'title'           => 'Children Education Fund',
                'description'     => 'Sending underprivileged children to school by covering tuition, books, and uniforms.',
                'target_amount'   => 200000,
                'raised_amount'   => 67000,
                'status'          => 'active',
                'end_date'        => $now->copy()->addMonths(6),
                'image'           => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=600&q=80',
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'user_id'         => $userId,
                'organization_id' => $orgId,
                'title'           => 'Flood Relief Pakistan',
                'description'     => 'Delivering food packages, tents, and medical kits to families displaced by devastating floods.',
                'target_amount'   => 450000,
                'raised_amount'   => 210000,
                'status'          => 'active',
                'end_date'        => $now->copy()->addMonths(2),
                'image'           => 'https://images.unsplash.com/photo-1547683905-f686c993aae5?w=600&q=80',
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'user_id'         => $userId,
                'organization_id' => $orgId,
                'title'           => 'Orphan Care Program',
                'description'     => 'Providing shelter, nutrition, education, and emotional support to orphaned children.',
                'target_amount'   => 300000,
                'raised_amount'   => 95000,
                'status'          => 'active',
                'end_date'        => $now->copy()->addMonths(5),
                'image'           => 'https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?w=600&q=80',
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'user_id'         => $userId,
                'organization_id' => $orgId,
                'title'           => 'Green Earth Tree Plantation',
                'description'     => 'Planting 100,000 trees across urban and rural areas to combat climate change.',
                'target_amount'   => 150000,
                'raised_amount'   => 42000,
                'status'          => 'active',
                'end_date'        => $now->copy()->addMonths(8),
                'image'           => 'https://images.unsplash.com/photo-1542601906897-ecd0d6a7ad73?w=600&q=80',
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
            [
                'user_id'         => $userId,
                'organization_id' => $orgId,
                'title'           => 'Elderly Home Support',
                'description'     => 'Funding meals, medicines, and companionship programs for abandoned senior citizens.',
                'target_amount'   => 180000,
                'raised_amount'   => 53000,
                'status'          => 'active',
                'end_date'        => $now->copy()->addMonths(4),
                'image'           => 'https://images.unsplash.com/photo-1516307365426-bea591f05011?w=600&q=80',
                'created_at'      => $now,
                'updated_at'      => $now,
            ],
        ]);
    }
}