@extends(view_admin.'/layouts.master')
@section('title', __('adminstaticword.create').' '.__('adminstaticword.Client'))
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
            <form id="msform" action="{{Route('client.accessPermission',$client_per_info->client_id)}}" method="POST" enctype="multipart/form-data">
              {{ csrf_field() }}
              <input type="hidden" name="role_id" id="role_id" value="{{$getUperInfo->role}}">
              
              <div id="accordionPayment" class="accordion">


                @foreach($package_model as $key=>$value)
                  <div class="card accordion-item">
                    <h2 class="accordion-header">
                      <button class="accordion-button" type="button" data-bs-toggle="collapse" aria-expanded="true" data-bs-target="#accordionPayment-{{$key}}" aria-controls="accordionPayment-{{$key}}">{{$value->name}}</button>
                    </h2>

                    <div id="accordionPayment-{{$key}}" class="accordion-collapse collapse show">
                      <div class="accordion-body">
                        <div class="box-body">
                          @php
                          if(Auth::user()->client_id ==1)
                          {
                            $parent_label = GetPermissionLabeHelperl::paprentLabel($value->module_id,$client_per_info->client_id);

                            //dd($parent_label);
                          }
                          else
                          {
                            $parent_label = GetPermissionLabeHelperl::paprentLabelRole($value->module_id,Auth::user()->role,$getUperInfo->role);
                          }
                          @endphp
                          @foreach($parent_label as $parent_label_key=>$parent_label_value)
                          @php
                          if(Auth::user()->client_id ==1)
                          {
                          $permission_info = GetPermissionLabeHelperl::childLable($parent_label_value->id,$client_per_info->client_id);
                          }
                          else
                          {
                            $permission_info = GetPermissionLabeHelperl::childLableRole($parent_label_value->id,Auth::user()->role,$getUperInfo->role);
                          }
                          @endphp
                          <div class="border rounded p-4 mb-3 pb-3">
                            <div class="row">
                              <div class="col-sm-12">
                                <!-- radio -->
                                <div class="form-group mb-3">
                                  <label class="text-uppercase" for="exampleInputDetails">
                                    {{$parent_label_value->label_name}}
                                  </label>
                                </div>
                              </div>

                              <div class="col-sm-4 mb-3">
                                <label class="sub-label permission-box" style="display: inline-block;">
                                  <div class="form-group">
                                    <input type="checkbox" name="permission[{{$parent_label_value->id}}]" class="minimal permission form-check-input checkAll" value="{{$parent_label_value->id}}" {{$parent_label_value->permission_id ? 'checked' : ''}}> <span class="ml-5">Administrator Access</span>
                                  </div>
                                </label>
                              </div>

                              <hr>

                              @foreach($permission_info as $permission_info_key=>$permission_info_value)
                              <div class="col-sm-4 mb-3">
                                <label class="sub-label permission-box" style="display: inline-block;">
                                  <div class="form-group">
                                    <input type="checkbox" name="permission[{{$permission_info_value->id}}]" class="minimal permission form-check-input checkPem_{{$parent_label_value->id}}" value="{{$permission_info_value->id}}" {{$permission_info_value->permission_id ? 'checked' : ''}}> <span class="ml-5">{{$permission_info_value->label_name}}</span>
                                  </div>
                                </label>
                              </div>
                              @endforeach
                              
                            </div>
                          </div>
                          @endforeach
                        </div>
                      </div>
                    </div>
                  @endforeach
                </div>

               
              </div>
              <div class="d-flex justify-content-between gap-3">
              <button type="reset" class="btn btn-primary text-left reset" data-url="{{ route('client.package',$client_per_info->client_id) }}">
              <i class="fa fa-long-arrow-left" aria-hidden="true"></i> {{ __('adminstaticword.Previous') }}
              </button>
              <button type="submit" class="btn btn-primary btn-question-action" name="submit" value="submit">
                {{ __('adminstaticword.Next') }} <i class="fa fa-long-arrow-right" aria-hidden="true"></i>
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

<script src="{{ url('admin/js/jquery.datetimepicker.full.js') }}"></script>

<script>

$(".datetimepicker").datetimepicker({
  //orientation: "left",
  //autoclose: true,
  format: 'd-m-Y H:i',
});

$('.permission').on('ifChanged',function(){
  var permission_id = $(this).val();
  var role_id = $('#role_id').val();
  if($(this).is(":checked"))
  {
      var urlLike = "{{route('role.permissionAdd')}}";
      $.ajax({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"POST",
      url: urlLike,
      data: {permission_id:permission_id,role_id:role_id},
      success:function(data){   
        if($.isEmptyObject(data.error)) {   
          
          Swal.fire({title: 'Success!',text: "Access permission added successfully.",icon: 'success',confirmButtonText: 'Ok'})
        }
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
      console.log(XMLHttpRequest);
      }
      });



  }
  else
  {
    
    var urlLike = "{{route('role.permissionRemove')}}";
    $.ajax({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type:"POST",
    url: urlLike,
    data: {permission_id:permission_id,role_id:role_id},
    success:function(data){   
      if($.isEmptyObject(data.error)) {   
        
        Swal.fire({title: 'Success!',text: "Access permission delete successfully.",icon: 'success',confirmButtonText: 'Ok'})
      }
    },
    error: function(XMLHttpRequest, textStatus, errorThrown) {
    console.log(XMLHttpRequest);
    }
    });
  }
});

$('.reset').click(function(e){
  var url = $(this).data('url');
  window.location.href = url;
});

$(".checkAll").click(function(){
    var pemVal = $(this).val();
    $('input:checkbox.checkPem_'+pemVal).prop('checked', this.checked);
});

</script>

@endsection