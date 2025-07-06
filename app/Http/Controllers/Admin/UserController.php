<?php

namespace App\Http\Controllers\Admin;

use App\Events\NotificationMailSend;
use App\Http\Controllers\Controller;
use App\Models\Partner;
use App\Models\Plan;
use App\Models\SeoNonRegisterPartners;
use App\Models\Transaction;
use App\Models\User;
use App\Models\UserTransaction;
use App\Models\Withdrawal;
use App\Models\WithdrawalMethod;
use DB;
use App\Models\Employee;
use App\Models\LevelInfo;
use App\Models\AdminOwe;
use App\Notifications\UserNotification;
use Auth;
use Carbon\Carbon;
use DataTables;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Cart;
use App\Models\Product;
use App\Models\Schedule;
use App\Models\Address;
use App\Models\RescheduleBooking;
use App\Models\Review;
use App\Models\PortfolioImage;

class UserController extends Controller
{
    // allUser
    public function allCustomer(Request $request)
    {
        if ($request->ajax()) {
//            $data = User::select()->where('role_name', 'customer')->get();
            $data = User::select();
            $data->where('role_name', 'customer');
            //filter
            if (isset($request->status) && $request->status != "all") {
                $data->where('status', $request->status);
            }

            return DataTables::of($data)
                ->addIndexColumn()
                ->editColumn('name', function ($row) {

                    $image_path = asset("assets/logo/1673363216-21959-1.png");
                    if (isset($row->avatar) && $row->avatar !== null) {
                        $path = $row->avatar;
                        $photo_path = base_path() . '/public/' . $path;
                        //remove domain because of api added domain with path
                        $photo_path = str_replace(url('/'), '', $photo_path);
                        if (file_exists($photo_path)) {
                            $image_path = asset($path);
                        }
                    }

                    $html = '<div class="d-flex align-items-center">
                                <div class="symbol symbol-45px me-5">
                                    <img src="' . asset($image_path) . '" alt="' . $row->name . '" onerror="imageError(this)">
                                </div>
                                <div class="d-flex justify-content-start flex-column">
                                    <a href="#" class="text-dark fw-bolder text-hover-primary fs-6">' . $row->name . '</a>
                                    <span class="text-muted fw-bold text-muted d-block fs-7">' . $row->username . '</span>
                                </div>
                            </div>';
                    return $html;
                })
                ->editColumn('created_at', function ($row) {
                    $val = strftime('%d %B %Y', strtotime($row->created_at));
                    return $val;
                })
                ->editColumn('mobile', function ($row) {
                    $val = '' . $row->mobile ? $row->mobile : 'Null' . '';
                    return $val;
                })
                ->editColumn('status', function ($row) {
                    if($row->deleted_at){
                        $html = '<div class="badge badge-light-danger fw-bolder">' . __("Deleted") . '</div>';
                    }
                    else if ($row->status == 1) {
                        $html = '<div class="badge badge-light-success fw-bolder">' . __("Active") . '</div>';
                    } else if ($row->status == 2) {
                        $html = '<div class="badge badge-light-danger fw-bolder">' . __("Disable") . '</div>';
                    } else {
                        $html = '<div class="badge badge-light-danger fw-bolder">' . __("Inactive") . '</div>';
                    }

                    return $html;
                })
                ->editColumn('email_verified_at', function ($row) {
                    if ($row->email_verified_at == null) {
                        $html = '<a href="javascript:;" onclick="changeStatus(' . $row->id . ')" class="badge badge-light-danger fw-bolder">' . __("Unverified") . '</a>';
                    } else {
                        $html = '<a href="javascript:;" onclick="changeStatus(' . $row->id . ')" class="badge badge-light-success fw-bolder">' . __("Verified") . '</a>';
                    }

                    return $html;
                })
                ->addColumn('action', function ($row) {
                    if($row->deleted_at){
                        $delete_btn = ' <a href="javascript:;" onclick="restoreUser(' . $row->id . ')" class="btn btn-danger btn-sm">  ' . __('Restore') . '  </a>';
                    }else{
                        $delete_btn = ' <a href="javascript:;" onclick="deleteCustomer(' . $row->id . ')" class="btn btn-danger btn-sm">  ' . __('Delete') . '</a>';
                    }
                    $btn = '<div class="d-flex justify-content-end flex-shrink-0">
                    <a href="' . url('/admin/users/customer/details', $row->id) . '" class="btn btn-info btn-sm me-2">  ' . __('Details') . '  </a>
                    <a href="' . url('/admin/user/secret_login', $row->id) . '" target="_blank"  title="' . __('Secret Login') . '" class="btn btn-danger btn-sm me-1">
                        ' . __('Secret Login') . '
                        </a>
                        '.$delete_btn.'
                    </div>';

                    return $btn;
                })
                ->rawColumns(['action', 'name', 'status', 'email_verified_at'])
                ->make(true);
        }

        return view('admin.user.customers');
    }


   //
    
