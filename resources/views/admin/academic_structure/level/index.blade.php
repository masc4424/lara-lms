@extends('admin/layouts.master')
@section('title', 'View Academic Groups - Admin')
@section('body')

<section class="content-header">
  <h1>
    {{ __('adminstaticword.AcademicStructure') }}  {{ __('adminstaticword.Level') }}
  </h1>
  <ol class="breadcrumb">
    <li><a href="{{Route('admin.index')}}"><i class="fa fa-home"></i>{{ __('adminstaticword.Home') }}</a></li>
    <li><a href="{{Route('academic_structure.group.index')}}">{{ __('adminstaticword.AcademicStructure') }}</a></li>
    <li class="active">{{ __('adminstaticword.Level') }}</li>
  </ol>
</section>

<section class="content">
  @include('admin.message')
  <div class="row">
    <div class="col-md-12">
      <div class="box box-primary">
        <div class="box-header with-border">
          <h3 class="box-title">List of all {{ __('adminstaticword.Level') }} for {{$group->name}}</h3>
          <div class="box-tools pull-right">
            <a href="{{route('academic_structure.group.index')}}" data-toggle="tooltip" data-original-title="Go back" class="btn-floating"><button class="btn btn-xs btn-primary"> <i class="fa fa-angle-double-left" aria-hidden="true"></i> {{ __('adminstaticword.Back') }}</button></a>
          </div>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
          <div class="table-responsive">
            <div class="form-group input-group">
              <input class="form-control master-search" type="text" data-id="#academic_level" placeholder="{{ __('adminstaticword.Search') }} {{ __('adminstaticword.Name') }}, {{ __('adminstaticword.code') }} etc...">
              <span class="input-group-btn">
                <button type="button" class="btn btn-primary academic_level_search_btn"><i class="fa fa-search"></i></button>
              </span>
            </div>
            <table id="academic_level" class="table table-bordered table-striped">
              <thead>
                <tr>
                  <th>#</th>
                  <th>{{ __('adminstaticword.Name') }}</th>
                  <th>{{ __('adminstaticword.code') }}</th>
                  <th>{{ __('adminstaticword.ShortDetail') }}</th>
                  <th>{{ __('adminstaticword.Status') }}</th>
                  <th class="text-center">{{ __('adminstaticword.Action') }}</th>
                </tr>
              </thead>
              <tbody>
                @foreach($rows as $key => $row)
                <tr>
                  <td><?php echo $key+1;?></td>
                  <td>{{$row->struct_name}}</td>
                  <td>{{$row->code}}</td>
                  <td>{{$row->details}}</td>
                  <td>
                    @if($row->is_active=='y')
                    <span class="label label-success">{{ __('adminstaticword.Active') }}</span>
                    @else
                    <span class="label label-danger">{{ __('adminstaticword.Deactive') }}</span>
                    @endif
                  </td>
                  <td class="action-column">
                    <a class="btn btn-success mr-3" href="{{route('academic_structure.management',$row->academic_struct_id)}}">
                    <i class="fa fa-search"></i></a>

                    <a class="btn btn-primary" href="javascript:void(0)" onclick="editAcademicStructureLevel({{$row->academic_struct_id}})">
                    <i class="glyphicon glyphicon-pencil"></i></a>
                    <form method="post" action="{{route('academic_structure.level.delete')}}" id="academic_level_delete_{{$row->academic_struct_id}}">
                      {{ csrf_field() }}
                      <input type="hidden" name="id" value="{{$row->academic_struct_id}}">
                      <button onclick="deleteAcademicStructureLevel({{$row->academic_struct_id}})" type="button" class="btn btn-danger"><i class="fa fa-trash-o"></i></button>
                    </form>
                  </td>
                </tr>
                @endforeach 
              </tbody>
            </table>
          </div>
        </div>
        <!-- /.box-body -->
      </div>
      <!-- /.box -->
    </div>
    <!-- /.col -->
  </div>
  <!-- /.row -->
