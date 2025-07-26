<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Imports\SeoPartnersImport;
use App\Models\PartnerCategory;
use Excel;
use Illuminate\Support\Facades\Log;
class SeoNonRegisterPartnersController extends Controller
{
    public function index()
    {
        $searchCategory = null;
        $cat_id = null;
        $categoryname = null;
        $cityname = null;
        // Category ko handle karna
       
            $partner_category = PartnerCategory::where('name', $searchCategory)->first();
            if ($partner_category) {
                $cat_id = $partner_category->id;
            }
            $categories = \DB::table('partner_categories')->orderBy('name', 'asc')->where('status', 1)->get();
            if (app('router')->getRoutes()->match(app('request')->create(url()->previous()))->getName() == "checkout" || app('router')->getRoutes()->match(app('request')->create(url()->previous()))->getName() == "cart") {
                session()->put('login_redirect_url', url()->previous());
            }

        return view('seo_data_import.non_register_partners_import',compact('cat_id','categories'));
    }


    // public function import(Request $request)
    // {
    //     // Validate the uploaded file
    //     $request->validate([
    //         'file' => 'required|mimes:xlsx,xls,csv',
    //     ]);

    //     Excel::import(new SeoPartnersImport,
    //         $request->file('file')->store('files'));

    //     return redirect()->back()->with('success', 'Partner Excel file imported successfully!');
    // }
 public function import(Request $request)
{
    Log::info('Import controller hit.');

    $request->validate([
        'file' => 'required|mimes:xlsx,xls,csv',
    ]);

    try {
        Excel::import(new SeoPartnersImport, $request->file('file'));
        Log::info('✅ Excel import completed.');
        return back()->with('success', 'File imported successfully!');
    } catch (\Throwable $e) {
        Log::error('❌ Excel import failed: ' . $e->getMessage());
        return back()->with('error', 'File import failed: ' . $e->getMessage());
    }
}




}
