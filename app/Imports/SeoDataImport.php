<?php
namespace App\Imports;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\WithChunkReading;

class SeoDataImport implements ToCollection, WithHeadingRow, SkipsEmptyRows, WithChunkReading
{
    public function collection(Collection $rows)
    {
         set_time_limit(36000); // Set maximum execution time to 10 hours
        ini_set('memory_limit', '1024M'); // Increase memory limit to 1GB

        foreach ($rows as $row) {

            $city = $row['city'] ?? null;
            $searchVol = $row['search_vol'] ?? null;

            if ($city && $searchVol) {
                $updated = DB::table('seo_cities_categories')
                    ->where('city', $city)
                    ->where('url', 'like', 'https://getfineme.com/de-AT/friseure%')
                    ->update(['search_vol' => $searchVol]);

                if (!$updated) {
                    Log::warning("No match for update — City: {$city}, URL starts with: /de-AT/friseure");
                }
            } else {
                Log::warning("Missing city or search_vol. City: {$city}, SearchVol: {$searchVol}");
            }
        }
    }

    public function chunkSize(): int
    {
        return 500; // you can try 1000 too if memory allows
    }
}
