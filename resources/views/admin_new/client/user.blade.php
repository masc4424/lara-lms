@extends(view_admin.'/layouts.master')
@section('title', __('adminstaticword.Access_Credentials'))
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
$fname = old('fname') ? old('fname') : ($user_info ? $user_info->fname : null);
$lname = old('lname') ? old('lname') : ($user_info ? $user_info->lname : null);
$email = old('email') ? old('email') : ($user_info ? $user_info->email : null);
$mobile = old('mobile') ? old('mobile') : ($user_info ? $user_info->mobile : null);
$address = old('address') ? old('address') : ($user_info ? $user_info->address : null);
$country_id = old('country_id') ? old('country_id') : ($user_info ? $user_info->country_id : null);
$pin_code = old('pin_code') ? old('pin_code') : ($user_info ? $user_info->pin_code : null);

$state_id = old('state_id') ? old('state_id') : ($user_info ? $user_info->state_id : null);
$city_id = old('city_id') ? old('city_id') : ($user_info ? $user_info->city_id : null);


@endphp


<div class="row">
  <div class="nav-align-left mb-4">
    @include('admin_new.client.sidebar')
    <div class="bg-transparent shadow-none py-0 col-md-9">
      
      <div class="card mb-4">                    
        <div class="card-body">  
          @if ($errors->any())
          <div class="alert alert-danger">
            <ul>
              @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
          @endif      
          <div class="row g-4">
                    
            <!-- Store Details Tab -->
            <form id="msform" action="{{ route('client.user',$client_per_info->client_id) }}" method="POST" enctype="multipart/form-data">
              {{ csrf_field() }}
                              
                <div class="row mb-3 g-3">
                  <div class="col-12 col-md-6">
                    <label class="form-label mb-0" for="fname">{{ __('adminstaticword.FirstName') }}:<sup class="redstar">*</sup></label>
                    <input value="{{$fname}}" autofocus required name="fname" type="text" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.FirstName') }}"/>
                  </div>

                  <div class="col-12 col-md-6">
                    <label class="form-label mb-0" for="lname">{{ __('adminstaticword.LastName') }}:<sup class="redstar">*</sup></label>
                    <input value="{{$lname}}" required name="lname" type="text" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.LastName') }}"/>
                  </div>

                  <div class="col-md-6">
                    <label  class="form-label mb-0" for="mobile">{{ __('adminstaticword.Email') }}: <sup class="redstar">*</sup></label>
                      <input value="{{$email}}" required type="email" name="email" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Email') }}" class="form-control">
                  </div>

                  <div class="col-md-6">
                    <label  class="form-label mb-0" for="mobile">{{ __('adminstaticword.Mobile') }}: <sup class="redstar">*</sup></label>
                    <input value="{{$mobile}}" required type="text" name="mobile" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Mobile') }}" class="form-control">
                  </div>

                  <div class="col-12 col-md-6">
                    <label  class="form-label mb-0" for="username">{{ __('adminstaticword.username') }}:<sup class="redstar">*</sup>
                    </label>
                    <input value="{{--$username--}}" required name="username" type="text" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.LastName') }}"/>
                  </div>

                  <div class="col-12 col-md-6">
                    <label  class="form-label mb-0" for="password">{{ __('adminstaticword.Password') }}: <sup class="redstar">*</sup> </label>
                    <input required type="password" name="password" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Password') }}" class="form-control">
                  </div> 

                  <div class="col-12 col-md-6">
                    <label  class="form-label mb-0" for="country_id">{{ __('adminstaticword.Country') }}: </label>
                    <select id="country_id" class="form-control js-example-basic-single" name="country_id">
                      <option value=""  disabled hidden> 
                        {{ __('adminstaticword.SelectanOption') }} 
                      </option>
                      @foreach ($countries as $coun)
                        <option value="{{ $coun->id }}" {{$country_id == $coun->id ? 'selected' : '' }}>{{ $coun->nicename }}</option>
                      @endforeach
                    </select>
                  </div>

                  <div class="col-12 col-md-6">
                    <label  class="form-label mb-0" for="state_id">{{ __('adminstaticword.State') }}: </label>
                    <select id="upload_id" class="form-control js-example-basic-single" name="state_id">

                      <option value=""  disabled hidden> 
                        {{ __('adminstaticword.SelectanOption') }} 
                      </option>
                      @foreach ($states as $coun)
                        <option value="{{ $coun->id }}" {{$state_id == $coun->id ? 'selected' : '' }}>{{ $coun->name }}</option>
                      @endforeach

                    
                    </select>
                  </div>

                  <div class="col-12 col-md-6">
                    <label  class="form-label mb-0" for="city_id">{{ __('adminstaticword.City') }}: </label>
                    <select id="grand" class="form-control js-example-basic-single" name="city_id">

                      <option value=""  disabled hidden> 
                        {{ __('adminstaticword.SelectanOption') }} 
                      </option>
                      @foreach ($cities as $coun)
                        <option value="{{ $coun->id }}" {{$city_id == $coun->id ? 'selected' : '' }}>{{ $coun->name }}</option>
                      @endforeach

                      
                    </select>
                  </div>
                  <div class="col-12 col-md-6"> 
                    <label  class="form-label mb-0" for="pin_code">{{ __('adminstaticword.Pincode') }}:</sup></label>
                    <input value="{{$pin_code}}" placeholder="{{ __('adminstaticword.Enter') }} pincode" type="text" name="pin_code" class="form-control">
                  </div>

                  <div class="col-12 col-md-12">
                    <label for="exampleInputDetails">{{ __('adminstaticword.Address') }}:</label>
                    <textarea name="address" rows="2"  class="form-control" >{{$address}}</textarea>
                  </div>

                  
                </div>
                                
                <div class="d-flex justify-content-end gap-3">
                  <button type="reset" class="btn btn-label-secondary text-left">Discard</button>
                  <button type="submit" class="btn btn-primary btn-question-action" name="submit" value="submit">
                    {{ __('adminstaticword.Save') }} & {{ __('adminstaticword.Next') }} <i class="fa fa-long-arrow-right" aria-hidden="true"></i>
                  </button>
                </div>
              
            </form>   
          </div>
        </div>                 
      </div>        
      
      
    </div>
  </div>
</div>

@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/client.js?v=".time())}}'></script>
@endsection