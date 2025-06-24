<style>
    .kk-toast {
        visibility: hidden;
        min-width: 300px;
        max-width: 350px;
        margin-left: -150px;
        background-color: #333;
        color: #fff;
        text-align: left;
        border-radius: 2px;
        padding: 5px;
        position: fixed;
        z-index: 9999999999999;
        right: 30px; /* Distance from the right edge */
        top: 30px; /* Distance from the top edge */
        border-radius: 5px;
    }

    /* Show the snackbar when clicking on a button (class added with JavaScript) */
    .kk-toast.show {
        visibility: visible;
        /* Show the snackbar */
        /* Add animation: Take 0.5 seconds to fade in and out the snackbar.
        However, delay the fade out process for 2.5 seconds */
        -webkit-animation: fadein 0.5s, fadeout 0.5s 2.5s;
        animation: fadein 0.5s, fadeout 0.5s 2.5s;
    }

    /* Animations to fade the snackbar in and out */
    @-webkit-keyframes fadein {
        from {
            top: 0;
            opacity: 0;
        }
        to {
            top: 30px;
            opacity: 1;
        }
    }

    @keyframes fadein {
        from {
            top: 0;
            opacity: 0;
        }
        to {
            top: 30px;
            opacity: 1;
        }
    }

    @-webkit-keyframes fadeout {
        from {
            top: 30px;
            opacity: 1;
        }
        to {
            top: 0;
            opacity: 0;
        }
    }

    @keyframes fadeout {
        from {
            top: 30px;
            opacity: 1;
        }
        to {
            top: 0;
            opacity: 0;
        }
    }

    @media only screen and (max-width: 600px) {
        .kk-toast {
            top:80px; /* Adjusted distance from top for mobile view */
            right: 10px; /* Adjusted distance from right for mobile view */
            bottom: unset;
            left: unset;
            border-radius: 5px;
        }

        .kk-toast.show {
            -webkit-animation: fadeinDesktop 0.5s, fadeoutDesktop 0.5s 2.5s;
            animation: fadeinDesktop 0.5s, fadeoutDesktop 0.5s 2.5s;
        }
    }
</style>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
@if ($message = Session::get('message'))
    <script>
        $(document).ready(function() {
            Swal.fire({
                title: 'Erfolgreich!',
                text: '{!! $message !!}',
                icon: 'success',
                confirmButtonText: 'OK',
                customClass: {
                    confirmButton: 'btn btn-primary'
                },
                buttonsStyling: false
            });
        });
    </script>
@endif



@if ($message = Session::get('success'))
    {{-- {{ dd($message) }} --}}
    <div class="bg-success text-white kk-toast" data-animation="delay" data-autohide="true" role="alert"
        aria-live="assertive" aria-atomic="true">
        <div class="fs-6 fw-bolder toast-body relative">
            {{-- <img src="{{ asset(getOption('favicon')) }}" style="height: 20px;position: absolute;left: 15px;"> --}}
            <p class="m-0" style="color:#fff">{!! $message !!}</p>
        </div>
    </div>
@endif

@if ($message = Session::get('error'))
    <div class="bg-danger text-white kk-toast" data-animation="delay" data-autohide="true" role="alert"
        aria-live="assertive" aria-atomic="true">
        <div class="fs-6 fw-bolder toast-body relative">
            {{-- <img src="{{ asset(getOption('favicon')) }}" style="height: 20px;position: absolute;left: 15px;"> --}}
            <p class="m-0" style="color:#fff">{!! $message !!}</p>
        </div>
    </div>
@endif


@if ($message = Session::get('warning'))
    <div class="bg-warning text-white kk-toast" data-animation="delay" data-autohide="true" role="alert"
        aria-live="assertive" aria-atomic="true">
        <div class="fs-6 fw-bolder toast-body relative">
            {{-- <img src="{{ asset(getOption('favicon')) }}" style="height: 20px;position: absolute;left: 15px;"> --}}
            <p class="m-0" style="color:#fff">{!! $message !!}</p>
        </div>
    </div>
@endif

@if ($message = Session::get('info'))
    <div class="bg-info text-white kk-toast" data-animation="delay" data-autohide="true" role="alert"
        aria-live="assertive" aria-atomic="true">
        <div class="fs-6 fw-bolder toast-body relative">
            {{-- <img src="{{ asset(getOption('favicon')) }}" style="height: 20px;position: absolute;left: 15px;"> --}}
            <p class="m-0" style="color:#fff">{!! $message !!}</p>
        </div>
    </div>
@endif

@if ($errors->any())
    <div class="bg-danger text-white kk-toast" data-animation="delay" data-autohide="true" role="alert"
        aria-live="assertive" aria-atomic="true">
        <div class="fs-6 fw-bolder toast-body relative">
            @foreach ($errors->all() as $error)
                <li>
                    <p class="m-0" style="color:#fff">{!! $error !!}</p>
                </li>
            @endforeach
        </div>
    </div>
@endif


@push('script')
    <!-- jQuery -->
    <!--<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>-->

    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
    <script>
        // Preloader Area
        $(window).on('load', function() {
            $('.preloader').addClass('preloader-deactivate');

            $('.kk-toast').addClass('show');
            // After 3 seconds, remove the show class from DIV
            setTimeout(function() {
                $('.kk-toast').removeClass('show');
            }, 3000);
        });
    </script>
@endpush
