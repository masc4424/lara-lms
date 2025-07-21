@extends('admin/layouts.master')
@section('title', 'Course Structure - Admin')
@section('body')
<style>
.box {
  border-left: 1px solid #f3e8e8;
  border-right: 1px solid #f3e8e8;
}
</style>

<section class="content-header">
  <h1>
    {{ __('adminstaticword.Course') }} {{ __('adminstaticword.Structure') }} for {{$course->title}}
  </h1>
  <ol class="breadcrumb">
    <li><a href="{{Route('admin.index')}}"><i class="fa fa-home"></i>{{ __('adminstaticword.Home') }}</a></li>
    <li><a href="{{Route('course.index')}}">{{ __('adminstaticword.Course') }}</a></li>
    <li class="active">{{ __('adminstaticword.Structure') }}</li>
  </ol>
</section>

<section class="content">
  @include('admin.message')
  <div class="row">
    <div class="col-md-12">
      <div class="box box-primary">
        <div class="box-header with-border">
          <h3 class="box-title">{{$course->title}}</h3>
          <div class="box-tools pull-right" data-toggle="tooltip" title="" data-original-title="Status">
            <div class="btn-group" data-toggle="btn-toggle">
              <button type="button" class="btn btn-primary btn-xs active"><i class="fa fa-th-large" aria-hidden="true"></i> Grid view</button>
              <button type="button" class="btn btn-default btn-xs" onclick="window.location='{{ route('coursestructure.index',['list',$course->id]) }}'"><i class="fa fa-bars" aria-hidden="true"></i> List view</button>
            </div>
          </div>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
          <div class="row">
            @php $template_parent = 'course'; @endphp
            @foreach($templates as $key => $template)
            <div class="col-md-3">
              <div class="box box-primary">
                <div class="box-header with-border">
                  <h3 class="box-title">
                    {{$template->name}}
                  </h3>
                  <div class="pull-right box-tools">
                    <button type="button" class="btn btn-primary btn-xs add-structure hide" data-template-id="{{$template->course_template_id}}" data-template-name="{{$template->name}}" data-parent-template-id="{{$template->parent_course_template_id}}" data-parent-structure="0"  id="courseStructure{{$template->parent_course_template_id}}Create"><i class="fa fa-plus"></i> &nbsp; {{ __("adminstaticword.Add") }} {{ __("adminstaticword.New") }}</button>
                  </div>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                  <div class="table-responsive">
                    <div class="form-group input-group">
                      <input class="form-control master-search" id="search{{$template->course_template_id}}" type="text" placeholder="{{ __('adminstaticword.Search') }} {{$template->name}}">
                      <span class="input-group-btn">
                        <button type="button" class="btn btn-primary master-search_btn" data-id="{{$template->course_template_id}}" data-table-id="courseStructure{{$template->parent_course_template_id}}"><i class="fa fa-search"></i></button>
                      </span>
                    </div>
                    <table class="table table-responsive table-bordered table-striped course-structure" id="courseStructure{{$template->parent_course_template_id}}" data-id="{{$template->course_template_id}}" data-name="{{$template->name}}" data-parent-id="{{$template->parent_course_template_id}}" data-parent-name="{{$template_parent}}" style="width:100%">
                      <thead>
                        <tr>
                          <th>{{$template->name}}</th>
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
            @php $template_parent = $template->name; @endphp
            @endforeach
            <!-- /.col -->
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
<div class="modal fade" id="structure_modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog modal-md" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close close-structure" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel"><span id="templateName"></span></h4>
        <div class="alert-danger print-error-msg" style="display:none"></div>
      </div>
      <div class="box box-primary">
        <div class="panel panel-sum">
          <div class="modal-body">
            <form id="structure_upsert" method="post" action="{{ route('coursestructure.store') }}" data-parsley-validate class="form-horizontal form-label-left" enctype="multipart/form-data">
              <input type="hidden" name="course_structure_id" value="">
              <input type="hidden" name="course_template_id" value="">
              <input type="hidden" name="course_template_name" value="">
              <input type="hidden" name="course_id" value="{{$course->id}}">
              <input type="hidden" name="parent_course_structure_id" value="">
              <!-- <div class="row entry_type" id="entry_type0">
                <div class="col-md-12">
                  <label class="radio-inline"><input type="radio" name="course_structure_entry_type" value="1" checked> Single</label>
                  <label class="radio-inline"><input type="radio" name="course_structure_entry_type" value="2"> Bulk Upload</label>
                </div>
              </div>
              <br> -->
              <div class="row entry_type" id="entry_type1">
                <div class="col-md-12">
                  <label for="">{{ __('adminstaticword.name') }}:<sup class="redstar">*</sup></label>
                  <input type="text" name="title" class="form-control required clear_txt" id="course_structure_name" value="" required>
                  <span class="help-block">{{$errors->first('name')}}</span>
                </div>
              </div>
              <!-- <div class="row entry_type d-none" id="entry_type2">
                <div class="col-md-12">
                  <label for=""><a href="javascript:void(0);">Download File Template</a></label>
                  <br>
                  <div class="upload-btn-wrapper-r d-flex">
                    <button type="button" class="btn btn-primary btn-question-action" id="btn_file_upload" data-loading-text="<i class='fa fa-spinner fa-spin'></i> Uploading">Browse</button>
                    <div class="ml-7 mt-7" id="uploaded_file"></div>
                    <input class="exam-upload-file required" name="file" id="file" type="file">
                  </div>
                </div>
              </div> -->
              <br>
              <div class="row">
                <div class="col-md-12">
                  <button type="submit" name="submit" value="submit" class="btn mt-5 btn-primary">{{ __('adminstaticword.Save') }}</button>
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
var courseId = '{{$course->id}}';
var globalTableId, globalStructId;
var oTableInit = [];
var Selector = {
  mainFooter    : '.main-footer',
  mainHeader    : '.main-header',
  firstBox      : '.content-wrapper .content .box-header:first',
  secondBox     : '.content-wrapper .content .box-header .box-header:first',
};
(function($) {
  "use strict";
  $(document).ready(function(){
    $(".course-structure").each(function() {
      var tableId = $(this).attr('id');
      var structId = $(this).attr('data-parent-id');
      if(structId == 0) {
        initDataTable(tableId, courseId, structId);
      } else {
        initEmptyDataTable(tableId);
      }
    })
  });
})(jQuery);

