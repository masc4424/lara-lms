@extends(view_admin.'/layouts.master')
@section('title', __('adminstaticword.Client_details'))

@section('body')

@php

use Carbon\Carbon;

$name = old('name') ? old('name') : $client_per_info->name;
$code = old('code') ? old('code') : ($client_per_info ? $client_per_info->code : null);

$active_from = old('active_from') ? old('active_from') : ($client_per_info ? Carbon::createFromFormat('Y-m-d H:i:s',$client_per_info->active_from)->format('d-m-Y H:i')  : null);

$active_to = old('active_to') ? old('active_to') : ($client_per_info ? Carbon::createFromFormat('Y-m-d H:i:s',$client_per_info->active_to)->format('d-m-Y H:i')  : null);

$is_active = old('is_active') ? old('is_active') : ($client_per_info ? $client_per_info->is_active : null);

$details = old('details') ? old('details') : ($client_per_info ? $client_per_info->details : null);



@endphp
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


<div class="row">
  <div class="nav-align-left mb-4">
    
    {{--@include('admin_new.client.sidebar')--}}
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
                    
          <!-- Store Details Tab -->

          <div class="row mb-3 g-3">
            <div class="d-flex justify-content-between align-items-start">
              <h4>{{ __('adminstaticword.client_information')}}</h4>
              <a href="{{Route('client.edit',$client_per_info->client_id)}}" class="text-right"><i class="fa-solid fa-pencil"></i></a>
            </div>
            <div class="col-md-4 col-12">
              <label class="form-label mb-0" for="name">
              {{ __('adminstaticword.Name') }}</sup>
              </label>
              <p class="text-dark">{{$name}}</p>
            </div>
            {{--<div class="col-md-4 col-12">
              <label class="form-label mb-0" for="code">
                {{ __('adminstaticword.Code') }}</sup>
              </label>
              <p class="text-dark">{{$code}}</p>
            </div>--}}
          
            <div class="col-md-4 col-12">
              <label class="form-label mb-0" for="active_from">{{ __('adminstaticword.ActiveFrom') }}</label>
              <p class="text-dark">{{$active_from}}</p>
            </div>
            <div class="col-md-4 col-12">
              <label class="form-label mb-0" for="active_to">{{ __('adminstaticword.ActiveTo') }}</label>
              <p class="text-dark">{{$active_to}}</p>
            </div>
          
            <hr>
          </div>

          <div class="row ">
            <div class="d-flex justify-content-between align-items-start">
              <h4>{{ __('adminstaticword.Access_Credentials')}}</h4>
              <a href="{{Route('client.user',$client_per_info->client_id)}}" class="text-right"><i class="fa-solid fa-pencil"></i></a>
            </div>

            <div class="col-md-4 col-12">
              <label class="form-label mb-0" for="fname">{{ __('adminstaticword.FirstName') }}</sup></label>
              <p class="text-dark">{{$user_info->fname}}</p>
            </div>
            
            <div class="col-md-4 col-12">
              <label class="form-label mb-0" for="lname">{{ __('adminstaticword.LastName') }}</label>
              <p class="text-dark">{{$user_info->lname}}</p>
            </div>

            <div class="col-md-4 col-12">
              <label class="form-label mb-0" for="email">{{ __('adminstaticword.Email') }}</label>
              <p class="text-dark">{{$user_info->email}}</p>
            </div>

            <div class="col-md-4 col-12">
              <label class="form-label mb-0" for="mobile">{{ __('adminstaticword.Mobile') }}</label>
              <p class="text-dark">{{$user_info->mobile}}</p>
            </div>

            <div class="col-md-4 col-12">
              <label class="form-label mb-0" for="username">{{ __('adminstaticword.username') }}</label>
              <p class="text-dark">{{$user_info->username}}</p>
            </div>

            {{--<div class="col-md-4 col-12">
              <label class="form-label mb-0" for="password">{{ __('adminstaticword.Password') }}</label>
              <p class="text-dark">{{$user_info->password}}</p>
            </div>--}}

            <div class="col-md-4 col-12">
              <label class="form-label mb-0" for="country">{{ __('adminstaticword.Country') }}</label>
              <p class="text-dark">{{isset($country->name) ? $country->name : 'N/A'}}</p>
            </div>

            <div class="col-md-4 col-12">
              <label class="form-label mb-0" for="state">{{ __('adminstaticword.State') }}</label>
              <p class="text-dark">{{isset($state->name) ? $state->name : 'N/A'}}</p>
            </div>

            <div class="col-md-4 col-12">
              <label class="form-label mb-0" for="city">{{ __('adminstaticword.City') }}</label>
              <p class="text-dark">{{isset($city->name) ? $city->name : 'N/A'}}</p>
            </div>

            <div class="col-md-4 col-12">
              <label class="form-label mb-0" for="pin_code">{{ __('adminstaticword.Pincode') }}</label>
              <p class="text-dark">{{isset($user_info->pin_code) ? $user_info->pin_code : 'N/A'}}</p>
            </div>                                    
            <hr>
          </div>

          <div class="row ">
            <div class="d-flex justify-content-between align-items-start">
              <h4>{{ __('adminstaticword.client_package')}}</h4>
              <a href="{{Route('client.package',$client_per_info->client_id)}}" class="text-right"><i class="fa-solid fa-pencil"></i></a>
            </div>

            <div class="col-md-4 col-12">
              <label class="form-label mb-0" for="pin_code">{{ __('adminstaticword.Name') }}</label>
              <p class="text-dark">{{$package->name}}</p>
            </div>  

            <hr>
          </div>

          <div  class="row ">
            <div class="d-flex justify-content-between align-items-start">
              <h4>Branding Information</h4>
              <a href="{{Route('client.edit',$client_per_info->client_id)}}" class="text-right"><i class="fa-solid fa-pencil"></i></a>
            </div>
          
            <div class="col-12 col-md-6">
              <label class="form-label mb-0" for="logomark">{{ __('adminstaticword.Logomark') }}:</label>
              <div class="image-container rounded-3 bg-body mb-2">
                @if(!empty($client_per_info->logomark) && App\Helpers\ImageHelper::file_exists_check('client_logo/'.$client_per_info->logomark))
                    <img src="{{ AWS_PATH_SHOW }}/client_logo/{{ $client_per_info->logomark }}" alt="logomark" class="w-100">
                @else
                    <p class="text-dark">{{ __('adminstaticword.nofile') }}</p>
                @endif
              </div>
            </div>
          
            <div class="col-12 col-md-6">
              <label class="form-label mb-0" for="logo2">{{ __('adminstaticword.logo2') }}:</label><br>
              <div class="image-container rounded-3 bg-body mb-2">
                @if(!empty($client_per_info->logo_2) && App\Helpers\ImageHelper::file_exists_check('/client_logo/'.$client_per_info->logo_2))
                    <img src="{{ AWS_PATH_SHOW }}/client_logo/{{ $client_per_info->logo_2 }}" alt="logo2" class="w-100">
                @else
                    <p class="text-dark">{{ __('adminstaticword.nofile') }}</p>
                @endif
              </div>
            </div>

            <div class="col-12 col-md-6">
              <label class="form-label mb-0" for="full_logo">{{ __('adminstaticword.Full_Logo') }}:</label><br>
              <div class="image-container rounded-3 bg-body mb-2">
                @if(!empty($client_per_info->full_logo) && App\Helpers\ImageHelper::file_exists_check('/client_logo/'.$client_per_info->full_logo))
                    <img src="{{ AWS_PATH_SHOW }}/client_logo/{{ $client_per_info->full_logo }}" alt="full_logo" class="w-100">
                @else
                    <p class="text-dark">{{ __('adminstaticword.nofile') }}</p>
                @endif
              </div>
            </div>

            <div class="col-12 col-md-6">
              <label class="form-label mb-0" for="fav_icon">{{ __('adminstaticword.Fav_Icon') }}:</label><br>
              <div class="image-container rounded-3 bg-body mb-2">
                @if(!empty($client_per_info->fav_icon) && App\Helpers\ImageHelper::file_exists_check('/client_logo/'.$client_per_info->fav_icon))
                    <img src="{{ AWS_PATH_SHOW }}/client_logo/{{ $client_per_info->fav_icon }}" alt="fav_icon" class="w-100">
                @else
                    <p class="text-dark">{{ __('adminstaticword.nofile') }}</p>
                @endif
              </div>
            </div>
          
          </div>  
          <br>
          <div class="d-flex justify-content-between gap-3 mb-2">
            <button type="reset" class="btn btn-primary text-left reset" data-url="{{ route('client.package',$client_per_info->client_id) }}">
              <i class="fa fa-long-arrow-left" aria-hidden="true"></i> {{ __('adminstaticword.Previous') }}
            </button>
            <button type="submit" class="btn btn-md btn-success btn-question-action reset" name="submit" value="submit" data-url="{{ route('client.index') }}">
              {{ __('adminstaticword.Submit') }} 
            </button>

          </div>
                                            
        </div>                                             
      </div>                 
    </div>        
      
      
  </div>

   
</div>


@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/client.js?v=".time())}}'></script>
<script src="{{ url('admin/js/jquery.datetimepicker.full.js') }}"></script>

<script>

$(".datetimepicker").datetimepicker({
  //orientation: "left",
  //autoclose: true,
  format: 'd-m-Y H:i',
});

$('.reset').click(function(e){
      var url = $(this).data('url');
      window.location.href = url;
    });

</script>

@endsection