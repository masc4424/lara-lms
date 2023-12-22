@extends('admin.layouts.master')
@section('body')
@section('title', __('adminstaticword.Edit').' '.__('adminstaticword.Client'))



<link rel="stylesheet" href="{{ url('admin/css/jquery.datetimepicker.css') }}">

<style type="text/css">
  

#msform {
    position: relative;
    margin-top: 20px;
}

#msform fieldset .form-card {
    background: white;
    border: 0 none;
    border-radius: 0px;
    box-shadow: 0 2px 2px 2px rgba(0, 0, 0, 0.2);
    padding: 20px 40px 30px 40px;
    box-sizing: border-box;
    width: 94%;
    margin: 0 3% 20px 3%;

    /*stacking fieldsets above each other*/
    position: relative;
}

#msform fieldset {
    background: white;
    border: 0 none;
    border-radius: 0.5rem;
    box-sizing: border-box;
    width: 100%;
    margin: 0;
    padding-bottom: 20px;

    /*stacking fieldsets above each other*/
    position: relative;
}

#msform fieldset label, #msform fieldset .box-header, #msform fieldset select,
span.selection{
  text-align: left; display: block;
}

/*Hide all except first fieldset*/
#msform fieldset:not(:first-of-type) {
    display: none;
}

#msform fieldset .form-card {
    text-align: left;
    color: #9E9E9E;
}


/*Blue Buttons*/
#msform .action-button {
    width: 100px;
    background: #506FE4;
    font-weight: bold;
    color: white;
    border: 0 none;
    border-radius: 0px;
    cursor: pointer;
    padding: 10px 5px;
    margin: 10px 5px;
}

#msform .action-button:hover, #msform .action-button:focus {
    box-shadow: 0 0 0 2px white, 0 0 0 3px #506FE4;
}

/*Previous Buttons*/
#msform .action-button-previous {
    width: 100px;
    background: #616161;
    font-weight: bold;
    color: white;
    border: 0 none;
    border-radius: 0px;
    cursor: pointer;
    padding: 10px 5px;
    margin: 10px 5px;
}

#msform .action-button-previous:hover, #msform .action-button-previous:focus {
    box-shadow: 0 0 0 2px white, 0 0 0 3px #616161;
}

/*Dropdown List Exp Date*/
select.list-dt {
    border: none;
    outline: 0;
    border-bottom: 1px solid #ccc;
    padding: 2px 5px 3px 5px;
    margin: 2px;
}

select.list-dt:focus {
    border-bottom: 2px solid skyblue;
}

/*The background card*/
.card {
    z-index: 0;
    border: none;
    border-radius: 0.5rem;
    position: relative;
}

/*FieldSet headings*/
.fs-title {
    font-size: 25px;
    color: #2C3E50;
    margin-bottom: 10px;
    font-weight: bold;
    text-align: left;
}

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
    width: 25%;
    float: left;
    position: relative; text-align: center;
}

/*Icons in the ProgressBar*/
#progressbar #account:before {
    font-family: FontAwesome;
    content: "\f023";
}

#progressbar #personal:before {
    font-family: FontAwesome;
    content: "\f007";
}

#progressbar #payment:before {
    font-family: FontAwesome;
    content: "\f09d";
}

#progressbar #confirm:before {
    font-family: FontAwesome;
    content: "\f00c";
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

/*Imaged Radio Buttons*/
.radio-group {
    position: relative;
    margin-bottom: 25px;
}

.radio {
    display:inline-block;
    width: 204;
    height: 104;
    border-radius: 0;
    background: lightblue;
    box-shadow: 0 2px 2px 2px rgba(0, 0, 0, 0.2);
    box-sizing: border-box;
    cursor:pointer;
    margin: 8px 2px; 
}

.radio:hover {
    box-shadow: 2px 2px 2px 2px rgba(0, 0, 0, 0.3);
}

.radio.selected {
    box-shadow: 1px 1px 2px 2px rgba(0, 0, 0, 0.1);
}

/*Fit image in bootstrap div*/
.fit-image{
    width: 100%;
    object-fit: cover;
}

.justify-content-center{
  display: flex;
    justify-content: center;
}




</style>

<section class="content-header">
  <h1>
    {{ __('adminstaticword.Edit') }} {{ __('adminstaticword.Client') }}
  </h1>
  <ol class="breadcrumb">
    <li><a href="{{Route('admin.index')}}"><i class="fa fa-home"></i>{{ __('adminstaticword.Home') }}</a></li>
    <li><a href="{{Route('client.index')}}">{{ __('adminstaticword.Clients') }}</a></li>
    <li class="active">{{ __('adminstaticword.edit') }}</li>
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
      <div class="box box-primary">
        <div class="box-header with-border">
          <h3 class="box-title">Access Permission</h3>
        </div>
        <div class="panel-body">
          <form id="msform" action="{{Route('client.package',$client_per_info->client_id)}}" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="role_id" id="role_id" value="{{$getUperInfo->role}}">
            @include('admin.client.common_top_bar')
            <fieldset>
              <div class="row">
                <div class="col-md-12"> 
                  <div class="tab-content">
                    <div class="tab-pane active" id="exam_configuration_tab" role="tabpanel">
                      <div class="sv-tab-panel">
                        <div class="row">
                          <div class="col-sm-12">
                            <!-- over view group wise question -->
                            @foreach($package_model as $key=>$value)
                            <div class="box box-custom">
                              <div class="box-header with-border">
                                <h3 class="box-title">{{$value->name}}</h3>
                                <div class="box-tools pull-right">
                                  <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-chevron-up"></i>
                                  </button>
                                </div>
                              </div>
                              <!-- /.box-header -->
                              <div class="box-body">
                                @php
                                if(Auth::user()->client_id ==1)
                                {
                                  $parent_label = GetPermissionLabeHelperl::paprentLabel($value->module_id,$client_per_info->client_id);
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
                            <!-- end over view !-->
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <br>
            </fieldset>
          </form>
          <br>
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
})

</script>

@endsection
