@extends(view_admin.'/layouts.master')
@section('title', __('adminstaticword.create').' '.__('adminstaticword.Client'))
<link rel="stylesheet" href="{{ url('admin/css/jquery.datetimepicker.css') }}">
<link rel="stylesheet" href='{{asset("admin/css/media/cropper.css")}}' />
<style type="text/css">
.menu-item-client{
  margin-right: 0px !important; 
  padding-right: 0px !important; 
  width: 38px !important;
  justify-content: center !important;
  --bs-nav-link-padding-x: 1.1rem;
}
</style>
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


<div class="row">
  <div class="nav-align-left mb-4">
    <div class="col-md-3">
      <ul class="nav nav-pills me-4" role="tablist">
        

        <li class="nav-item mb-1">     
          <a class="py-1 d-flex align-items-cente" href="" {{--  role="presentation"  role="tab" data-bs-toggle="tab" data-header="Client_information" data-bs-target="#Client_information" aria-controls="Client_information" aria-selected="true" --}} >
            <div class="menu-item-client avatar  nav-link active" style=" "><i class="ti ti-info-circle me-3  "></i> </div>
            <div class="ms-2"><span class="align-middle text-dark">{{ __('adminstaticword.client_information')}}<br><small class="text-muted">{{ __('adminstaticword.Step')}} 1</small></span> </div>
          </a>  
        </li>
        <li class="nav-item mb-1" role="presentation">     
          <a class="py-1 d-flex align-items-cente" href="" {{-- role="tab" data-bs-toggle="tab" data-header="Access_Credentials" data-bs-target="#Access_Credentials" aria-controls="Access_Credentials" tabindex="-1" --}}>
            <div class="avatar  nav-link menu-item-client" ><i class="ti ti-user me-3 "></i> </div>
            <div class="ms-2"><span class="align-middle text-dark">{{__('adminstaticword.Access_Credentials')}}<br><small class="text-muted">{{ __('adminstaticword.Step')}} 2</small></span></div>
          </a>   
        </li>
        <li class="nav-item mb-1" role="presentation">     
          <a class="py-1 d-flex align-items-cente" href="" {{-- role="tab" data-bs-toggle="tab" data-header="Client_Permissions" data-bs-target="#Client_Permissions" aria-controls="Client_Permissions" tabindex="-1" --}}>
            <div class="avatar  nav-link menu-item-client" ><i class="ti ti-click me-3  "></i> </div>
            <div class="ms-2"><span class="align-middle text-dark">{{__('adminstaticword.client_package')}}<br><small class="text-muted">{{ __('adminstaticword.Step')}} 3</small></span></div>
          </a>   
        </li>
        <li class="nav-item mb-1" role="presentation">     
          <a class="py-1 d-flex align-items-cente" href="" {{-- role="tab" data-bs-toggle="tab" data-header="View_Summary" data-bs-target="#View_Summary" aria-controls="View_Summary" tabindex="-1" --}}>
            <div class="avatar  nav-link menu-item-client" ><i class="ti ti-list-details me-3 "></i> </div>
            <div class="ms-2"><span class="align-middle text-dark">View Summary<br><small class="text-muted">{{ __('adminstaticword.Final')}} {{ __('adminstaticword.Step')}}</small></span></div>
          </a>   
        </li>
        
        

      </ul>
    </div>
    
    <div class="bg-transparent shadow-none py-0 col-md-9">
      <!-- Store Details Tab -->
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
            <form id="msform" action="{{ route('client.create') }}" method="POST" enctype="multipart/form-data">
              {{ csrf_field() }}
              
              
              <div class="row mb-3 g-3">
                <div class="col-12 col-md-6">
                  <label class="form-label mb-0" for="name">{{ __('adminstaticword.Name') }}:<sup class="redstar">*</sup></label>
                  <input value="{{ old('name') }}" autofocus required name="name" type="text" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Name') }}" maxlength="20" minlength="2" pattern="^[A-Za-z]+(?:\s[A-Za-z]+)*$" oninput="this.value = this.value.replace(/[^A-Za-z\s]/g, '').replace(/\s{2,}/g, ' ').replace(/^\s/, '')"/>
                </div>

                <div class="col-12 col-md-6">
                  <label class="form-label mb-0" for="code">{{ __('adminstaticword.Code') }}:<sup class="redstar">*</sup></label>
                  <input value="{{ old('code')}}"  name="code" type="text" class="form-control" placeholder="" />
                </div>

                <div class="col-12 col-md-6">
                  <label class="form-label mb-0" for="active_from">{{ __('adminstaticword.ActiveFrom') }}: <sup class="redstar">*</sup></label>
                  <input value="{{ old('active_from')}}" required type="active_from" name="active_from" placeholder="" class="form-control datetimepicker" autocomplete="off">
                </div>

                <div class="col-12 col-md-6">
                  <label for="active_to">{{ __('adminstaticword.ActiveTo') }}: <sup class="redstar">*</sup></label>
                  <input value="{{ old('active_to')}}"  type="text" name="active_to" placeholder="" class="form-control datetimepicker" autocomplete="off">
                </div>

                <div class="col-12 col-md-12">
                  <label for="exampleInputDetails">{{ __('adminstaticword.ShortDetail') }}:</label>
                  <textarea id="detail" name="detail" rows="3"  class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Detail') }}"></textarea>
                </div>

                <div >
                  <h5 class="card-title m-0">Branding Information</h5>
                </div>

                {{--<div class="col-12 col-md-6">
                  <label class="form-label mb-0" for="primary_color">{{ __('adminstaticword.primary_color') }} (EG-#000000):</label>
                  <input value="{{ old('primary_color')}}"  name="primary_color" type="text" class="form-control" placeholder="" />
                </div>

                <div class="col-12 col-md-6">
                  <label class="form-label mb-0" for="secondary_color">{{ __('adminstaticword.secondary_color') }} (EG-#000000):</label>
                  <input value="{{ old('secondary_color')}}"  name="secondary_color" type="text" class="form-control" placeholder="" />
                </div>--}}

                <div class="col-12 col-md-6">
                  <label class="form-label mb-0" for="logomark">
                        {{ __('adminstaticword.Logomark') }}:
                        @if(isset($client_dimensions['logomark']) && !empty($client_dimensions['logomark']))
                            <span class="text-muted small">({{ $client_dimensions['logomark'] }})</span>
                        @endif
                  </label>
                  <input value="{{ old('logomark')}}"  name="logomark" type="file" class="form-control cropper-enabled" placeholder="" />
                </div>

                <div class="col-12 col-md-6">
                  <label class="form-label mb-0" for="logo_2">
                        {{ __('adminstaticword.logo2') }}:
                        @if(isset($client_dimensions['logo_2']) && !empty($client_dimensions['logo_2']))
                            <span class="text-muted small">({{ $client_dimensions['logo_2'] }})</span>
                        @endif
                  </label>
                  <input value="{{ old('logo_2')}}"  name="logo_2" type="file" class="form-control cropper-enabled" placeholder="" />
                </div>

                <div class="col-12 col-md-6">
                  <label class="form-label mb-0" for="full_logo">
                        {{ __('adminstaticword.Full_Logo') }}:
                        @if(isset($client_dimensions['full_logo']) && !empty($client_dimensions['full_logo']))
                            <span class="text-muted small">({{ $client_dimensions['full_logo'] }})</span>
                        @endif
                    </label>
                  <input value="{{ old('full_logo')}}"  name="full_logo" type="file" class="form-control cropper-enabled" placeholder="" />
                </div>

                <div class="col-12 col-md-6">
                  <label class="form-label mb-0" for="fav_icon">
                        {{ __('adminstaticword.Fav_Icon') }}:
                        @if(isset($client_dimensions['fav_icon']) && !empty($client_dimensions['fav_icon']))
                            <span class="text-muted small">({{ $client_dimensions['fav_icon'] }})</span>
                        @endif
                    </label>
                  <input value="{{ old('fav_icon')}}"  name="fav_icon" type="file" class="form-control cropper-enabled" placeholder="" />
                </div>

               
                <div class="col-12 col-md-6">
                    <label class="form-label mb-0" for="mobile_logo">
                        {{ __('adminstaticword.mobile') }} {{ __('adminstaticword.logo') }}:
                        @if(isset($client_dimensions['mobile_logo']) && !empty($client_dimensions['mobile_logo']))
                            <span class="text-muted small">({{ $client_dimensions['mobile_logo'] }})</span>
                        @endif
                    </label>
                    <input value="{{ old('mobile_logo')}}" name="mobile_logo" type="file" class="form-control cropper-enabled" placeholder="" />
                </div>

                <div class="col-12 col-md-6">
                  <label class="form-label mb-0" for="copyright">{{ __('adminstaticword.copyright') }}:</label>
                  <input value="{{ old('copyright')}}"  name="copyright" type="text" class="form-control" placeholder="" />
                </div>
                <div class="col-12 col-md-6">
                  <label class="form-label mb-0" for="parent_domain">{{ __('adminstaticword.Parent_Domain') }}:</label>
                  <input value="{{ old('parent_domain')}}" name="parent_domain" type="text" class="form-control" placeholder="" />
                </div>

                @if(permissionCheck(['sub_domain','All Permission']))
                  <div class="col-12 col-md-6">
                    <label class="form-label mb-0" for="domain">{{ __('adminstaticword.Child_Domain') }}:</label>
                    <input value="{{ old('domain')}}" name="domain" type="text" class="form-control" placeholder="" />
                  </div>
                @endif

                <div class="col-12 col-md-6">
                  <label class="form-label mb-0" for="parent_domain">{{ __('adminstaticword.Help') }} {{ __('adminstaticword.Email') }}:</label>
                  <input value="{{ old('help_email')}}" name="help_email" type="email" class="form-control" placeholder="" />
                </div>
               

              </div>  

              <div class="col-md-3 col-12">
                  <div class="checkbox-wrapper-34 active-inactive d-inline-flex">
                      
                      <label class="switch switch-primary mb-0">
                          <span class="switch-label">{{ __('adminstaticword.Status') }}</span>
                          <input class="switch-input" id="status" type="checkbox" name="status" value="1">
                          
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
              <br>                                            
              <div class="d-flex justify-content-between gap-3">
                <button type="reset" class="btn btn-primary text-left reset" data-url="{{ route('client.index') }}">
                  <i class="fa fa-long-arrow-left" aria-hidden="true"></i> {{ __('adminstaticword.Previous') }}
                </button>
                <button type="submit" class="btn btn-primary btn-question-action" name="submit" value="submit">
                  {{ __('adminstaticword.Next') }}<i class="fa fa-long-arrow-right" aria-hidden="true"></i>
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
<script src='{{asset("admin/js/media/cropper.js")}}'></script>
<script src='{{asset(theme."assets/page/client.js?v=".time())}}'></script>
<script src="{{ url('admin/js/jquery.datetimepicker.full.js') }}"></script>

<script>

$(".datetimepicker").datetimepicker({
  //orientation: "left",
  //autoclose: true,
  format: 'd-m-Y H:i',
});

</script>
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