</section>

<!--Create Model start-->
<div class="modal fade" id="academic_level_modal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <a href="{{route('academic_structure.level.index',$group->academic_group_id)}}">
        <button type="button" class="close" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </a>
        <h4 class="modal-title" id="myModalLabel">{{$group->name}} > {{ __('adminstaticword.Level') }} > {{ __('adminstaticword.Add') }}</h4>
        <div class="alert-danger print-error-msg" style="display:none"></div>
      </div>
      <div class="box box-primary">
        <div class="panel panel-sum">
          <div class="modal-body">
            <form id="academic_level_create" method="post" action="{{ route('academic_structure.level.create') }}" data-parsley-validate>
              {{ csrf_field() }}
              <input type="hidden" name="academic_group_id" value="{{$group->academic_group_id}}" />
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="">{{ __('adminstaticword.name') }}:<sup class="redstar">*</sup></label>
                    <input type="text" name="name" class="form-control clear_txt"  value="" required>
                    <span class="help-block">{{$errors->first('name')}}</span>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="">{{ __('adminstaticword.code') }}:<sup class="redstar">*</sup></label>
                    <input type="text" name="code" class="form-control clear_txt"  value="" required >
                    <span class="help-block">{{$errors->first('code')}}</span>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label>{{ __('adminstaticword.Type') }} <span class="redstar">*</span></label>
                    <select class="form-control js-example-basic-single" name="academic_type_id" id="academic_type_id" style="width: 100%;" required>
                      <option value="">{{ __('adminstaticword.NothingSelected') }}</option>
                      @foreach($type_rows as $type_row)
                      <option value="{{$type_row->academic_type_id}}">{{$type_row->type_name}}</option>
                      @endforeach
                    </select>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label>{{ __('adminstaticword.Parent') }} {{ __('adminstaticword.Level') }}</label>
                    <select class="form-control js-example-basic-single" name="parent_academic_struct_id" id="parent_academic_struct_id" style="width: 100%;">
                      <option value="0">None</option>
                      @foreach($rows as $key => $row)
                        <option value="{{$row->academic_struct_id}}">{{$row->struct_name}}</option>
                      @endforeach
                    </select>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-md-12">
                  <div class="form-group">
                    <label>{{ __('adminstaticword.ShortDetail') }}</label>
                    <textarea name="details" id="details" class="form-control clear_txt" rowspan="2"></textarea>
                    <span class="help-block">{{$errors->first('details')}}</span> 
                  </div>
                </div>
              </div>
              <br>
              <div class="box-footer pd-0">
                <button type="submit" name="submit" value="submit" class="btn mt-5 btn-primary">{{ __('adminstaticword.Submit') }}</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!--Create Model close --> 

<!--Update Model start-->
<div class="modal fade" id="academic_level_update_modal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <a href="{{route('academic_structure.level.index',$group->academic_group_id)}}">
          <button type="button" class="close" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </a>
        <h4 class="modal-title" id="myModalLabel">{{$group->name}} > {{ __('adminstaticword.Level') }} > {{ __('adminstaticword.Edit') }}</h4>
        <div class="alert-danger print-error-msg" style="display:none"></div>
      </div>
      <div class="box box-primary">
        <div class="panel panel-sum">
          <div class="modal-body">
            
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!--Update Model close -->

@endsection

@section('script')
<script>
var tableId = '#academic_level';
const oTable = $(tableId);
var oTableInit;
(function($) {
"use strict";
  $(document).ready(function(){
    initDataTable();
  });
})(jQuery);

