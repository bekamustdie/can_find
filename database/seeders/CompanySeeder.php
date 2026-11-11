<?php

namespace Database\Seeders;

use App\Models\Company;
use Illuminate\Database\Seeder;

/**
 * Reference data: real drink makers / vending machine operators.
 * Safe to run in any environment and re-run (upsert by slug).
 */
class CompanySeeder extends Seeder
{
    public const COMPANIES = [
        'suntory' => ['Suntory', 'サントリー'],
        'coca_cola' => ['Coca-Cola', 'コカ・コーラ'],
        'kirin' => ['Kirin', 'キリン'],
        'asahi' => ['Asahi', 'アサヒ飲料'],
        'ito_en' => ['Ito En', '伊藤園'],
        'dydo' => ['DyDo', 'ダイドードリンコ'],
        'otsuka' => ['Otsuka', '大塚製薬'],
        'pokka_sapporo' => ['Pokka Sapporo', 'ポッカサッポロ'],
    ];

    public function run(): void
    {
        foreach (self::COMPANIES as $slug => [$nameEn, $nameJa]) {
            Company::updateOrCreate(['slug' => $slug], [
                'name_en' => $nameEn,
                'name_ja' => $nameJa,
            ]);
        }
    }
}
