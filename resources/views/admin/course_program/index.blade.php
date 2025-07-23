@extends('admin/layouts.master')

@section('title', __('adminstaticword.Semester').' - Admin')
@section('body')
<style>
.dataTables_filter label {
   display: none;
}
</style>

<section class="content-header">
  <h1>
    {{ __('adminstaticword.Semester') }}
  </h1>
  <ol class="breadcrumb">
    <li><a href="{{Route('admin.index')}}"><i class="fa fa-home"></i>{{ __('adminstaticword.Home') }}</a></li>
    <li class="active">{{ __('adminstaticword.Semester') }}</li>
  </ol>
</section>

<section class="content">
  @include('admin.message')
  <div class="row">
    <div class="col-md-12">
      <div class="box box-primary">
        <div class="box-header with-border">
          <h3 class="box-title">List of all {{ __('adminstaticword.Semester') }}</h3>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
          <div class="table-responsive">
            <div class="form-group input-group">
              <input class="form-control master-search" placeholder="{{ __('adminstaticword.Search') }} {{ __('adminstaticword.Semester') }} By {{ __('adminstaticword.Name') }}">
              <span class="input-group-btn">
                <button type="button" class="btn btn-primary master_search_btn"><i class="fa fa-search"></i></button>
              </span>
            </div>
            <table id="program" class="table table-bordered table-striped table-fullwidth">
              <thead>
                <tr>
                  <th>#</th>
                  <th>{{ __('adminstaticword.Name') }}</th>
                  <th>{{ __('adminstaticword.Status') }}</th>
                  <th class="text-center">{{ __('adminstaticword.Action') }}</th>
                </tr>
              </thead>
              <tbody>
                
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
<div class="modal fade" id="program_create_modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-id="#program_create_modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">{{ __('adminstaticword.Add') }} {{ __('adminstaticword.Semester') }} </h4>
        <div class="alert-danger print-error-msg" style="display:none"></div>
      </div>
      <div class="box box-primary">
        <div class="panel panel-sum">
          <div class="modal-body">
            <form id="program_create" method="post" data-parsley-validate class="form-horizontal form-label-left">
              <div class="row">
                <div class="col-md-12">
                  <label for="">{{ __('adminstaticword.name') }}:<sup class="redstar">*</sup></label>
                  <input type="text" name="name" class="form-control clear_txt"  value="">
                </div>
              </div>
              <br>
              <div class="row">
                <div class="col-md-6">
                  <label for="">{{ __('adminstaticword.Description') }}:</label>
                  <textarea id="description_add" name="description" rows="3"  class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Description') }}" ></textarea>
                  <span class="help-block">{{$errors->first('description')}}</span>
                </div>
                <div class="col-md-6">
                  <label for="">{{ __('adminstaticword.Assign') }} {{ __('adminstaticword.Courses') }}:</label>
                  <div class="panel panel-default">
                    <div class="assign-courses">
                      @foreach($courses as $course)
                      <div class="checkbox">
                        <label class="pull-left">
                          <input type="checkbox" name="course_id[]" value="{{$course->id}}"> {{$course->title}}
                        </label>
                        <div class="btn-group pull-right btn-toggle hide" data-id="#isMandatory{{$course->id}}"> 
                          <button type="button" class="btn btn-xs btn-primary active" data-value="y">Mandatory</button>
                          <button type="button" class="btn btn-xs btn-default" data-value="n">Optional</button>
                          <input type="hidden" id="isMandatory{{$course->id}}" name="is_mandatory[]" value="y" />
                        </div>
                      </div>
                      @endforeach
                    </div>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-md-3">
                  <div class="checkbox-wrapper-34 active-inactive d-inline-flex">
                    <label class="mr-5">{{ __('adminstaticword.Status') }}</label>
                    <input class="tgl tgl-ios" id="status" type="checkbox" name="is_active" value="y" checked>
                    <label class="tgl-btn" for="status"></label>
                  </div>
                </div>
              </div>
              <br>
              <div class="box-footer pl-0">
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
<div class="modal fade" id="program_update_modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-id="#program_update_modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">{{ __('adminstaticword.Edit') }} {{ __('adminstaticword.Semester') }}</h4>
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
<div class="modal fade" id="program_assign_student_modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-id="#program_assign_student_modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">{{ __('adminstaticword.Assign') }} {{ __('adminstaticword.Student') }}</h4>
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


@endsection

@section('scripts')
<script>
var tableId = '#program';
var oTableInit;
(function($) {
"use strict";
  $(document).ready(function(){
    initDataTable();
    initCkeditor('description_add');
  });
})(jQuery);