    public function seoPartners(Request $request){
        $seo_partners = User::where('role_name', 'partner')->get();
    } 
    public function allPartner(Request $request)
    {

        if ($request->ajax()) {

            $data = User::with(['partner_info', 'planSubscription'])
                ->where('role_name', 'partner');

            // Apply filter based on status
            if (isset($request->status) && $request->status != "all") {
                if ($request->status == 3) {
                    $data->whereHas('partner_info', function($query) {
                        $query->where('isPublished', 1);
                    });
                } else {
                    $data->whereHas('partner_info', function($query) use ($request) {
                        $query->where('is_verified_partner', $request->status);
                    });
                }
            }

            // Apply filter based on status
            if (isset($request->plan) && $request->plan != "all") {
                if ($request->plan > 2) {

                    $data->whereHas('planSubscription', function($query) use ($request) {
                        $query->where('plan_id', $request->plan);
                    });

                } else if($request->plan == 2 || $request->plan < 2){

                    $data->whereHas('planSubscription', function($query) {
                        $query->where('plan_id',null)->orWhere('plan_id',"");
                    });
                }
            }

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('checkbox', function ($row) {
                    $html = '<input type="checkbox" name="user_ids[]" class="user_ids selectItem" value="'.$row->id.'" />';
                    return $html;
                })
                ->editColumn('shop_name', function ($row) {
                    $image_path = asset("assets/logo/fineme_default_logo.png");

                    if (isset($row->avatar) && $row->avatar !== null) {
                        $path = $row->avatar;
                        $photo_path = base_path() . '/public/' . $path;
                        $photo_path = str_replace(url('/'), '', $photo_path);
                        if (file_exists($photo_path)) {
                            $image_path = asset($path);
                        }
                    } else if (isset($row->partner_info->cover_photo) && $row->partner_info->cover_photo !== null) {
                        $path = $row->partner_info->cover_photo;
                        $photo_path = base_path() . '/public/' . $path;
                        $photo_path = str_replace(url('/'), '', $photo_path);
                        if (file_exists($photo_path)) {
                            $image_path = asset($path);
                        }
                    }

                    $html = '<div class="d-flex align-items-center">
                    <div class="symbol symbol-45px me-5">
                        <img src="' . $image_path . '" onerror="imageError(this)">
                    </div>
                    <div class="d-flex justify-content-start flex-column">';
        
        if ($row->partner_info) {
            $html .= '<a href="' . url('salon/' . $row->partner_info->slug) . '" target="_blank" class="text-dark fw-bolder text-hover-primary fs-6">' . $row->partner_info->shop_name . '</a>';
        } else {
            $html .= '<span class="text-muted">No partner info available</span>';
        }
        
        $html .= '</div>
                </div>';
        return $html;
        
                })
                ->editColumn('created_at', function ($row) {
                    $val = strftime('%d %B %Y %H:%M:%S', strtotime($row->created_at));
                    return $val;
                })
                ->editColumn('active_plan', function ($row) {
                    if (isset($row->planSubscription->status) && $row->planSubscription->status == "captured") {
                        return '<div class="badge badge-light-success fw-bolder">' . $row->planSubscription->plan->name . '</div>';
                    } else {
                        return '<div class="badge badge-light-danger fw-bolder">' . __("Free") . '</div>';
                    }
                })
                ->rawColumns(['active_plan']) // This ensures the HTML is rendered correctly
                ->filterColumn('active_plan', function($query, $keyword) {
                    $query->whereHas('planSubscription.plan', function($query) use ($keyword) {
                        $query->where('name', 'like', "%{$keyword}%");
                    });
                })
                ->editColumn('status', function ($row) {
                    if ($row->deleted_at) {
                        $html = '<div class="badge badge-light-danger fw-bolder">' . __("Deleted") . '</div>';
                    } else if ($row->status == 1) {
                        $html = '<div class="badge badge-light-success fw-bolder">' . __("Verified") . '</div>';
                    } else if ($row->status == 2) {
                        $html = '<div class="badge badge-light-danger fw-bolder">' . __("Disable") . '</div>';
                    } else {
                        $html = '<div class="badge badge-light-danger fw-bolder">' . __("Unverified") . '</div>';
                    }

                    return $html;
                })
                ->editColumn('is_self_service_provider', function ($row) {
                    if ($row->is_self_service_provider == 1) {
                        $html = '<div class="badge badge-light-danger fw-bolder">' . __("Mobile") . '</div>';
                    } else {
                        $html = '<div class="badge badge-light-danger fw-bolder">' . __("Saloon") . '</div>';
                    }

                    return $html;
                })
                ->editColumn('isPublished', function ($row) {
                    // Check if partner_info is not null
                    if ($row->partner_info && $row->partner_info->isPublished) {
                        $html = '<div class="badge badge-light-success fw-bolder">' . __("Published") . '</div>';
                    } else {
                        $html = '<div class="badge badge-light-danger fw-bolder">' . __("Unpublished") . '</div>';
                    }
                
                    return $html;
                })
                
                ->editColumn('PARTNER_RECEIVED_PARCENTAGE', function ($row) {
                    if ($row->PARTNER_RECEIVED_PARCENTAGE > 0) {
                        return $row->PARTNER_RECEIVED_PARCENTAGE . '%';
                    } else {
                        return getOption('PARTNER_RECEIVED_PARCENTAGE') . '%';
                    }
                })
                ->editColumn('is_verified_partner', function ($row) {
                    if ($row->deleted_at) {
                        $html = '<div class="badge badge-light-danger fw-bolder">' . __("Deleted") . '</div>';
                    } else if ($row->is_verified_partner == 0) {
                        $html = '<span class="badge badge-light-warning fw-bolder">' . __("Waiting") . '</span>';
                    } else if ($row->is_verified_partner == 1) {
                        $html = '<span class="badge badge-light-success fw-bolder">' . __("Active") . '</span>';
                    } else if ($row->is_verified_partner == 2) {
                        $html = '<span class="badge badge-light-danger fw-bolder">' . __("Rejected") . '</span>';
                    } else {
                        $html = '<div class="d-flex justify-content-end flex-shrink-0">
                        <button data-id="' . $row->id . '" data-status="1" class="partnerStatusUpdate badge badge-light-success btn">' . __("Accept") . '</button>
                        <button data-id="' . $row->id . '" data-status="2" class="partnerStatusUpdate badge mx-2 badge-light-danger btn">' . __("Reject") . '</button>
                        </div>';
                    }

                    return $html;
                })
                ->editColumn('email_verified_at', function ($row) {
                    if ($row->email_verified_at == null) {
                        $html = '<a href="javascript:;" onclick="changeStatus(' . $row->id . ')" class="badge badge-light-danger fw-bolder">' . __("Unverified") . '</a>';
                    } else {
                        $html = '<a href="javascript:;" onclick="changeStatus(' . $row->id . ')" class="badge badge-light-success fw-bolder">' . __("Verified") . '</a>';
                    }

                    return $html;
                })

                ->addColumn('action', function ($row) {
                    $percentage = getOption('PARTNER_RECEIVED_PARCENTAGE');
                    if ($row->PARTNER_RECEIVED_PARCENTAGE > 0) {
                        $percentage = $row->PARTNER_RECEIVED_PARCENTAGE;
                    }
                    if($row->deleted_at){
                        $btn = '<div class="d-flex justify-content-end flex-shrink-0">
                        <a href="javascript:;" onclick="restoreUser(' . $row->id . ')" class="btn btn-danger btn-sm">  ' . __('Restore') . '  </a>
                    </div>';

                    }else{
                        $btn = '<div class="d-flex justify-content-end flex-shrink-0">
                        <a href="' . url('/admin/user/secret_login', $row->id) . '" target="_blank"  title="' . __('Secret Login') . '" class="btn btn-danger btn-sm me-1">
                        ' . __('Secret Login') . '
                        </a>

                         <a href="' . url('/admin/partner_plans', $row->id) . '" target="_blank"  title="' . __('Plans') . '" class="btn btn-warning btn-sm me-1">
                        ' . __('Plans') . '
                        </a>
                        <a href="javascript:;" data-id="' . $row->partner_id . '" data-note="' . $row->note . '"  class="btn btn-info btn-sm me-1 noteBtn">
                        ' . __('Note') . '
                        </a>
                        <a href="javascript:;" data-user_id="' . $row->id . '" data-percentage="' . $percentage . '"  class="btn btn-success btn-sm me-1 editBtn">
                        ' . __('Edit') . '
                        </a>
                        <a href="' . url('/admin/users/partner/details', $row->id) . '"  title="' . __('Details anzeigen') . '" class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm me-1">
                        <span class="svg-icon svg-icon svg-icon-2x"><!--begin::Svg Icon | path:/var/www/preview.keenthemes.com/metronic/releases/2021-05-14-112058/theme/html/demo2/dist/../src/media/svg/icons/General/Visible.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                            <rect x="0" y="0" width="24" height="24"/>
                            <path d="M3,12 C3,12 5.45454545,6 12,6 C16.9090909,6 21,12 21,12 C21,12 16.9090909,18 12,18 C5.45454545,18 3,12 3,12 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                            <path d="M12,15 C10.3431458,15 9,13.6568542 9,12 C9,10.3431458 10.3431458,9 12,9 C13.6568542,9 15,10.3431458 15,12 C15,13.6568542 13.6568542,15 12,15 Z" fill="#000000" opacity="0.3"/>
                        </g>
                        </svg><!--end::Svg Icon--></span>
                        </a>
                        <a href="javascript:;" onclick="deletePartner(' . $row->id . ')" class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm" title="' . __('Jetzt Löschen') . '">
                            <!--begin::Svg Icon | path: icons/duotune/general/gen027.svg-->
                            <span class="svg-icon svg-icon-3">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M5 9C5 8.44772 5.44772 8 6 8H18C18.5523 8 19 8.44772 19 9V18C19 19.6569 17.6569 21 16 21H8C6.34315 21 5 19.6569 5 18V9Z" fill="black"></path>
                                    <path opacity="0.5" d="M5 5C5 4.44772 5.44772 4 6 4H18C18.5523 4 19 4.44772 19 5V5C19 5.55228 18.5523 6 18 6H6C5.44772 6 5 5.55228 5 5V5Z" fill="black"></path>
                                    <path opacity="0.5" d="M9 4C9 3.44772 9.44772 3 10 3H14C14.5523 3 15 3.44772 15 4V4H9V4Z" fill="black"></path>
                                </svg>
                            </span>
                            <!--end::Svg Icon-->
                        </a>
                    </div>';
                    }
                    return $btn;
                })
                ->rawColumns(['combined', 'action', 'checkbox', 'active_plan','shop_name', 'status', 'is_self_service_provider', 'is_verified_partner', 'email_verified_at', 'isPublished', 'PARTNER_RECEIVED_PARCENTAGE'])
                ->make(true);
        }

        $plans = Plan::where('status',1)->get();
        return view('admin.user.partners',compact('plans'));
    }
    public function seoPartnersStats()
{
    $stats = DB::table('partners')
        ->join('users', 'partners.user_id', '=', 'users.id')
        ->leftJoin('addresses', 'users.address_id', '=', 'addresses.id')
        ->select(
            'partners.id as partner_id',
            'partners.shop_name as partner_name',
            'addresses.city',
            'addresses.country',
            'partners.impression_count as impressions',
            'partners.visit_count as visits',
            'partners.whatsapp_count',
            'partners.call_count'
        )
        ->orderBy('partners.id', 'desc')
        ->get();
        // dd($stats);

    return view('admin.seo.partners.stats', compact('stats'));
}



    //
    // public function seoAllPartner(Request $request)
    // {

