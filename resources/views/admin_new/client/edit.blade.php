@extends(view_admin.'/layouts.master')
@section('title', __('adminstaticword.Edit').' '.__('adminstaticword.Client'))
<link rel="stylesheet" href='{{asset("admin/css/media/cropper.css")}}' />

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

@php

use Carbon\Carbon;

$name = old('name') ? old('name') : $client_per_info->name;
$code = old('code') ? old('code') : ($client_per_info ? $client_per_info->code : null);

$active_from = old('active_from') ? old('active_from') : ($client_per_info ? Carbon::createFromFormat('Y-m-d H:i:s',$client_per_info->active_from)->format('d-m-Y H:i')  : null);

$active_to = old('active_to') ? old('active_to') : ($client_per_info ? Carbon::createFromFormat('Y-m-d H:i:s',$client_per_info->active_to)->format('d-m-Y H:i')  : null);

$is_active = old('is_active') ? old('is_active') : ($client_per_info ? $client_per_info->is_active : null);

$details = old('details') ? old('details') : ($client_per_info ? $client_per_info->details : null);
//$primary_color = old('primary_color') ? old('primary_color') : ($client_per_info ? $client_per_info->primary_color : null);
//$secondary_color = old('secondary_color') ? old('secondary_color') : ($client_per_info ? $client_per_info->secondary_color : null);


@endphp
@php
    $client_logo_path = public_path('lms_media/client_logo/');
@endphp


