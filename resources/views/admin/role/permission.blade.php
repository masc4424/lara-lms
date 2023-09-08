@extends('admin.layouts.master')
@section('body')
@section('title', __('adminstaticword.AssignPermission'))

<style>
/*progressbar*/
#progressbar {
    margin-bottom: 30px;
    overflow: hidden;
    color: lightgrey;
}

#progressbar .active {
    color: #000000;
}

#progressbar li {
    list-style-type: none;
    font-size: 12px;
    width: 50%;
    float: left;
    position: relative; text-align: center;
}

/*Icons in the ProgressBar*/
#progressbar #account:before {
    font-family: FontAwesome;
    content: "1";
}

#progressbar #personal:before {
    font-family: FontAwesome;
    content: "2";
}

/*ProgressBar before any progress*/
#progressbar li:before {
    width: 50px;
    height: 50px;
    line-height: 45px;
    display: block;
    font-size: 18px;
    color: #ffffff;
    background: lightgray;
    border-radius: 50%;
    margin: 0 auto 10px auto;
    padding: 2px;position: relative;
    z-index: 9;
}

/*ProgressBar connectors*/
#progressbar li:after {
    content: '';
    width: 100%;
    height: 2px;
    background: lightgray;
    position: absolute;
    left: 0;
    top: 25px;
    /*z-index: -1;*/
}

/*Color number of the step and the connector before it*/
#progressbar li.active:before, #progressbar li.active:after {
    background: #506FE4;
}
</style>

<section class="content-header">
  <h1>
  {{ __('adminstaticword.AssignPermission') }}
  </h1>
  <ol class="breadcrumb">
    <li><a href="{{Route('admin.index')}}"><i class="fa fa-home"></i>{{ __('adminstaticword.Home') }}</a></li>
    <li><a href="{{Route('role.index')}}">{{ __('adminstaticword.RolesAndPermissions') }}</a></li>
    <li class="active">{{ __('adminstaticword.AssignPermission') }}</li>
  </ol>
</section>
 
<section class="content">
  <div class="row">
    <div class="col-md-12">
      @if ($errors->any())
      <div class="alert alert-danger">
        <ul>
          @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
      @endif
      @php
      //dd($getPerInfo->toArray());
      @endphp
      <div class="box box-primary">
        <div class="box-header with-border">
          <h3 class="box-title">{{ $getPerInfo->role_name }} > {{ __('adminstaticword.AssignPermission') }}</h3>
        </div>
        <div class="panel-body">
          <form id="msform" action="{{Route('client.package',$getPerInfo->id)}}" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="role_id" id="role_id" value="{{$getPerInfo->id}}">
            <ul id="progressbar">
            <a href="{{route('role.edit',$getPerInfo->id )}}"><li id="account" style="50%"><strong>Edit Role</strong></li></a>
            <li class="active" id="personal" style="50%"><strong>Assign Permission</strong></li>
            </ul>
            <div class="row">
              <div class="col-md-12"> 
                <div class="tab-content">
                  <div class="tab-pane active" id="exam_configuration_tab" role="tabpanel">
                    <div class="sv-tab-panel">
                      <div class="row">
                        <div class="col-sm-12">
                          @foreach($package_model as $key=>$value)
                          <div class="box box-custom">
                            <div class="box-header with-border">
                              <h3 class="box-title">{{$value->name}}</h3>
                              <div class="box-tools pull-right">
                                <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-chevron-up"></i></button>
                              </div>
                            </div>
                            <!-- /.box-header -->
                            <div class="box-body">
                              @php
                              $parent_label = GetPermissionLabeHelperl::paprentLabelRole($value->module_id,$client_role,$getPerInfo->id);
                              @endphp
                              @foreach($parent_label as $parent_label_key=>$parent_label_value)
                              @php
                                $permission_info = GetPermissionLabeHelperl::childLableRole($parent_label_value->id,$client_role,$getPerInfo->id);
                              @endphp
                              <div class="box box-custom mb-10">
                                <div class="box-body">
                                  <div class="row">
                                    <div class="col-sm-12">
                                      <!-- radio -->
                                      <div class="form-group">
                                        <label class="text-uppercase" for="exampleInputDetails">
                                          {{$parent_label_value->label_name}}
                                        </label>
                                      </div>
                                      @foreach($permission_info as $permission_info_key=>$permission_info_value)
                                      <label class="sub-label permission-box" style="display: inline-block;">
                                        <div class="form-group">
                                          <input type="checkbox" name="permission[{{$permission_info_value->id}}]" class="minimal permission" value="{{$permission_info_value->id}}" {{$permission_info_value->permission_id ? 'checked' : ''}}> <span class="ml-5">{{$permission_info_value->label_name}}</span>
                                        </div>
                                      </label>
                                      @endforeach
                                    </div>
                                  </div>
                                </div>
                              </div>
                              @endforeach
                            </div>
                          </div>
                          @endforeach
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </form>
        </div>
        <!-- /.panel body -->
      </div>
      <!-- /.box -->
    </div>
    <!-- /.col -->
  </div>
  <!-- /.row -->
</section>
@endsection

@section('scripts')
<script>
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
})

</script>

@endsection
