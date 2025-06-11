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
                'value' => 15000
            ],
            [
                'alternative_code' => "A1",
                'criteria_code' => "C2",
                'value' => 15
            ],
            [
                'alternative_code' => "A1",
                'criteria_code' => "C3",
                'value' => 4.6
            ],
            [
                'alternative_code' => "A1",
                'criteria_code' => "C4",
                'value' => 4.1
            ],
            [
                'alternative_code' => "A1",
                'criteria_code' => "C5",
                'value' => 4
            ],
            [
                'alternative_code' => "A1",
                'criteria_code' => "C6",
                'value' => 4.8
            ],
        ]);
        DB::table('alternatives_evaluations')->insert([
            [
                'alternative_code' => "A2",
                'criteria_code' => "C1",
                'value' => 13000
            ],
            [
                'alternative_code' => "A2",
                'criteria_code' => "C2",
                'value' => 20
            ],
            [
                'alternative_code' => "A2",
                'criteria_code' => "C3",
                'value' => 4.2
            ],
            [
                'alternative_code' => "A2",
                'criteria_code' => "C4",
                'value' => 3.8
            ],
            [
                'alternative_code' => "A2",
                'criteria_code' => "C5",
                'value' => 3.5
            ],
            [
                'alternative_code' => "A2",
                'criteria_code' => "C6",
                'value' => 4.3
            ],
        ]);
        DB::table('alternatives_evaluations')->insert([
            [
                'alternative_code' => "A3",
                'criteria_code' => "C1",
                'value' => 18000
            ],
            [
                'alternative_code' => "A3",
                'criteria_code' => "C2",
                'value' => 10
            ],
            [
                'alternative_code' => "A3",
                'criteria_code' => "C3",
                'value' => 4
            ],
            [
                'alternative_code' => "A3",
                'criteria_code' => "C4",
                'value' => 3.9
            ],
            [
                'alternative_code' => "A3",
                'criteria_code' => "C5",
                'value' => 3.7
            ],
            [
                'alternative_code' => "A3",
                'criteria_code' => "C6",
                'value' => 4.1
            ],
        ]);
        DB::table('alternatives_evaluations')->insert([
            [
                'alternative_code' => "A4",
                'criteria_code' => "C1",
                'value' => 12000
            ],
            [
                'alternative_code' => "A4",
                'criteria_code' => "C2",
                'value' => 10
            ],
            [
                'alternative_code' => "A4",
                'criteria_code' => "C3",
                'value' => 4.8
            ],
            [
                'alternative_code' => "A4",
                'criteria_code' => "C4",
                'value' => 4.2
            ],
            [
                'alternative_code' => "A4",
                'criteria_code' => "C5",
                'value' => 4.1
            ],
            [
                'alternative_code' => "A4",
                'criteria_code' => "C6",
                'value' => 4.6
            ],
        ]);
    }
}
