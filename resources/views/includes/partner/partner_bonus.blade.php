<style>
      :root {
          --color-white: #fff;
          --color-black: #333;
          --color-gray: #75787b;
          --color-gray-light: #bbb;
          --color-gray-disabled: #e8e8e8;
          --color-green: #EEB609;
          --color-green-dark: #383;
          --font-size-small: 0.75rem;
          --font-size-default: 1rem;
      }
  
  
      .kk-progress-bar {
          display: flex;
          justify-content: space-between;
          list-style: none;
          padding: 0;
          margin: 0 0 1rem 0;
      }
  
      .kk-progress-bar li {
          flex: 2;
          position: relative;
          padding: 0 0 14px 14px;
          font-size: var(--font-size-default);
          line-height: 4;
          color: var(--color-green);
          font-weight: 600;
          white-space: nowrap;
          overflow: visible;
          min-width: 0;
          text-align: center;
  
      }
  
      .kk-progress-bar li:first-child {
          text-align: left !important;
      }
  
      .kk-progress-bar li:first-child,
      .kk-progress-bar li:last-child {
          flex: 1;
      }
  
      .kk-progress-bar li:last-child {
          text-align: right;
      }
  
      .kk-progress-bar li:before {
          content: "";
          display: block;
          width: 30px;
          height: 30px;
          background-color: var(--color-gray-disabled);
          border-radius: 50%;
          border: 2px solid var(--color-white);
          position: absolute;
          left: calc(50% - 6px);
          bottom: -7px;
          z-index: 3;
          transition: all 0.2s ease-in-out;
      }
  
      .kk-progress-bar li:first-child:before {
          left: 0;
      }
  
      .kk-progress-bar li:last-child:before {
          right: 0;
          left: auto;
      }
  
      .kk-progress-bar span {
          transition: opacity 0.3s ease-in-out;
      }
  
      .kk-progress-bar li:not(.is-active) span {
          opacity: 0;
      }
  
      /* .kk-progress-bar .is-complete:not(:first-child):after,
  .kk-progress-bar .is-active:not(:first-child):after {
      content: "";
      display: block;
      width: 100%;
      position: absolute;
      bottom: 5px;
      left: -50%;
      z-index: 2;
      background: linear-gradient(to right,#EEB609  0%, #EEB609 80%, #e8e8e8 80%, #e8e8e8 100%);
      height: 4px;
      border: unset;
  } */
      .kk-progress-bar li:not(:first-child):after {
          content: "";
          display: block;
          width: -webkit-fill-available;
          position: absolute;
          bottom: 5px;
          left: -50%;
          z-index: 2;
          border-bottom: 4px solid var(--color-gray-disabled);
      }
  
      .kk-progress-bar li:last-child span {
          width: 200%;
          display: inline-block;
          position: absolute;
          left: -100%;
      }
  
      .kk-progress-bar .is-complete:last-child:after,
      .kk-progress-bar .is-active:last-child:after {
          width: 200%;
          left: -100%;
      }
  
      .kk-progress-bar .is-complete:before {
          background-color: var(--color-green);
          content: "✓";
          color: #fff;
          text-align: center;
          align-items: center;
          font-size: 18px;
          line-height: 1.5;
      }
  
      .kk-progress-bar .is-active:before,
      .kk-progress-bar li:hover:before,
      .kk-progress-bar .is-hovered:before {
          background-color: var(--color-white);
          border-color: var(--color-green);
      }
  
      .kk-progress-bar li:hover:before,
      .kk-progress-bar .is-hovered:before {
          transform: scale(1.13);
      }
  
      .kk-progress-bar li:hover span,
      .kk-progress-bar li.is-hovered span {
          opacity: 1;
      }
  
      .kk-progress-bar:hover li:not(:hover) span {
          opacity: 0;
      }
  
      .kk-progress-bar .has-changes {
          opacity: 1 !important;
      }
  
      .kk-progress-bar .has-changes:before {
          content: "";
          display: block;
          width: 8px;
          height: 8px;
          position: absolute;
          left: calc(50% - 4px);
          bottom: -20px;
      }
  
      .kk-progress-bar li i {
          position: absolute;
          right: 18px;
          top: -30px;
          padding: 8px 5px;
          font-size: 20px;
          border-radius: 50px;
          color: #eeb609;
          animation-name: fa-beat-fade;
      }
  
      @keyframes fa-beat-fade {
  
          0%,
          100% {
              opacity: 0.4;
              -webkit-transform: scale(1);
              transform: scale(1);
          }
  
          50% {
              opacity: 1;
              -webkit-transform: scale(1.125);
              transform: scale(1.125);
          }
      }
  
      .fa-beat-fade {
          -webkit-animation-name: fa-beat-fade;
          animation-name: fa-beat-fade;
          -webkit-animation-iteration-count: var(--fa-animation-iteration-count, infinite);
          animation-iteration-count: var(--fa-animation-iteration-count, infinite);
          -webkit-animation-timing-function: var(--fa-animation-timing, cubic-bezier(.4, 0, .6, 1));
          animation-timing-function: var(--fa-animation-timing, cubic-bezier(.4, 0, .6, 1));
      }
  
      .fa-beat-fade,
      .fa-fade {
          -webkit-animation-delay: var(--fa-animation-delay, 0s);
          animation-delay: var(--fa-animation-delay, 0s);
          -webkit-animation-direction: var(--fa-animation-direction, normal);
          animation-direction: var(--fa-animation-direction, normal);
          -webkit-animation-duration: var(--fa-animation-duration, 2s);
          animation-duration: var(--fa-animation-duration, 2s);
      }
  
      .fa,
      .fa-brands,
      .fa-classic,
      .fa-duotone,
      .fa-light,
      .fa-regular,
      .fa-sharp,
      .fa-sharp-solid,
      .fa-solid,
      .fa-thin,
      .fab,
      .fad,
      .fal,
      .far,
      .fas,
      .fass,
      .fat {
          -moz-osx-font-smoothing: grayscale;
          -webkit-font-smoothing: antialiased;
          display: var(--fa-display, inline-block);
          font-style: normal;
          font-variant: normal;
          line-height: 1;
          text-rendering: auto;
      }
  
      .fa-beat-fade {
          -webkit-animation-name: fa-beat-fade;
          animation-name: fa-beat-fade;
          -webkit-animation-delay: var(--fa-animation-delay, 0s);
          animation-delay: var(--fa-animation-delay, 0s);
          -webkit-animation-direction: var(--fa-animation-direction, normal);
          animation-direction: var(--fa-animation-direction, normal);
          -webkit-animation-duration: var(--fa-animation-duration, 2s);
          animation-duration: var(--fa-animation-duration, 2s);
          -webkit-animation-iteration-count: var(--fa-animation-iteration-count, infinite);
          animation-iteration-count: var(--fa-animation-iteration-count, infinite);
          -webkit-animation-timing-function: var(--fa-animation-timing, cubic-bezier(0.4, 0, 0.6, 1));
          animation-timing-function: var(--fa-animation-timing, cubic-bezier(0.4, 0, 0.6, 1));
      }
  
      .completed-bar {
          height: 4px;
          width: 0%;
          background: #eeb609;
          z-index: 2;
          margin-top: -21px;
          display: block;
          border-radius: 50px;
          position: relative;
      }
  
      .completed-bar .tag {
          position: absolute;
          left: -7px;
          z-index: 999;
          background: var(--bs-active-primary);
          padding: 5px;
          color: #fff;
          font-weight: 700;
          top: 16px;
          font-size: 12px;
      }
  
      .completed-bar .tag::before {
          content: "";
          position: absolute;
          top: -19px;
          left: 16%;
          border: 10px solid transparent;
          border-bottom: 10px solid var(--bs-active-primary);
  
      }
  </style>
  @php
      
      $width = 0;
      $total_spend_limit = 1000;
      if (Auth::user()->total_spend <= 100) {
          $width = 0;
      } elseif (Auth::user()->total_spend > 0 && Auth::user()->total_spend < $total_spend_limit) {
          $width = (Auth::user()->total_spend / $total_spend_limit) * 100;
      } else {
          $width = 100;
      }
      
      $user_level = Auth::user()->level; //start from 1
      
  @endphp
  {{-- bonus section coment by waseem and awas bhai --}} 
  <section class="bg-white card mb-5 p-5 pb-15">
      
      {{-- <div class="bg-light-dark p-4 text-center mb-5">
          <img src="{{ asset(App\Models\Level::find($user_level)->icon) }}" class="h-40px">
          <h3 class="pt-3 text-primary">You are <span>{{ App\Models\Level::find($user_level)->name }}</span></h3>
      </div> --}}
  
  
       <h2 class="text-center">@lang('Bonous')</h2>
      <ol class="kk-progress-bar">
          {{-- level - 1 --}}
          <li class="is-complete">
              <span style="position:relative">{{ currencyFormat(0) }} <i class="fas fa-crown fa-fw fa-2x fa-beat-fade"
                      style="--fa-animation-duration:2s;"></i></span>
          </li>
          {{-- level - 2  --}}
          <li class="{{ $user_level == 1 ? 'is-active' : '' }} {{ $user_level >= 1 ? 'is-complete' : '' }}">
              <span style="position:relative">{{ currencyFormat(250) }}<i class="fas fa-crown fa-fw fa-2x fa-beat-fade"
                      style="--fa-animation-duration:2s;"></i></span>
          </li>
          {{-- level -3  --}}
          <li class="{{ $user_level == 2 ? 'is-active' : '' }} {{ $user_level >= 2 ? 'is-complete' : '' }}">
              <span style="position:relative">{{ currencyFormat(500) }}<i class="fas fa-crown fa-fw fa-2x fa-beat-fade"
                      style="--fa-animation-duration:2s;"></i></span>
          </li>
          {{-- level - 4  --}}
          <li class="{{ $user_level == 3 ? 'is-active' : '' }} {{ $user_level >= 3 ? 'is-complete' : '' }}">
              <span style="position:relative">{{ currencyFormat(750) }}<i class="fas fa-crown fa-fw fa-2x fa-beat-fade"
                      style="--fa-animation-duration:2s;"></i></span>
          </li>
          {{-- level - 5  --}}
          <li class="{{ $user_level == 4 ? 'is-active' : '' }} {{ $user_level >= 4 ? 'is-complete' : '' }}">
              <span style="position:relative">{{ currencyFormat(1000) }}<i class="fas fa-crown fa-fw fa-2x fa-beat-fade"
                      style="--fa-animation-duration:2s;"></i></span>
          </li>
      </ol>
      <div class="completed-bar" data-width="{{ $width }}">
          <span class="tag">{{ currencyFormat(Auth::user()->total_spend) }}</span>
      </div>
  </section>
  

  
  @push('script')
      <script>
          $(document).ready(function() {
              var width = $('.completed-bar').data('width');
              $('.completed-bar').css('width', width + '%');
              
              $("li").on('click', function () {
                  $('#exampleModal').modal('show');
              })
              $(".dismisss,.close").on('click', function () {
                  $('#exampleModal').modal('hide')
              })
          });
      </script>
  @endpush
  