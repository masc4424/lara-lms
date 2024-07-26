@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);">Setup</a>
</li>
@endsection
@section('title','Settings Variable')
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

@if(Session::has('error'))
<div class="alert alert-danger alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-danger me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">Error</h5>    
    <p class="mb-0 text-black-50">
      {{Session::get('error')}}
    </p>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('error'); @endphp
@endif

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-2 mb-4">
      <h5 class="card-header">{{$title}}</h5>
    </div>
  </div>
</div>

<div class="row">
  <div class="nav-align-left mb-4">
    

    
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
            <form id="validation-form" method="POST" enctype="multipart/form-data">
              {{ csrf_field() }}

             
              <fieldset>
                <div class="row mb-3 g-3">
                  <div class="col-6 col-md-6">
                    <label class="form-label mb-1" for="logomark">Course default image:</label><br>
                     @if(isset($settings->course_default_image) && ($settings->course_default_image !=''))
                      <img src="{{AWS_PATH_SHOW}}/course_default_image/{{$settings->course_default_image}}" style="max-height:100px;" alt="logo" class="mb-2"><br>
                      @endif
                    <input value="{{ old('course_default_image')}}"  name="course_default_image" type="file" class="form-control" placeholder="" />
                  </div>
                  <div class="col-6 col-md-6">
                    <label class="form-label mb-1" for="user_profile_default_image">User profile default image:</label><br>

                    @if(isset($settings->user_profile_default_image) && ($settings->user_profile_default_image !=''))
                      <img src="{{AWS_PATH_SHOW}}/user_profile_default_image/{{$settings->user_profile_default_image}}" style="max-height:100px;" alt="logo" class="mb-2"><br>
                      @endif
                    <input value=""  name="user_profile_default_image" type="file" class="form-control" placeholder="" />
                  </div>


                </div>


                   

               
     

              </fieldset>

              <div class="col-12">
                <button class="btn btn-primary mt-3 waves-effect waves-light float-end" type="submit">
                  @if(!empty($row)) {{ __('adminstaticword.Save') }} {{ __('adminstaticword.Changes') }} @else {{ __('adminstaticword.Save') }} @endif
                </button>
                <a href="{{ $route_list }}" class="btn btn-label-primary waves-effect me-2 mt-3 float-end">Cancel</a>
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
<script>
$('.reset').click(function(e){
      var url = $(this).data('url');
      window.location.href = url;
    });
</script>
@endsection