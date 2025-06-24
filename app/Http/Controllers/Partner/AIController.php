<?php

namespace App\Http\Controllers\Partner;

use Image;
use App\Helper;
use Carbon\Carbon;
use App\Models\Setting;
use App\Models\Category;
use App\Models\NewCategory;
use App\Models\NewSubCategory;
use App\Models\PartnerCategory;
use Illuminate\Http\Request;
use DataTables,Validator,Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\RequestedCategory;
use App\Models\RequestedSubcategory;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\Controller;

class AIController extends Controller
{
    public function index(Request $request){    
        return view('partner.ai.index');
    }
}