$(".add-structure").on('click', function() {
  $('input[name="course_structure_id"]').val('');
  $("#structure_upsert")[0].reset();
  $(".entry_type").removeClass('d-none');
  $("#entry_type2").addClass('d-none');
  $("#templateName").html("{{ __('adminstaticword.Add') }} "+$(this).attr('data-template-name'));
  $('input[name="parent_course_structure_id"]').val($(this).attr('data-parent-structure'));
  $('input[name="course_template_id"]').val($(this).attr('data-template-id'));
  $('input[name="course_template_name"]').val($(this).attr('data-template-name'));
  globalTableId = 'courseStructure'+$(this).attr('data-parent-template-id');
  globalStructId = $(this).attr('data-parent-structure');
  $("#structure_modal").modal('show');
});

$(document).on("click", ".edit-structure", function() {
  $(".entry_type").addClass('d-none');
  $("#entry_type1").removeClass('d-none');
  $("#structure_upsert")[0].reset();
  $("#templateName").html("{{ __('adminstaticword.Edit') }} "+$(this).attr('data-template-name'));
  $('input[name="parent_course_structure_id"]').val($(this).attr('data-parent-structure'));
  $('input[name="course_template_id"]').val($(this).attr('data-template-id'));
  $('input[name="course_template_name"]').val($(this).attr('data-template-name'));
  $('input[name="course_structure_id"]').val($(this).attr('data-structure-id'));
  $("#course_structure_name").val($(this).attr('data-structure-name'));
  globalTableId = 'courseStructure'+$(this).attr('data-parent-template-id');
  globalStructId = $(this).attr('data-parent-structure');
  $("#structure_modal").modal('show');
});

$(".close-structure").on('click', function() {
  $("#structure_modal").modal('hide');
});

