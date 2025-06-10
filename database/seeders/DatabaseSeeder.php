<?php

namespace Database\Seeders;

use DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('criterias')->insert([
            'code' => "C1",
            'weight' => 0.236006051,
            'label' => "Harga (Rp)",
            'attribute' => 'cost'
        ]);
        DB::table('criterias')->insert([
            'code' => "C2",
            'weight' => 0.272314675,
            'label' => "Waktu Saji (menit)",
            'attribute' => 'cost'
        ]);

        DB::table('criterias')->insert([
            'code' => "C3",
            'weight' => 0.235294118,
            'label' => "Rasa (1-5)",
            'attribute' => 'benefit'
        ]);
        DB::table('criterias')->insert([
            'code' => "C4",
            'weight' => 0.176470588,
            'label' => "Porsi (1-5)",
            'attribute' => 'benefit'
        ]);
        DB::table('criterias')->insert([
            'code' => "C5",
            'weight' => 0.294117647,
            'label' => "Gizi (1-5)",
            'attribute' => 'benefit'
        ]);
        DB::table('criterias')->insert([
            'code' => "C6",
            'weight' => 0.294117647,
            'label' => "Kebersihan (1-5)",
            'attribute' => 'benefit'
        ]);

        DB::table('alternatives')->insert([
            [
                'code' => "A1",
                'label' => "Ayam Penyet"
            ],
            [
                'code' => "A2",
                'label' => "Nasgor Kantek"
            ],
            [
                'code' => "A3",
                'label' => "Nasgor Kawah"
            ],
            [
                'code' => "A4",
                'label' => "Ayam Keju Kawah"
            ],
        ]);

        DB::table('alternatives_evaluations')->insert([
            [
                'alternative_code' => "A1",
                'criteria_code' => "C1",
                'value' => 0.236006051
            ],
            [
                'alternative_code' => "A1",
                'criteria_code' => "C2",
                'value' => 0.210526316
            ],
            [
                'alternative_code' => "A1",
                'criteria_code' => "C3",
                'value' => 0.061497326
            ],
            [
                'alternative_code' => "A1",
                'criteria_code' => "C4",
                'value' => 0.045220588
            ],
            [
                'alternative_code' => "A1",
                'criteria_code' => "C5",
                'value' => 0.076893502
            ],
            [
                'alternative_code' => "A1",
                'criteria_code' => "C6",
                'value' => 0.079312624
            ],
        ]);
        DB::table('alternatives_evaluations')->insert([
            [
                'alternative_code' => "A2",
                'criteria_code' => "C1",
                'value' => 0.272314675
            ],
            [
                'alternative_code' => "A2",
                'criteria_code' => "C2",
                'value' => 0.157894737
            ],
            [
                'alternative_code' => "A2",
                'criteria_code' => "C3",
                'value' => 0.056149733
            ],
            [
                'alternative_code' => "A2",
                'criteria_code' => "C4",
                'value' => 0.041911765
            ],
            [
                'alternative_code' => "A2",
                'criteria_code' => "C5",
                'value' => 0.067281815
            ],
            [
                'alternative_code' => "A2",
                'criteria_code' => "C6",
                'value' => 0.071050892
            ],
        ]);
        DB::table('alternatives_evaluations')->insert([
            [
                'alternative_code' => "A3",
                'criteria_code' => "C1",
                'value' => 0.19667171
            ],
            [
                'alternative_code' => "A3",
                'criteria_code' => "C2",
                'value' => 0.315789474
            ],
            [
                'alternative_code' => "A3",
                'criteria_code' => "C3",
                'value' => 0.053475936
            ],
            [
                'alternative_code' => "A3",
                'criteria_code' => "C4",
                'value' => 0.043014706
            ],
            [
                'alternative_code' => "A3",
                'criteria_code' => "C5",
                'value' => 0.07112649
            ],
            [
                'alternative_code' => "A3",
                'criteria_code' => "C6",
                'value' => 0.0677462
            ],
        ]);
        DB::table('alternatives_evaluations')->insert([
            [
                'alternative_code' => "A4",
                'criteria_code' => "C1",
                'value' => 0.295007564
            ],
            [
                'alternative_code' => "A4",
                'criteria_code' => "C2",
                'value' => 0.315789474
            ],
            [
                'alternative_code' => "A4",
                'criteria_code' => "C3",
                'value' => 0.064171123
            ],
            [
                'alternative_code' => "A4",
                'criteria_code' => "C4",
                'value' => 0.046323529
            ],
            [
                'alternative_code' => "A4",
                'criteria_code' => "C5",
                'value' => 0.07881584
            ],
            [
                'alternative_code' => "A4",
                'criteria_code' => "C6",
                'value' => 0.076007931
            ],
        ]);
    }
}