async function initDataTable()
{
  var ajaxUrl = "{{route('courseprogram.index')}}";
  if ($.fn.DataTable.isDataTable(tableId)) {
    $(tableId).dataTable().fnDestroy();
	}
  return new Promise(function(resolve, reject) {
    oTableInit =  $(tableId).DataTable({
      scrollX   : true,
      paging    : true,
      searching : true,
      processing: true,
      serverSide: true,
      bFilter   : false,
      ajax      : ajaxUrl,
      searchDelay: 3000,
      destroy:true,
      language: {
        emptyTable: "<p><i class='fa fa-list-alt fa-2x'></i></p> <p>No {{ __('adminstaticword.Semester') }} Created Yet !</p><center><a data-toggle='modal' data-target='"+tableId+"_create_modal' href'#' class='btn btn-primary'><i class='fa fa-plus'></i> &nbsp; {{ __('adminstaticword.Add') }} {{ __('adminstaticword.New') }}</a></center>"
      },
      columnDefs: [
        { 
          render: function (data, type, full, meta) {
            return "<div class='action-column'>" + data + "</div>";
          },targets: [3] , orderable:  false
        },
      ],
      fnDrawCallback: function (oSettings) {
        if($(tableId).find('.dataTables_empty').length==0 && $(tableId+"_filter .create-btn").length == 0) {
          $(tableId+"_filter").append('<div class="create-btn pull-right"><a data-toggle="modal" data-target="'+tableId+'_create_modal" href="#" class="btn btn-primary"><i class="fa fa-plus"></i> &nbsp; {{ __("adminstaticword.Add") }} {{ __("adminstaticword.New") }}</a></div>');
        }
      }
    })
  }); 
}

$(tableId+"_create").on('submit',function(event) {
  event.preventDefault();
  for(var instanceName in CKEDITOR.instances) {
    CKEDITOR.instances[ instanceName ].updateElement();
  }
  $.ajax({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type:"post",
    url: "{{ route('courseprogram.create') }}",
    data: $(tableId+"_create").serialize(),
    success:function(data){ 
      $(tableId+"_create")[0].reset();
      if(data.status == '1') {
        Swal.fire({title: 'Success!', text: data.message, icon: 'success', confirmButtonText: 'Ok'})
        $(tableId+"_create_modal").modal('hide');
        initDataTable();
      } else {
        Swal.fire({title: 'Error!', html: printErrorMsg(data.message), icon: 'warning', confirmButtonText: 'Ok'})
      }
    },
    error: function(XMLHttpRequest, textStatus, errorThrown) {
      Swal.fire({title: 'Error!', text: errorThrown, icon: 'warning', confirmButtonText: 'Ok'})
    }
  })
});

$(document).on('click', ".edit-program", function() {
  var id = $(this).attr('data-id');
  var urlShowProgram = "{{route('courseprogram.show','id')}}".replace("id", id);
  $.ajax({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type:"get",
    url: urlShowProgram,
    success:function(data){ 
      $(tableId+"_update_modal .modal-body").html(data);
      initCkeditor('description_edit');
      $(tableId+"_update_modal").modal('show');
    },
    error: function(XMLHttpRequest, textStatus, errorThrown) {
      Swal.fire({title: 'Error!', text: errorThrown, icon: 'warning', confirmButtonText: 'Ok'})
    }
  })
});

$(document).on('submit', tableId+"_update", function(event) {
  event.preventDefault();
  for(var instanceName in CKEDITOR.instances) {
    CKEDITOR.instances[ instanceName ].updateElement();
  }
  $.ajax({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type:"post",
    url: "{{ route('courseprogram.update') }}",
    data: $(tableId+"_update").serialize(),
    success:function(data){ 
      $(tableId+"_update")[0].reset();
      if(data.status == '1') {
        Swal.fire({title: 'Success!', text: data.message, icon: 'success', confirmButtonText: 'Ok'})
        $(tableId+"_update_modal").modal('hide');
        initDataTable();
      } else {
        Swal.fire({title: 'Error!', text: data.message, icon: 'warning', confirmButtonText: 'Ok'})
      }
    },
    error: function(XMLHttpRequest, textStatus, errorThrown) {
      Swal.fire({title: 'Error!', text: errorThrown, icon: 'warning', confirmButtonText: 'Ok'})
    }
  })
});

$(document).on('change', ".assign-courses input[type='checkbox']", function () {
  if($(this).is(':checked')) {
    $(this).parents('.checkbox').find('.btn-toggle').removeClass('hide');
  } else {
    $(this).parents('.checkbox').find('.btn-toggle').addClass('hide');
  }
});

$(".close").on('click', function() {
  var modal = $(this).attr('data-id');
  $(modal).modal('hide');
})

$(".master_search_btn").on("click", function() {
  var searchText = $(".master_search").val();
  oTableInit.search(searchText).draw();
});

</script>
@endsection