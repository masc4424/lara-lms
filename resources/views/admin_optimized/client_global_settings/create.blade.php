@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Setup</a>
</li>
@endsection
@section('title','Global Settings')
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-checkboxes-jquery/datatables.checkboxes.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/toastr/toastr.min.css")}}' />
  <link rel="stylesheet" href='{{asset("admin/css/media/cropper.css")}}' />

@endsection
@section('body')
@if(Session::has('success'))
<div class="alert alert-success alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-success me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">{{Session::get('success')}}</h5>
    @if(Session::has('success_details'))
    <p class="mb-0 text-black-50">
      {{Session::get('success_details')}}
    </p>
    @php Session::forget('success_details'); @endphp
    @endif
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('success'); @endphp
@endif
@if ($errors->any())
<div class="alert alert-danger">
    <strong>Whoops!</strong> There were some problems with your input.<br><br>
    <ul>
      @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
      @endforeach
    </ul>
</div>
@endif
<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-2 mb-4">
      <h5 class="card-header">Global Settings</h5>
    </div>
  </div>
</div>
<div class="row">
  <div class="col-12">
    <form id="validation-form-1" class="g-3" method="post" enctype="multipart/form-data">
      {{ csrf_field() }}
      
      <div class="card">
        <div class="card-body">
          <div class="col-12">
            <h6>Landing Page</h6>
            <hr class="mt-0" />
          </div>
          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="project_title">{{ __('adminstaticword.ProjectTitle') }}</label>
                <input type="text" id="project_title"  name="project_title" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.ProjectTitle') }}" value="{{ old('project_title', $settings->project_title ?? '') }}"/>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="logo_class">{{ __('adminstaticword.Logo') }} {{ __('adminstaticword.Class') }}</label>
                <input type="text" id="logo_class" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Logo') }} {{ __('adminstaticword.Class') }}" name="logo_class" maxlength="191" value="{{ old('logo_class', $settings->logo_class ?? '') }}"/>
              </div>
            </div>
          </div>
          
          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="logo">{{ __('adminstaticword.Logo') }}
                    @if(isset($dimensions['logo']) && !empty($dimensions['logo']))
                        <span class="text-muted small">({{ $dimensions['logo'] }})</span>
                    @endif
                </label>
                <input type="file" id="logo" name="logo" class="form-control" accept="image/png, image/jpeg, image/jpg, image/gif">
                  @if(!empty($settings->logo))
                    {{ $settings->logo }}
                  @endif
                  @if(!empty($settings->logo) && file_exists(public_path('images/logo/' . $settings->logo)) && is_readable(public_path('images/logo/' . $settings->logo)))
                      <div class="mt-2">
                          <img src="{{ asset('images/logo/' . $settings->logo) }}" alt="logo" height="50">
                      </div>
                  @endif

              </div>
            </div>
             <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="bg_banner">{{ __('adminstaticword.Background') }} {{ __('adminstaticword.Banner') }}
                    @if(isset($dimensions['bg_banner']) && !empty($dimensions['bg_banner']))
                        <span class="text-muted small">({{ $dimensions['bg_banner'] }})</span>
                    @endif
                </label>
                <input type="file" id="bg_banner" name="bg_banner" class="form-control" accept="image/png, image/jpeg, image/jpg">
                @if(!empty($settings->bg_banner))
                    {{ $settings->bg_banner }}
                @endif
                @if(!empty($settings->bg_banner) && file_exists(public_path('images/logo/' . $settings->bg_banner)) && is_readable(public_path('images/logo/' . $settings->bg_banner)))
                    <div class="mt-2">
                        <img src="{{ asset('images/logo/' . $settings->bg_banner) }}" alt="bg_banner" height="50">
                    </div>
                @endif

              </div>
            </div>
           
          </div>
          
          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="footer_logo">{{ __('adminstaticword.footerlogo') }}
                     @if(isset($dimensions['footer_logo']) && !empty($dimensions['footer_logo']))
                        <span class="text-muted small">({{ $dimensions['footer_logo'] }})</span>
                     @endif
                </label>
                @if(!empty($settings->footer_logo))
                    {{ $settings->footer_logo }}
                @endif
                
                <input type="file" id="footer_logo" name="footer_logo" class="form-control" accept="image/png, image/jpeg, image/jpg">
                @if(!empty($settings->footer_logo) && file_exists(public_path('images/logo/' . $settings->footer_logo)) && is_readable(public_path('images/logo/' . $settings->footer_logo)))
                    <div class="mt-2">
                        <img src="{{ asset('images/logo/' . $settings->footer_logo) }}" alt="footer_logo" height="50">
                    </div>
                @endif

              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="favicon">{{ __('adminstaticword.Favicon') }}
                    @if(isset($dimensions['favicon']) && !empty($dimensions['favicon']))
                        <span class="text-muted small">({{ $dimensions['favicon'] }})</span>
                    @endif
                </label>
                @if(!empty($settings->favicon))
                    {{ $settings->favicon }}
                @endif

                <input type="file" id="favicon" name="favicon" class="form-control" accept="image/png, image/jpeg, image/jpg, image/gif, image/ico">
                @if(!empty($settings->favicon) && file_exists(public_path('images/logo/' . $settings->favicon)) && is_readable(public_path('images/logo/' . $settings->favicon)))
                    <div class="mt-2">
                        <img src="{{ asset('images/logo/' . $settings->favicon) }}" alt="favicon" height="50">
                    </div>
                @endif

              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="footer_logo_inside_login">{{ __('adminstaticword.footer_logo_inside_login') }}
                     @if(isset($dimensions['footer_logo_inside_login']) && !empty($dimensions['footer_logo_inside_login']))
                        <span class="text-muted small">({{ $dimensions['footer_logo_inside_login'] }})</span>
                     @endif
                </label>
                @if(!empty($settings->footer_logo_inside_login))
                    {{ $settings->footer_logo_inside_login }}
                @endif
                
                <input type="file" id="footer_logo_inside_login" name="footer_logo_inside_login" class="form-control" accept="image/png, image/jpeg, image/jpg">
                @if(!empty($settings->footer_logo_inside_login) && file_exists(public_path('images/logo/' . $settings->footer_logo_inside_login)) && is_readable(public_path('images/logo/' . $settings->footer_logo_inside_login)))
                    <div class="mt-2">
                        <img src="{{ asset('images/logo/' . $settings->footer_logo_inside_login) }}" alt="footer_logo_inside_login" height="50">
                    </div>
                @endif

              </div>
            </div>
            <div class="col-md-6">
              <label class="switch">
                <input type="checkbox" class="switch-input" name="is_footer_logo_inside" value="1"
                  {{ !empty($settings->is_footer_logo_inside) && $settings->is_footer_logo_inside == 'y' ? 'checked' : '' }}>
                <span class="switch-label px-0">{{ __('adminstaticword.footer_logo_inside_login') }}</span>
                <span class="switch-toggle-slider mx-1">
                  <span class="switch-on"></span>
                  <span class="switch-off"></span>
                </span>
              </label>
            </div>
          </div>
        </div>
      </div>

      <!-- Social Login Section -->
      <div class="card mt-2">
        <div class="card-body">
          <div class="col-12">
            <h6 class="mt-2 mb-4">Social Login</h6>
            <hr class="mt-2" />
          </div>
          <div class="row">
            <div class="col-md-6">
              <label class="switch">
                <input type="checkbox" class="switch-input" name="google_login_enable" value="1"
                  {{ !empty($settings->google_login_enable) && $settings->google_login_enable == 1 ? 'checked' : '' }}>
                <span class="switch-label px-0">{{ __('adminstaticword.GoogleLoginEnable') }}</span>
                <span class="switch-toggle-slider mx-1">
                  <span class="switch-on"></span>
                  <span class="switch-off"></span>
                </span>
              </label>
            </div>
            <div class="col-md-6">
              <label class="switch">
                <input type="checkbox" class="switch-input" name="microsoft_login" value="1"  {{ !empty($settings->microsoft_login) && $settings->microsoft_login == 1 ? 'checked' : '' }}>
                <span class="switch-label px-0">{{ __('adminstaticword.MicrosoftLogin') }}</span>
                <span class="switch-toggle-slider mx-1">
                  <span class="switch-on"></span>
                  <span class="switch-off"></span>
                </span>
              </label>
            </div>
          </div>
        </div>
      </div>

      <!-- Site Settings Section -->
      <div class="card mt-2">
        <div class="card-body">
          <div class="col-12">
            <h6 class="mt-2 mb-4">Site Settings</h6>
            <hr class="mt-2" />
          </div>

          <div class="row">
             <div class="col-md-4 mb-3 mt-3">
              <label class="switch">
                <input type="checkbox" class="switch-input" name="maintenance_mode" value="y" {{ !empty($settings->maintenance_mode) && $settings->maintenance_mode == 'y' ? 'checked' : ''}}>
                <span class="switch-label px-0">{{ __('adminstaticword.MaintenanceMode') }}</span>
                <span class="switch-toggle-slider mx-1">
                  <span class="switch-on"></span>
                  <span class="switch-off"></span>
                </span>
              </label>
            </div>
             <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="start_time">{{ __('adminstaticword.StartTime') }}</label>
                <div class="input-group datetimepicker datetimepicker-disable-past" id="dateTimePickerStart" data-enddatetimepicker="#dateTimePickerEnd">
                    <input type="text" id="start_time" name="start_time" class="form-control" placeholder="DD-MM-YYYY HH:MM" @if(!empty($settings->start_time)) value="{{date('d-m-Y H:i',strtotime($settings->start_time))}}" @else value="{{old('start_time')}}" @endif autocomplete="off" data-input>
                    <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="end_at">{{ __('adminstaticword.EndTime') }}</label>
                <div class="input-group datetimepicker-disable-past" id="dateTimePickerEnd">
                    <input type="text" id="end_at" name="end_at" class="form-control" placeholder="DD-MM-YYYY HH:MM" @if(!empty($settings->end_at)) value="{{date('d-m-Y H:i',strtotime($settings->end_at))}}" @else value="{{old('end_at')}}" @endif autocomplete="off" data-input>
                    <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
                </div>
              </div>
            </div>
          </div>
          <div class="row">
            
            <div class="col-md-4 mb-3">
              <label class="switch">
                <input type="checkbox" class="switch-input" name="ipblock_enable" value="1" {{ !empty($settings->ipblock_enable) && $settings->ipblock_enable == '1' ? 'checked' : ''}}>
                <span class="switch-label px-0">{{ __('adminstaticword.IPBlock') }}</span>
                <span class="switch-toggle-slider mx-1">
                  <span class="switch-on"></span>
                  <span class="switch-off"></span>
                </span>
              </label>
            </div>
          </div>
        </div>
      </div>
      <!-- Support Section -->
        <div class="card mt-2">
            <div class="card-body">
                <div class="col-12">
                    <h6 class="mt-2 mb-4">Support</h6>
                    <hr class="mt-2" />
                </div>
                <div class="row">
                    <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label class="form-label" for="support_email">{{ __('adminstaticword.SupportEmail') }}</label>
                        <input type="email" id="support_email" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.SupportEmail') }}" name="support_email" maxlength="255"  value="{{ old('support_email', $settings->support_email ?? '') }}"/>
                    </div>
                    </div>
                    <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label class="form-label" for="support_phone">{{ __('adminstaticword.SupportPhone') }}</label>
                        <input type="number" id="support_phone" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.SupportPhone') }}" name="support_phone" maxlength="255" value="{{ old('support_phone', $settings->support_phone ?? '') }}"/>
                    </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- AWS S3 Section -->
        <div class="card mt-2">
            <div class="card-body">
                <div class="col-12">
                    <h6 class="mt-2 mb-4">AWS S3</h6>
                    <hr class="mt-2" />
                </div>
                <div class="row">
                    <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label class="form-label" for="aws_url">{{ __('adminstaticword.AWSURL') }}</label>
                        <input type="url" id="aws_url" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} AWS URL" name="aws_url" value="{{ old('aws_url', $settings->aws_url ?? '') }}"/>
                    </div>
                    </div>
                    <div class="col-md-6">
                    <div class="form-group mb-3">
                        <label class="form-label" for="aws_bucket">Bucket Name</label>
                        <input type="text" id="aws_bucket" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.AWSBucket') }} " name="aws_bucket" value="{{ old('aws_bucket', $settings->aws_bucket ?? '') }}"/>
                    </div>
                    </div>
                </div>
            </div>
        </div>

       <!-- Client Section -->
      <div class="card mt-2">
          <div class="card-body">
              <div class="col-12">
                  <h6 class="mt-2 mb-4">{{ __('adminstaticword.Client') }} {{ __('adminstaticword.Section') }}</h6>
                  <hr class="mt-2" />
              </div>
              <div class="row">
                  @php
                      $logoInputs = [
                          'client_logomark' => 'Client Logomark',
                          'client_logo_2' => 'Client Logo 2',
                          'client_full_logo' => 'Client Full Logo',
                          'client_fav_icon' => 'Client Fav Icon',
                          'client_mobile_logo' => 'Client Mobile Logo',
                      ];
                  @endphp
                  @foreach ($logoInputs as $key => $label)
                      @php
                          $dimension = $settings->{$key . '_dimension'} ?? '';
                          $parts = explode('x', $dimension);
                          $width = $parts[0] ?? '';
                          $height = $parts[1] ?? '';
                      @endphp
                      <div class="col-md-6 mb-3">
                          <label class="form-label">{{ $label }} Dimension (Width x Height)</label>
                          <div class="input-group">
                              <input 
                                  type="number" 
                                  name="{{ $key }}_width" 
                                  class="form-control" 
                                  placeholder="Enter width" 
                                  value="{{ old($key . '_width', $width) }}"
                                  aria-label="{{ $label }} Width">
                              <input 
                                  type="number" 
                                  name="{{ $key }}_height" 
                                  class="form-control" 
                                  placeholder="Enter height" 
                                  value="{{ old($key . '_height', $height) }}"
                                  aria-label="{{ $label }} Height">
                          </div>
                      </div>
                  @endforeach
              </div>
          </div>
      </div>



      <!-- Submit Button -->
      <div class="col-12">
        <button class="btn btn-primary mt-3 waves-effect waves-light float-end" type="submit">
          {{ __('adminstaticword.Save') }}
        </button>
        <a href="{{ $route_list ?? '#' }}" class="btn btn-label-primary waves-effect me-2 mt-3 float-end">{{ __('adminstaticword.cancel') }}</a>
      </div>
    </form>
  </div>
</div>


@endsection
@section('scriptsLib')
<script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
<script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
<script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
<script src='{{asset("admin/js/media/cropper.js")}}'></script>

@endsection
@section('scripts')
<script>
    var imageDimensions = {
        logo: '{{ $dimensions['logo'] ?? '' }}',
        bg_banner: '{{ $dimensions['bg_banner'] ?? '' }}',
        footer_logo: '{{ $dimensions['footer_logo'] ?? '' }}',
        favicon: '{{ $dimensions['favicon'] ?? '' }}',
        footer_logo_inside_login: '{{ $dimensions['footer_logo_inside_login'] ?? '' }}'
    };
</script>
<script src='{{asset(theme."assets/page/global_settings.js?v=".time())}}'></script>
@endsection