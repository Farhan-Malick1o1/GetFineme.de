@extends('layout.app')
@section('title', $page->title)

@section('content')
<section class="position-relative" style="    background: #060927;
color: #fff;">
    <div id="particles-js"><canvas class="particles-js-canvas-el" width="1295" height="252" style="width: 100%; height: 100%;"></canvas></div>
    <div class="container">
      <div class="row  text-center">
        <div class="col">
          <h1>{{$page->title}}</h1>
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center bg-transparent p-0 m-0">
              <li class="breadcrumb-item"><a class="text-white" href="{{url('/')}}">@lang('Home')</a>
              </li>
              <li class="breadcrumb-item active text-primary" aria-current="page">{{$page->title}}</li>
            </ol>
          </nav>
        </div>
      </div>
      <!-- / .row -->
    </div>
    <!-- / .container -->
  </section>
  
<div class="container" style="   margin-top: 50px; margin-bottom: 50px;">
  <div class="row justify-content-center">
    <div class="col-12 col-md-8">
        {!!$page->details!!}
    </div>
  </div>
</div>
@endsection