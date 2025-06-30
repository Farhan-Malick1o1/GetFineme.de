<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\WithChunkReading;

class SeoPartnersImport implements ToCollection, WithHeadingRow, SkipsEmptyRows, WithChunkReading
{
    private $googleMapsApiKey = 'AIzaSyBtNBCtByxGB7dXpzRuTwZBeidp0nxPwwA'; // Keep the API key here

    public function collection(Collection $rows)
    {
        set_time_limit(36000); // Set maximum execution time to 10 hours
        ini_set('memory_limit', '1024M'); // Increase memory limit to 1GB

        $batch = [];
        foreach ($rows as $row) {
            try {
                // Validate required fields early
                $name = $row['name'] ?? null;
                $address = $row['address'] ?? null;
                $phone = $row['phone'] ? preg_replace('/\s+/', '', $row['phone']) : null;

                if (!$name || !$phone || !$address) {
                    // Log::info('Skipping invalid row:', $row->toArray());
                    continue; // Skip invalid rows
                }

                // Check for duplicates
                if (DB::table('seo_non_register_partners')->where('phone_number', $phone)->exists()) {
                    // Log::info('Skipping duplicate row:', $row->toArray());
                    continue; // Skip duplicate entries
                }

                // Generate slug and city breadcrumb
                $slug = $this->slugify($name);
                $city = $row['city'] ?? '';
                $city_breadcrumb = $this->slugify($city);

                // Format partner URL
                $partner_new_url = implode('/', array_filter([$slug, '', $city_breadcrumb]));

                // Fetch latitude and longitude only if necessary
                $geoData = $this->getCoordinatesFromAddress($address);
                $latitude = $geoData['lat'] ?? null;
                $longitude = $geoData['lng'] ?? null;

                // Prepare batch data
                $batch[] = [
                    'username' => $name,
                    'slug' => $slug,
                    'address' => $address,
                    'city' => $city,
                    'city_breadcrumb' => $city_breadcrumb,
                    'phone_number' => $phone,
                    'hours' => $row['hours'] ?? '',
                    'average_ratings' => $row['rating'] ?? '',
                    'total_reviews' => $row['total_reviews'] ?? '',
                    'website' => $row['website'] ?? '',
                    'category' => $row['category'] ?? '',
                    'zip_code' => '',
                    'main_category_name' => 'Friseure',
                    'main_category_id' => 2,
                    'partner_new_url' => $partner_new_url,
                    'street_address' => '',
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                    'image_url' => $row['image_urls'] ?? '',
                ];

                // Log::info('Prepared batch data:', end($batch)); // Log the last added batch data

                // Insert batch every 100 rows
                if (count($batch) >= 500) {
                    DB::table('seo_non_register_partners')->insert($batch);
                    // Log::info('Inserted batch of 100 rows:', $batch);
                    $batch = []; // Reset batch
                }
            } catch (\Exception $e) {
                Log::error('SEO Import Error', [
                    'row' => $row->toArray(),
                    'message' => $e->getMessage(),
                ]);
            }
        }

        // Insert remaining rows
        if (!empty($batch)) {
            DB::table('seo_non_register_partners')->insert($batch);
            Log::info('Inserted remaining batch:', $batch);
        }
    }

    public function chunkSize(): int
    {
        return 500; // Process 100 rows at a time
    }

    private function slugify(string $value): string
    {
        $slug = strtolower(trim($value));
        $slug = str_replace(['ä', 'Ä', 'ö', 'Ö', 'ü', 'Ü', 'ß'], ['ae', 'ae', 'oe', 'oe', 'ue', 'ue', 'ss'], $slug);
        $slug = preg_replace('/[^a-z0-9]+/i', '-', $slug);
        return trim($slug, '-');
    }

    private function getCoordinatesFromAddress(string $address): array
    {
        try {
            $url = 'https://maps.googleapis.com/maps/api/geocode/json?address=' . urlencode($address) . '&key=' . $this->googleMapsApiKey;
            $response = file_get_contents($url);
            $data = json_decode($response, true);

            if ($data['status'] === 'OK') {
                return [
                    'lat' => $data['results'][0]['geometry']['location']['lat'],
                    'lng' => $data['results'][0]['geometry']['location']['lng'],
                ];
            } else {
                Log::warning('Geocode failed', ['address' => $address, 'response' => $data]);
            }
        } catch (\Exception $e) {
            Log::error('Google Maps API Error', [
                'address' => $address,
                'message' => $e->getMessage(),
            ]);
        }

        return ['lat' => null, 'lng' => null]; // Return null coordinates on failure
    }
}
