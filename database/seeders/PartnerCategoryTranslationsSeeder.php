<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\PartnerCategory;

class PartnerCategoryTranslationsSeeder extends Seeder
{
    public function run()
    {
        $translations = [
            'barbier' => [
                'de-DE' => ['name' => 'Barbier', 'slug' => 'barbier'],
                'de-AT' => ['name' => 'Barbier', 'slug' => 'barbier'],
                'nl-NL' => ['name' => 'Barbier', 'slug' => 'barbier'],
                'de-CH' => ['name' => 'Barbier', 'slug' => 'barbier'],
                'fr-CH' => ['name' => 'Barbier', 'slug' => 'barbier'],
            ],
            'friseure' => [
                'de-DE' => ['name' => 'Friseur', 'slug' => 'friseur'],
                'de-AT' => ['name' => 'Friseur', 'slug' => 'friseur'],
                'nl-NL' => ['name' => 'Kapper', 'slug' => 'kapper'],
                'de-CH' => ['name' => 'Coiffeur', 'slug' => 'coiffeur'],
                'fr-CH' => ['name' => 'Coiffeur', 'slug' => 'coiffeur'],
            ],
            // Add more categories here...
        ];

        foreach ($translations as $catSlug => $langs) {
            $category = PartnerCategory::where('cat_slug', $catSlug)->first();
            if ($category) {
                $category->translations = $langs;
                $category->save();
            }
        }
    }
}
