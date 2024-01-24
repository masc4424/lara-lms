@extends(view_admin.'/layouts.master')
@section('title', __('adminstaticword.create').' '.__('adminstaticword.Client'))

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
    
    <div class="bg-transparent shadow-none py-0 col-md-12">   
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

                <div class="row mb-3 g-3">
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

                  <div class="col-md-4 col-12">
                    <label class="form-label mb-0" for="name">
                    {{ __('adminstaticword.Name') }}</sup>
                    </label>
                    <p class="text-dark">{{$name}}</p>
                  </div>
                  
                  <div class="col-md-4 col-12">
                    <label class="form-label mb-0" for="active_from">{{ __('adminstaticword.ActiveFrom') }}</label>
                    <p class="text-dark">{{$active_from}}</p>
                  </div>
                  <div class="col-md-4 col-12">
                    <label class="form-label mb-0" for="active_to">{{ __('adminstaticword.ActiveTo') }}</label>
                    <p class="text-dark">{{$active_to}}</p>
                  </div>
                  
                  <hr>
                {{--<div >
                  <h5 class="card-title m-0">Branding Information</h5>
                </div>

                <div class="col-12 col-md-6">
                  <label class="form-label mb-0" for="primary_color">{{ __('adminstaticword.primary_color') }}:</label>
                  <input value="{{ old('primary_color')}}"  name="primary_color" type="text" class="form-control" placeholder="" />
                </div>

                <div class="col-12 col-md-6">
                  <label class="form-label mb-0" for="secondary_color">{{ __('adminstaticword.secondary_color') }}:</label>
                  <input value="{{ old('secondary_color')}}"  name="secondary_color" type="text" class="form-control" placeholder="" />
                </div>

                <div class="col-12 col-md-6">
                  <label class="form-label mb-0" for="logo1">{{ __('adminstaticword.logo1') }}:</label>
                  <input value="{{ old('logo1')}}"  name="logo1" type="file" class="form-control" placeholder="" />
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label mb-0" for="logo2">{{ __('adminstaticword.logo2') }}:</label>
                    <input value="{{ old('logo2')}}"  name="logo2" type="file" class="form-control" placeholder="" />
                    </div>
                </div>  
                
               
                <div class="col-md-3 col-12">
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
                --}}
                <br>
                <br>
                

                <div class="d-flex justify-content-end gap-3">
                  <button type="reset" class="btn btn-label-secondary"><a href="{{route('client.index')}}">Back</a></button>
                  <button type="submit" class="btn btn-md btn-primary btn-question-action" name="submit" value="submit">
                    {{ __('adminstaticword.Save') }} & {{ __('adminstaticword.Next') }} <i class="fa fa-long-arrow-right" aria-hidden="true"></i>
                  </button>

                </div>
               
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

</script>

@endsection