    //     if ($request->ajax()) {
    //         $data = SeoNonRegisterPartners::select('id', 'username', 'phone_number', 'address', 'city', 'zip_code', 'is_self_service_provider', 'email');
    //         return DataTables::of($data)
    //             ->addIndexColumn()
    //             ->addColumn('checkbox', function ($row) {
    //                 return '<input type="checkbox" name="user_ids[]" class="user_ids selectItem" value="'.$row->id.'" />';
    //             })
    //             ->editColumn('username', fn($row) => $row->username)
    //             ->editColumn('phone_number', fn($row) => $row->phone_number ?? "")
    //             ->editColumn('address', fn($row) => $row->address ?? "")
    //             ->editColumn('city', fn($row) => $row->city ?? "")
    //             ->editColumn('zip_code', fn($row) => $row->zip_code ?? "")
    //             ->editColumn('is_self_service_provider', function ($row) {
    //                 $badgeClass = $row->is_self_service_provider == 1 ? 'badge-light-danger' : 'badge-light-success';
    //                 $partnerType = $row->is_self_service_provider == 1 ? __("Mobile") : __("Saloon");
    //                 return '<div class="badge '.$badgeClass.' fw-bolder">' . $partnerType . '</div>';
    //             })
    //             ->addColumn('action', function ($row) {
    //                 /*<a href="javascript:;" data-user_id="' . $row->id . '"  class="btn btn-warning btn-sm me-1 editBtn">
    //                 ' . __('Edit') . '
    //                 </a>*/
    //                 return '<div class="d-flex justify-content-end flex-shrink-0">

    //                         <a href="javascript:;" onclick="deleteSeoPartner(' . $row->id . ')" class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm" title="' . __('Jetzt Löschen') . '">
    //                             <span class="svg-icon svg-icon-3">
    //                                 <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
    //                                     <path d="M5 9C5 8.44772 5.44772 8 6 8H18C18.5523 8 19 8.44772 19 9V18C19 19.6569 17.6569 21 16 21H8C6.34315 21 5 19.6569 5 18V9Z" fill="black"></path>
    //                                     <path opacity="0.5" d="M5 5C5 4.44772 5.44772 4 6 4H18C18.5523 4 19 4.44772 19 5V5C19 5.55228 18.5523 6 18 6H6C5.44772 6 5 5.55228 5 5V5Z" fill="black"></path>
    //                                     <path opacity="0.5" d="M9 4C9 3.44772 9.44772 3 10 3H14C14.5523 3 15 3.44772 15 4V4H9V4Z" fill="black"></path>
    //                                 </svg>
    //                             </span>
    //                         </a>
    //                     </div>';
    //             })
    //             ->rawColumns(['action','checkbox', 'username','phone_number','address','city', 'zip_code', 'is_self_service_provider'])
    //             ->make(true);
    //     }

    //     return view('admin.seo_partners.partners');
    // }

    // public function seoAllPartner(Request $request)
    // {
    //     // Count missing phone numbers at the start
    //     $count = SeoNonRegisterPartners::whereNull('phone_number')->count();
    //     $count2 = SeoNonRegisterPartners::whereNotNull('phone_number')->count();
    
    //     if ($request->ajax()) {
    //         $data = SeoNonRegisterPartners::select('id', 'username', 'phone_number', 'address', 'city', 'zip_code', 'is_self_service_provider', 'email');
    
    //         return DataTables::of($data)
    //             ->addIndexColumn()
    //             ->addColumn('checkbox', function ($row) {
    //                 return '<input type="checkbox" name="user_ids[]" class="user_ids selectItem" value="'.$row->id.'" />';
    //             })
    //             ->editColumn('username', fn($row) => $row->username)
    //             ->editColumn('phone_number', fn($row) => $row->phone_number ?? "")
    //             ->editColumn('address', fn($row) => $row->address ?? "")
    //             ->editColumn('city', fn($row) => $row->city ?? "")
    //             ->editColumn('zip_code', fn($row) => $row->zip_code ?? "")
    //             ->editColumn('is_self_service_provider', function ($row) {
    //                 $badgeClass = $row->is_self_service_provider == 1 ? 'badge-light-danger' : 'badge-light-success';
    //                 $partnerType = $row->is_self_service_provider == 1 ? __("Mobile") : __("Saloon");
    //                 return '<div class="badge '.$badgeClass.' fw-bolder">' . $partnerType . '</div>';
    //             })
    //             ->addColumn('action', function ($row) {
    //                 return '<div class="d-flex justify-content-end flex-shrink-0">
    //                         <a href="javascript:;" onclick="deleteSeoPartner(' . $row->id . ')" class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm" title="' . __('Jetzt Löschen') . '">
    //                             <span class="svg-icon svg-icon-3">
    //                                 <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
    //                                     <path d="M5 9C5 8.44772 5.44772 8 6 8H18C18.5523 8 19 8.44772 19 9V18C19 19.6569 17.6569 21 16 21H8C6.34315 21 5 19.6569 5 18V9Z" fill="black"></path>
    //                                     <path opacity="0.5" d="M5 5C5 4.44772 5.44772 4 6 4H18C18.5523 4 19 4.44772 19 5V5C19 5.55228 18.5523 6 18 6H6C5.44772 6 5 5.55228 5 5V5Z" fill="black"></path>
    //                                     <path opacity="0.5" d="M9 4C9 3.44772 9.44772 3 10 3H14C14.5523 3 15 3.44772 15 4V4H9V4Z" fill="black"></path>
    //                                 </svg>
    //                             </span>
    //                         </a>
    //                     </div>';
    //             })
    //             ->rawColumns(['action','checkbox', 'username','phone_number','address','city', 'zip_code', 'is_self_service_provider'])
    //             ->make(true);
    //     }
    
