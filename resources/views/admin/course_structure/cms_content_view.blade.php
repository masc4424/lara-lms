@extends('admin/layouts.master')
@section('title', 'Course Content - Admin')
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
<section class="content">
  @include('admin.message')
  <div class="row">
    <div class="col-md-12">     
      <div class="box box-primary">
        <div class="box-header with-border">
          <h3 class="box-title">{{$course->title}} > {{$breadcrumb}} > <span class="fw-600">{{$course_structure_content_session->media_title}}</span></h3>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
          @if($course_structure_content_session->media_content)
          {{$course_structure_content_session->media_content}}
          @elseif(isset($course_structure_content_session->media_path) && $course_structure_content_session->media_path)
            @php
              $media_path = basename($course_structure_content_session->media_path); // To get file name
              $ext = pathinfo($media_path, PATHINFO_EXTENSION); // To get extension
              $file_name = pathinfo($media_path, PATHINFO_FILENAME).'.'.$ext;
            @endphp
            @if(in_array($ext,['jpg','png','jpeg']))
              <img src="{{AWS_PATH_SHOW}}/{{$course_structure_content_session->media_path}}" style="width:auto; height:auto;">
            @elseif(in_array($ext,['pdf','txt']))
              <iframe id="courseContent" src="{{AWS_PATH_SHOW}}/{{$course_structure_content_session->media_path}}#toolbar=0&navpanes=0&scrollbar=0" frameBorder="0" scrolling="auto" width="100%"></iframe>
            @endif
          @endif
        </div>
        <!-- /.box-body -->
      </div>
      <!-- /.box -->
    </div>
    <!-- /.col -->
  </div>
  <!-- /.row -->
</section>

@endsection

@section('script')
<script>
(function($) {
  "use strict";
  $(document).ready(function(){
    var iframeElement = $('#courseContent');
    var the_height= $(document).height() - 218;
    $('#courseContent').css('height',the_height+'px')
  });
})(jQuery);
</script>
@endsection