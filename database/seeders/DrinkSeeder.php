<?php

namespace Database\Seeders;

use App\Enums\DrinkStatus;
use App\Models\Company;
use App\Models\Drink;
use Illuminate\Database\Seeder;

/**
 * Reference data: a starter catalog of popular vending machine drinks.
 * No prices here: prices belong to a specific machine (machine_drinks).
 * JAN codes are left empty on purpose; add them from real packaging later.
 */
class DrinkSeeder extends Seeder
{
    /**
     * company slug => [name_ja, name_en, volume_ml, container, category]
     */
    private const DRINKS = [
        'suntory' => [
            ['伊右衛門', 'Iyemon Green Tea', 525, 'pet', 'tea'],
            ['BOSS レインボーマウンテンブレンド', 'BOSS Rainbow Mountain Blend', 185, 'can', 'coffee'],
            ['BOSS 贅沢微糖', 'BOSS Zeitaku Bitou', 185, 'can', 'coffee'],
            ['サントリー天然水', 'Suntory Tennensui Water', 550, 'pet', 'water'],
            ['C.C.レモン', 'C.C. Lemon', 500, 'pet', 'soda'],
            ['GREEN DA・KA・RA', 'Green Dakara', 600, 'pet', 'sports'],
            ['ペプシ', 'Pepsi', 490, 'pet', 'soda'],
            ['なっちゃん オレンジ', 'Nacchan Orange', 425, 'pet', 'juice'],
        ],
        'coca_cola' => [
            ['コカ・コーラ', 'Coca-Cola', 500, 'pet', 'soda'],
            ['ジョージア エメラルドマウンテンブレンド', 'Georgia Emerald Mountain Blend', 185, 'can', 'coffee'],
            ['綾鷹', 'Ayataka Green Tea', 525, 'pet', 'tea'],
            ['い・ろ・は・す 天然水', 'I LOHAS Water', 555, 'pet', 'water'],
            ['アクエリアス', 'Aquarius', 500, 'pet', 'sports'],
            ['爽健美茶', 'Sokenbicha', 600, 'pet', 'tea'],
            ['ファンタ グレープ', 'Fanta Grape', 500, 'pet', 'soda'],
            ['ミニッツメイド オレンジ', 'Minute Maid Orange', 350, 'pet', 'juice'],
        ],
        'kirin' => [
            ['午後の紅茶 ストレートティー', 'Gogo no Kocha Straight Tea', 500, 'pet', 'tea'],
            ['午後の紅茶 ミルクティー', 'Gogo no Kocha Milk Tea', 500, 'pet', 'tea'],
            ['生茶', 'Nama-cha Green Tea', 525, 'pet', 'tea'],
            ['FIRE 挽きたて微糖', 'FIRE Hikitate Bitou', 185, 'can', 'coffee'],
            ['キリンレモン', 'Kirin Lemon', 500, 'pet', 'soda'],
            ['アルカリイオンの水', 'Alkali Ion Water', 500, 'pet', 'water'],
        ],
        'asahi' => [
            ['三ツ矢サイダー', 'Mitsuya Cider', 500, 'pet', 'soda'],
            ['ワンダ モーニングショット', 'WONDA Morning Shot', 185, 'can', 'coffee'],
            ['十六茶', 'Juroku-cha', 630, 'pet', 'tea'],
            ['カルピスウォーター', 'Calpis Water', 500, 'pet', 'juice'],
            ['おいしい水 天然水', 'Oishii Mizu Water', 600, 'pet', 'water'],
            ['ウィルキンソン タンサン', 'Wilkinson Tansan', 500, 'pet', 'soda'],
        ],
        'ito_en' => [
            ['お〜いお茶 緑茶', 'Oi Ocha Green Tea', 525, 'pet', 'tea'],
            ['健康ミネラルむぎ茶', 'Kenko Mineral Mugicha', 600, 'pet', 'tea'],
            ['TULLY\'S COFFEE BARISTA\'S BLACK', 'Tully\'s Coffee Barista\'s Black', 390, 'can', 'coffee'],
        ],
        'dydo' => [
            ['ダイドーブレンド オリジナル', 'DyDo Blend Original', 185, 'can', 'coffee'],
            ['ダイドーブレンド 微糖', 'DyDo Blend Bitou', 185, 'can', 'coffee'],
            ['miu 天然水', 'miu Water', 550, 'pet', 'water'],
        ],
        'otsuka' => [
            ['ポカリスエット', 'Pocari Sweat', 500, 'pet', 'sports'],
            ['オロナミンC', 'Oronamin C', 120, 'bottle', 'energy'],
        ],
        'pokka_sapporo' => [
            ['キレートレモン', 'Kireto Lemon', 155, 'bottle', 'juice'],
            ['じっくりコトコト コーンポタージュ', 'Jikkuri Kotokoto Corn Potage', 185, 'can', 'soup'],
        ],
    ];

    public function run(): void
    {
        $companies = Company::pluck('id', 'slug');

        foreach (self::DRINKS as $slug => $drinks) {
            foreach ($drinks as [$nameJa, $nameEn, $volume, $container, $category]) {
                Drink::updateOrCreate(
                    ['company_id' => $companies[$slug], 'name_ja' => $nameJa, 'volume_ml' => $volume],
                    [
                        'name_en' => $nameEn,
                        'container' => $container,
                        'category' => $category,
                        'status' => DrinkStatus::Approved,
                    ],
                );
            }
        }
    }
}
