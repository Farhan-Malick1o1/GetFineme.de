<?php

namespace App\Http\Controllers\Admin;

use Carbon\Carbon;
use App\Models\Review;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;

class ReviewController extends Controller
{
    //all-Review
    public function index(Request $request){
        if ($request->ajax()) {
            //dd('ok');
            $data = Review::select();

            return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('user_id', function($row){
                        $val = ''.$row->user->name.'';
                        return $val;
                    })
                    ->editColumn('star', function($row){
                        $val = rating_star_icons($row->star);
                        return $val;
                    })
                    ->editColumn('created_at', function($row){
                        return strftime('%d %B %Y',strtotime($row->created_at));
                    })
                    ->editColumn('status', function($row){
                        if($row->status == "active"){
                            $btn = '<div class="badge badge-light-success fw-bolder">'.__('Active').'</div>';
                        }else{
                            $btn = '<div class="badge badge-light-danger fw-bolder">'.__('Deactive').'</div>';
                        }
                        return $btn;
                    })
                    ->addColumn('action', function($row){
                        $btn = '<div class="d-flex justify-content-start flex-shrink-0">
                        <a href="javascript:;" onclick="changeStatus('.$row->id.')"  class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm me-1">
                            <!--begin::Svg Icon | path: icons/duotune/general/gen019.svg-->
                            <span class="svg-icon svg-icon-3">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M17.5 11H6.5C4 11 2 9 2 6.5C2 4 4 2 6.5 2H17.5C20 2 22 4 22 6.5C22 9 20 11 17.5 11ZM15 6.5C15 7.9 16.1 9 17.5 9C18.9 9 20 7.9 20 6.5C20 5.1 18.9 4 17.5 4C16.1 4 15 5.1 15 6.5Z" fill="black" />
                                    <path opacity="0.3" d="M17.5 22H6.5C4 22 2 20 2 17.5C2 15 4 13 6.5 13H17.5C20 13 22 15 22 17.5C22 20 20 22 17.5 22ZM4 17.5C4 18.9 5.1 20 6.5 20C7.9 20 9 18.9 9 17.5C9 16.1 7.9 15 6.5 15C5.1 15 4 16.1 4 17.5Z" fill="black" />
                                </svg>
                            </span>
                            <!--end::Svg Icon-->
                        </a>

                        </div>';
                        return $btn;
                    })

                    ->rawColumns(['status', 'user_id', 'action','star','created_at'])
                    ->make(true);
        }

        return view('admin.reviews.index');
    }

    public function changeStatus($id)
    {
        //dd($id);
        $review = Review::find($id);
        if($review->status == 'active'){
            $review->status = 'deactive';
            $review->save();
        }
        else {
            $review->status = 'active';
            $review->save();
        }

        return response(['success' => true,'message' => __('Status Updated Successfully!')]);
    }
}
