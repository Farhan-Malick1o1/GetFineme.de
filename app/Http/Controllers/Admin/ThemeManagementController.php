<?php

namespace App\Http\Controllers\Admin;

use Carbon\Carbon;
use App\Models\Benifit;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\ThemeManagement;
use App\Models\Language;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Validator;

class ThemeManagementController extends Controller
{
    public function index()
    {
        $local = \App::getLocale();
        $language_id = Language::where('code', $local)->first()->id;

        $hero_section = ThemeManagement::where('slug', 'hero-section')->where('language', $language_id)->first();
        $hero_section = json_decode($hero_section->data);

        $app_section = ThemeManagement::where('slug', 'app-section')->where('language', $language_id)->first();
        $app_section = json_decode($app_section->data);

        $partner_section = ThemeManagement::where('slug', 'partner-section')->where('language', $language_id)->first();
        $partner_section = json_decode($partner_section->data);

        $booking_section = ThemeManagement::where('slug', 'booking-section')->where('language', $language_id)->first();
        $booking_section = json_decode($booking_section->data);

        $footer_section = ThemeManagement::where('slug', 'footer-section')->where('language', $language_id)->first();
        $footer_section = json_decode($footer_section->data);

        return view('admin.theme_management.index', compact([
            'hero_section', 'app_section', 'partner_section', 'booking_section', 'footer_section'
        ]));
    }


    public function saveSetting(Request $request, $type)
    {
        $local = \App::getLocale();
        $language_id = Language::where('code', $local)->first()->id;

        if ($type == 'hero') {
            //dd($request->all());
            $hero_data = [];
            if ($request->file('bg_image')) {
                $image = $request->file('bg_image');
                $image_name = time() . '.' . $image->getClientOriginalExtension();

                $destinationPath = public_path('/uploads/theme/hero');


                $image->move($destinationPath, $image_name);
                $image_path = '/uploads/theme/hero/' . $image_name;

                $photo_path = base_path() . '/public/' . $request->old_bg_image;
                if (file_exists($photo_path)) {
                    unlink($photo_path);
                }
            } else {
                //hidden field
                $image_path = $request->old_bg_image;
            }

            $hero_data[] = [
                'title'  => $request->title,
                'sub_title'  => $request->sub_title,
                'bg_image' => $image_path
            ];

            ThemeManagement::where('slug', 'hero-section')->where('language', $language_id)->update([
                'data' => json_encode($hero_data),
                'language' => $language_id
            ]);

            return back()->with('success', __('Updated Successfully'));
        } elseif ($type == 'booking') {

            $booking_data = [];
            foreach ($request->title as $key => $value) {
                // echo ($value);

                // echo ($request->description[$key]);
                // var_dump($request->file('icon' . $key));
                if ($request->file('icon'. $key)) {
                    $image = $request->file('icon'.$key);

                    $image_name = $image->getClientOriginalName();
                    $destinationPath = public_path('/uploads/theme/booking');


                    $image->move($destinationPath, $image_name);
                    $image_path = '/uploads/theme/booking/' . $image_name;

                    $photo_path = base_path() . '/public/' . $request->old_image_path[$key];
                    if (file_exists($photo_path)) {
                        unlink($photo_path);
                    }
                } else {
                    //hidden field
                    $image_path = $request->old_image_path[$key];
                }

                $booking_data[] = [
                    'title'  => $request->title[$key],
                    'description'  => $request->description[$key],
                    'icon' => $image_path
                ];
            }


            ThemeManagement::where('slug', 'booking-section')->where('language', $language_id)->update([
                'data' => json_encode($booking_data),
                'language' => $language_id
            ]);

            return back()->with('success', __('Updated Successfully'));
        } elseif ($type == 'app') {
            //dd($request->all());
            $app_data = [];
            if ($request->file('bg_image')) {
                $image = $request->file('bg_image');
                $image_name = time() . '.' . $image->getClientOriginalExtension();

                $destinationPath = public_path('/uploads/theme/app');


                $image->move(
                    $destinationPath,
                    $image_name
                );
                $image_path = '/uploads/theme/app/' . $image_name;

                $photo_path = base_path() . '/public/' . $request->old_bg_image;
                if (file_exists($photo_path)) {
                    unlink($photo_path);
                }
            } else {
                //hidden field
                $image_path = $request->old_bg_image;
            }

            $app_data[] = [
                'title'  => $request->title,
                'sub_title'  => $request->sub_title,
                'android_app_url'  => $request->android_app_url,
                'ios_app_url'  => $request->ios_app_url,
                'bg_image' => $image_path
            ];

            ThemeManagement::where('slug', 'app-section')->where('language', $language_id)->update([
                'data' => json_encode($app_data),
                'language' => $language_id
            ]);

            return back()->with('success', __('Updated Successfully'));
        } elseif ($type == 'partner') {
            //dd($request->all());
            $partner_data = [];
            if ($request->file('image')) {
                $image = $request->file('image');
                $image_name = time() . '.' . $image->getClientOriginalExtension();

                $destinationPath = public_path('/uploads/theme/partner');


                $image->move(
                    $destinationPath,
                    $image_name
                );
                $image_path = '/uploads/theme/partner/' . $image_name;

                $photo_path = base_path() . '/public/' . $request->old_image;
                if (file_exists($photo_path)) {
                    unlink($photo_path);
                }
            } else {
                //hidden field
                $image_path = $request->old_image;
            }

            $partner_data[] = [
                'title'  => $request->title,
                'description'  => $request->description,
                'image' => $image_path
            ];

            ThemeManagement::where('slug', 'partner-section')->where('language', $language_id)->update([
                'data' => json_encode($partner_data),
                'language' => $language_id
            ]);

            return back()->with('success', __('Update Successfully'));
        } elseif ($type == 'footer') {
            //dd($request->all());
            $footer_data = [];
            if ($request->file('footer_image')) {
                $image = $request->file('footer_image');
                $image_name = time() . '.' . $image->getClientOriginalExtension();

                $destinationPath = public_path('/uploads/theme/footer');


                $image->move(
                    $destinationPath,
                    $image_name
                );
                $image_path = '/uploads/theme/footer/' . $image_name;

                $photo_path = base_path() . '/public/' . $request->old_footer_image;
                if (file_exists($photo_path)) {
                    unlink($photo_path);
                }
            } else {
                //hidden field
                $image_path = $request->old_footer_image;
            }

            $footer_data[] = [
                'description' => $request->description,
                'facebook' => $request->facebook,
                'instagram' => $request->instagram,
                'twitter' => $request->twitter,
                'linkedin' => $request->linkedin,
                'footer_image' => $image_path
            ];

            ThemeManagement::where('slug', 'footer-section')->where('language', $language_id)->update([
                'data' => json_encode($footer_data),
                'language' => $language_id
            ]);
            return back()->with('success',  __('Updated Successfully'));
        }
    }