    //     return view('admin.seo_partners.partners', compact('count','count2'));
    // }
    public function seoAllPartner(Request $request)
{
    // Count total missing and present phone numbers
    $count = SeoNonRegisterPartners::whereNull('phone_number')->count();
    $count2 = SeoNonRegisterPartners::whereNotNull('phone_number')->count();

    // Count mobile numbers (German mobile)
    $mobileCount = SeoNonRegisterPartners::whereNotNull('phone_number')
        ->where('phone_number', 'REGEXP', '^\+49(15|16|17)[0-9]{8}$')
        ->count();

    // Count landline numbers (German landline)
    $landlineCount = SeoNonRegisterPartners::whereNotNull('phone_number')
        ->where('phone_number', 'REGEXP', '^\+49(2[0-9]{1,4}|3[0-9]{1,4}|4[0-9]{1,4}|5[0-9]{1,4}|6[0-9]{1,4}|7[0-9]{1,4}|8[0-9]{1,4}|9[0-9]{1,4})[0-9]{6,8}$')
        ->count();

    if ($request->ajax()) {
        $data = SeoNonRegisterPartners::select('id', 'created_at', 'whatsapp_count', 'call_count', 'username', 'phone_number', 'address', 'city', 'zip_code', 'is_self_service_provider', 'email')->inRandomOrder();

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('checkbox', function ($row) {
                return '<input type="checkbox" name="user_ids[]" class="user_ids selectItem" value="'.$row->id.'" />';
            })
            ->editColumn('username', fn($row) => $row->username)
            ->editColumn('phone_number', fn($row) => $row->phone_number ?? "")
            ->editColumn('address', fn($row) => $row->address ?? "")
            ->editColumn('city', fn($row) => $row->city ?? "")
            ->editColumn('zip_code', fn($row) => $row->zip_code ?? "")
            ->editColumn('is_self_service_provider', function ($row) {
                $badgeClass = $row->is_self_service_provider == 1 ? 'badge-light-danger' : 'badge-light-success';
                $partnerType = $row->is_self_service_provider == 1 ? __("Mobile") : __("Saloon");
                return '<div class="badge '.$badgeClass.' fw-bolder">' . $partnerType . '</div>';
            })
            ->editColumn('created_at', function ($row) {
                return $row->created_at ? $row->created_at->format('d.m.Y H:i') : '';
            })
            ->addColumn('interaction', function ($row) {
                $whatsapp = (int) $row->whatsapp_count;
                $call = (int) $row->call_count;
                return $whatsapp + $call;
            })
            ->addColumn('action', function ($row) {
                return '<div class="d-flex justify-content-end flex-shrink-0">
                        <a href="javascript:;" onclick="deleteSeoPartner(' . $row->id . ')" class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm" title="' . __('Jetzt Löschen') . '">
                            <span class="svg-icon svg-icon-3">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M5 9C5 8.44772 5.44772 8 6 8H18C18.5523 8 19 8.44772 19 9V18C19 19.6569 17.6569 21 16 21H8C6.34315 21 5 19.6569 5 18V9Z" fill="black"></path>
                                    <path opacity="0.5" d="M5 5C5 4.44772 5.44772 4 6 4H18C18.5523 4 19 4.44772 19 5V5C19 5.55228 18.5523 6 18 6H6C5.44772 6 5 5.55228 5 5V5Z" fill="black"></path>
                                    <path opacity="0.5" d="M9 4C9 3.44772 9.44772 3 10 3H14C14.5523 3 15 3.44772 15 4V4H9V4Z" fill="black"></path>
                                </svg>
                            </span>
                        </a>
                    </div>';
            })
            ->rawColumns([
                'action', 'checkbox', 'username', 'phone_number',
                'address', 'city', 'zip_code', 'is_self_service_provider', 'interaction'
            ])
            ->make(true);
    }

    // Return view with counts
    return view('admin.seo_partners.partners', compact('count2', 'count', 'mobileCount', 'landlineCount'));
}

    
    public function seoAllPartnerAndNumbers(Request $request)
    {
        // Count of phone numbers which are null (missing numbers)
        $count = SeoNonRegisterPartners::whereNull('phone_number')->count();
    
        // Count of phone numbers which are not null
        $count2whereNotNull = SeoNonRegisterPartners::whereNotNull('phone_number')->count();
    
        // Count of mobile numbers (for German mobile numbers with the +49 prefix)
        $mobileCount = SeoNonRegisterPartners::whereNotNull('phone_number')
            ->where('phone_number', 'REGEXP', '^\+49(15|16|17)[0-9]{8}$')
            ->count();
    
        // Count of landline numbers (for German landline numbers with the +49 prefix)
        $landlineCount = SeoNonRegisterPartners::whereNotNull('phone_number')
            ->where('phone_number', 'REGEXP', '^\+49(2[0-9]{1,4}|3[0-9]{1,4}|4[0-9]{1,4}|5[0-9]{1,4}|6[0-9]{1,4}|7[0-9]{1,4}|8[0-9]{1,4}|9[0-9]{1,4})[0-9]{6,8}$')
            ->count();
    
        // Count of numbers that do not have the +49 prefix (missing the German country code)
        $countWithoutPlus49 = SeoNonRegisterPartners::whereNotNull('phone_number')
            ->where('phone_number', 'NOT LIKE', '+49%')
            ->count();
    
        // Count of phone numbers with invalid formats or other prefixes (non-German)
        // Query to count numbers that are not matching valid mobile or landline formats
        $otherInvalidNumbersCount = SeoNonRegisterPartners::whereNotNull('phone_number')
            ->whereRaw("phone_number NOT REGEXP '^\\\\+49(15|16|17)[0-9]{8}$'") // Excluding mobile numbers
            ->whereRaw("phone_number NOT REGEXP '^\\\\+49(2[0-9]{1,4}|3[0-9]{1,4}|4[0-9]{1,4}|5[0-9]{1,4}|6[0-9]{1,4}|7[0-9]{1,4}|8[0-9]{1,4}|9[0-9]{1,4})[0-9]{6,8}$'") // Excluding landline numbers
            ->count();
    
        // Count of missing phone numbers (with no phone number)
        $missingNumbersCount = SeoNonRegisterPartners::whereNull('phone_number')->count();
    
        // Count of phone numbers that are either incorrectly formatted or missing
        $otherInvalidAndMissingNumbersCount = SeoNonRegisterPartners::whereNotNull('phone_number')
            ->whereRaw("phone_number NOT REGEXP '^\\\\+49(15|16|17)[0-9]{8}$'") // Exclude mobile numbers
            ->whereRaw("phone_number NOT REGEXP '^\\\\+49(2[0-9]{1,4}|3[0-9]{1,4}|4[0-9]{1,4}|5[0-9]{1,4}|6[0-9]{1,4}|7[0-9]{1,4}|8[0-9]{1,4}|9[0-9]{1,4})[0-9]{6,8}$'") // Exclude landline numbers
            ->orWhereNull('phone_number')
            ->count();
    
        // Fetch the partners with valid mobile phone numbers
        $partnersWithMobile = SeoNonRegisterPartners::whereNotNull('phone_number')
            ->where('phone_number', 'REGEXP', '^\+49(15|16|17)[0-9]{8}$')
            ->select('username', 'phone_number')
            ->get();
    
        // Return the counts to the view
        return view('admin.seo_partners.seoAllPartnerAndNumbers', compact(
            'partnersWithMobile',
            'count', 
            'count2whereNotNull', 
            'mobileCount', 
            'landlineCount', 
            'countWithoutPlus49', 
            // 'otherInvalidNumbersCount',
            'missingNumbersCount', // Added this variable
            'otherInvalidAndMissingNumbersCount' // Added this variable
        ));
    }
    
    
    public function seoAllPartnerAndLandLineNumbers(Request $request)
    {
        // Retrieve all partners with phone numbers
        $partners = SeoNonRegisterPartners::whereNotNull('phone_number')
            ->select('username', 'phone_number')
        ->where('phone_number', 'REGEXP', '^\+49(2[0-9]{1,4}|3[0-9]{1,4}|4[0-9]{1,4}|5[0-9]{1,4}|6[0-9]{1,4}|7[0-9]{1,4}|8[0-9]{1,4}|9[0-9]{1,4})[0-9]{6,8}$')
            ->get();

        // Count mobile numbers with the specified pattern
        $LandlineCount = SeoNonRegisterPartners::whereNotNull('phone_number')
        ->where('phone_number', 'REGEXP', '^\+49(2[0-9]{1,4}|3[0-9]{1,4}|4[0-9]{1,4}|5[0-9]{1,4}|6[0-9]{1,4}|7[0-9]{1,4}|8[0-9]{1,4}|9[0-9]{1,4})[0-9]{6,8}$')
        ->count();

        return view('admin.seo_partners.seoAllPartnerAndLandLineNumbers', compact('partners', 'LandlineCount'));
    }
    // public function registeredPartnerNumbers(Request $request)
    // {

    //     return view('admin.seo_partners.registeredPartnerNumbers', compact());
    // }


