@extends('admin/layouts.master')
@section('title', 'My Exams')
@section('body')

<style>
.dataTables_filter label {
   display: none;
}
.box {
  border-left: 1px solid #f3e8e8;
  border-right: 1px solid #f3e8e8;
}
</style>

@include('admin.message')

<section class="content-header">
  <h1>
		{{ __('adminstaticword.Course') }}
    <small>{{ $project_title }}</small>
  </h1>
  <ol class="breadcrumb">
    <li><a href="{{Route('admin.index')}}"><i class="fa fa-home"></i>{{ __('adminstaticword.Home') }}</a></li>
    <li><a href="#">{{ __('adminstaticword.Course') }}</a></li>
    <li class="active">{{$course->title}}</li>
  </ol>
</section>

<section class="content">
  @include('admin.message')
  <div class="row">
    <div class="col-md-12">     
      <div class="box box-primary">
        <div class="box-header with-border">
          <h3 class="box-title">{{$course->title}}</h3>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
          <div class="course-structure" id="courseStructure0" data-template-id="0" data-struct-id="0">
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
            <iframe id="iframeContent" height="540px" width="100%" src="" name="iframe_modal" frameBorder="0"></iframe>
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
(function($) {
  "use strict";
  $(document).ready(function(){
    $(".course-structure").each(function() {
      var templateId = $(this).data('template-id');
      var structId = $(this).data('struct-id');
      if(structId == 0) {
        initDataList(courseId, templateId, structId).then(
          function(resHtml) {
            $('#courseStructure'+structId).html(resHtml);
          }
        );
      }
    })
  });
})(jQuery);

$(document).on('click', '.radio-course-structure', function() {
  var thisObj = $(this);
  var templateId = $(this).data('template');
  var structId = $(this).data('value');
  initDataList(courseId, templateId, structId).then(
    function(resHtml) {
      thisObj.find('.fa').toggleClass('fa-folder-open-o');
      $('#courseStructure'+structId).html(resHtml);
      initSortable();
    }
  );
});

async function initDataList(courseId, templateId, structId)
{
  var ajaxUrl = "{{route('mycourse.show_grid')}}?id="+courseId+"&template_id="+templateId+"&struct_id="+structId;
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

</script>
@endsection