    public function benifits(Request $request)
    {
        if ($request->ajax()) {
            $local = \App::getLocale();
            $language_id = Language::where('code', $local)->first()->id;
            $data = Benifit::select()->where('language',$language_id);

            return DataTables::of($data)
                    ->addIndexColumn()
                    ->editColumn('image', function($row){
                        $img = '<div class="d-flex align-items-center">
                            <!--begin::icon-->
                            <a href="#" class="symbol symbol-50px">
                                <span class="symbol-label" style="background-image:url('.asset($row->image).');"></span>
                            </a>
                            <!--end::icon-->
                        </div>';
                        return $img;
                    })

                    ->addColumn('action', function($row){
                        $btn = '<div class="d-flex justify-content-start flex-shrink-0">
                        <a href="javascript:;" onclick="edit('.$row->id.')" class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm me-1">
                            <!--begin::Svg Icon | path: icons/duotune/art/art005.svg-->
                            <span class="svg-icon svg-icon-3">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path opacity="0.3" d="M21.4 8.35303L19.241 10.511L13.485 4.755L15.643 2.59595C16.0248 2.21423 16.5426 1.99988 17.0825 1.99988C17.6224 1.99988 18.1402 2.21423 18.522 2.59595L21.4 5.474C21.7817 5.85581 21.9962 6.37355 21.9962 6.91345C21.9962 7.45335 21.7817 7.97122 21.4 8.35303ZM3.68699 21.932L9.88699 19.865L4.13099 14.109L2.06399 20.309C1.98815 20.5354 1.97703 20.7787 2.03189 21.0111C2.08674 21.2436 2.2054 21.4561 2.37449 21.6248C2.54359 21.7934 2.75641 21.9115 2.989 21.9658C3.22158 22.0201 3.4647 22.0084 3.69099 21.932H3.68699Z" fill="black"></path>
                                    <path d="M5.574 21.3L3.692 21.928C3.46591 22.0032 3.22334 22.0141 2.99144 21.9594C2.75954 21.9046 2.54744 21.7864 2.3789 21.6179C2.21036 21.4495 2.09202 21.2375 2.03711 21.0056C1.9822 20.7737 1.99289 20.5312 2.06799 20.3051L2.696 18.422L5.574 21.3ZM4.13499 14.105L9.891 19.861L19.245 10.507L13.489 4.75098L4.13499 14.105Z" fill="black"></path>
                                </svg>
                            </span>
                            <!--end::Svg Icon-->
                        </a>
                    </div>';
                        return $btn;
                    })
                    ->rawColumns(['action','image'])
                    ->make(true);
        }

        return view('admin.theme_management.benifits_section');
    }

    //getBenifit
    public function getBenifit($id){
        //dd($id);
        $data = Benifit::find($id);
        return response($data);
    }

    public function save(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => ['required'],
            'text_1' => ['required'],
            'text_2' => ['required'],
            'icon' => ['mimes:jpg,bmp,png,jpeg'],
        ]);

        if($validator->fails()){
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 200);
        }else{

            $local = \App::getLocale();
            $language_id = Language::where('code', $local)->first()->id;

            $benifit = Benifit::where('id',$request->benifit_id)->where('language', $language_id)->first();
            $benifit->title = $request->title;
            $benifit->text_1 =  $request->text_1;
            $benifit->text_2 =  $request->text_2;
            $benifit->text_3 =  $request->text_3;

            $benifit->language =  $language_id;

            $benifit->updated_at = Carbon::now();

            //image upload
            if($request->file('icon')){
                //unlink old file
                $photo_path = base_path().'/public/'.$benifit->image;
                if (file_exists($photo_path)){
                    unlink($photo_path);
                }

                $image = $request->file('icon');
                $image_name = time().'.'.$image->getClientOriginalExtension();

                $destinationPath = public_path('/uploads/theme/benifit');

                $image->move($destinationPath, $image_name);
                $benifit->image = '/uploads/theme/benifit/'.$image_name;
            }


            if ($benifit->update())
            {
                return response()->json([
                    'success' => true,
                    'message'=> __('Benift updated successfully!')
                ], 200);
            }else{
                return response()->json([
                    'error' => true,
                    'message' => __('Failed!.')
                ]);

            }
        }
    }
}
