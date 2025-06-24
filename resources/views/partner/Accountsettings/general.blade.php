  <!-- General Form -->
  <div class="tab-pane fade show active" id="v-pills-general" role="tabpanel" aria-labelledby="v-pills-general-tab">

      <!-- Full Name -->
      <div class="mb-3">
          <label for="name" class="form-label fs-xs fw-medium content-color">Vollständiger Name
              <span class="text-danger">*</span></label>
          <input type="text" name="name" value="{{ Auth::user()->name }}"
              class="form-control custom-input progress-field" id="name">
      </div>
      <!-- description -->
      <div class="mb-3">
          <label for="desc" class="form-label fs-xs fw-medium content-color">Beschreibung
          </label>
          <textarea name="description" class="form-control  content-color progress-field" id="desc" rows="5"
              placeholder="Hier ist Platz für deine Beschreibung">
              {{ Auth::user()->partner_info->description }}
          </textarea>
      </div>
      <!-- categories  -->
      <div class="mb-3 badge-wrapper">
          <span class="fs-xs fw-medium content-color">
              Kategorie
          </span>
          <!-- Badges section  -->
          <div class="d-flex overflow-scroll badge-scroll gap-2 my-1">
              @foreach ($categories as $category)
                  <span style="font-size:13px" value="{{ $category->id }}" name="category_id"
                      onclick="selectedCategory(this, '{{ $category->id }}')"
                      class="progress-field badge rounded-filter {{ $category->id == Auth::user()->partner_info->category_id ? 'active' : '' }}">
                      {{ $category->name }}
                  </span>
              @endforeach
              <input type="hidden" name="category_id" id="category_id"
                  value="{{ Auth::user()->partner_info->category_id }}">

          </div>
      </div>

      <script>
          function selectedCategory(element, id) {
              document.querySelectorAll('.rounded-filter').forEach(el => el.classList.remove('active'));
              element.classList.add('active');

              // Set selected category ID to hidden input
              document.getElementById('category_id').value = id;
              console.log(id);
          }
      </script>

      <style>
          .badge.active {
              background-color: black;
              color: white;
          }
      </style>
      <!-- address -->
      <div class="d-flex flex-column my-5 fv-row">
          <!--begin::Label-->
          <label class="fs-xs content-color fw-bold mb-2 ">@lang('Address')</label>
          <!--end::Label-->
          <!--begin::Input-->
          <input class="form-control form-control-solid progress-field required" placeholder="@lang('Search Address')"
              name="search_address" value="{{ @Auth::user()->partner_info->address }}" id="addressSearch" />
          <input type="hidden" name="address" value="{{ Auth::user()->partner_info->address }}" />
          <input type="hidden" name="latitude" value="{{ Auth::user()->partner_info->latitude }}" />
          <input type="hidden" name="longitude"value="{{ Auth::user()->partner_info->longitude }}" />

          {{-- ...... add by waseem --}}
          <input type="hidden" name="country"
              value="{{ isset(Auth::user()->address->coutry) ? Auth::user()->address->coutry : 'Deutschland' }}" />
          <input type="hidden" name="city"
              value="{{ isset(Auth::user()->address->city) ? Auth::user()->address->city : '' }}" />
          <input type="hidden" name="zip"
              value="{{ isset(Auth::user()->address->zip) ? Auth::user()->address->zip : '' }}" />
          <input type="hidden" name="state"
              value="{{ isset(Auth::user()->address->state) ? Auth::user()->address->state : '' }}" />
          <!--end::Input-->
      </div>
      <div class="col-12">
          <!--begin::Map-->
          <div id="kk_address_map" class="w-100 rounded mb-2 mb-lg-0 mt-2" style="height: 300px">
          </div>
          <!--end::Map-->
      </div>
      <!-- Submit Button -->
      <!-- <button type="submit" class="btn btn-success">Submit</button> -->

  </div>



  {{-- <script>
    document.addEventListener('DOMContentLoaded', function() {
        const percentage = {{ $completion }};
        updateProfileProgress(percentage); // Use backend value only on page load
    });

    function calculateProfileCompletion() {
        const fields = document.querySelectorAll('.profile-form .progress-field');
        let filled = 0;
        let total = 0;

        fields.forEach(field => {
            const type = field.type;
            const tag = field.tagName.toLowerCase();

            if (type === 'hidden') return;

            if (type === 'checkbox') {
                total++;
                if (field.checked) filled++;
                return;
            }

            if (tag === 'span') {
                total++;
                if (field.classList.contains('active')) filled++;
                return;
            }

            if ((type === 'text' || type === 'tel') || tag === 'textarea') {
                total++;
                if (field.value && field.value.trim() !== '') filled++;
            }
        });

        const percentage = total > 0 ? Math.round((filled / total) * 100) : 0;
        updateProfileProgress(percentage);
    }

    function updateProfileProgress(percentage) {
        const circle = document.querySelector('.progress-ring-circle');
        if (circle) {
            const radius = circle.r.baseVal.value;
            const circumference = 2 * Math.PI * radius;

            circle.style.strokeDasharray = `${circumference} ${circumference}`;
            const offset = circumference - (percentage / 100) * circumference;
            circle.style.strokeDashoffset = offset;
        }

        const btn = document.querySelector('.completion-btn');
        const btn4profile = document.querySelector('.completion-btn-profile');
        if (btn) {
            btn.innerText = `${percentage}% Vollständig`;
        }
        if (btn4profile) {
            btn4profile.innerText = `${percentage}% Vollständig`;
        }

        // ✅ New: Update horizontal progress bar
        const progressBar = document.getElementById('progress');
        if (progressBar) {
            progressBar.style.width = `${percentage}%`;
        }
    }

    // Only recalculate on field input
    document.querySelectorAll('.profile-form .progress-field').forEach(field => {
        field.addEventListener('input', calculateProfileCompletion);
    });
</script> --}}

  <script>
      document.addEventListener('DOMContentLoaded', function() {
          let score = {{ $complete_profile ?? 0 }};
          if (score <= 1) {
              score = Math.round(score * 100);
          }
          console.log('Score:', score); // Debug
          updateProfileProgress(score);
      });

      // function updateProfileProgress(percentage) {
      //     const circle = document.querySelector('.progress-ring-circle');
      //     if (circle) {
      //         const radius = circle.r.baseVal.value;
      //         const circumference = 2 * Math.PI * radius;

      //         circle.style.strokeDasharray = `${circumference} ${circumference}`;
      //         const offset = circumference - (percentage / 100) * circumference;
      //         circle.style.strokeDashoffset = offset;
      //     }

      //     const btn = document.querySelector('.completion-btn');
      //     const btn4profile = document.querySelector('.completion-btn-profile');
      //     if (btn) {
      //         btn.innerText = `${percentage}% Vollständig`;
      //     }
      //     if (btn4profile) {
      //         btn4profile.innerText = `${percentage}% Vollständig`;
      //     }

      //     const progressBar = document.getElementById('progress');
      //     if (progressBar) {
      //         progressBar.style.width = `${percentage}%`;
      //     }
      // }

      function updateProfileProgress(percentage) {
          // Avatar modal circle
          const circle = document.querySelector('.progress-ring-circle');
          if (circle) {
              const radius = circle.r.baseVal.value;
              const circumference = 2 * Math.PI * radius;
              circle.style.strokeDasharray = `${circumference} ${circumference}`;
              const offset = circumference - (percentage / 100) * circumference;
              circle.style.strokeDashoffset = offset;
          }

          // Main profile progress bar (e.g., profile page)
          const progressBar = document.querySelector('#progress');
          if (progressBar) {
              progressBar.style.width = `${percentage}%`;
          }

          const statusText = document.querySelector('#statusText');
          if (statusText) {
              statusText.innerText = `${percentage}% vollständig`;
          }

          // Sidebar progress bar
          const sidebarProgress = document.querySelector('.sidebar-progress');
          if (sidebarProgress) {
              sidebarProgress.style.width = `${percentage}%`;
          }

          const sidebarText = document.querySelector('.sidebar-status-text');
          if (sidebarText) {
              sidebarText.innerText = `${percentage}% vollständig`;
          }

          // Optional button completion texts
          const btn = document.querySelector('.completion-btn');
          if (btn && !btn.classList.contains('sidebar-status-text')) {
              btn.innerText = `${percentage}% Vollständig`;
          }

          const btn4profile = document.querySelector('.completion-btn-profile');
          if (btn4profile) {
              btn4profile.innerText = `${percentage}% Vollständig`;
          }
      }
  </script>
