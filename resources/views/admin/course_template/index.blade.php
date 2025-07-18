@extends('admin/layouts.master')
@section('title', 'Course Template - Admin')
@section('body')

<section class="content-header">
  <h1>
    {{ __('adminstaticword.Course') }} {{ __('adminstaticword.Templates') }}
  </h1>
  <ol class="breadcrumb">
    <li><a href="{{Route('admin.index')}}"><i class="fa fa-home"></i>{{ __('adminstaticword.Home') }}</a></li>
    <li class="active">{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Templates') }}</li>
  </ol>
</section>

<section class="content">
  @include('admin.message')
  <div class="row">
    <div class="col-md-12">
      <div class="box box-primary">
        <div class="box-header with-border">
          <h3 class="box-title">List of all {{ __('adminstaticword.Templates') }}</h3>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
          <div class="table-responsive">
            <div class="form-group input-group">
              <input class="form-control master-search" type="text" data-id="#academic_group" placeholder="{{ __('adminstaticword.Search') }} {{ __('adminstaticword.Course') }} {{ __('adminstaticword.Templates') }}">
              <span class="input-group-btn">
                <button type="button" class="btn btn-primary academic_group_search_btn"><i class="fa fa-search"></i></button>
              </span>
            </div>
            <table id="academic_group" class="table table-bordered table-striped">
              <thead>
                <tr>
                  <th>#</th>
                  <th>{{ __('adminstaticword.Name') }}</th>
                  <th>{{ __('adminstaticword.Status') }}</th>
                  <th class="text-center">{{ __('adminstaticword.Action') }}</th>
                </tr>
              </thead>
              <tbody>
                @foreach($rows as $key => $row)
                <tr>
                  <td><?php echo $key+1;?></td>
                  <td>{{$row->name}}</td>
                  <td>
                    <span class="label {{($row->status == 'on') ? 'label-success' : 'label-danger'}}">{{($row->status == 'on') ? 'Active' : 'Deactive'}}</span>
                  </td>
                  <td class="action-column">
                    @if($row->is_default==1) 
                    <button type="button" class="btn btn-primary" disabled><i class="fa fa-search"></i></button>
                    <button type="button" class="btn btn-danger" disabled><i class="fa fa-trash-o"></i></button>
                    @else
                    <a class="btn btn-primary" href="{{route('coursetemplate.edit',$row->course_template_header_id)}}">
                      <i class="fa fa-search"></i>
                    </a>
                    <form method="post" action="{{route('coursetemplate.delete',$row->course_template_header_id)}}" id="academic_group_delete_{{$row->academic_group_id}}">
                      {{ csrf_field() }}
                      <input type="hidden" name="id" value="{{$row->academic_group_id}}">
                      <button onclick="deleteTemplateHeader({{$row->course_template_header_id}})" type="button" class="btn btn-danger"><i class="fa fa-trash-o"></i></button>
                    </form>
                    @endif
                    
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
<div class="modal fade" id="academic_group_modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog modal-md" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <a href="{{route('coursetemplate.index')}}">
          <button type="button" class="close" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </a>
        <h4 class="modal-title" id="myModalLabel">{{ __('adminstaticword.Add') }} {{ __('adminstaticword.Course') }} {{ __('adminstaticword.Template') }}</h4>
        <div class="alert-danger print-error-msg" style="display:none"></div>
      </div>
      <div class="box box-primary">
        <div class="panel panel-sum">
          <div class="modal-body">
            <form id="academic_group_create" method="post" action="{{ route('coursetemplate.create') }}" data-parsley-validate class="form-horizontal form-label-left">
              {{ csrf_field() }}
              <div class="row">
                <div class="col-md-12">
                  <label for="">{{ __('adminstaticword.name') }}:<sup class="redstar">*</sup></label>
                  <input type="text" name="name" class="form-control clear_txt"  value="" required>
                  <span class="help-block">{{$errors->first('name')}}</span>
                </div>
              </div>
              <br>
              <div class="row">
                <div class="col-md-12">
                  <button type="submit" name="submit" value="submit" class="btn mt-5 btn-primary">{{ __('adminstaticword.Next') }}</button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!--Create Model close --> 

@endsection

@section('script')
<script>
var tableId = '#academic_group';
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
      emptyTable: "<p><i class='fa fa-list-alt fa-2x'></i></p> <p>No {{ __('adminstaticword.Course') }} {{ __('adminstaticword.Templates') }} created Yet !</p><center><a data-toggle='modal' data-target='"+tableId+"_modal' href'#' class='btn btn-primary'><i class='fa fa-plus'></i> &nbsp; {{ __('adminstaticword.Add') }} {{ __('adminstaticword.New') }}</a></center>"
    },
    columnDefs: [
      { targets: [3] , orderable:  false },
    ],
    fnDrawCallback: function (oSettings) {
      if($(tableId).find('.dataTables_empty').length==0 && $(tableId+"_filter .create-btn").length == 0) {
        $(tableId+"_filter").append('<div class="create-btn pull-right"><a data-toggle="modal" data-target="'+tableId+'_modal" href="#" class="btn btn-primary"><i class="fa fa-plus"></i> &nbsp; {{ __("adminstaticword.Add") }} {{ __("adminstaticword.New") }}</a></div>');
      }
    }
  });
}

function deleteTemplateHeader(id)
{
  Swal.fire({
      title: 'Warning!',text: "Are you sure you want to delete?",icon: 'warning',showCancelButton: true,confirmButtonText: 'Yes',cancelButtonText: 'No'
  }).then((result) => {
    /* Read more about isConfirmed, isDenied below */
    if (result.isConfirmed) {
      $("#academic_group_delete_"+id).submit();
    }
   
  })
}

$(".master-search").on("keyup search input paste cut", function() {
  oTableInit.search($(this).val()).draw();
});
</script>
@endsection