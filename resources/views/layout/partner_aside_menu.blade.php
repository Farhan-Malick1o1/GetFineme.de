<div class="aside-menu flex-column-fluid">
    <!--begin::Aside Menu-->
    <div class="hover-scroll-overlay-y my-1 my-lg-1" id="kt_aside_menu_wrapper" data-kt-scroll="true"
        data-kt-scroll-activate="{default: false, lg: true}" data-kt-scroll-height="auto"
        data-kt-scroll-dependencies="#kt_aside_logo, #kt_aside_footer" data-kt-scroll-wrappers="#kt_aside_menu"
        data-kt-scroll-offset="0">
        <!--begin::Menu-->
        <div class="menu menu-column menu-title-gray-800 menu-state-title-primary menu-state-icon-primary menu-state-bullet-primary menu-arrow-gray-500"
            id="#kt_aside_menu" data-kt-menu="true">

            <div class="menu-item">
                <div class="menu-content pb-2">
                    <span class="menu-section  ls-1"
                        style="color: rgba(5, 5, 5, 0.7) !important;font-weight: 500;">Profilstatus</span>
                    <div class="progress-bar">
                        <div class="progress sidebar-progress"></div>
                    </div>
                    <div class="status-text completion-btn sidebar-status-text"> vollständig</div>
                </div>
                
                <style>
                    .profile-status {
                        width: 250px;
                        color: #444;
                    }

                    .header {
                        display: flex;
                        justify-content: space-between;
                        font-weight: bold;
                        margin-bottom: 5px;
                    }

                    .arrow {
                        color: #888;
                    }

                    .progress-bar {
                        background-color: #e0e0e0;
                        border-radius: 999px;
                        height: 10px;
                        overflow: hidden;
                        margin-top: 10px;
                    }

                    .progress {
                        background-color: #00e676;
                        /* Green */
                        height: 100%;
                        width: 80%;
                        transition: width 0.3s ease;
                    }

                    .status-text {
                        margin-top: 5px;
                        color: rgba(0, 0, 0, 0.5);
                        /* font-size: 14px; */
                    }
                </style>
                <hr style="margin:15px 30px 15px 30px;">
            </div>
        
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    let score = @json($complete_profile ?? 0);
            
                    if (score <= 1) {
                        score = Math.round(score * 100); // Convert from 0.75 to 75%
                    } else {
                        score = Math.round(score); // Already in 0–100 range
                    }
            
                    const sidebarProgress = document.querySelector('.sidebar-progress');
                    if (sidebarProgress) {
                        sidebarProgress.style.width = `${score}%`;
                    }
            
                    const sidebarText = document.querySelector('.sidebar-status-text');
                    if (sidebarText) {
                        sidebarText.innerText = `${score}% vollständig`;
                    }
                });
            </script>
            
            

            {{-- Home --}}
            <div class="menu-item">
                <a class="menu-link  {{ request()->is('partner/dashboard') ? 'active' : '' }}"
                    href="{{ url('partner/dashboard') }}">
                    <span class="menu-icon">
                        <!--begin::Svg Icon | path: icons/duotune/general/gen025.svg-->
                        <span class="svg-icon svg-icon-2">
                            <img src="{{ asset('frontend/PartnersPage/partner_dashboard/home.svg') }}" alt="">
                        </span>
                        <!--end::Svg Icon-->
                    </span>
                    <span class="menu-title">Home</span>
                </a>
            </div>
            {{-- Account Settings --}}
            <div class="menu-item">
                <a class="menu-link  {{ request()->is('partner/account-settings') ? 'active' : '' }}"
                    href="{{ url('partner/account-settings') }}">
                    <span class="menu-icon">
                        <!--begin::Svg Icon | path: icons/duotune/general/gen022.svg-->
                        <span class="svg-icon svg-icon-2">
                            <img src="{{ asset('frontend/PartnersPage/partner_dashboard/profile.svg') }}"
                                alt="">


                        </span>
                        <!--end::Svg Icon-->
                    </span>
                    <span class="menu-title">Öffentliches Profil</span>
                </a>
            </div>
            {{-- Bookings --}}
            <div class="menu-item {{ request()->is('partner/bookings*') ? 'active' : '' }}">
                <a class="menu-link  {{ request()->is('partner/bookings/all') ? 'active' : '' }}"
                    href="{{ url('partner/bookings/all') }}">
                    <span class="menu-icon">
                        <!--begin::Svg Icon | path: icons/duotune/general/gen002.svg-->
                        <span class="svg-icon svg-icon-2">
                            <img src="{{ asset('frontend/PartnersPage/partner_dashboard/booking.svg') }}"
                                alt="">

                        </span>
                        <!--end::Svg Icon-->
                    </span>
                    <span class="menu-title">@lang('Bookings')</span>

                </a>
                {{-- <div class="menu-sub menu-sub-accordion menu-active-bg">
                    <div class="menu-item">
                        <a class="menu-link  {{ request()->is('partner/bookings/pending') ? 'active' : '' }}"
                            href="{{ url('partner/bookings/pending') }}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">@lang('Pending Bookings')</span>
                            <span class="menu-badge">
                                <span
                                    class="badge badge-light-success badge-circle">{{ App\Models\Booking::where('status', 'pending')->where('partner_id', Auth::user()->id)->count() }}</span>
                            </span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a class="menu-link  {{ request()->is('partner/bookings/accepted') ? 'active' : '' }}"
                            href="{{ url('partner/bookings/accepted') }}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">@lang('Recent Bookings')</span>
                            <span class="menu-badge">
                                <span
                                    class="badge badge-light-success badge-circle">{{ App\Models\Booking::where('status', 'accepted')->where('partner_id', Auth::user()->id)->count() }}</span>
                            </span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a class="menu-link  {{ request()->is('partner/bookings/completed') ? 'active' : '' }}"
                            href="{{ url('partner/bookings/completed') }}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">@lang('Completed Bookings')</span>
                            <span class="menu-badge">
                                <span
                                    class="badge badge-light-success badge-circle">{{ App\Models\Booking::where('status', 'completed')->where('partner_id', Auth::user()->id)->count() }}</span>
                            </span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a class="menu-link  {{ request()->is('partner/bookings/all') ? 'active' : '' }}"
                            href="{{ url('partner/bookings/all') }}">
                            <span class="menu-bullet">
                                <span class="bullet bullet-dot"></span>
                            </span>
                            <span class="menu-title">@lang('All Bookings')</span>
                            <span class="menu-badge">
                                <span
                                    class="badge badge-light-success badge-circle">{{ App\Models\Booking::where('partner_id', Auth::user()->id)->count() }}</span>
                            </span>
                        </a>
                    </div>
                </div> --}}
            </div>
            {{-- Subscriptions --}}
            <div class="menu-item">
                <a class="menu-link  {{ request()->is('partner/plans') ? 'active' : '' }}"
                    href="{{ url('partner/plans') }}">
                    <span class="menu-icon">
                        <!--begin::Svg Icon | path: icons/duotune/general/gen022.svg-->
                        <span class="svg-icon svg-icon-2">
                            <span class="svg-icon svg-icon-2">
                                <img src="{{ asset('frontend/PartnersPage/icons/plan.svg') }}"
                                    alt="">
    
                            </span>

                        </span>
                        <!--end::Svg Icon-->
                    </span>
                    <span class="menu-title">Upgrade</span>
                </a>
            </div>
            {{-- Bonus --}}
            {{-- <div class="menu-item">
                <a class="menu-link  {{ request()->is('partner/bonus') ? 'active' : '' }}"
                    href="{{ url('partner/bonus') }}">
                    <span class="menu-icon">
                        <!--begin::Svg Icon | path: icons/duotune/general/gen025.svg-->
                        <span class="svg-icon svg-icon-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-gift" viewBox="0 0 16 16"> <path d="M3 2.5a2.5 2.5 0 0 1 5 0 2.5 2.5 0 0 1 5 0v.006c0 .07 0 .27-.038.494H15a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1v7.5a1.5 1.5 0 0 1-1.5 1.5h-11A1.5 1.5 0 0 1 1 14.5V7a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h2.038A2.968 2.968 0 0 1 3 2.506V2.5zm1.068.5H7v-.5a1.5 1.5 0 1 0-3 0c0 .085.002.274.045.43a.522.522 0 0 0 .023.07zM9 3h2.932a.56.56 0 0 0 .023-.07c.043-.156.045-.345.045-.43a1.5 1.5 0 0 0-3 0V3zM1 4v2h6V4H1zm8 0v2h6V4H9zm5 3H9v8h4.5a.5.5 0 0 0 .5-.5V7zm-7 8V7H2v7.5a.5.5 0 0 0 .5.5H7z"/> </svg>
                        </span>
                        <!--end::Svg Icon-->
                    </span>
                    <span class="menu-title">@lang('Bonus')</span>
                </a>
            </div> --}}
            {{-- Services --}}
            {{-- <div class="menu-item">
                <a class="menu-link  {{ request()->is('partner/services') ? 'active' : '' }}"
                    href="{{ url('partner/services') }}">
                    <span class="menu-icon">
                        <!--begin::Svg Icon | path: icons/duotune/general/gen022.svg-->
                        <span class="svg-icon svg-icon-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none">
                                <path
                                    d="M11.2929 2.70711C11.6834 2.31658 12.3166 2.31658 12.7071 2.70711L15.2929 5.29289C15.6834 5.68342 15.6834 6.31658 15.2929 6.70711L12.7071 9.29289C12.3166 9.68342 11.6834 9.68342 11.2929 9.29289L8.70711 6.70711C8.31658 6.31658 8.31658 5.68342 8.70711 5.29289L11.2929 2.70711Z"
                                    fill="black"></path>
                                <path
                                    d="M11.2929 14.7071C11.6834 14.3166 12.3166 14.3166 12.7071 14.7071L15.2929 17.2929C15.6834 17.6834 15.6834 18.3166 15.2929 18.7071L12.7071 21.2929C12.3166 21.6834 11.6834 21.6834 11.2929 21.2929L8.70711 18.7071C8.31658 18.3166 8.31658 17.6834 8.70711 17.2929L11.2929 14.7071Z"
                                    fill="black"></path>
                                <path opacity="0.3"
                                    d="M5.29289 8.70711C5.68342 8.31658 6.31658 8.31658 6.70711 8.70711L9.29289 11.2929C9.68342 11.6834 9.68342 12.3166 9.29289 12.7071L6.70711 15.2929C6.31658 15.6834 5.68342 15.6834 5.29289 15.2929L2.70711 12.7071C2.31658 12.3166 2.31658 11.6834 2.70711 11.2929L5.29289 8.70711Z"
                                    fill="black"></path>
                                <path opacity="0.3"
                                    d="M17.2929 8.70711C17.6834 8.31658 18.3166 8.31658 18.7071 8.70711L21.2929 11.2929C21.6834 11.6834 21.6834 12.3166 21.2929 12.7071L18.7071 15.2929C18.3166 15.6834 17.6834 15.6834 17.2929 15.2929L14.7071 12.7071C14.3166 12.3166 14.3166 11.6834 14.7071 11.2929L17.2929 8.70711Z"
                                    fill="black"></path>
                            </svg>
                        </span>
                        <!--end::Svg Icon-->
                    </span>
                    <span class="menu-title">@lang('Services')</span>
                </a>
            </div> --}}
            {{-- Categories --}}
            {{-- <div class="menu-item">
                <a class="menu-link  {{ request()->is('partner/categories*') ? 'active' : '' }}"
                    href="{{ url('partner/categories') }}">
                    <span class="menu-icon">
                        <!--begin::Svg Icon | path: icons/duotune/general/gen022.svg-->
                        <span class="svg-icon svg-icon-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none">
                                <path
                                    d="M11.2929 2.70711C11.6834 2.31658 12.3166 2.31658 12.7071 2.70711L15.2929 5.29289C15.6834 5.68342 15.6834 6.31658 15.2929 6.70711L12.7071 9.29289C12.3166 9.68342 11.6834 9.68342 11.2929 9.29289L8.70711 6.70711C8.31658 6.31658 8.31658 5.68342 8.70711 5.29289L11.2929 2.70711Z"
                                    fill="black"></path>
                                <path
                                    d="M11.2929 14.7071C11.6834 14.3166 12.3166 14.3166 12.7071 14.7071L15.2929 17.2929C15.6834 17.6834 15.6834 18.3166 15.2929 18.7071L12.7071 21.2929C12.3166 21.6834 11.6834 21.6834 11.2929 21.2929L8.70711 18.7071C8.31658 18.3166 8.31658 17.6834 8.70711 17.2929L11.2929 14.7071Z"
                                    fill="black"></path>
                                <path opacity="0.3"
                                    d="M5.29289 8.70711C5.68342 8.31658 6.31658 8.31658 6.70711 8.70711L9.29289 11.2929C9.68342 11.6834 9.68342 12.3166 9.29289 12.7071L6.70711 15.2929C6.31658 15.6834 5.68342 15.6834 5.29289 15.2929L2.70711 12.7071C2.31658 12.3166 2.31658 11.6834 2.70711 11.2929L5.29289 8.70711Z"
                                    fill="black"></path>
                                <path opacity="0.3"
                                    d="M17.2929 8.70711C17.6834 8.31658 18.3166 8.31658 18.7071 8.70711L21.2929 11.2929C21.6834 11.6834 21.6834 12.3166 21.2929 12.7071L18.7071 15.2929C18.3166 15.6834 17.6834 15.6834 17.2929 15.2929L14.7071 12.7071C14.3166 12.3166 14.3166 11.6834 14.7071 11.2929L17.2929 8.70711Z"
                                    fill="black"></path>
                            </svg>
                        </span>
                        <!--end::Svg Icon-->
                    </span>
                    <span class="menu-title">@lang('Categories')</span>
                </a>
            </div> --}}
            {{-- Gallery --}}
            {{-- <div class="menu-item">
                <a class="menu-link  {{ request()->is('partner/portfolio') ? 'active' : '' }}"
                    href="{{ url('partner/portfolio') }}">
                    <span class="menu-icon">
                        <!--begin::Svg Icon | path: icons/duotune/general/gen022.svg-->
                        <span class="svg-icon svg-icon-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none">
                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                    <rect x="0" y="0" width="24" height="24" />
                                    <path
                                        d="M8,3 L8,3.5 C8,4.32842712 8.67157288,5 9.5,5 L14.5,5 C15.3284271,5 16,4.32842712 16,3.5 L16,3 L18,3 C19.1045695,3 20,3.8954305 20,5 L20,21 C20,22.1045695 19.1045695,23 18,23 L6,23 C4.8954305,23 4,22.1045695 4,21 L4,5 C4,3.8954305 4.8954305,3 6,3 L8,3 Z"
                                        fill="#000000" opacity="0.3" />
                                    <path
                                        d="M11,2 C11,1.44771525 11.4477153,1 12,1 C12.5522847,1 13,1.44771525 13,2 L14.5,2 C14.7761424,2 15,2.22385763 15,2.5 L15,3.5 C15,3.77614237 14.7761424,4 14.5,4 L9.5,4 C9.22385763,4 9,3.77614237 9,3.5 L9,2.5 C9,2.22385763 9.22385763,2 9.5,2 L11,2 Z"
                                        fill="#000000" />
                                    <rect fill="#000000" opacity="0.3" x="10" y="9"
                                        width="7" height="2" rx="1" />
                                    <rect fill="#000000" opacity="0.3" x="7" y="9"
                                        width="2" height="2" rx="1" />
                                    <rect fill="#000000" opacity="0.3" x="7" y="13"
                                        width="2" height="2" rx="1" />
                                    <rect fill="#000000" opacity="0.3" x="10" y="13"
                                        width="7" height="2" rx="1" />
                                    <rect fill="#000000" opacity="0.3" x="7" y="17"
                                        width="2" height="2" rx="1" />
                                    <rect fill="#000000" opacity="0.3" x="10" y="17"
                                        width="7" height="2" rx="1" />
                                </g>
                            </svg>
                        </span>
                        <!--end::Svg Icon-->
                    </span>
                    <span class="menu-title">@lang('Portfolio')</span>
                </a>
            </div> --}}
            {{-- Employees --}}
            {{-- <div class="menu-item">
                <a class="menu-link  {{ request()->is('partner/employees') ? 'active' : '' }}"
                    href="{{ url('partner/employees') }}">
                    <span class="menu-icon">
                        <!--begin::Svg Icon | path: icons/duotune/general/gen022.svg-->
                        <span class="svg-icon svg-icon-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none">
                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                    <rect x="0" y="0" width="24" height="24" />
                                    <path
                                        d="M4,4 L11.6314229,2.5691082 C11.8750185,2.52343403 12.1249815,2.52343403 12.3685771,2.5691082 L20,4 L20,13.2830094 C20,16.2173861 18.4883464,18.9447835 16,20.5 L12.5299989,22.6687507 C12.2057287,22.8714196 11.7942713,22.8714196 11.4700011,22.6687507 L8,20.5 C5.51165358,18.9447835 4,16.2173861 4,13.2830094 L4,4 Z"
                                        fill="#000000" opacity="0.3" />
                                    <path
                                        d="M12,11 C10.8954305,11 10,10.1045695 10,9 C10,7.8954305 10.8954305,7 12,7 C13.1045695,7 14,7.8954305 14,9 C14,10.1045695 13.1045695,11 12,11 Z"
                                        fill="#000000" opacity="0.3" />
                                    <path
                                        d="M7.00036205,16.4995035 C7.21569918,13.5165724 9.36772908,12 11.9907452,12 C14.6506758,12 16.8360465,13.4332455 16.9988413,16.5 C17.0053266,16.6221713 16.9988413,17 16.5815,17 C14.5228466,17 11.463736,17 7.4041679,17 C7.26484009,17 6.98863236,16.6619875 7.00036205,16.4995035 Z"
                                        fill="#000000" opacity="0.3" />
                                </g>
                            </svg>
                        </span>
                        <!--end::Svg Icon-->
                    </span>
                    <span class="menu-title">@lang('Employees')</span>
                </a>
            </div> --}}
            {{-- Opening Hours --}}
            {{-- <div class="menu-item">
                <a class="menu-link   {{ request()->is('partner/schedule-settings') ? 'active' : '' }}"
                    href="{{ url('partner/schedule-settings') }}">
                    <span class="menu-icon">
                        <!--begin::Svg Icon | path: icons/duotune/general/gen022.svg-->
                        <span class="svg-icon svg-icon-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none">
                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                    <rect x="0" y="0" width="24" height="24" />
                                    <path
                                        d="M7.14319965,19.3575259 C7.67122143,19.7615175 8.25104409,20.1012165 8.87097532,20.3649307 L7.89205065,22.0604779 C7.61590828,22.5387706 7.00431787,22.7026457 6.52602525,22.4265033 C6.04773263,22.150361 5.88385747,21.5387706 6.15999985,21.0604779 L7.14319965,19.3575259 Z M15.1367085,20.3616573 C15.756345,20.0972995 16.3358198,19.7569961 16.8634386,19.3524415 L17.8320512,21.0301278 C18.1081936,21.5084204 17.9443184,22.1200108 17.4660258,22.3961532 C16.9877332,22.6722956 16.3761428,22.5084204 16.1000004,22.0301278 L15.1367085,20.3616573 Z"
                                        fill="#000000" />
                                    <path
                                        d="M12,21 C7.581722,21 4,17.418278 4,13 C4,8.581722 7.581722,5 12,5 C16.418278,5 20,8.581722 20,13 C20,17.418278 16.418278,21 12,21 Z M19.068812,3.25407593 L20.8181344,5.00339833 C21.4039208,5.58918477 21.4039208,6.53893224 20.8181344,7.12471868 C20.2323479,7.71050512 19.2826005,7.71050512 18.696814,7.12471868 L16.9474916,5.37539627 C16.3617052,4.78960984 16.3617052,3.83986237 16.9474916,3.25407593 C17.5332781,2.66828949 18.4830255,2.66828949 19.068812,3.25407593 Z M5.29862906,2.88207799 C5.8844155,2.29629155 6.83416297,2.29629155 7.41994941,2.88207799 C8.00573585,3.46786443 8.00573585,4.4176119 7.41994941,5.00339833 L5.29862906,7.12471868 C4.71284263,7.71050512 3.76309516,7.71050512 3.17730872,7.12471868 C2.59152228,6.53893224 2.59152228,5.58918477 3.17730872,5.00339833 L5.29862906,2.88207799 Z"
                                        fill="#000000" opacity="0.3" />
                                    <path
                                        d="M11.9630156,7.5 L12.0475062,7.5 C12.3043819,7.5 12.5194647,7.69464724 12.5450248,7.95024814 L13,12.5 L16.2480695,14.3560397 C16.403857,14.4450611 16.5,14.6107328 16.5,14.7901613 L16.5,15 C16.5,15.2109164 16.3290185,15.3818979 16.1181021,15.3818979 C16.0841582,15.3818979 16.0503659,15.3773725 16.0176181,15.3684413 L11.3986612,14.1087258 C11.1672824,14.0456225 11.0132986,13.8271186 11.0316926,13.5879956 L11.4644883,7.96165175 C11.4845267,7.70115317 11.7017474,7.5 11.9630156,7.5 Z"
                                        fill="#000000" />
                                </g>
                            </svg>
                        </span>
                        <!--end::Svg Icon-->
                    </span>
                    <span class="menu-title">@lang('Schedule')</span>
                </a>
            </div> --}}
            {{-- Merit --}}
            {{-- <div class="menu-item">
                <a class="menu-link  {{ request()->is('partner/earnings') ? 'active' : '' }}"
                    href="{{ url('partner/earnings') }}">
                    <span class="menu-icon">
                        <!--begin::Svg Icon | path: icons/duotune/general/gen022.svg-->
                        <span class="svg-icon svg-icon-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none">
                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                    <rect x="0" y="0" width="24" height="24"></rect>
                                    <path
                                        d="M5,8.6862915 L5,5 L8.6862915,5 L11.5857864,2.10050506 L14.4852814,5 L19,5 L19,9.51471863 L21.4852814,12 L19,14.4852814 L19,19 L14.4852814,19 L11.5857864,21.8994949 L8.6862915,19 L5,19 L5,15.3137085 L1.6862915,12 L5,8.6862915 Z M12,15 C13.6568542,15 15,13.6568542 15,12 C15,10.3431458 13.6568542,9 12,9 C10.3431458,9 9,10.3431458 9,12 C9,13.6568542 10.3431458,15 12,15 Z"
                                        fill="#000000"></path>
                                </g>
                            </svg>

                        </span>
                        <!--end::Svg Icon-->
                    </span>
                    <span class="menu-title">@lang('Earnings')</span>
                </a>
            </div> --}}

            {{-- Booking Settings --}}
            {{-- <div class="menu-item">
                <a class="menu-link  {{ request()->is('partner/booking-settings') ? 'active' : '' }}"
                    href="{{ url('partner/booking-settings') }}">
                    <span class="menu-icon">
                        <!--begin::Svg Icon | path: icons/duotune/general/gen022.svg-->
                        <span class="svg-icon svg-icon-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                viewBox="0 0 24 24" fill="none">
                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                    <rect x="0" y="0" width="24" height="24"></rect>
                                    <path
                                        d="M5,8.6862915 L5,5 L8.6862915,5 L11.5857864,2.10050506 L14.4852814,5 L19,5 L19,9.51471863 L21.4852814,12 L19,14.4852814 L19,19 L14.4852814,19 L11.5857864,21.8994949 L8.6862915,19 L5,19 L5,15.3137085 L1.6862915,12 L5,8.6862915 Z M12,15 C13.6568542,15 15,13.6568542 15,12 C15,10.3431458 13.6568542,9 12,9 C10.3431458,9 9,10.3431458 9,12 C9,13.6568542 10.3431458,15 12,15 Z"
                                        fill="#000000"></path>
                                </g>
                            </svg>

                        </span>
                        <!--end::Svg Icon-->
                    </span>
                    <span class="menu-title">@lang('Buchungseinstellungen')</span>
                </a>
            </div> --}}


        </div>
        
        <!--end::Menu-->
    </div>
    <!--end::Aside Menu-->
</div>
