<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Imports\SeoPartnersImport;
use App\Models\PartnerCategory;
use Excel;
use App\Imports\SeoDataImport;
class ExcelImportController extends Controller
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
        return view('seo_data_import.index',compact('cat_id','categories'));
    }


    public function import(Request $request)
    {
        // Validate the uploaded file
        $request->validate([
            'file' => 'required|mimes:xlsx,xls',
        ]);

        /*
            // Get the uploaded file
            $file = $request->file('file');
            // Process the Excel file
            Excel::import(new SeoDataImport, $file);
        */

        Excel::import(new SeoDataImport, $request->file('file')->store('files'));

        return redirect()->back()->with('success', 'Excel file imported successfully!');

    }
}
