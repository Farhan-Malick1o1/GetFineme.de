<!-- Contact Form -->
<div class="tab-pane fade" id="v-pills-contact" role="tabpanel" aria-labelledby="v-pills-contact-tab">
    <!-- phone -->
    <div class="mb-3">
        <label for="phone" class="form-label fs-xs fw-medium content-color">Telefonnummer
            <span class="text-danger">*</span></label><br>
        {{-- <input type="tell" class="form-control custom-input progress-field" id="phone" > --}}
        <input type="tel" id="mobile" name="mobile" class="form-control progress-field"
            placeholder="@lang('Phone Number')" value="{{ Auth::user()->mobile }}">
    </div>

    <!-- Terms -->
    {{-- <div class="form-check mb-3 d-flex gap-2 align-items-center">
        <input type="checkbox" class="form-check-input progress-field" id="terms"
            style="width: 16px; height: 16px;">
        <label class="form-check-label fs-xs fw-medium text-grey" for="terms">Kontakt über
            Whatsapp zulassen</label>
    </div> --}}

    <!-- website -->
    <div class="mb-3">
        <label for="website" class="form-label fs-xs fw-medium content-color">Website
        </label>
        <input type="text" name="website" class="form-control form-control-lg form-control-solid progress-field"
            placeholder="@lang('https://')"
            value="{{ isset(Auth::user()->partner_info->website) ? Auth::user()->partner_info->website : '' }}">
    </div>

    <!-- instagram -->
    <div class="mb-3">
        <label for="insta" class="form-label fs-xs fw-medium content-color">Instagram
        </label>
        <input type="text" name="instagram" class="form-control form-control-lg form-control-solid progress-field"
            placeholder="@lang('Instagram')"
            value="{{ isset(Auth::user()->partner_info->instagram) ? Auth::user()->partner_info->instagram : '' }}">
    </div>
    <!-- Tiktok -->
    <div class="mb-3">
        <label for="insta" class="form-label fs-xs fw-medium content-color">Tiktok</label>
        <input type="text" name="tiktok" class="form-control form-control-lg form-control-solid progress-field"
            placeholder="@lang('Tiktok')"
            value="{{ isset(Auth::user()->partner_info->tiktok) ? Auth::user()->partner_info->tiktok : '' }}">
    </div>
    <!-- email -->
    <div class="mb-3">
        <label for="email" class="form-label fs-xs fw-medium content-color">E-Mail </label>
        <input type="text" name="email"
            class="form-control form-control-lg form-control-solid mb-3 mb-lg-0 progress-field"
            placeholder="@lang('Enter your email')" value="{{ Auth::user()->email }}">

    </div>
</div>
