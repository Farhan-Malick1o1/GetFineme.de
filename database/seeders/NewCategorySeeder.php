<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\NewCategory;
use App\Models\NewSubCategory;

class NewCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $categories = [
            'Kosmetik' => [
                'Gesichts- & Körperbehandlungen',
                'Wimpernbehandlungen',
                'Augenbrauenbehandlungen',
                'Kosmetische Beratung',
                'Permanent Make-Up',
                'Make-Up',
                'Medizinisch & Zahnmedizinisch',
                'Zahnaufhellung',
                'Tanning',
                'Unterspritzungen',
                'Kosmetikpakete',
                'Alle Behandlungen',
            ],
            'Männer' => [
                'Männerhaarschnitt',
                'Styling Men\'s',
                'Bartrasur & Pflege',
                'Haarentfernung',
                'Männernägel',
                'Männer-Gesichtsbehandlungen',
                'Männerpakete',
                'Alle Behandlungen',
            ],
            'Haare' => [
                'Frauenhaarschnitt',
                'Farbe, Tönung & Strähnen',
                'Styling',
                'Haarverlängerung',
                'Afro Beauty',
                'Haarkur & Pflege',
                'Kinderhaarschnitt',
                'Balayage',
                'Haarpakete',
                'Alle Behandlungen',
            ],
            'Nails' => [
                'Maniküre',
                'Nageldesign',
                'Pediküre',
                'Alle Behandlungen',
            ],
            'Haarentfernung' => [
                'Waxing',
                'Sugaring',
                'Dauerhafte Haarentfernung',
                'Alle Behandlungen',
            ],
            'Schulungen' => [
                'Permanent-Make-Up Schulungen',
                'Make-Up Schulungen',
                'Gesicht- & Körperbehandlung Schulung',
                'Wimpern & Augenbrauen Schulungen',
                'Haarentfernung Schulungen',
                'Nägel Schulungen',
                'Massage Schulungen',
                'Haar Schulungen',
                'Coaching',
                'Alle Behandlungen',
            ],
            'Hochzeit' => [
                'Braut-Styling',
                'Bräutigam-Styling',
                'Hochzeitspakete',
                'Alle Behandlungen',
            ],
        ];

        foreach ($categories as $categoryName => $subCategories) {
            // Create the main category
            $category = NewCategory::create(['category_name' => $categoryName]);

            // Create each subcategory under the main category
            foreach ($subCategories as $subCategoryName) {
                NewSubCategory::create([
                    'sub_category' => $subCategoryName,
                    'new_category_id' => $category->id,
                ]);
            }
        }
    }
}