$("#structure_upsert").on('submit',function(event) {
  event.preventDefault();
  $.ajax({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type:"post",
    url: "{{route('coursestructure.store')}}",
    data: $('#structure_upsert').serialize(),
    success:function(data){ 
      $("#structure_upsert")[0].reset();
      if(data.status == '1') {
        Swal.fire({title: 'Success!', text: data.message, icon: 'success', confirmButtonText: 'Ok'})
        $("#structure_modal").modal('hide');
        initDataTable(globalTableId, courseId, globalStructId).then(
          function(value) {
            var nextTableId = "courseStructure"+$('#'+globalTableId).attr('data-id');
            while($("#"+nextTableId).length>0)
            {
              $('#'+nextTableId).DataTable().destroy();
              $('#'+nextTableId).find('tbody').empty();
              initEmptyDataTable(nextTableId);
              nextTableId = "courseStructure"+$('#'+nextTableId).attr('data-id');
            }
          }
        );
      } else {
        Swal.fire({title: 'Error!', text: data.message, icon: 'warning', confirmButtonText: 'Ok'})
      }
    },
    error: function(XMLHttpRequest, textStatus, errorThrown) {
      Swal.fire({title: 'Error!', text: errorThrown, icon: 'warning', confirmButtonText: 'Ok'})
    }
  });
})

$(document).on('change', '.radio-course-structure', function() {
  if($(this).is(':checked')) {
    var courseTemplateId = $(this).attr('data-course-template');
    var tableId = 'courseStructure'+courseTemplateId; 
    var structId = $(this).val();
    initDataTable(tableId, courseId, structId).then(
      function(value) {
        var nextTableId = "courseStructure"+$('#'+tableId).attr('data-id');
        while($("#"+nextTableId).length>0)
        {
          $('#'+nextTableId).DataTable().destroy();
          $('#'+nextTableId).find('tbody').empty();
          initEmptyDataTable(nextTableId);
          nextTableId = "courseStructure"+$('#'+nextTableId).attr('data-id');

          //console.log(tableId+"=="+nextTableId);
        }
      }
    );
  } 
});

$("input[name='course_structure_entry_type']").on('change', function() {
  if($(this).is(':checked')) {
    var entryType = $(this).val();
    $(".entry_type").addClass('d-none');
    $(".required").removeAttr('required');
    $("#entry_type0").removeClass('d-none');
    $("#entry_type"+entryType).removeClass('d-none');
    $("#entry_type"+entryType).attr('required','required');
  }
})

$("input[type='file']").on('change', function(e) {
  $("#uploaded_file").html(e.target.files[0].name);
})

async function initDataTable(tableId, courseId, structId)
{
  var ajaxUrl = "{{route('coursestructure.show')}}?id="+courseId+"&struct_id="+structId;
  if ($.fn.DataTable.isDataTable('#'+tableId)) {
    $('#'+tableId).dataTable().fnDestroy();
	}
  var templateName = $('#'+tableId).attr('data-name');
  return new Promise(function(resolve, reject) {
    oTableInit[tableId] =  $('#'+tableId).DataTable({
      scrollX   : true,
      paging    : false,
      searching : true,
      processing: true,
      serverSide: true,
      bFilter   : false,
      ajax        : ajaxUrl,
      searchDelay: 3000,
      destroy:true,
      language: {
        emptyTable: "<p><i class='fa fa-list-alt fa-2x'></i></p> <p>No "+templateName+" Created Yet !</p>"
      },
    }).one('draw', function() {
      if(oTableInit[tableId].data().count()>8)
      {
        var scollBodyTop = Number($(Selector.mainHeader).height()) + 360;
        $("#"+tableId).parent(".dataTables_scrollBody").slimScroll({
          height: ($(window).height() - scollBodyTop)
        });
      }
      $("#"+tableId+"Create").removeClass('hide');  
      $("#"+tableId+"Create").attr('data-parent-structure',structId);
      resolve(oTableInit[tableId].data().count());
    });
  }); 
}

function initEmptyDataTable(tableId)
{
  $("#"+tableId+"Create").addClass('hide');
  var parentTemplateName = $('#'+tableId).attr('data-parent-name');
  oTableInit[tableId] =  $('#'+tableId).DataTable({
    paging      : false,
    lengthChange: false,
    searching   : true,
    ordering    : true,
    info        : true,
    autoWidth   : true,
    destroy     : true,
    rowReorder: {
      selector: 'tr'
    },
    language: {
      emptyTable: "<p><i class='fa fa-list-alt fa-2x'></i></p> <p>Please Select A "+parentTemplateName+"</p>"
    },
  });
}

$(".master-search_btn").on("click", function() {
  var searchText = $("#search"+$(this).attr('data-id')).val();
  var tableId = $(this).attr('data-table-id');
  oTableInit[tableId].search(searchText).draw();
});

</script>
@endsection