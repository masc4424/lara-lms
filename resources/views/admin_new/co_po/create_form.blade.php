@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Setup</a>
</li>
<li class="breadcrumb-item">
  <a href="{{route('master_setup.index')}}">Master Setup</a>
</li>
<li class="breadcrumb-item">
  <a href="{{ $route_list }}">POs</a>
</li>
@endsection
@section('title', $title)
@section('body')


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
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-0 mb-2">
      <h5 class="card-header mb-2">{{$title}}</h5>


      <button type="button" name="add_new_section" id="add_new_section" data-action="{{route('master_setup.getPoRow')}}" class="btn btn-primary waves-effect waves-light mt-2" data-repeater-create=""><i class="ti ti-plus me-1"></i><span class="align-middle">More</span></button>

    </div>
  </div>
</div>
<form class="submit-no-disable" id="validation-form" action="{{route('master_setup.add_new_po')}}" method="POST" enctype="multipart/form-data">
      {{ csrf_field() }}



        @if(isset($degree_type_id))
        <input type="text" name="degree_type_id" value="{{$degree_type_id}}" hidden>
        @endif


<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-2 mb-2">
      <h6 class="card-header">BASIC SETTINGS</h6>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <div class="card mt-2">
      <div class="card-body card-widget-separator">
        
          <div class="row gy-4 gy-sm-1">
            <div class="col-sm-6 col-lg-4">
              <div class="pb-3">
                <div class="col-md p-2 full-height-element">
                
                  <label class="form-label" for="formValidationName">Degree Type
                    <span class="text-danger">*</span>
                  </label>
                  <div class="form-group">
                    @if(isset($degree_type_id))
                      <select id="degree_type_id" name="degree_type_id" class="form-select select2 required" data-allow-clear="true" data-action="{{route('master_setup.getPoByDegree')}}" data-placeholder="Select {{ __('adminstaticword.Degree') }}" required disabled>
                        @foreach($degree_types as $value)
                        <option value="{{$value->degree_type_id}}" {{(isset($degree) && ($value->degree_type_id==$degree->degree_type_id)) ? 'selected="selected"' : ''}}>{{$value->name}}</option>
                        @endforeach
                      </select>
                    @else
                    <select id="degree_type_id" name="degree_type_id" class="form-select select2 required" data-allow-clear="true" data-action="{{route('master_setup.getPoByDegree')}}" data-placeholder="Select {{ __('adminstaticword.Degree') }}" required >
                      <option value="">Select {{ __('adminstaticword.Degree') }}</option>
                      @foreach($degree_types as $value)
                      <option value="{{$value->degree_type_id}}" {{(isset($row) && ($value->degree_type_id==$row->degree_type_id)) ? 'selected="selected"' : ''}}>{{$value->name}}</option>
                      @endforeach
                    </select>
                    @endif
                  </div>
                
                </div>
              </div>
            </div>
            
          </div>
        
      </div>
    </div>
  </div>
</div>

<div class="row mt-2">
  <div class="col-12 mt-2 mb-2">
    <h6 class="card-header">PO DESCRIPTION</h6>
  </div>
</div>

<div class="row">
  <div class="col-12">
    
    <div class="newpo_wrapper">
      <div class="card mt-2">
        <div class="card-body">            
            <div class="col-md-12">
              <div class="form-group mb-3 text-center mt-4 mb-4">
                <label class="form-label mt-4 mb-3" for="detail">Please select degree type.</label>
              </div>
            </div>
        </div>
      </div>
    </div>

  </div>
</div>

<div class="col-12">
        <button class="btn btn-primary mt-3 waves-effect waves-light float-end" type="submit">
          {{ __('adminstaticword.Save') }}
        </button>
        <a href="{{ $route_list }}" class="btn btn-label-secondary cancel-subscription me-2 mt-3 waves-effect float-end">{{ __('adminstaticword.cancel') }}</a>
</div>
</form>
@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/po_create.js?v=".time())}}'></script>
@if(isset($degree_type_id))
<script type="text/javascript">
  $(document).ready(function() {
    var ajaxFormUrl = "{{route('master_setup.getPoByDegree')}}",
        degree_type_id = '{{$degree->degree_type_id}}';
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type:"get",
        url: ajaxFormUrl,
        dataType : "json",
        data: {degree_type_id:degree_type_id},
        beforeSend:function(){
        },
        success:function(data){
          if(data.error) {
            toastr.error(data.error);
          } else {
            $('.newpo_wrapper').html(data.html);
          }

        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
        }
      });   
  });
</script>
@endif
@endsection

