<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;

class SeoPartnersImport implements ToCollection, WithHeadingRow, SkipsEmptyRows
{
    public function collection(Collection $rows)
    {
        set_time_limit(36000);
        ini_set('memory_limit', '1024M');

        $inserted = 0;
        $skipped = 0;

        // Log file path
        $logFile = storage_path('logs/dataUploading.log');
        file_put_contents($logFile, "=== Data Import Started ===\n", FILE_APPEND);

        foreach ($rows as $row) {
            try {
                $name = $row['username'] ?? null;
                $address = $row['address'] ?? null;
                $phone = isset($row['phone_number']) ? preg_replace('/\s+/', '', $row['phone_number']) : null;
                $partner_new_url = $row['partner_new_url'] ?? null;

                // Required fields check
                if (!$name || !$phone || !$address || !$partner_new_url) {
                    $skipped++;
                    Log::info('⚠️ Skipped: Missing required fields.', $row->toArray());
                    file_put_contents($logFile, "⚠️ Skipped (Missing Required): " . json_encode($row) . "\n", FILE_APPEND);
                    continue;
                }

                // Duplicate phone_number check
                $exists = DB::table('seo_non_register_partners')
                    ->where('phone_number', $phone)
                    ->exists();

                if ($exists) {
                    $skipped++;
                    Log::info('⏭️ Skipped Duplicate (phone matched): ' . $phone);
                    file_put_contents($logFile, "⏭️ Skipped Duplicate: " . $phone . "\n", FILE_APPEND);
                    continue;
                }

                // Insert record
                DB::table('seo_non_register_partners')->insert([
                    'username' => $name,
                    'slug' => $row['slug'] ?? null,
                    'whatsapp_count' => 0,
                    'call_count' => 0,
                    'visit_count' => 0,
                    'impression_count' => 0,
                    'email' => $row['email'] ?? null,
                    'address' => $address,
                    'latitude' => $row['latitude'] ?? null,
                    'longitude' => $row['longitude'] ?? null,
                    'image_url' => $row['image_url'] ?? null,
                    'city' => $row['city'] ?? '',
                    'city_breadcrumb' => $row['city_breadcrumb'] ?? '',
                    'phone_number' => $phone,
                    'zip_code' => $row['zip_code'] ?? '',
                    'hours' => $row['hours'] ?? '',
                    'average_ratings' => $row['average_ratings'] ?? '',
                    'total_reviews' => $row['total_reviews'] ?? '',
                    'website' => $row['website'] ?? '',
                    'searched_query' => $row['searched_query'] ?? '',
                    'category' => $row['category'] ?? '',
                    'main_category_name' => $row['main_category_name'] ?? 'Friseure',
                    'main_category_id' => $row['main_category_id'] ?? 2,
                    'is_planity_partner' => $row['is_planity_partner'] ?? '',
                    'is_self_service_provider' => $row['is_self_service_provider'] ?? 0,
                    'street_address' => $row['street_address'] ?? '',
                    'google_phone_number' => $row['google_phone_number'] ?? '',
                    'google_website' => $row['google_website'] ?? '',
                    'google_complete_address' => $row['google_complete_address'] ?? '',
                    'google_city' => $row['google_city'] ?? '',
                    'google_street' => $row['google_street'] ?? '',
                    'google_zip_code' => $row['google_zip_code'] ?? '',
                    'partner_new_url' => $partner_new_url,
                    'is_verified_partner' => $row['is_verified_partner'] ?? 0,
                    'cover_photo' => $row['cover_photo'] ?? '',
                    'shop_name' => $row['shop_name'] ?? '',
                    'google_ratings' => $row['google_ratings'] ?? '',
                    'google_total_user_rate' => $row['google_total_user_rate'] ?? '',
                    'minimum_booking_price' => $row['minimum_booking_price'] ?? '',
                    'service_for' => $row['service_for'] ?? '',
                    'service_name' => $row['service_name'] ?? '',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $inserted++;
                file_put_contents($logFile, "✅ Inserted: $phone\n", FILE_APPEND);
            } catch (\Exception $e) {
                $skipped++;
                Log::error('❌ Import Error', [
                    'row' => $row->toArray(),
                    'error' => $e->getMessage(),
                ]);
                file_put_contents($logFile, "❌ Error: " . $e->getMessage() . " => " . json_encode($row) . "\n", FILE_APPEND);
            }
        }

        Log::info('✅ Import Summary', [
            'inserted' => $inserted,
            'skipped' => $skipped
        ]);

        file_put_contents($logFile, "\n=== Import Done ===\nInserted: $inserted\nSkipped: $skipped\n", FILE_APPEND);
    }
}