$(function() {
  $('#cb3').change(function() {
    $('#isActive').val(+ $(this).prop('checked'))
  })
})





 $('#academic_level_create').on('submit',function(e){
    e.preventDefault();
   
    var urlLike = "{{ route('academic_structure.level.create') }}";

    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"POST",
      url: urlLike,
      data: $(this).serialize(),
      success:function(data){ 

        if($.isEmptyObject(data.errors)){
            $('.print-error-msg').hide();

            Swal.fire({title: 'Success!',text: "Level information  added successfully.",icon: 'success',confirmButtonText: 'Ok'});

            
            $('.clear_txt').val('');
          }
        else
        {
          Swal.fire({title: 'Error!',html: printErrorMsg(data.errors),icon: 'warning',confirmButtonText: 'Ok'})

        }  

      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        Swal.fire({title: 'Error!',html: printErrorMsg(XMLHttpRequest.responseJSON.errors),icon: 'warning',confirmButtonText: 'Ok'})
          //console.log(XMLHttpRequest.responseJSON.errors.name);
      }
    });
  });


 $('#academic_level_update_modal').on('submit','#academic_level_update',function(e){
  
    e.preventDefault();
   
    var urlLike = "{{ route('academic_structure.level.update') }}";

    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"POST",
      url: urlLike,
      data: $(this).serialize(),
      success:function(data){ 

        if($.isEmptyObject(data.errors)){
            $('.print-error-msg').hide();

            Swal.fire({title: 'Success!',text: "Level information update successfully.",icon: 'success',confirmButtonText: 'Ok'});

            
            
          }
        else
        {
          Swal.fire({title: 'Error!',html: printErrorMsg(data.errors),icon: 'warning',confirmButtonText: 'Ok'})

        }  

      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        Swal.fire({title: 'Error!',html: printErrorMsg(XMLHttpRequest.responseJSON.errors),icon: 'warning',confirmButtonText: 'Ok'})
          //console.log(XMLHttpRequest.responseJSON.errors.name);
      }
    });
  });


function initDataTable()
{
  oTableInit =  oTable.DataTable({
    paging      : true,
    lengthChange: true,
    searching   : true,
    ordering    : true,
    info        : true,
    autoWidth   : true,
    language: {
      emptyTable: "<p><i class='fa fa-list-alt fa-2x'></i></p> <p>No Level For {{$group->name}} Created Yet !</p><center><a data-toggle='modal' data-target='"+tableId+"_modal' href'#' class='btn btn-primary'><i class='fa fa-plus'></i> &nbsp; {{ __('adminstaticword.Add') }} {{ __('adminstaticword.New') }}</a></center>"
    },
    columnDefs: [
      { targets: [5] , orderable:  false },
    ],
    fnDrawCallback: function (oSettings) {
      if($(tableId).find('.dataTables_empty').length==0 && $(tableId+"_filter .create-btn").length == 0) {
        $(tableId+"_filter").append('<div class="create-btn pull-right"><a data-toggle="modal" data-target="'+tableId+'_modal" href="#" class="btn btn-primary"><i class="fa fa-plus"></i> &nbsp; {{ __("adminstaticword.Add") }} {{ __("adminstaticword.New") }}</a></div>');
      }
    }
  });
}

function editAcademicStructureLevel(id)
{
  var urlShowGroup = "{{route('academic_structure.level.get','id')}}".replace("id", id);
  $.ajax({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type:"get",
    url: urlShowGroup,
    dataType : "html",
    success:function(data){ 
      $("#academic_level_update_modal .modal-body").html(data);
      $("#academic_level_update_modal").modal();
      $(".js-example-basic-single").select2();
    },
    error: function(XMLHttpRequest, textStatus, errorThrown) {
      console.log(XMLHttpRequest);
    }
  });
}

function deleteAcademicStructureLevel(id)
{
  Swal.fire({
      title: 'Warning!',text: "Are you sure you want to delete?",icon: 'warning',showCancelButton: true,confirmButtonText: 'Yes',cancelButtonText: 'No'
  }).then((result) => {
    /* Read more about isConfirmed, isDenied below */
    if (result.isConfirmed) {
      $("#academic_level_delete_"+id).submit();
    }
   
  })
}

$(".master-search").on("keyup search input paste cut", function() {
  oTableInit.search($(this).val()).draw();
});

</script>
@endsection