    /* public function allPartner(Request $request)
     {

         if ($request->ajax()) {
             //$data = User::with('partner_info','planSubscription')->where('role_name','partner')->get();
             $data = User::join('partners', 'partners.user_id', '=', 'users.id')
                 ->select(['users.*', 'partners.id as partner_id', 'partners.shop_name','partners.slug','partners.cover_photo', 'partners.note','partners.isPublished','partners.is_self_service_provider'])
                 ->orderBy('partners.id', 'DESC');
             //filter
             if (isset($request->status) && $request->status != "all") {
                 if ($request->status == 3) {
                     $data->where('partners.isPublished', 1);
                 } else {
                     $data->where('is_verified_partner', $request->status);
                 }
             }

             return DataTables::of($data)
                 ->addIndexColumn()
                 ->editColumn('checkbox', function ($row) {
                     $html   =   '<input type="checkbox" name="user_ids[]" class="user_ids selectItem" value="'.$row->id.'" />';
                     return $html;
                 })
 //             ->addColumn('checkbox', '<input type="checkbox" name="user_ids[]" class="user_ids selectItem" value="'.$row->id.'" />')

                 //     ->addColumn('combined', function($row) {
 //                    // Combining the index and a checkbox
 //                    return '<div>
 //                        <input type="checkbox" name="user_ids[]" class="user_ids selectItem" value="'.$row->id.'" />
 //                        <span class="index-span"></span>
 //                    </div>';
 //                })
                 ->editColumn('shop_name', function ($row) {

                     $image_path = asset("assets/logo/fineme_default_logo.png");

                     if (isset($row->avatar) && $row->avatar !== null) {
                         $path = $row->avatar;
                         $photo_path = base_path() . '/public/' . $path;
                         //remove domain because of api added domain with path
                         $photo_path = str_replace(url('/'), '', $photo_path);
                         if (file_exists($photo_path)) {
                             $image_path = asset($path);
                         }
                     }
                     else if (isset($row->partner->cover_photo) && $row->partner->cover_photo !== null) {
                         $path = $row->partner->cover_photo;
                         $photo_path = base_path() . '/public/' . $path;
                         //remove domain because of api added domain with path
                         $photo_path = str_replace(url('/'), '', $photo_path);
                         if (file_exists($photo_path)) {
                             $image_path = asset($path);
                         }
                     }

                     $html   =   '<div class="d-flex align-items-center">
                                     <div class="symbol symbol-45px me-5">
                                         <img src="' . $image_path . '" onerror="imageError(this)">
                                     </div>
                                     <div class="d-flex justify-content-start flex-column">
                                         <a href="' . url('salon/' . $row->slug) . '" target="_blank" class="text-dark fw-bolder text-hover-primary fs-6">' . $row->shop_name . '</a>

                                     </div>
                                 </div>';
                     return $html;

                 })
                 ->editColumn('created_at', function ($row) {
                     $val = strftime('%d %B %Y %H:%M:%S', strtotime($row->created_at));
                     return $val;
                 })
                 ->editColumn('status', function ($row) {
                     if($row->deleted_at){
                         $html = '<div class="badge badge-light-danger fw-bolder">' . __("Deleted") . '</div>';
                     }
                     else if ($row->status == 1) {
                         $html = '<div class="badge badge-light-success fw-bolder">' . __("Verified") . '</div>';
                     } else if ($row->status == 2) {
                         $html = '<div class="badge badge-light-danger fw-bolder">' . __("Disable") . '</div>';
                     } else {
                         $html = '<div class="badge badge-light-danger fw-bolder">' . __("Unverified") . '</div>';
                     }

                     return $html;
                 })
                 ->editColumn('is_self_service_provider', function ($row) {

                     if($row->is_self_service_provider==1){
                         $html = '<div class="badge badge-light-danger fw-bolder">' . __("Mobile") . ' </div>';
                     }else {
                         $html = '<div class="badge badge-light-danger fw-bolder">' . __("Saloon") . '</div>';
                     }

                     return $html;
                 })

                 ->editColumn('isPublished', function ($row) {
                     if($row->isPublished){
                         $html = '<div class="badge badge-light-success fw-bolder">' . __("Published") . '</div>';
                     } else {
                         $html = '<div class="badge badge-light-danger fw-bolder">' . __("Unpublised") . '</div>';
                     }

                     return $html;
                 })
                 ->editColumn('PARTNER_RECEIVED_PARCENTAGE', function ($row) {
                     if ($row->PARTNER_RECEIVED_PARCENTAGE > 0) {
                         return $row->PARTNER_RECEIVED_PARCENTAGE . '%';
                     } else {
                         return getOption('PARTNER_RECEIVED_PARCENTAGE') . '%';
                     }
                 })
                 ->editColumn('is_verified_partner', function ($row) {
                     if($row->deleted_at){
                         $html = '<div class="badge badge-light-danger fw-bolder">' . __("Deleted") . '</div>';
                     }
                     else if ($row->is_verified_partner == 0) {
                         $html = '<span class="badge badge-light-warning fw-bolder">' . __("Waiting") . '</span>';
                     }
                     else if ($row->is_verified_partner == 1) {
                         $html = '<span class="badge badge-light-success fw-bolder">' . __("Active") . '</span>';
                     } else if ($row->is_verified_partner == 2) {
                         $html = '<span  class="badge badge-light-danger fw-bolder">' . __("Rejected") . '</span>';
                     } else {
                         $html = '<div class="d-flex justify-content-end flex-shrink-0">
                             <button data-id="' . $row->id . '" data-status="1" class="partnerStatusUpdate badge badge-light-success btn">' . __("Accept") . '</button>
                             <button data-id="' . $row->id . '" data-status="2" class="partnerStatusUpdate badge mx-2 badge-light-danger btn">' . __("Reject") . '</button>
                             </div>';
                     }

                     return $html;
                 })
                 ->editColumn('email_verified_at', function ($row) {
                     if ($row->email_verified_at == null) {
                         $html = '<a href="javascript:;" onclick="changeStatus(' . $row->id . ')" class="badge badge-light-danger fw-bolder">' . __("Unverified") . '</a>';
                     } else {
                         $html = '<a href="javascript:;" onclick="changeStatus(' . $row->id . ')" class="badge badge-light-success fw-bolder">' . __("Verified") . '</a>';
                     }

                     return $html;
                 })
                 ->addColumn('action', function ($row) {
                     $percentage = getOption('PARTNER_RECEIVED_PARCENTAGE');
                     if ($row->PARTNER_RECEIVED_PARCENTAGE > 0) {
                         $percentage = $row->PARTNER_RECEIVED_PARCENTAGE;
                     }
                     if($row->deleted_at){
                         $btn = '<div class="d-flex justify-content-end flex-shrink-0">
                         <a href="javascript:;" onclick="restoreUser(' . $row->id . ')" class="btn btn-danger btn-sm">  ' . __('Restore') . '  </a>
                     </div>';

                     }else{
                         $btn = '<div class="d-flex justify-content-end flex-shrink-0">
                         <a href="' . url('/admin/user/secret_login', $row->id) . '" target="_blank"  title="' . __('Secret Login') . '" class="btn btn-danger btn-sm me-1">
                         ' . __('Secret Login') . '
                         </a>

                          <a href="' . url('/admin/partner_plans', $row->id) . '" target="_blank"  title="' . __('Plans') . '" class="btn btn-warning btn-sm me-1">
                         ' . __('Plans') . '
                         </a>
                         <a href="javascript:;" data-id="' . $row->partner_id . '" data-note="' . $row->note . '"  class="btn btn-info btn-sm me-1 noteBtn">
                         ' . __('Note') . '
                         </a>
                         <a href="javascript:;" data-user_id="' . $row->id . '" data-percentage="' . $percentage . '"  class="btn btn-success btn-sm me-1 editBtn">
                         ' . __('Edit') . '
                         </a>
                         <a href="' . url('/admin/users/partner/details', $row->id) . '"  title="' . __('Details anzeigen') . '" class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm me-1">
                         <span class="svg-icon svg-icon svg-icon-2x"><!--begin::Svg Icon | path:/var/www/preview.keenthemes.com/metronic/releases/2021-05-14-112058/theme/html/demo2/dist/../src/media/svg/icons/General/Visible.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                         <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                             <rect x="0" y="0" width="24" height="24"/>
                             <path d="M3,12 C3,12 5.45454545,6 12,6 C16.9090909,6 21,12 21,12 C21,12 16.9090909,18 12,18 C5.45454545,18 3,12 3,12 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                             <path d="M12,15 C10.3431458,15 9,13.6568542 9,12 C9,10.3431458 10.3431458,9 12,9 C13.6568542,9 15,10.3431458 15,12 C15,13.6568542 13.6568542,15 12,15 Z" fill="#000000" opacity="0.3"/>
                         </g>
                         </svg><!--end::Svg Icon--></span>
                         </a>
                         <a href="javascript:;" onclick="deletePartner(' . $row->id . ')" class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm" title="' . __('Jetzt Löschen') . '">
                             <!--begin::Svg Icon | path: icons/duotune/general/gen027.svg-->
                             <span class="svg-icon svg-icon-3">
                                 <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                     <path d="M5 9C5 8.44772 5.44772 8 6 8H18C18.5523 8 19 8.44772 19 9V18C19 19.6569 17.6569 21 16 21H8C6.34315 21 5 19.6569 5 18V9Z" fill="black"></path>
                                     <path opacity="0.5" d="M5 5C5 4.44772 5.44772 4 6 4H18C18.5523 4 19 4.44772 19 5V5C19 5.55228 18.5523 6 18 6H6C5.44772 6 5 5.55228 5 5V5Z" fill="black"></path>
                                     <path opacity="0.5" d="M9 4C9 3.44772 9.44772 3 10 3H14C14.5523 3 15 3.44772 15 4V4H9V4Z" fill="black"></path>
                                 </svg>
                             </span>
                             <!--end::Svg Icon-->
                         </a>
                     </div>';
                     }


                     return $btn;
                 })
                 ->rawColumns(['action','checkbox', 'shop_name', 'status','is_self_service_provider', 'is_verified_partner', 'email_verified_at','isPublished', 'PARTNER_RECEIVED_PARCENTAGE'])
                 ->make(true);
         }
         return view('admin.user.partners');
     }*/


