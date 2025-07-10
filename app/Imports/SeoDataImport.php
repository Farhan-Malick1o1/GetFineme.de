<?php
namespace App\Imports;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\ToModel;
use App\Models\SeoCategories;

// class SeoDataImport implements ToCollection, WithHeadingRow, SkipsEmptyRows, WithChunkReading
// {
//     public function collection(Collection $rows)
//     {
//          set_time_limit(36000); // Set maximum execution time to 10 hours
//         ini_set('memory_limit', '1024M'); // Increase memory limit to 1GB

//         foreach ($rows as $row) {

//             $city = $row['city'] ?? null;
//             $searchVol = $row['search_vol'] ?? null;

//             if ($city && $searchVol) {
//                 $updated = DB::table('seo_cities_categories')
//                     ->where('city', $city)
//                     ->where('url', 'like', 'https://getfineme.com/nl-NL/barbier%')
//                     ->update(['search_vol' => $searchVol]);

//                 if (!$updated) {
//                     Log::warning("No match for update — City: {$city}, URL starts with: /nl-NL/barbier");
//                 }
//             } else {
//                 Log::warning("Missing city or search_vol. City: {$city}, SearchVol: {$searchVol}");
//             }
//         }
//     }


//     public function chunkSize(): int
//     {
//         return 500; // you can try 1000 too if memory allows
//     }
// }

class SeoDataImport implements ToModel , WithHeadingRow, SkipsEmptyRows
{
    /**
    * @param Collection $collection
    */
    /*public function collection(Collection $collection)
    {
        //
    }*/

    public function model(array $row)
    {
        // return new SeoCategories([
        //     'keyword' => $row['keyword'] ?? null,
        //     'city' => $row['city'] ?? null,
        //     'url' => $row['url'] ?? null,
        //     'category_id' => 8,
        //     'category_name' => "Barbier",
        //     'city_breadcrumb' => $row['city'] ?? null,
        //     'title_h1' => $row['title1'] ?? null, // Match Excel header exactly
        //     'meta_description' => $row['meta_description'] ?? null,
        //     'introduction' => $row['introduction'] ?? null,
        //     'title_h2' => $row['title2'] ?? null,
        //     'end_long_text' => $row['longform'] ?? null, // Match Excel header exactly
        // ]);

        return new SeoCategories([
            'keyword' => $row['keyword'] ?? null,
            'city' => $row['city'] ?? null,
            'url' => $row['url'] ?? null,
            'search_vol' => $row['searchvol'] ?? null,
            'category_id' => 8,
            'category_name' => "barbier",
            'city_breadcrumb' => $row['city'] ?? null,
            'title_h1' => $row['title1'] ?? null, // Match Excel header exactly
            'meta_description' => $row['meta_description'] ?? null,
            'introduction' => $row['introduction'] ?? null,
            'title_h2' => $row['title2'] ?? null,
            'end_long_text' => $row['longform'] ?? null, // Match Excel header exactly
        ]);
    }

    public function startRow(): int
    {
        return 2; // Skip the first row and start from the second row
    }
}
