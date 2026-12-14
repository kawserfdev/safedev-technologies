@php
    $iq ??= app(\App\Services\InqordHomeContent::class);
    $c ??= $iq->all();
    $g ??= $c['general'];
    $ia ??= fn ($path) => url('assets/inqord/' . $path);
@endphp
    @if (session('success'))
        <div class="site-flash" id="siteFlash">{{ session('success') }}</div>
    @elseif ($errors->any())
        <div class="site-flash err" id="siteFlash">{{ $errors->first() }}</div>
    @endif

    <!-- Popup Overlay -->
    <div class="quotation--popup-overly"></div>
    <!-- Popup Container -->
    <div class="quotation--popup-extra-header" id="quotation--popup">
      <div class="modal-content">
        <div class="container">
          <div class="row">
            <div class="col-md-4 col-lg-4 col-sm-12 col-xs-12">
              <div class="prt-newslettercontent">
                <h3 class="prt-pop-quotationform-title">{{ $c['quote']['title'] }}</h3>
                <p class="prt-pop-quotationform-details">{{ $c['quote']['text'] }}</p>
              </div>
            </div>
            <div class="col-md-8 col-lg-8 col-sm-12 col-xs-12">
              <div class="popup-right">
                <form id="quotationForm" method="post" action="{{ route('frontend.consultancy.store') }}">
                  @csrf
                  <input type="hidden" name="name" id="quoteName">
                  <input type="hidden" name="message" id="quoteMessage">
                  @php $q = $c['quote']; @endphp
                  <!-- Step 1 -->
                  <div class="form-step active">
                    <div class="row">
                      <div class="col-lg-12">
                        <p> <label for="firstName">{{ $q['l_first'] }}</label>
                          <input type="text" id="firstName" placeholder="{{ $q['p_first'] }}" required maxlength="120">
                        </p>
                      </div>
                      <div class="col-lg-6">
                        <p> <label for="email">{{ $q['l_email'] }}</label>
                          <input type="email" id="email" name="email" placeholder="{{ $q['p_email'] }}" required maxlength="120">
                        </p>
                      </div>
                      <div class="col-lg-6">
                        <p> <label for="lastName">{{ $q['l_last'] }}</label>
                          <input type="text" id="lastName" placeholder="{{ $q['p_last'] }}" required maxlength="120">
                        </p>
                      </div>
                      <div class="col-lg-6">
                        <p> <label for="companyName">{{ $q['l_company'] }}</label>
                          <input type="text" id="companyName" data-label="{{ $q['l_company'] }}" placeholder="{{ $q['p_company'] }}" required maxlength="120">
                        </p>
                      </div>
                      <div class="col-lg-6">
                        <p> <label for="your-number">{{ $q['l_phone'] }}</label>
                          <input type="tel" id="your-number" name="phone" placeholder="{{ $q['p_phone'] }}" required maxlength="20">
                        </p>
                      </div>
                    </div>
                    <p> <button type="button" class="next-btn">{{ $q['btn_next'] }}</button> </p>
                  </div>
                  <!-- Step 2 -->
                  <div class="form-step">
                    <div class="row">
                      <div class="col-lg-12">
                        <p>
                          <label for="WebsiteName">{{ $q['l_website'] }}</label>
                          <input type="text" id="WebsiteName" data-label="{{ $q['l_website'] }}" placeholder="{{ $q['p_website'] }}" maxlength="200">
                        </p>
                      </div>
                      <div class="col-lg-6">
                        <p>
                          <label for="project-start-time">{{ $q['l_start'] }}</label>
                          <select id="project-start-time" data-label="{{ $q['l_start'] }}">
                            <option disabled selected value="">{{ $q['p_start'] }}</option>
                            @foreach ($iq->lines($q['start_options']) as $opt)
                              <option>{{ $opt }}</option>
                            @endforeach
                          </select>
                        </p>
                      </div>
                      <div class="col-lg-6">
                        <p>
                          <label for="services-required">{{ $q['l_services'] }}</label>
                          <select id="services-required" data-label="{{ $q['l_services'] }}">
                            @foreach ($iq->lines($q['services']) as $opt)
                              <option>{{ $opt }}</option>
                            @endforeach
                          </select>
                        </p>
                      </div>
                      <div class="col-lg-6">
                        <p>
                          <label for="itemsName">{{ $q['l_items'] }}</label>
                          <input type="text" id="itemsName" data-label="{{ $q['l_items'] }}" placeholder="{{ $q['p_items'] }}" maxlength="300">
                        </p>
                      </div>
                      <div class="col-lg-6">
                        <p>
                          <label for="budget">{{ $q['l_budget'] }}</label>
                          <select id="budget" data-label="{{ $q['l_budget'] }}">
                            <option value="">{{ $q['p_budget'] }}</option>
                            @foreach ($iq->lines($q['budgets']) as $opt)
                              <option>{{ $opt }}</option>
                            @endforeach
                          </select>
                        </p>
                      </div>
                    </div>
                    <p>
                      <button type="button" class="prev-btn">{{ $q['btn_prev'] }}</button>
                      <button type="button" class="next-btn ml-10">{{ $q['btn_next'] }}</button>
                    </p>
                  </div>
                  <!-- Step 3 -->
                  <div class="form-step">
                    <p> <label for="your-message">{{ $q['l_message'] }}</label>
                      <textarea id="your-message" data-label="{{ $q['l_message'] }}" cols="50" rows="5" maxlength="2000" placeholder="{{ $q['p_message'] }}"></textarea>
                    </p>
                    <p>
                      <button type="button" class="prev-btn">{{ $q['btn_prev'] }}</button>
                      <button type="submit" class="ml-10">{{ $q['btn_submit'] }}</button>
                    </p>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
        <span class="close-btn" id="closePopup" style="position: absolute; top: 10px; right: 20px; font-size: 28px; cursor: pointer;">&times;</span>
      </div>
    </div>
