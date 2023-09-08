@extends('admin/layouts.master')
@section('title', __('adminstaticword.AcademicStructure').' - Admin')
@section('body')

<section class="content-header">
  <h1>
    {{ __('adminstaticword.AcademicStructure') }}
  </h1>
  <ol class="breadcrumb">
    <li><a href="{{Route('admin.index')}}"><i class="fa fa-home"></i>{{ __('adminstaticword.Home') }}</a></li>
    <li class="active">{{ __('adminstaticword.AcademicStructure') }}</li>
  </ol>
</section>



<section class="content">
  @include('admin.message')
  <div class="row">
    <div class="col-md-12">
      <div class="box box-primary">
        <div class="box-header with-border">
          <h3 class="box-title">List of all {{ __('adminstaticword.AcademicStructure') }}</h3>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
          <div class="table-responsive">
            <div class="form-group input-group">
              <input class="form-control master-search" type="text" data-id="#academic_group" placeholder="{{ __('adminstaticword.Search') }} {{ __('adminstaticword.Name') }}">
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
                    @if($row->is_active=='y')
                    <span class="label label-success">{{ __('adminstaticword.Active') }}</span>
                    @else
                    <span class="label label-danger">{{ __('adminstaticword.Deactive') }}</span>
                    @endif
                  </td>
                  <td class="action-column">
                    <a class="btn btn-primary" href="javascript:void(0)" onclick="editAcademicStructureGroup({{$row->academic_group_id}})">
                    <i class="glyphicon glyphicon-pencil"></i></a>
                    <a class="btn btn-warning mr-5" href="{{route('academic_structure.level.index',$row->academic_group_id)}}">
                    <i class="fa fa-sitemap"></i></a>
                    <form method="post" action="{{route('academic_structure.group.delete')}}" id="academic_group_delete_{{$row->academic_group_id}}">
                      {{ csrf_field() }}
                      <input type="hidden" name="id" value="{{$row->academic_group_id}}">
                      <button onclick="deleteAcademicStructureGroup({{$row->academic_group_id}})" type="button" class="btn btn-danger"><i class="fa fa-trash-o"></i></button>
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
<div class="modal fade" id="academic_group_modal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
          <button type="button" class="close modal-close" data-id="#academic_group_modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">{{ __('adminstaticword.Add') }} {{ __('adminstaticword.AcademicStructure') }}</h4>
      </div>
      <div class="box box-primary">
        <div class="panel panel-sum">
          <div class="modal-body">
            <form id="academic_group_create" method="post" action="{{ route('academic_structure.group.create') }}" data-parsley-validate class="form-horizontal form-label-left">
              {{ csrf_field() }}
              <div class="row">
                <div class="col-md-12">
                  <label for="">{{ __('adminstaticword.name') }}:<sup class="redstar">*</sup></label>
                  <input type="text" name="name" class="form-control clear_txt"  value="" required>
                  <span class="help-block">{{$errors->first('name')}}</span>
                </div>
              </div>
              <div class="row">
                <div class="col-md-12">
                  <label>{{ __('adminstaticword.Description') }}</label>
                  <textarea name="description" id="details" class="form-control clear_txt" rowspan="2"></textarea>
                  <span class="help-block">{{$errors->first('description')}}</span>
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
<div class="modal fade" id="academic_group_update_modal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close modal-close" data-id="#academic_group_update_modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">{{ __('adminstaticword.Edit') }} {{ __('adminstaticword.AcademicStructure') }}</h4>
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
var tableId = '#academic_group';
const oTable = $(tableId);
var oTableInit;
(function($) {
"use strict";
  $(document).ready(function(){
    initDataTable();
  });
})(jQuery);



 $('#academic_group_create').on('submit',function(e){
    e.preventDefault();
   
    var urlLike = "{{ route('academic_structure.group.create') }}";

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

            Swal.fire({title: 'Success!',text: "{{ __('adminstaticword.AcademicStructure') }} added successfully.",icon: 'success',confirmButtonText: 'Ok'});

            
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


 $('#academic_group_update_modal').on('submit','#academic_group_update',function(e){
  
    e.preventDefault();
   
    var urlLike = "{{ route('academic_structure.group.update') }}";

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

            Swal.fire({title: 'Success!',text: "{{ __('adminstaticword.AcademicStructure') }} updated successfully.",icon: 'success',confirmButtonText: 'Ok'});

            
            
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

  function printErrorMsg (msg) {
    var html = '<ul>';
      $.each( msg, function( key, value ) {
        html += '<li class="text-red">'+value+'</li>';
      });
      html += '</ul>';
      return html;
  }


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
      emptyTable: "<p><i class='fa fa-list-alt fa-2x'></i></p> <p>No {{ __('adminstaticword.AcademicStructure') }} created Yet !</p><center><a data-toggle='modal' data-target='"+tableId+"_modal' href'#' class='btn btn-primary'><i class='fa fa-plus'></i> &nbsp; {{ __('adminstaticword.Add') }} {{ __('adminstaticword.New') }}</a></center>"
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

function editAcademicStructureGroup(id)
{
  var urlShowGroup = "{{route('academic_structure.group.get','id')}}".replace("id", id);
  $.ajax({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type:"get",
    url: urlShowGroup,
    dataType : "html",
    success:function(data){ 
      $("#academic_group_update_modal .modal-body").html(data);
      $("#academic_group_update_modal").modal();
    },
    error: function(XMLHttpRequest, textStatus, errorThrown) {
      console.log(XMLHttpRequest);
    }
  });
}

function deleteAcademicStructureGroup(id)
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