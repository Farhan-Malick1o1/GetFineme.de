<?php

namespace App\Http\Controllers\Partner;

use App\Http\Controllers\Controller;
use Excel;
use App\Imports\ServiceDataImport;
use Illuminate\Http\Request;

class ServiceImportController extends Controller
{
    public function index()
    {
        return view('partner.service.import_services');
    }


    public function import(Request $request)
    {
        // Validate the uploaded file
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv',
        ]);

        /*// Get the uploaded file
        $file = $request->file('file');

        // Process the Excel file
        Excel::import(new ServiceDataImport, $file);*/

        Excel::import(new ServiceDataImport, $request->file('file')->store('files'));

        return redirect()->back()->with('success', 'Excel file imported successfully!');

    }

}
