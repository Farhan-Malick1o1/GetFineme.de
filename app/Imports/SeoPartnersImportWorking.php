<?php

namespace App\Imports;

use App\Models\SeoNonRegisterPartners;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;

class SeoPartnersImport implements ToModel, WithHeadingRow, SkipsEmptyRows
{
    private $googleMapsApiKey = 'AIzaSyBkG1IXIbkNJQjRCw7tin-wJXMPAbnMT_E'; // Replace with your actual API key

    public function model(array $row)
    {
        // Increase execution time and memory limit
        set_time_limit(7200); // Set maximum execution time to 120 minutes
        ini_set('memory_limit', '1024M'); // Increase memory limit to 512MB

        try {
            $name = $row['name'] ?? null;
            $address = $row['address'] ?? null;
            $phone = $row['phone'] ?? null;
            $website = $row['website'] ?? null;
            $total_reviews = $row['total_reviews'] ?? null;
            $rating = $row['rating'] ?? null;
            $hours = $row['hours'] ?? null;
            $city = $row['city'] ?? null;
            $category = $row['category'] ?? null;
            $zip_code = ''; // if not provided in file
            $latitude = null;
            $longitude = null;
            $image_url = $row['image_urls'] ?? null; // Correct field name based on Excel file

            $street_address = '';
            $city_breadcrumb = '';
            $slug = '';
            $super_category_id = 2; // Static value
            $main_category_name = 'Friseure'; // Static value

            // Create slug from name
            if ($name) {
                $slug = strtolower(trim($name));
                $slug = str_replace(['ä','Ä','ö','Ö','ü','Ü','ß'], ['ae','ae','oe','oe','ue','ue','ss'], $slug);
                $slug = preg_replace('/[^a-z0-9]+/i', '-', $slug);
                $slug = trim($slug, '-');
            }

            if ($city) {
                $city_breadcrumb = strtolower(str_replace(['ä','Ä','ö','Ö','ü','Ü','ß'], ['ae','ae','oe','oe','ue','ue','ss'], $city));
            }

            // Format phone (remove spaces)
            $phone = $phone ? preg_replace('/\s+/', '', $phone) : null;

            // Format URL
            $partner_new_url = implode('/', array_filter([$slug, $zip_code, $city_breadcrumb]));

            // Fetch latitude and longitude if null
            if (!$latitude && !$longitude && $address) {
                $geoData = $this->getCoordinatesFromAddress($address);
                $latitude = $geoData['lat'] ?? null;
                $longitude = $geoData['lng'] ?? null;
            }

            // Check existing
            $alreadyExists = null;
            if ($phone) {
                $alreadyExists = SeoNonRegisterPartners::where('phone_number', $phone)->first();
            }

            if (!$alreadyExists && $name) {
                return new SeoNonRegisterPartners([
                    'username' => $name,
                    'slug' => $slug,
                    'address' => $address,
                    'city' => $city,
                    'city_breadcrumb' => $city_breadcrumb,
                    'phone_number' => $phone,
                    'hours' => $hours,
                    'average_ratings' => $rating,
                    'total_reviews' => $total_reviews,
                    'website' => $website,
                    'category' => $category,
                    'zip_code' => $zip_code,
                    'main_category_name' => $main_category_name,
                    'main_category_id' => $super_category_id,
                    'partner_new_url' => $partner_new_url,
                    'street_address' => $street_address,
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                    'image_url' => $image_url, // Correct field name
                ]);
               
            }

        } catch (\Exception $e) {
            Log::error('SEO Import Error', [
                'row' => $row,
                'message' => $e->getMessage(),
            ]);
        }
    }

    public function startRow(): int
    {
        return 2;
    }

    private function getCoordinatesFromAddress(string $address): array
    {
        try {
            $url = 'https://maps.googleapis.com/maps/api/geocode/json?address=' . urlencode($address) . '&key=' . $this->googleMapsApiKey;
            $response = file_get_contents($url);
            $data = json_decode($response, true);

            // Log::info('Google Maps API Response', ['response' => $data]);

            if ($data['status'] === 'OK') {
                return [
                    'lat' => $data['results'][0]['geometry']['location']['lat'],
                    'lng' => $data['results'][0]['geometry']['location']['lng'],
                ];
            }
        } catch (\Exception $e) {
            Log::error('Google Maps API Error', [
                'address' => $address,
                'message' => $e->getMessage(),
            ]);
        }

        return [];
    }
}