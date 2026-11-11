<?php

namespace Database\Seeders\Demo;

use App\Enums\Temperature;
use App\Models\Company;
use App\Models\Drink;
use App\Models\MachineDrink;
use App\Models\PriceHistory;
use App\Models\User;
use App\Models\VendingMachine;
use Database\Factories\VendingMachineFactory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;

/**
 * Fictional but realistic vending machines around Umeda (Osaka),
 * stocked with their operator's drinks, prices and a bit of price history.
 */
class DemoVendingMachineSeeder extends Seeder
{
    private const MACHINES = 40;

    private const RADIUS_M = 1000;

    /** Operator slug => weight. DyDo is Osaka-based, so it gets a big share. */
    private const OPERATOR_WEIGHTS = [
        'dydo' => 25,
        'coca_cola' => 25,
        'suntory' => 20,
        'kirin' => 10,
        'asahi' => 10,
        'ito_en' => 10,
    ];

    /** Partner brands that commonly appear in other operators' machines. */
    private const PARTNERS = ['otsuka', 'pokka_sapporo'];

    private const AREAS = ['梅田', '芝田', '茶屋町', '曽根崎', '角田町', '小松原町', '堂山町', '鶴野町'];

    private const LANDMARKS = [
        'コンビニの横', '駐車場の入口', 'ビルの1階エントランス', '歩道橋の下',
        '公園の入口', 'オフィスビルの休憩スペース', '地下街の通路', 'コインランドリーの前',
    ];

    public function run(): void
    {
        $companies = Company::pluck('id', 'slug');
        $drinksByCompany = Drink::all()->groupBy('company_id');
        $partnerDrinks = Drink::whereIn('company_id', $companies->only(self::PARTNERS))->get();
        $users = User::pluck('id');

        for ($i = 0; $i < self::MACHINES; $i++) {
            $operatorSlug = $this->weightedOperator();
            $isIndoor = fake()->boolean(25);

            $machine = VendingMachine::factory()
                ->near(VendingMachineFactory::UMEDA_LAT, VendingMachineFactory::UMEDA_LNG, self::RADIUS_M)
                ->create([
                    'company_id' => $companies[$operatorSlug],
                    'address' => '大阪府大阪市北区'.fake()->randomElement(self::AREAS),
                    'landmark' => $isIndoor ? fake()->randomElement(['ビルの1階エントランス', 'オフィスビルの休憩スペース', '地下街の通路']) : fake()->randomElement(self::LANDMARKS),
                    'is_indoor' => $isIndoor,
                    'created_by' => $users->random(),
                ]);

            $ownDrinks = $drinksByCompany->get($companies[$operatorSlug], collect())->shuffle();
            $stock = $ownDrinks->take(fake()->numberBetween(max(3, $ownDrinks->count() - 3), $ownDrinks->count()))
                ->concat($partnerDrinks->shuffle()->take(fake()->numberBetween(0, 2)));

            $this->stockMachine($machine, $stock, $operatorSlug === 'dydo');
        }
    }

    /**
     * @param  Collection<int, Drink>  $drinks
     */
    private function stockMachine(VendingMachine $machine, Collection $drinks, bool $isDiscountOperator): void
    {
        foreach ($drinks as $drink) {
            $price = $this->priceFor($drink, $isDiscountOperator);
            $lastSeen = fake()->dateTimeBetween('-30 days');

            $machineDrink = MachineDrink::create([
                'vending_machine_id' => $machine->id,
                'drink_id' => $drink->id,
                'price_yen' => $price,
                'temperature' => $this->temperatureFor($drink),
                'is_available' => fake()->boolean(92),
                'last_seen_at' => $lastSeen,
            ]);

            // Some drinks got more expensive over the last year.
            if (fake()->boolean(30)) {
                PriceHistory::create([
                    'machine_drink_id' => $machineDrink->id,
                    'price_yen' => $price - 10,
                    'observed_at' => fake()->dateTimeBetween('-12 months', '-4 months'),
                ]);
            }

            PriceHistory::create([
                'machine_drink_id' => $machineDrink->id,
                'price_yen' => $price,
                'observed_at' => $lastSeen,
            ]);
        }
    }

    private function priceFor(Drink $drink, bool $isDiscountOperator): int
    {
        $base = match (true) {
            $drink->container === 'can' && $drink->volume_ml <= 200 => 130,
            $drink->container === 'bottle' => 150,
            $drink->category === 'water' => 130,
            $drink->volume_ml <= 400 => 150,
            $drink->volume_ml >= 600 => 170,
            default => 160,
        };

        $price = $base + fake()->randomElement([-10, 0, 0, 0, 10]);

        return $isDiscountOperator ? $price - 10 : $price;
    }

    /**
     * Mid-October to March many machines switch coffee, soup and some tea to hot.
     */
    private function temperatureFor(Drink $drink): Temperature
    {
        $isHotSeason = in_array((int) now()->format('n'), [10, 11, 12, 1, 2, 3], true);

        $hot = match ($drink->category) {
            'soup' => true,
            'coffee' => $isHotSeason && fake()->boolean(70),
            'tea' => $isHotSeason && fake()->boolean(15),
            default => false,
        };

        return $hot ? Temperature::Hot : Temperature::Cold;
    }

    private function weightedOperator(): string
    {
        $roll = fake()->numberBetween(1, array_sum(self::OPERATOR_WEIGHTS));

        foreach (self::OPERATOR_WEIGHTS as $slug => $weight) {
            if (($roll -= $weight) <= 0) {
                return $slug;
            }
        }

        return array_key_first(self::OPERATOR_WEIGHTS);
    }
}
