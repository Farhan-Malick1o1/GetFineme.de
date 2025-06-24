{{-- @if (!Cookie::get('cookie-consent'))
    <div class="modal fade" id="kk_cookie_modal" tabindex="-1" aria-hidden="true" data-backdrop="static"
        data-keyboard="false">
        <!--begin::Modal dialog-->
        <div class="modal-dialog modal-dialog-centered">
            <!--begin::Modal content-->
            <div class="modal-content rounded">
                <!--begin::Modal header-->
                <div class="modal-header pb-0 border-0 justify-content-between">
                    <h5 class="text-center w-100">@lang('Privacy Settings')</h5>
                    <!-- Add the close button -->
                    <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
                </div>
                <!--begin::Modal header-->
                <!--begin::Modal body-->
                <div class="modal-body scroll-y pt-0 pb-15">
                    <!--begin:Form-->
                    <div class="text-center">
                        <p>@lang('We use cookies to personalize content and ads, to provide social media features and to analyze traffic to our website. We also share information about your use of our website with our social media, advertising and analytics partners.') <a href="{{ url('privacy-policy') }}">@lang('Cookie Policy')</a></p>

                        <button type="button" data-toggle="modal" data-target="#kk_cookie_reject_modal"
                            class="btn btn-light me-3 mb-2">@lang('Cookie-Einstellungen')</button>
                        <a href="{{ route('cookieConsent') }}" class="btn btn-primary mb-2">
                            @lang('Accept all cookies')
                        </a>
                    </div>
                    <!--end::Actions-->
                    <!--end:Form-->
                </div>
                <!--end::Modal body-->
            </div>
            <!--end::Modal content-->
        </div>
        <!--end::Modal dialog-->
    </div>


    <!--end::Modal - New Product/Service-->

    <div class="modal fade" id="kk_cookie_reject_modal" tabindex="-1" aria-hidden="true">
        <!--begin::Modal dialog-->
        <div class="modal-dialog modal-dialog-centered">
            <!--begin::Modal content-->
            <div class="modal-content rounded">
                <!--begin::Modal header-->
                <div class="modal-header pb-0 border-0 justify-content-between">
                    <h5 class="modal-title">@lang('Privacy Preference Center')</h5>
                    <!--begin::Close-->
                    <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                        <!--begin::Svg Icon | path: icons/duotune/arrows/arr061.svg-->
                        <span class="svg-icon svg-icon-1">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none">
                                <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1"
                                    transform="rotate(-45 6 17.3137)" fill="black" />
                                <rect x="7.41422" y="6" width="16" height="2" rx="1"
                                    transform="rotate(45 7.41422 6)" fill="black" />
                            </svg>
                        </span>
                        <!--end::Svg Icon-->
                    </div>
                    <!--end::Close-->
                </div>
                <!--begin::Modal header-->
                <!--begin::Modal body-->
                <div class="modal-body scroll-y pt-0 pb-15">
                    <!--begin:Form-->
                    <div class="">
                        <p>@lang('When you visit a website, this information can be stored or retrieved in your browser, usually in the form of cookies. This information may be about you, your preferences or your device and is mainly used to make the website work as you expect it to. The information does not usually identify you directly, but it can provide you with a more personalized web experience. Because we respect your right to privacy, you may not allow some types of cookies. Click on the other category headings to learn more and change our default settings. However, blocking some types of cookies may impact your experience of the website and the services we are able to offer.')</p>
                        <a href="{{ url('privacy-policy') }}">@lang('Cookie Policy')</a>

                        <h6>@lang('Manage consent settings')</h6>
                        <div id="accordion">
                            <div class="card">
                                <div class="card-header p-0" id="headingOne">
                                    <h5 class="mb-0">
                                        <button class="btn text-start w-100" data-toggle="collapse"
                                            data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                            @lang('Strictly necessary cookies') <span class="float-end text-end">@lang('Always active')</span>
                                        </button>
                                    </h5>
                                </div>

                                <div id="collapseOne" class="collapse show" aria-labelledby="headingOne"
                                    data-parent="#accordion">
                                    <div class="card-body">
                                        @lang('These cookies are necessary for the website to function and cannot be switched off in your systems. Typically, these cookies are only set in response to actions taken by you, which correspond to a request for a service, such as B. setting your privacy preferences, logging in or filling out forms. You can set your browser to block or alert you about these cookies. However, some areas of the website will then not work. These cookies do not store any personal data.')
                                    </div>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-header p-0" id="headingTwo">
                                    <h5 class="mb-0">
                                        <button class="btn text-start w-100" data-toggle="collapse"
                                            data-target="#collapseTwo" aria-expanded="true" aria-controls="collapseTwo">
                                            @lang('Performance Cookies')
                                            <span class="float-end text-end">
                                                <!-- Default checked -->
                                                <!-- Rounded switch -->
                                                <label class="switch">
                                                    <input type="checkbox">
                                                    <span class="slider round"></span>
                                                </label>
                                            </span>
                                        </button>
                                    </h5>
                                </div>
                                <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo"
                                    data-parent="#accordion">
                                    <div class="card-body">
                                        @lang('These cookies allow us to count visits and traffic sources so we can measure and improve the performance of our website. They help us answer questions about which pages are most popular, which are least used, and how visitors move around the site. All information collected by these cookies is aggregated and therefore anonymous. If you do not allow these cookies, we cannot know when you have visited our website.')
                                    </div>
                                </div>
                            </div>

                            <div class="card">
                                <div class="card-header p-0" id="headingThree">
                                    <h5 class="mb-0">
                                        <button class="btn text-start w-100" data-toggle="collapse"
                                            data-target="#collapseThree" aria-expanded="true"
                                            aria-controls="collapseThree">
                                            @lang('Functional cookies')
                                            <span class="float-end text-end">
                                                <!-- Default checked -->
                                                <!-- Rounded switch -->
                                                <label class="switch">
                                                    <input type="checkbox">
                                                    <span class="slider round"></span>
                                                </label>
                                            </span>
                                        </button>
                                    </h5>
                                </div>
                                <div id="collapseThree" class="collapse" aria-labelledby="headingThree"
                                    data-parent="#accordion">
                                    <div class="card-body">
                                        Diese Cookies ermöglichen es der Website, erweiterte Funktionalität und
                                        Personalisierung bereitzustellen. Sie können von uns oder von Dritten gesetzt
                                        werden, deren Dienste wir auf unseren Seiten verwenden. Wenn Sie diese Cookies
                                        nicht zulassen, funktionieren einige oder alle dieser Dienste möglicherweise
                                        nicht richtig.
                                    </div>
                                </div>
                            </div>

                            <div class="card">
                                <div class="card-header p-0" id="headingFour">
                                    <h5 class="mb-0">
                                        <button class="btn text-start w-100" data-toggle="collapse"
                                            data-target="#collapseFour" aria-expanded="true"
                                            aria-controls="collapseFour">
                                            @lang('Cookies für Marketingzwecke')
                                            <span class="float-end text-end">
                                                <!-- Default checked -->
                                                <!-- Rounded switch -->
                                                <label class="switch">
                                                    <input type="checkbox">
                                                    <span class="slider round"></span>
                                                </label>
                                            </span>
                                        </button>
                                    </h5>
                                </div>
                                <div id="collapseFour" class="collapse" aria-labelledby="headingFour"
                                    data-parent="#accordion">
                                    <div class="card-body">
                                        @lang('These cookies may be set through our website by our advertising partners. They may be used by those companies to build a profile of your interests and show you relevant ads on other websites. They do not store directly personally identifiable information, but are based on uniquely identifying your browser and internet device. If you do not allow these cookies, you will experience less targeted advertising.')
                                    </div>
                                </div>
                            </div>

                        </div>


                        <div class="d-flex justify-content-around mt-2">
                            <a href="{{ route('cookieConsent') }}" class="btn btn-secondary">
                                @lang('Speichern')
                            </a>
                            <a href="{{ route('cookieConsent') }}" class="btn btn-dark">
                                @lang('Alles ablehnen')
                            </a>
                            <a href="{{ route('cookieConsent') }}" class="btn btn-primary">
                                @lang('Alles akzeptieren')
                            </a>
                        </div>
                    </div>
                    <!--end::Actions-->
                    <!--end:Form-->
                </div>
                <!--end::Modal body-->
            </div>
            <!--end::Modal content-->
        </div>
        <!--end::Modal dialog-->
    </div>

    @push('script')
        <script type="text/javascript">
            $(document).ready(function() {
                setTimeout(function() {
                    $('#kk_cookie_modal').modal({
                        backdrop: 'static',
                        keyboard: false
                    }).modal('show');
                }, 100);
            });
        </script>
    @endpush
@endif --}}
@if (!Cookie::get('cookie-consent'))
    <!-- Cookie Consent Footer -->
    <div id="kk_cookie_footer" class="fixed-bottom bg-white p-3 shadow">
        <div class="container text-center">
            <div class="d-flex justify-content-between align-items-center">
                <p class="mb-0">
                    @lang('Wir verwenden Cookies, um Inhalte und Anzeigen zu personalisieren, Funktionen für soziale Medien bereitzustellen und den Datenverkehr auf unserer Website zu analysieren. Wir teilen auch Informationen über Ihre Nutzung unserer Website mit unseren Social-Media-, Werbe- und Analysepartnern.') 
                    <a href="{{ url('privacy-policy') }}">@lang('Cookie-Richtlinie')</a>
                </p>
                <button id="closeCookieConsent" class="btn-close" aria-label="@lang('Schließen')"></button>
            </div>
            <div class="mt-2">
                <button type="button" data-toggle="modal" data-target="#kk_cookie_reject_modal" class="btn btn-light me-2">@lang('Cookie-Einstellungen')</button>
                <a href="{{ route('cookieConsent') }}" class="btn btn-primary">@lang('Alle Cookies akzeptieren')</a>
            </div>
        </div>
    </div>

    <!-- Cookie Preference Modal -->
    <div class="modal fade" id="kk_cookie_reject_modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded">
                <div class="modal-header pb-0 border-0 justify-content-between">
                    <h5 class="modal-title">@lang('Datenschutz-Einstellungscenter')</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="@lang('Schließen')"></button>
                </div>
                <div class="modal-body scroll-y pt-0 pb-15">
                    <div>
                        <p>@lang('Wenn Sie eine Website besuchen, können diese Informationen in Ihrem Browser gespeichert oder abgerufen werden, normalerweise in Form von Cookies. Diese Informationen können sich auf Sie, Ihre Präferenzen oder Ihr Gerät beziehen und werden hauptsächlich verwendet, um die Website so zu gestalten, wie Sie es erwarten. Die Informationen identifizieren Sie normalerweise nicht direkt, können Ihnen jedoch ein personalisierteres Web-Erlebnis bieten. Da wir Ihr Recht auf Privatsphäre respektieren, können Sie einige Arten von Cookies nicht zulassen. Klicken Sie auf die anderen Kategorien, um mehr zu erfahren und unsere Standardeinstellungen zu ändern. Das Blockieren einiger Arten von Cookies kann jedoch Ihre Erfahrung mit der Website und den von uns angebotenen Diensten beeinträchtigen.') </p>
                        <a href="{{ url('privacy-policy') }}">@lang('Cookie-Richtlinie')</a>

                        <h6>@lang('Verwalten Sie die Zustimmungseinstellungen')</h6>
                        <div id="accordion">
                            <div class="card">
                                <div class="card-header p-0" id="headingOne">
                                    <h5 class="mb-0">
                                        <button class="btn text-start w-100" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                            @lang('Unbedingt erforderliche Cookies') <span class="float-end text-end">@lang('Immer aktiv')</span>
                                        </button>
                                    </h5>
                                </div>
                                <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordion">
                                    <div class="card-body">
                                        @lang('Diese Cookies sind für das Funktionieren der Website erforderlich und können in Ihren Systemen nicht deaktiviert werden. Diese Cookies werden normalerweise nur als Reaktion auf von Ihnen durchgeführte Aktionen gesetzt, die einer Anfrage nach einem Dienst entsprechen, z. B. das Festlegen Ihrer Datenschutzeinstellungen, das Einloggen oder das Ausfüllen von Formularen. Sie können Ihren Browser so einstellen, dass er diese Cookies blockiert oder Sie darüber informiert. Einige Bereiche der Website funktionieren dann jedoch nicht. Diese Cookies speichern keine persönlichen Daten.')
                                    </div>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-header p-0" id="headingTwo">
                                    <h5 class="mb-0">
                                        <button class="btn text-start w-100" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="true" aria-controls="collapseTwo">
                                            @lang('Leistungs-Cookies')
                                            <span class="float-end text-end">
                                                <label class="switch">
                                                    <input type="checkbox">
                                                    <span class="slider round"></span>
                                                </label>
                                            </span>
                                        </button>
                                    </h5>
                                </div>
                                <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordion">
                                    <div class="card-body">
                                        @lang('Diese Cookies ermöglichen es uns, Besuche und Datenverkehrsquellen zu zählen, damit wir die Leistung unserer Website messen und verbessern können. Sie helfen uns, Fragen zu beantworten, welche Seiten am beliebtesten sind, welche am wenigsten genutzt werden und wie sich Besucher auf der Website bewegen. Alle von diesen Cookies gesammelten Informationen sind aggregiert und daher anonym. Wenn Sie diese Cookies nicht zulassen, können wir nicht wissen, wann Sie unsere Website besucht haben.')
                                    </div>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-header p-0" id="headingThree">
                                    <h5 class="mb-0">
                                        <button class="btn text-start w-100" data-toggle="collapse" data-target="#collapseThree" aria-expanded="true" aria-controls="collapseThree">
                                            @lang('Funktionale Cookies')
                                            <span class="float-end text-end">
                                                <label class="switch">
                                                    <input type="checkbox">
                                                    <span class="slider round"></span>
                                                </label>
                                            </span>
                                        </button>
                                    </h5>
                                </div>
                                <div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#accordion">
                                    <div class="card-body">
                                        @lang('Diese Cookies ermöglichen es der Website, erweiterte Funktionalität und Personalisierung bereitzustellen. Sie können von uns oder von Dritten gesetzt werden, deren Dienste wir auf unseren Seiten verwenden. Wenn Sie diese Cookies nicht zulassen, funktionieren einige oder alle dieser Dienste möglicherweise nicht richtig.')
                                    </div>
                                </div>
                            </div>
                            <div class="card">
                                <div class="card-header p-0" id="headingFour">
                                    <h5 class="mb-0">
                                        <button class="btn text-start w-100" data-toggle="collapse" data-target="#collapseFour" aria-expanded="true" aria-controls="collapseFour">
                                            @lang('Cookies für Marketingzwecke')
                                            <span class="float-end text-end">
                                                <label class="switch">
                                                    <input type="checkbox">
                                                    <span class="slider round"></span>
                                                </label>
                                            </span>
                                        </button>
                                    </h5>
                                </div>
                                <div id="collapseFour" class="collapse" aria-labelledby="headingFour" data-parent="#accordion">
                                    <div class="card-body">
                                        @lang('Diese Cookies können über unsere Website von unseren Werbepartnern gesetzt werden. Sie können von diesen Unternehmen verwendet werden, um ein Profil Ihrer Interessen zu erstellen und Ihnen relevante Anzeigen auf anderen Websites anzuzeigen. Sie speichern keine direkt personenbezogenen Informationen, sondern basieren auf der eindeutigen Identifizierung Ihres Browsers und Internetgeräts. Wenn Sie diese Cookies nicht zulassen, erhalten Sie weniger zielgerichtete Werbung.')
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-around mt-2">
                            <a href="{{ route('cookieConsent') }}" class="btn btn-secondary">@lang('Speichern')</a>
                            <a href="{{ route('cookieConsent') }}" class="btn btn-dark">@lang('Alles ablehnen')</a>
                            <a href="{{ route('cookieConsent') }}" class="btn btn-primary">@lang('Alles akzeptieren')</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('script')
        <script type="text/javascript">
            $(document).ready(function() {
                // Close cookie consent footer
                $('#closeCookieConsent').on('click', function() {
                    $('#kk_cookie_footer').fadeOut(); // Hide the footer
                });
            });
        </script>
    @endpush
@endif


<style>
    #kk_cookie_footer {
    border-top: 1px solid #ccc; /* Optional border on top */
    border-radius: ; /* Rounded corners at the top */
}

#kk_cookie_footer a {
    color: white; /* Link color */
}

#kk_cookie_footer a:hover {
    text-decoration: underline; /* Underline on hover */
}
#closeCookieConsent {
    /* background: none; */
    border: none;
    cursor: pointer;
    margin-left: 2%;
    margin-bottom: 2.2%;
}

#closeCookieConsent:hover {
    color: #ff0000; /* Change color on hover */
}

</style>