    public function newPartner(Request $request)
    {
        if ($request->ajax()) {
//            dd('dddd');
            $data = User::join('partners', 'partners.user_id', '=', 'users.id')
                ->select(['users.*', 'partners.id as partner_id', 'partners.shop_name','partners.slug', 'partners.note','partners.isPublished','partners.is_self_service_provider']);

            // Add a condition to filter users where view_at is null
            $data->whereNull('users.view_at');

            if (isset($request->status) && $request->status != "all") {
                if ($request->status == 3){
                    $data->whereNotNull('users.deleted_at');
                }else{
                    $data->where('is_verified_partner', $request->status);
                }
            }

            return DataTables::of($data)
                ->addIndexColumn()

                ->editColumn('shop_name', function ($row) {

                    $image_path = asset("assets/logo/1673363216-21959-1.png");
                    if (isset($row->avatar) && $row->avatar !== null) {
                        $path = $row->avatar;
                        $photo_path = base_path() . '/public/' . $path;
                        //remove domain because of api added domain with path
                        $photo_path = str_replace(url('/'), '', $photo_path);
                        if (file_exists($photo_path)) {
                            $image_path = asset($path);
                        }
                    }
                    else if (isset($row->partner->cover_photo) && $row->partner->cover_photo !== null) {
                        $path = $row->partner->cover_photo;
                        $photo_path = base_path() . '/public/' . $path;
                        //remove domain because of api added domain with path
                        $photo_path = str_replace(url('/'), '', $photo_path);
                        if (file_exists($photo_path)) {
                            $image_path = asset($path);
                        }
                    }

                    $html = '<div class="d-flex align-items-center">
                                <div class="symbol symbol-45px me-5">
                                    <img src="' . $image_path . '" onerror="imageError(this)">
                                </div>
                                <div class="d-flex justify-content-start flex-column">
                                    <a href="' . url('salon/' . $row->slug) . '" target="_blank" class="text-dark fw-bolder text-hover-primary fs-6">' . $row->shop_name . '</a>

                                </div>
                            </div>';
                    return $html;
                })
                ->editColumn('created_at', function ($row) {
                    $val = strftime('%d %B %Y', strtotime($row->created_at));
                    return $val;
                })
                ->editColumn('status', function ($row) {
                    if($row->deleted_at){
                        $html = '<div class="badge badge-light-danger fw-bolder">' . __("Deleted") . '</div>';
                    }
                    else if ($row->status == 1) {
                        $html = '<div class="badge badge-light-success fw-bolder">' . __("Verified") . '</div>';
                    } else if ($row->status == 2) {
                        $html = '<div class="badge badge-light-danger fw-bolder">' . __("Disable") . '</div>';
                    } else {
                        $html = '<div class="badge badge-light-danger fw-bolder">' . __("Unverified") . '</div>';
                    }

                    return $html;
                })
                ->editColumn('is_self_service_provider', function ($row) {

                    if($row->is_self_service_provider==1){
                        $html = '<div class="badge badge-light-danger fw-bolder">' . __("Mobile") . ' </div>';
                    }
                    else if ($row->is_self_service_provider == 2) {
                        $html = '<div class="badge badge-light-success fw-bolder">' . __("Saloon") . '</div>';
                    } else {
                        $html = '<div class="badge badge-light-danger fw-bolder">' . __("Both") . '</div>';
                    }

                    return $html;
                })
                ->editColumn('isPublished', function ($row) {
                    if($row->isPublished){
                        $html = '<div class="badge badge-light-success fw-bolder">' . __("Published") . '</div>';
                    } else {
                        $html = '<div class="badge badge-light-danger fw-bolder">' . __("Unpublised") . '</div>';
                    }

                    return $html;
                })
                ->editColumn('PARTNER_RECEIVED_PARCENTAGE', function ($row) {
                    if ($row->PARTNER_RECEIVED_PARCENTAGE > 0) {
                        return $row->PARTNER_RECEIVED_PARCENTAGE . '%';
                    } else {
                        return getOption('PARTNER_RECEIVED_PARCENTAGE') . '%';
                    }
                })
                ->editColumn('is_verified_partner', function ($row) {
                    if($row->deleted_at){
                        $html = '<div class="badge badge-light-danger fw-bolder">' . __("Deleted") . '</div>';
                    }
                    else if ($row->is_verified_partner == 0) {
                        $html = '<span class="badge badge-light-warning fw-bolder">' . __("Waiting") . '</span>';
                    }
                    else if ($row->is_verified_partner == 1) {
                        $html = '<span class="badge badge-light-success fw-bolder">' . __("Active") . '</span>';
                    } else if ($row->is_verified_partner == 2) {
                        $html = '<span  class="badge badge-light-danger fw-bolder">' . __("Rejected") . '</span>';
                    } else {
                        $html = '<div class="d-flex justify-content-end flex-shrink-0">
                            <button data-id="' . $row->id . '" data-status="1" class="partnerStatusUpdate badge badge-light-success btn">' . __("Accept") . '</button>
                            <button data-id="' . $row->id . '" data-status="2" class="partnerStatusUpdate badge mx-2 badge-light-danger btn">' . __("Reject") . '</button>
                            </div>';
                    }

                    return $html;
                })
                ->editColumn('email_verified_at', function ($row) {
                    if ($row->email_verified_at == null) {
                        $html = '<a href="javascript:;" onclick="changeStatus(' . $row->id . ')" class="badge badge-light-danger fw-bolder">' . __("Unverified") . '</a>';
                    } else {
                        $html = '<a href="javascript:;" onclick="changeStatus(' . $row->id . ')" class="badge badge-light-success fw-bolder">' . __("Verified") . '</a>';
                    }

                    return $html;
                })
                ->addColumn('action', function ($row) {
                    $percentage = getOption('PARTNER_RECEIVED_PARCENTAGE');
                    if ($row->PARTNER_RECEIVED_PARCENTAGE > 0) {
                        $percentage = $row->PARTNER_RECEIVED_PARCENTAGE;
                    }
                    if($row->deleted_at){
                        $btn = '<div class="d-flex justify-content-end flex-shrink-0">
                        <a href="javascript:;" onclick="restoreUser(' . $row->id . ')" class="btn btn-danger btn-sm">  ' . __('Restore') . '  </a>
                    </div>';
                    }else{
                        $btn = '<div class="d-flex justify-content-end flex-shrink-0">
                        <a href="' . url('/admin/user/secret_login', $row->id) . '" target="_blank"  title="' . __('Secret Login') . '" class="btn btn-danger btn-sm me-1">
                        ' . __('Secret Login') . '
                        </a>
                        <a href="javascript:;" data-id="' . $row->partner_id . '" data-note="' . $row->note . '"  class="btn btn-info btn-sm me-1 noteBtn">
                        ' . __('Note') . '
                        </a>
                        <a href="javascript:;" data-user_id="' . $row->id . '" data-percentage="' . $percentage . '"  class="btn btn-success btn-sm me-1 editBtn">
                        ' . __('Edit') . '
                        </a>
                        <a href="' . url('/admin/users/partner/details', $row->id) . '"  title="' . __('Details anzeigen') . '" class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm me-1">
                        <span class="svg-icon svg-icon svg-icon-2x"><!--begin::Svg Icon | path:/var/www/preview.keenthemes.com/metronic/releases/2021-05-14-112058/theme/html/demo2/dist/../src/media/svg/icons/General/Visible.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                            <rect x="0" y="0" width="24" height="24"/>
                            <path d="M3,12 C3,12 5.45454545,6 12,6 C16.9090909,6 21,12 21,12 C21,12 16.9090909,18 12,18 C5.45454545,18 3,12 3,12 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                            <path d="M12,15 C10.3431458,15 9,13.6568542 9,12 C9,10.3431458 10.3431458,9 12,9 C13.6568542,9 15,10.3431458 15,12 C15,13.6568542 13.6568542,15 12,15 Z" fill="#000000" opacity="0.3"/>
                        </g>
                        </svg><!--end::Svg Icon--></span>
                        </a>
                        <a href="javascript:;" onclick="deletePartner(' . $row->id . ')" class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm" title="' . __('Löschen') . '">
                            <!--begin::Svg Icon | path: icons/duotune/general/gen027.svg-->
                            <span class="svg-icon svg-icon-3">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M5 9C5 8.44772 5.44772 8 6 8H18C18.5523 8 19 8.44772 19 9V18C19 19.6569 17.6569 21 16 21H8C6.34315 21 5 19.6569 5 18V9Z" fill="black"></path>
                                    <path opacity="0.5" d="M5 5C5 4.44772 5.44772 4 6 4H18C18.5523 4 19 4.44772 19 5V5C19 5.55228 18.5523 6 18 6H6C5.44772 6 5 5.55228 5 5V5Z" fill="black"></path>
                                    <path opacity="0.5" d="M9 4C9 3.44772 9.44772 3 10 3H14C14.5523 3 15 3.44772 15 4V4H9V4Z" fill="black"></path>
                                </svg>
                            </span>
                            <!--end::Svg Icon-->
                        </a>
                    </div>';
                    }


                    return $btn;
                })

                ->rawColumns(['action', 'shop_name', 'status','is_self_service_provider', 'is_verified_partner', 'email_verified_at','isPublished', 'PARTNER_RECEIVED_PARCENTAGE'])
                ->make(true);
        }

        return view('admin.user.new_partners');
    }

    //update new partners status view_at
    public function updateNewPartners()
    {
        $update_users = User::where('view_at', null)->update(['view_at' => now()]);
        return true;
    }

