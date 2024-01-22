@extends(view_admin.'/layouts.master')
@section('title', __('adminstaticword.client_package'))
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
            <form id="msform" action="{{ route('client.package',$client_per_info->client_id) }}" method="POST" enctype="multipart/form-data">
              {{ csrf_field() }}
              
                <h2 class="text-center mb-2 mt-0 mt-md-4">Pricing Plans</h2>
                <div class="row mb-3 g-3">
                  <!-- Basic -->
                  @foreach($PackageList as $key=>$value)
                  <div class="mb-md-0 mb-4 col-md-4">
                    <div class="card border {{$value->client_package_id ? 'border-primary' : ''}} rounded shadow-none">
                      <div class="card-body">
                        
                        <h3 class="card-title text-center text-capitalize mb-1">{{$value->name}}</h3>
                        

                        <ul class="ps-3 my-4 pt-2">
                          <li class="mb-2" style="list-style: none;">{{$value->description}}</li>
                          {{--<li class="mb-2">Unlimited forms and surveys</li>
                          <li class="mb-2">Unlimited fields</li>
                          <li class="mb-2">Basic form creation tools</li>
                          <li class="mb-0">Up to 2 subdomains</li>--}}
                        </ul>
                        <input type="checkbox" class="checkBox" id="package_{{$value->package_id}}" name="package_option[]" value="{{$value->package_id}}" style="display:none;" {{$value->client_package_id ? 'checked' : ''}} >
                        <button class="btn d-grid w-100 {{$value->client_package_id ? 'remove_package btn-label-success' : 'select_package btn-primary'}}" data-id="{{$value->package_id}}">Select Package</button>
                      </div>
                    </div>
                  </div>

                  @endforeach
                  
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
<script>
  $(document).on('click','.select_package',function(e){
    e.preventDefault();
    var dataId = $(this).data('id');
    $('#package_'+dataId).prop("checked", true);
    $(this).html('Selected');
    $(this).removeClass('select_package').removeClass('btn-primary').addClass('btn-label-success').addClass('remove_package');
    $(this).parent().parent().addClass('border-primary');
  });

  $(document).on('click','.remove_package',function(e){
    e.preventDefault();
    var dataId = $(this).data('id');
    $('#package_'+dataId).prop("checked", false);
    $(this).html('Select Package');
    $(this).removeClass('remove_package').removeClass('btn-label-success').addClass('btn-primary').addClass('select_package');
    $(this).parent().parent().removeClass('border-primary');
  });
</script>
@endsection