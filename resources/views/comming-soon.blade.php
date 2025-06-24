<!DOCTYPE html>
<html lang="de">
<head>

  
 <meta charset="utf-8">
 <meta name="keywords" content="{{ getOption('meta_keywords') }}" />
 <meta name="title" content="{{ getOption('meta_title') }}" />
 <meta name="description" content="{{ getOption('meta_description') }}" />
 <meta name="author" content="{{ getOption('site_name') }}" />
 <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

 <!-- Title -->
 <title>{{ getOption('site_name') }} -Kommt bald</title>
 
 <!-- Favicon Icon -->
 <link rel="shortcut icon" href="{{ asset(App\Models\Setting::getOption('favicon')) }}" />

<!-- inject css start -->

<link href="{{ asset('frontend')}}/css/theme-plugin.css?v={{getOption('version')}}" rel="stylesheet" />
<link href="{{ asset('frontend')}}/css/theme.min.css?v={{getOption('version')}}" rel="stylesheet" />

<!-- inject css end -->

</head>

<body>

<!-- page wrapper start -->

<div class="page-wrapper">



<!--body content start-->

<div class="page-content">

<!--coming soon start-->

<section class="fullscreen-banner p-0 o-hidden bg-pos-r" data-bg-img="{{ asset('frontend')}}/images/coming-bg.png">
  <div class="container-fluid px-md-8 h-100">
      <div class="row h-100 align-items-center">
        <div class="col-12">
        <div class="shadow p-5 rounded" data-bg-color="rgba(255,255,255,0.2)">
          <div class="row justify-content-between">
        <div class="col-lg-5 col-md-12">
          <div class="coming-soon">
            <h1 class="mt-4 mb-2 font-w-7">Kommt bald</h1> 
            <p>unsere Website befindet sich im Aufbau</p>
            <ul class="countdown list-inline d-flex justify-content-between" data-countdown="2022/03/20"></ul>
      
          </div>
        </div>
        <div class="col-lg-6 col-md-12 md-mt-5 text-lg-right">
        <img class="img-fluid d-inline" src="{{ asset('frontend')}}/images/coming-soon-img.png" alt="">
      </div>
    </div>
  </div>
    </div>
      </div>
    </div>
</section>

<!--coming soon end-->

</div>

<!--body content end--> 

</div>

<!-- page wrapper end -->
 
<!--back-to-top start-->

<div class="scroll-top"><a class="smoothscroll" href="#top"><i class="las la-angle-up"></i></a></div>

<!--back-to-top end-->

<!-- inject js start -->

<script src="{{ asset('frontend')}}/js/theme-plugin.js?v={{getOption('version')}}"></script>
<script src="{{ asset('frontend')}}/js/theme-script.js?v={{getOption('version')}}"></script>

<!-- inject js end -->

</body>

</html>