    // allEmployee
    public function allEmployee(Request $request)
    {
        if ($request->ajax()) {

            //$data = User::select()->where('role_name', 'employee')->get();
            $data = User::where('role_name', 'employee')
                ->with(['employee' => function ($query) {
                    $query->with('partner_info');
                }])
                ->get();

            //filter
            if (isset($request->status) && $request->status != "all") {
                $data->where('status', $request->status);
            }

            return DataTables::of($data)
                ->addIndexColumn()
                ->editColumn('name', function ($row) {
                    $image_path = asset("assets/logo/1673363216-21959-1.png");
                    if (isset($row->avatar) && $row->avatar !== null) {
                        $path = $row->avatar;
                        $photo_path = base_path() . '/public/' . $path;
                        //remove domain because of api added domain with path
                        $photo_path = str_replace(url('/'), '', $photo_path);
                        if (file_exists($photo_path)) {
                            $image_path = asset($path);
                        }
                    }

                    $html = '<div class="d-flex align-items-center">
                                <div class="symbol symbol-45px me-5">
                                    <img src="' . $image_path . '" alt="' . $row->name . '" onerror="imageError(this)">
                                </div>
                                <div class="d-flex justify-content-start flex-column">
                                    <a href="#" class="text-dark fw-bolder text-hover-primary fs-6">' . $row->name . '</a>
                                    <span class="text-muted fw-bold text-muted d-block fs-7">' . $row->username . '</span>
                                </div>
                            </div>';
                    return $html;
                })
                ->addColumn('shop_name', function ($row) {
                    //dd($row->employee->partnerInfo);
                    if (isset($row->employee->partnerInfo)) {
                        $shopname = $row->employee->partnerInfo->shop_name;
                        $slug = $row->employee->partnerInfo->slug;
                        $html = '<a href="' . url('/salon/'.$slug) . '" target="_blank"  title="' . __('Shop Name') . '" >'. $shopname .'</a>';

                    } else {
                        $html = "Not found";
                    }
                    return $html;
                })
                ->editColumn('created_at', function ($row) {
                    $val = strftime('%d %B %Y', strtotime($row->created_at));
                    return $val;
                })
                ->editColumn('mobile', function ($row) {
                    $val = '' . $row->mobile ? $row->mobile : 'Null' . '';
                    return $val;
                })
                ->editColumn('status', function ($row) {
                    if ($row->status == 1) {
                        $html = '<div class="badge badge-light-success fw-bolder">' . __("Active") . '</div>';
                    } else if ($row->status == 2) {
                        $html = '<div class="badge badge-light-danger fw-bolder">' . __("Disable") . '</div>';
                    } else {
                        $html = '<div class="badge badge-light-danger fw-bolder">' . __("Inactive") . '</div>';
                    }

                    return $html;
                })
                ->addColumn('action', function ($row) {

                    $btn = '<div class="d-flex justify-content-end flex-shrink-0">
                        <a href="' . url('/admin/user/secret_login', $row->id) . '" target="_blank"  title="' . __('Secret Login') . '" class="btn btn-danger btn-sm me-1">
                        ' . __('Secret Login') . '
                        </a></div>';
                    return $btn;
                })

                ->rawColumns(['action','name', 'status', 'shop_name','description'])
                ->make(true);
        }

        return view('admin.user.employee');
    }

    //secretLogin
    public function secretLogin($user_id)
    {
        $user = User::find($user_id);

        Auth::guard('web')->login($user);

        if (session()->has('login_redirect_url')) {
            $redirect_url = session()->get('login_redirect_url');
        } else {
            if (Auth::guard('web')->user()->role_name == "partner") {
                $redirect_url = route('partner.dashboard');
            } else if (Auth::guard('web')->user()->role_name == "customer") {
                $redirect_url = route('user.dashboard');
            } else if (Auth::guard('web')->user()->role_name == "employee") {
                $redirect_url = route('employee.dashboard');
            }
        }
        return redirect()->to($redirect_url);

    }

    public function changeStatus($id)
    {
        $user = User::find($id);
        if ($user->status == 0 || $user->status == 2) {
            $user->status = 1;
            $user->email_verified_at = Carbon::now();
            $user->save();
        } else {
            $user->status = 2;
            $user->save();
        }

        return response(['success' => true, 'message' => __('Status Updated Successfully!')]);
    }

    public function updatePartnerStatus(Request $request)
    {

        $user = User::find($request->id);
        $user->is_verified_partner = $request->is_verified_partner;
        $user->save();

        return response(['success' => true, 'message' => __('Status Updated Successfully!')]);
    }
    public function isPublished(Request $request)
    {

        $user = Partner::find($request->id);
        $user->isPublished = $request->isPublished;
        $user->save();

        return response(['success' => true, 'message' => __('Status Updated Successfully!')]);
    }

    //deleteCustomer
    public function deleteCustomer($id)
    {
        $user = User::find($id);

        if($user->avatar != "assets/logo/1673363216-21959.png" && $user->avatar != "assets/logo/1680512184-50598.png") {
            //unlink old file
            $photo_path = base_path() . '/public/' . $user->avatar;
            //remove domain because of api added domain with path
            $photo_path = str_replace(url('/'), '', $photo_path);
            //remove domain because of api added domain with path
            $photo_path = str_replace(url('/'), '', $photo_path);
            if (file_exists($photo_path) && is_file($photo_path)) { // Check if it's a file
                unlink($photo_path);
            }
        }

        UserTransaction::where('user_id', $user->id)->delete();
        //delete withdrwal
        Withdrawal::where('user_id', $user->id)->delete();
        WithdrawalMethod::where('user_id', $user->id)->delete();
        LevelInfo::where('user_id', $user->id)->delete();

        $user->delete();

        return response()->json([
            'success' => true,
            'message' => __('User deleted successfully!'),
        ], 200);
    }

    //deletePartner
    public function deletePartner($id)
    {
        try {
            $user = User::find($id);
            //unlink old file
            if (isset($user->avatar) && $user->avatar != null && $user->avatar != "assets/logo/1673363216-21959.png" && $user->avatar != "assets/logo/1680512184-50598.png") {
                $photo_path = base_path() . '/public/' . $user->avatar;
                //remove domain because of api added domain with path
                $photo_path = str_replace(url('/'), '', $photo_path);

                if (file_exists($photo_path) && is_file($photo_path)) { // Check if it's a file
                    unlink($photo_path);
                }
            }

            if (isset($user->partner_info->cover_photo) && $user->partner_info->cover_photo != null && $user->partner_info->cover_photo != "assets/logo/1680512184-50598.png" && $user->partner_info->cover_photo != "assets/logo/1673363216-21959.png") {
                $photo_path = base_path() . '/public/' . $user->partner_info->cover_photo;
                //remove domain because of api added domain with path
                $photo_path = str_replace(url('/'), '', $photo_path);
                if (file_exists($photo_path) && is_file($photo_path)) { // Check if it's a file
                    unlink($photo_path);
                }
            }
            $user->partner_info->delete();

            $bookings = Booking::where('partner_id', $user->id)->get();
            if (isset($bookings) && $bookings != null) {
                foreach ($bookings as $booking) {
                    BookingItem::where('booking_id', $booking->id)->delete();
                    Transaction::where('booking_id', $booking->id)->delete();
                    AdminOwe::where('booking_id', $booking->id)->delete();
                    $booking->delete();

                }
            }
            //delete transactions
            PortfolioImage::where('user_id', $user->id)->delete();
            UserTransaction::where('user_id', $user->id)->delete();
            Withdrawal::where('user_id', $user->id)->delete();
            WithdrawalMethod::where('user_id', $user->id)->delete();
            Employee::where('partner_id', $user->id)->delete();
            LevelInfo::where('user_id', $user->id)->delete();
            Cart::where('partner_id', $user->id)->delete();
            RescheduleBooking::where('user_id', $user->id)->delete();
            Review::where('partner_id', $user->id)->delete();
            Product::where('user_id', $user->id)->delete();
            Schedule::where('user_id', $user->id)->delete();
            Partner::where('user_id', $user->id)->delete();
            $user->delete();


            return response()->json([
                'success' => true,
                'message' => __('User deleted successfully!'),
            ], 200);
        }catch(\Exception $e){
            return response()->json([
                'success' => false,
                'message' => __('User deleted unsuccessful!'.$e->getMessage()),
            ], 300);
        }
    }


