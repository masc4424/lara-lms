@extends('admin/layouts.master')
@section('title', 'Course Structure - Admin')
@section('body')
<style>
.dataTables_filter label {
   display: none;
}
.box {
  border-left: 1px solid #f3e8e8;
  border-right: 1px solid #f3e8e8;
}
.filter-section {
  right:175px; 
  top:5px; 
  position:absolute
}
.filter-section select {
  height:22px;
  padding:0px 6px;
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
          <!-- <div class="filter-section pull-right">
              <select id="current_session" class="form-control" required>
                @foreach($sessions as $session)
                  <option value="{{$session->session_id}}" @if($current_session == $session->session_id) selected @endif>{{$session->name}}</option>
                @endforeach
              </select>
          </div> -->
          <div class="box-tools pull-right" data-toggle="tooltip" title="" data-original-title="Status">
            <div class="btn-group" data-toggle="btn-toggle">
              <button type="button" class="btn btn-default btn-xs" onclick="window.location='{{ route('coursestructure.index',['grid',$course->id]) }}'"><i class="fa fa-th-large" aria-hidden="true"></i> Grid view</button>
              <button type="button" class="btn btn-primary btn-xs active"><i class="fa fa-bars" aria-hidden="true"></i> List view</button>
            </div>
          </div>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
          @foreach($templates as $key => $template)
          @if($template->parent_course_template_id == 0)
          <div class="course-structure" id="courseStructure0" data-template-id="0" data-struct-id="0">
          </div>
          @endif
          @endforeach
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
        <button type="button" class="close close-modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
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
              <div class="row entry_type" id="entry_type1">
                <div class="col-md-12">
                  <label for="">{{ __('adminstaticword.name') }}:<sup class="redstar">*</sup></label>
                  <input type="text" name="title" class="form-control required clear_txt" id="course_structure_name" value="" required>
                  <span class="help-block">{{$errors->first('name')}}</span>
                </div>
              </div>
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

<!--Create Model start-->
<div class="modal fade" id="content_modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close close-modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">Add/Update Content</h4>
        <div class="alert-danger print-error-msg" style="display:none"></div>
      </div>
      <div class="box box-primary">
        <div class="panel panel-sum">
          <div class="modal-body pt-0">
            <iframe id="iframeContent" height="520px" width="100%" src="" name="iframe_modal" frameBorder="0"></iframe>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!--Create Model close -->

@endsection

@section('script')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.15.0/Sortable.min.js"></script>
<script>
var courseId = '{{$course->id}}';
var currentSession = '{{$current_session}}';
var globalTemplateId, globalStructId;
(function($) {
  "use strict";
  $(document).ready(function(){
    var templateId = $('#courseStructure0').data('template-id');
    var structId = $('#courseStructure0').data('struct-id');
    initDataList(courseId, templateId, structId, currentSession).then(
      function(resHtml) {
        $('#courseStructure'+structId).html(resHtml);
      }
    );
  });
})(jQuery);

$(document).on('change', '#current_session', function() {
  currentSession = $("#current_session").val();
  var templateId = $('#courseStructure0').data('template-id');
  var structId = $('#courseStructure0').data('struct-id');
  initDataList(courseId, templateId, structId, currentSession).then(
    function(resHtml) {
      $('#courseStructure'+structId).html(resHtml);
    }
  );
});

$(document).on('click', '.add-structure', function() {
  $('input[name="course_structure_id"]').val('');
  $("#structure_upsert")[0].reset();
  $("#templateName").html("{{ __('adminstaticword.Add') }} "+$(this).data('template-name'));
  $('input[name="parent_course_structure_id"]').val($(this).data('parent-structure'));
  $('input[name="course_template_id"]').val($(this).data('template-id'));
  $('input[name="course_template_name"]').val($(this).data('template-name'));
  globalTemplateId = $(this).data('parent-template-id');
  globalStructId = $(this).data('parent-structure');
  $("#structure_modal").modal('show');
});

$(document).on("click", ".edit-structure", function() {
  $("#structure_upsert")[0].reset();
  $("#templateName").html("{{ __('adminstaticword.Edit') }} "+$(this).data('template-name'));
  $('input[name="parent_course_structure_id"]').val($(this).data('parent-structure'));
  $('input[name="course_template_id"]').val($(this).data('template-id'));
  $('input[name="course_template_name"]').val($(this).data('template-name'));
  $('input[name="course_structure_id"]').val($(this).data('structure-id'));
  $("#course_structure_name").val($(this).data('structure-name'));
  globalTemplateId = $(this).data('parent-template-id');
  globalStructId = $(this).data('parent-structure');
  $("#structure_modal").modal('show');
});

$(document).on('click', '.add-content', function() {
  globalStructId = $(this).data('parent-structure');
  var urlAddContent = "{{route('coursestructure.add_content',['type','struct_id','1'])}}".replace("type", "all").replace("struct_id",globalStructId);
  $("#structureName").html($('[data-id="courseStructure'+globalStructId+'"]').data('structure-name'));
  $("#content_modal").find('iframe').attr("src",urlAddContent);
  $("#content_modal").modal('show');
});

$(document).on('click', '.edit-content', function() {
  contentSessionId = $(this).data('id');
  var urlEditContent = "{{route('coursestructure.edit_content','content_session_id')}}".replace("content_session_id",contentSessionId);
  $("#content_modal").find('iframe').attr("src",urlEditContent);
  $("#content_modal").modal('show');
});

$(".close-modal").on('click', function() {
  $(this).parents('.modal').modal('hide');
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
        initDataList(courseId, globalTemplateId, globalStructId, currentSession).then(
          function(resHtml) {
            $('#courseStructure'+globalStructId).html(resHtml);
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
});

$(document).on('click', '.radio-course-structure', function() {
  var thisObj = $(this);
  var templateId = $(this).data('template');
  var structId = $(this).data('value');
  initDataList(courseId, templateId, structId, currentSession).then(
    function(resHtml) {
      thisObj.find('.fa').toggleClass('fa-folder-open-o');
      $('#courseStructure'+structId).html(resHtml);
      initSortable();
    }
  );
});

async function initDataList(courseId, templateId, structId, currentSession)
{
  var ajaxUrl = "{{route('coursestructure.show_grid')}}?id="+courseId+"&template_id="+templateId+"&struct_id="+structId+"&current_session="+currentSession;
  return new Promise(function(resolve, reject) {
    $.ajax({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"get",
      url: ajaxUrl,
      success:function(data){
        resolve(data);
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        Swal.fire({title: 'Error!', text: errorThrown, icon: 'warning', confirmButtonText: 'Ok'})
      }
    });
  }); 
}

function initSortable() {
  if($( ".droppable-area1").length>0)
  {
    $( ".droppable-area1" ).sortable({
      connectWith: ".connected-sortable",
      stack: '.connected-sortable ul'
    }).disableSelection();
  }
  
}




</script>
@endsection