<div class="row">
  <div class="nav-align-left mb-4">
    
    @include('admin_new.client.sidebar')
    
    <div class="bg-transparent shadow-none py-0 col-md-9">   
      <div class="card mb-4"> 
      @if ($errors->any())
      <div class="alert alert-danger">
        <ul>
          @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
      @endif               
        <div class="card-body">  
          <div class="row g-4">
                    
            <!-- Store Details Tab -->
            <form id="msform" action="{{ route('client.edit',$client_per_info->client_id) }}" method="POST" enctype="multipart/form-data">
              {{ csrf_field() }}

             
              <fieldset>
                <div class="row mb-3 g-3">
                  <div class="col-md-6 col-12">
                    <label class="form-label mb-0" for="name">
                    {{ __('adminstaticword.Name') }}:<sup class="redstar">*</sup>
                    </label>
                    <input  autofocus required name="name" type="text" class="form-control" value="{{$name}}" maxlength="20" minlength="2" pattern="^[A-Za-z]+(?:\s[A-Za-z]+)*$" oninput="this.value = this.value.replace(/[^A-Za-z\s]/g, '').replace(/\s{2,}/g, ' ').replace(/^\s/, '')"/>
                  </div>
                  <div class="col-md-6 col-12">
                    <label class="form-label mb-0" for="code">
                      {{ __('adminstaticword.Code') }}:<sup class="redstar">*</sup>
                    </label>
                    <input   name="code" type="text" class="form-control" placeholder="" value="{{$code}}" />
                  </div>
                
                  <div class="col-md-6 col-12">
                    <label class="form-label mb-0" for="active_from">{{ __('adminstaticword.ActiveFrom') }}: <sup class="redstar">*</sup></label>
                      <input  required type="active_from" name="active_from" value="{{$active_from}}" class="form-control datetimepicker">
                  </div>
                  <div class="col-md-6 col-12">
                    <label class="form-label mb-0" for="active_to">{{ __('adminstaticword.ActiveTo') }}: <sup class="redstar">*</sup></label>
                    <input   type="text" name="active_to" value="{{$active_to}}" class="form-control datetimepicker">
                  </div>
                
                  <div class="col-md-12 col-12">
                    <label class="form-label mb-0" for="exampleInputDetails">{{ __('adminstaticword.ShortDetail') }}:</label>
                    <textarea id="detail" name="detail" rows="3"  class="form-control">{!! $details !!}</textarea>
                  </div>
                

                <div >
                  <h5 class="card-title m-0">Branding Information</h5>
                </div>

                {{--<div class="col-12 col-md-6">
                  <label class="form-label mb-0" for="primary_color">{{ __('adminstaticword.primary_color') }} (EG-#000000):</label>
                  <input value="{{ $primary_color }}"  name="primary_color" type="text" class="form-control" placeholder="" />
                </div>

                <div class="col-12 col-md-6">
                  <label class="form-label mb-0" for="secondary_color">{{ __('adminstaticword.secondary_color') }} (EG-#000000):</label>
                  <input value="{{ $secondary_color}}"  name="secondary_color" type="text" class="form-control" placeholder="" />
                </div>--}}

                <div class="col-12 col-md-6">
                  <label class="form-label mb-1" for="logomark">
                        {{ __('adminstaticword.Logomark') }}:
                        @if(isset($client_dimensions['logomark']) && !empty($client_dimensions['logomark']))
                            <span class="text-muted small">({{ $client_dimensions['logomark'] }})</span>
                        @endif
                    </label>
                  <div class="image-container rounded-3 bg-body mb-2">
                    
                    @if(!empty($client_per_info->logomark) && file_exists($client_logo_path .$client_per_info->logomark ) && is_readable($client_logo_path .$client_per_info->logomark))
                      <img src="{{ asset('lms_media/client_logo/' . $client_per_info->logomark) }}" alt="logo-mark" class="img-fluid w-100 h-auto">
                    @endif
                    </div>
                    <input value="{{ old('logomark')}}"  name="logomark" type="file" class="form-control cropper-enabled" placeholder="" />
                  </div>

                  <div class="col-12 col-md-6">
                    <label class="form-label mb-1" for="logo_2">
                        {{ __('adminstaticword.logo2') }}:
                        @if(isset($client_dimensions['logo_2']) && !empty($client_dimensions['logo_2']))
                            <span class="text-muted small">({{ $client_dimensions['logo_2'] }})</span>
                        @endif
                    </label>
                    <div class="image-container rounded-3 bg-body mb-2">
                      @if(!empty($client_per_info->logo_2) && file_exists($client_logo_path .$client_per_info->logo_2 ) && is_readable($client_logo_path .$client_per_info->logo_2))
                        <img src="{{ asset('lms_media/client_logo/' . $client_per_info->logo_2) }}" alt="logo_2" class="img-fluid w-100 h-auto">
                      @endif
                    </div>
                    <input value="{{ old('logo_2')}}"  name="logo_2" type="file" class="form-control cropper-enabled" placeholder="" />
                  </div>

                  <div class="col-12 col-md-6">
                    <label class="form-label mb-1" for="full_logo">
                        {{ __('adminstaticword.Full_Logo') }}:
                        @if(isset($client_dimensions['full_logo']) && !empty($client_dimensions['full_logo']))
                            <span class="text-muted small">({{ $client_dimensions['full_logo'] }})</span>
                        @endif
                    </label>
                    <div class="image-container rounded-3 bg-body mb-2">

                      @if(!empty($client_per_info->full_logo) && file_exists($client_logo_path .$client_per_info->full_logo ) && is_readable($client_logo_path .$client_per_info->full_logo))
                        <img src="{{ asset('lms_media/client_logo/' . $client_per_info->full_logo) }}" alt="full_logo" class="img-fluid w-100 h-auto">
                      @endif
                    </div>
                    <input value="{{ old('full_logo')}}"  name="full_logo" type="file" class="form-control cropper-enabled" placeholder="" />
                  </div>

                  <div class="col-12 col-md-6">
                    <label class="form-label mb-1" for="fav_icon">
                        {{ __('adminstaticword.Fav_Icon') }}:
                        @if(isset($client_dimensions['fav_icon']) && !empty($client_dimensions['fav_icon']))
                            <span class="text-muted small">({{ $client_dimensions['fav_icon'] }})</span>
                        @endif
                    </label>
                    <div class="image-container rounded-3 bg-body mb-2">

                      @if(!empty($client_per_info->fav_icon) && file_exists($client_logo_path .$client_per_info->fav_icon ) && is_readable($client_logo_path .$client_per_info->fav_icon))
                        <img src="{{ asset('lms_media/client_logo/' . $client_per_info->fav_icon) }}" alt="fav_icon" class="img-fluid w-100 h-auto">
                      @endif
                    </div>
                    <input value="{{ old('fav_icon')}}"  name="fav_icon" type="file" class="form-control cropper-enabled" placeholder="" />
                  </div>

                  <div class="col-12 col-md-6">
                      <label class="form-label mb-1" for="mobile_logo">
                          {{ __('adminstaticword.mobile') }} {{ __('adminstaticword.logo') }}:
                          @if(isset($client_dimensions['mobile_logo']) && !empty($client_dimensions['mobile_logo']))
                              <span class="text-muted small">({{ $client_dimensions['mobile_logo'] }})</span>
                          @endif
                      </label>
                      <div class="image-container rounded-3 bg-body mb-2">

                          @if(!empty($client_per_info->mobile_logo) && file_exists($client_logo_path .$client_per_info->mobile_logo ) && is_readable($client_logo_path .$client_per_info->mobile_logo))
                            <img src="{{ asset('lms_media/client_logo/' . $client_per_info->mobile_logo) }}" alt="mobile_logo" class="img-fluid w-100 h-auto">
                          @endif
                      </div>
                      <input value="{{ old('mobile_logo')}}" name="mobile_logo" type="file" class="form-control cropper-enabled" placeholder="" accept="image/png, image/jpeg, image/jpg, image/gif" />
                  </div>

    

                  <div class="col-12 col-md-6">
                    <label class="form-label mb-0" for="copyright">{{ __('adminstaticword.copyright') }}:</label>
                    <input value="{{ $client_per_info->copyright }}"  name="copyright" type="text" class="form-control" placeholder="" />
                  </div>
                  <div class="col-12 col-md-6">
                    <label class="form-label mb-0" for="parent_domain">{{ __('adminstaticword.Parent_Domain') }}:</label>
                    <input value="{{ $client_per_info->parent_domain }}" name="parent_domain" type="text" class="form-control" placeholder="" />
                  </div>

                  @if(permissionCheck(['sub_domain','All Permission']))
                    <div class="col-12 col-md-6">
                      <label class="form-label mb-0" for="domain">{{ __('adminstaticword.Child_Domain') }}:</label>
                      <input value="{{ $client_per_info->domain }}" name="domain" type="text" class="form-control" placeholder="" />
                    </div>
                  @endif

                  <div class="col-12 col-md-6">
                    <label class="form-label mb-0" for="parent_domain">{{ __('adminstaticword.Help') }} {{ __('adminstaticword.Email') }}:</label>
                    <input value="{{ $client_per_info->help_email }}" name="help_email" type="email" class="form-control" placeholder="" />
                  </div>
              </div>  

               
                
                
               
                <div class="row mb-3 g-3">
                <div class="col-md-3 col-4">
                    <div class="checkbox-wrapper-34 active-inactive d-inline-flex">
                        
                        <label class="switch switch-primary mb-0">
                            <span class="switch-label">{{ __('adminstaticword.Status') }}</span>
                            <input class="switch-input" id="status" type="checkbox" name="status" value="1" @if($is_active == 'y') checked @endif>
                            
                            <span class="switch-toggle-slider">
                                <span class="switch-on">
                                <i class="ti ti-check"></i>
                                </span>
                                <span class="switch-off">
                                <i class="ti ti-x"></i>
                                </span>
                            </span>
                        
                        </label>
                    </div>
                </div>

                <div class="col-md-3 col-4">
                    <div class="checkbox-wrapper-34 active-inactive d-inline-flex">
                        
                        <label class="switch switch-primary mb-0">
                            <span class="switch-label">With demo data</span>
                            <input class="switch-input" id="width_demo_data" type="checkbox" name="width_demo_data" value="1" @if($client_per_info->width_demo_data == 'y') checked @endif>
                            
                            <span class="switch-toggle-slider">
                                <span class="switch-on">
                                <i class="ti ti-check"></i>
                                </span>
                                <span class="switch-off">
                                <i class="ti ti-x"></i>
                                </span>
                            </span>
                        
                        </label>
                    </div>
                </div>

                <div class="col-md-3 col-4">
                    <div class="checkbox-wrapper-34 active-inactive d-inline-flex">
                        
                        <label class="switch switch-primary mb-0">
                            <span class="switch-label">Release status</span>
                            <input class="switch-input" id="release_status" type="checkbox" name="release_status" value="1" @if($client_per_info->release_status == 'y') checked @endif>
                            
                            <span class="switch-toggle-slider">
                                <span class="switch-on">
                                <i class="ti ti-check"></i>
                                </span>
                                <span class="switch-off">
                                <i class="ti ti-x"></i>
                                </span>
                            </span>
                        
                        </label>
                    </div>
                </div>

                
              </div>
            
                <br>
                <br>
                

                <div class="d-flex justify-content-between gap-3">
                  <button type="reset" class="btn btn-primary text-left reset" data-url="{{ route('client.index') }}">
                    <i class="fa fa-long-arrow-left" aria-hidden="true"></i> {{ __('adminstaticword.Previous') }}
                  </button>
                  <button type="submit" class="btn btn-md btn-primary btn-question-action" name="submit" value="submit">
                    {{ __('adminstaticword.Next') }} <i class="fa fa-long-arrow-right" aria-hidden="true"></i>
                  </button>

                </div>
              </fieldset>

            </form>   
          </div>
        </div>                 
      </div>        
      
      
    </div>

   
  </div>
</div>

@endsection

@section('scripts')
<script src='{{asset("admin/js/media/cropper.js")}}'></script>

<script src='{{asset(theme."assets/page/client.js?v=".time())}}'></script>
<script>
$('.reset').click(function(e){
      var url = $(this).data('url');
      window.location.href = url;
    });

var imageDimensions = {
    mobile_logo: '{{ $client_dimensions['mobile_logo'] ?? '' }}',
    logomark: '{{ $client_dimensions['logomark'] ?? '' }}',
    logo_2: '{{ $client_dimensions['logo_2'] ?? '' }}',
    full_logo: '{{ $client_dimensions['full_logo'] ?? '' }}',
    fav_icon: '{{ $client_dimensions['fav_icon'] ?? '' }}'
};
</script>
@endsection