    function multiDeletePartners(Request $request)
    {
        //dd($request->all());
        try
        {
            $partners_array = $request->input('ids');

            if(isset($partners_array) && !empty($partners_array)) {
                //dd($partners_array);
                //User::whereIn('id', $ids)->delete();
                foreach($partners_array as $id) {
                    $user = User::find($id);
                    if (isset($user->avatar) && $user->avatar != null && $user->avatar != "assets/logo/1673363216-21959.png" && $user->avatar != "assets/logo/1680512184-50598.png") {
                        $photo_path = base_path() . '/public/' . $user->avatar;
                        //remove domain because of api added domain with path
                        $photo_path = str_replace(url('/'), '', $photo_path);
                        if (file_exists($photo_path) && is_file($photo_path)) { // Check if it's a file
                            unlink($photo_path);
                        }
                    }

                    if (isset($user->partner_info->cover_photo) && $user->partner_info->cover_photo != null && $user->partner_info->cover_photo != "assets/logo/1680512184-50598.png" && $user->partner_info->cover_photo != "assets/logo/1673363216-21959.png") {
                        $photo_path = base_path() . '/public/' . $user->partner_info->cover_photo;
                        //remove domain because of api added domain with path
                        $photo_path = str_replace(url('/'), '', $photo_path);
                        if (file_exists($photo_path) && is_file($photo_path)) { // Check if it's a file
                            unlink($photo_path);
                        }
                    }
                    $user->partner_info->delete();

                    $bookings = Booking::where('partner_id', $user->id)->get();
                    if (isset($bookings) && $bookings != null) {
                        foreach ($bookings as $booking) {
                            BookingItem::where('booking_id', $booking->id)->delete();
                            Transaction::where('booking_id', $booking->id)->delete();
                            AdminOwe::where('booking_id', $booking->id)->delete();
                            $booking->delete();

                        }
                    }
                    //delete transactions
                    PortfolioImage::where('user_id', $user->id)->delete();
                    UserTransaction::where('user_id', $user->id)->delete();
                    Withdrawal::where('user_id', $user->id)->delete();
                    WithdrawalMethod::where('user_id', $user->id)->delete();
                    Employee::where('partner_id', $user->id)->delete();
                    LevelInfo::where('user_id', $user->id)->delete();
                    Cart::where('partner_id', $user->id)->delete();
                    RescheduleBooking::where('user_id', $user->id)->delete();
                    Review::where('partner_id', $user->id)->delete();
                    Product::where('user_id', $user->id)->delete();
                    Schedule::where('user_id', $user->id)->delete();
                    Partner::where('user_id', $user->id)->delete();
                    $user->delete();
                }
            }

            return response()->json([
                'success' => true,
                'message' => __('User deleted successfully!'),
            ], 200);


        }catch(\Exception $e){
            return response()->json(['success' => false,'message' => __('User deleted unsuccessful!'.$e->getMessage())], 300);
        }

    }

    //deleteCustomer
    public function deleteEmployee($id)
    {
        $user = User::find($id);
        //unlink old file
        if($user->image != "assets/logo/1673363216-21959.png" && $user->image != "assets/logo/1680512184-50598.png") {
            $photo_path = base_path() . '/public/' . $user->image;
            //remove domain because of api added domain with path
            $photo_path = str_replace(url('/'), '', $photo_path);
            if (file_exists($photo_path) && is_file($photo_path)) { // Check if it's a file
                unlink($photo_path);
            }
        }
        //delete Employee account also
        $user->employee_info->delete();
        //unassign boooking
        Booking::where('employee_id', $user->id)->update(['employee_id' => 0]);

        $user->delete();

        return response()->json([
            'success' => true,
            'message' => __('User deleted successfully!'),
        ], 200);
    }

    //Partner Profile Details
    public function partnerDetails($id)
    {
        $partner = Partner::where('user_id', $id)->with('user')->first();


        return view('admin.user.partner_details', compact('partner'));
    }
    //saveNote
    public function saveNote(Request $request)
    {
        $partner = Partner::find($request->id);
        $partner->note = $request->note;
        $partner->save();

        return response()->json('success');
    }

    //editUser
    public function editUser(Request $request)
    {
        $user = User::find($request->user_id);
        $user->PARTNER_RECEIVED_PARCENTAGE = $request->PARTNER_RECEIVED_PARCENTAGE;
        $user->save();
        return response()->json('success');
    }

    //partnerVerification
    public function partnerVerification(Request $request)
    {
        $partner_id = $request->id;
        if ($request->is_verified_partner == 1) {
            User::where('id', $partner_id)->update([
                'is_verified_partner' => 1,
            ]);

        } else {
            User::where('id', $partner_id)->update([
                'is_verified_partner' => 2,
            ]);
        }

        //############ Start >> send notificaiton to partner  by pusher
        $notify_user = User::find($request->id);
        if ($notify_user->is_verified_partner == 1) {
            $notification_title = __('Your verification request is') . ' ' . __("Accepted");
        } else {
            $notification_title = __('Your verification request is') . ' ' . __("Rejected");

        }

        $details_link = url('partner/dashboard');
        $notify_user->notify(new UserNotification($notify_user, $notify_user, $notification_title, $details_link));
        //############ End >> send notificaiton to partner  by pusher

        //1=data, 2= mail type, 3 = booking based on mail templates table,
        NotificationMailSend::dispatch($notify_user, 'partner_verification_status');

        return response()->json([
            'success' => true,
            'message' => __('Partner status changed successfully!'),
        ], 200);

    }

    //Customer Profile Details
    public function customerDetails($id)
    {
        $customer = User::where('id', $id)->with('address')->first();

        return view('admin.user.customer_details', compact('customer'));
    }

    //restoreAccount
    public function restoreAccount($id){
        $user = User::where('id', $id)->withTrashed()->first();
         $user->restore();

        Address::where('id',$user->address_id)->withTrashed()->restore();

        $bookings = Booking::where('customer_id',$user->id)->withTrashed()->get();
        foreach($bookings as $booking){
            BookingItem::where('booking_id',$booking->id)->withTrashed()->restore();
            $booking->restore();
        }

        RescheduleBooking::where('user_id',$user->id)->withTrashed()->restore();
        LevelInfo::where('user_id',$user->id)->withTrashed()->restore();
        Review::where('user_id',$user->id)->withTrashed()->restore();
        UserTransaction::where('user_id',$user->id)->withTrashed()->restore();
        Withdrawal::where('user_id',$user->id)->withTrashed()->restore();

        if($user->role_name == "partner"){
            Employee::where('partner_id',$user->id)->withTrashed()->restore();
            foreach(Employee::where('partner_id',$user->id)->get() as $employee){
                User::where('id',$employee->user_id)->withTrashed()->restore();
            }
            Partner::where('user_id',$user->id)->withTrashed()->restore();
            PortfolioImage::where('user_id',$user->id)->withTrashed()->restore();
            Product::where('user_id',$user->id)->withTrashed()->restore();
            Schedule::where('user_id',$user->id)->withTrashed()->restore();
        }

        $data = [
            'admin' => false,
            'heading' => __('Dein Konto wurde wiederhergestellt.'),
            'message' => __('Aufgrund deiner Anfrage stellen wir dein Konto wieder her. Jetzt kannst du dich anmelden und auf dein Konto zugreifen.'),
            'link' => url('/privacy-policy'),
            'user' => $user,
        ];
        NotificationMailSend::dispatch($data, 'email_notification');



        return response()->json([
            'success' => true,
            'message' => __('Account restored successfully!'),
        ], 200);
    }



    //deletePartner
    public function deleteSeoPartner($id)
    {
        try {
            $user = SeoNonRegisterPartners::find($id);

            $user->delete();

            return response()->json([
                'success' => true,
                'message' => __('Partner deleted successfully!'),
            ], 200);
        }catch(\Exception $e){
            return response()->json([
                'success' => false,
                'message' => __('Partner deleted unsuccessful!'.$e->getMessage()),
            ], 300);
        }
    }


    function multiDeleteSeoPartners(Request $request)
    {

        try
        {
            $partners_array = $request->input('ids');

            if(isset($partners_array) && !empty($partners_array)) {
                foreach($partners_array as $id) {
                    $user = SeoNonRegisterPartners::find($id);
                    $user->delete();
                }
            }

            return response()->json([
                'success' => true,
                'message' => __('Partners deleted successfully!'),
            ], 200);


        }catch(\Exception $e){
            return response()->json(['success' => false,'message' => __('Partners deleted unsuccessful!'.$e->getMessage())], 300);
        }

    }



    //editSEOPartner
    public function updateSEOPartners(Request $request)
    {
        $user = SeoNonRegisterPartners::find($request->user_id);
        if($request->name)
        $user->name = $request->name;
        if($request->phone_number)
        $user->phone_number = $request->phone_number;
        if($request->address)
        $user->address = $request->address;
        if($request->city)
        $user->city = $request->city;
        if($request->zip_code)
        $user->zip_code = $request->zip_code;
        $user->save();
        return response()->json('success');
    }

}