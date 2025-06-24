@extends('layout.app')
@section('title', __('faq-contact'))

@section('content')
    <section id="faq-contact">
        <div class="container">
            <div class="row">
                <div class="col-lg-12  col-sm-12">
                    <div class="faq_title mb-5">
                        <h1 class="font-w-5 fs-3 ">@lang('FAQ - Frequently Asked Questions')</h1>
                        <p>@lang('Please check our FAQs first before contacting us')</p>
                    </div>
                    <div class="faq_content col-11">
                        <div id="accordion" class="accordion">
                            @foreach ($faqs as $key => $faq)
                                <div class="card border-0  mb-5">
                                    <div class="card-header border mb-0 bg-primary">
                                        <a href="#collapse{{ $key }}"
                                            class="text-light text-decoration-none text-decoration-none"
                                            data-toggle="collapse" data-parent="#accordion" aria-expanded="true">
                                            <h6>@lang($faq->question)</h6>
                                        </a>
                                    </div>
                                    <div id="collapse{{ $key }}" class="collapse" data-parent="#accordion">
                                        <div class="card-body text-muted">@lang($faq->answer)</div>
                                    </div>
                                </div>
                            @endforeach

                        </div>

                    </div>
                </div>
                
            </div>
        </div>
    </section>

@endsection
