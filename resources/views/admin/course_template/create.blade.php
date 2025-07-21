@extends('admin/layouts.master')
@section('title', 'Create Course Template - Admin')
@section('body')

<section class="content-header">
  <h1>
    {{ __('adminstaticword.Course') }} {{ __('adminstaticword.Templates') }}
  </h1>
  <ol class="breadcrumb">
    <li><a href="{{Route('admin.index')}}"><i class="fa fa-home"></i>{{ __('adminstaticword.Home') }}</a></li>
    <li><a href="{{Route('coursetemplate.index')}}">{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Templates') }}</a></li>
    <li class="active">{{ __('adminstaticword.create') }}</li>
  </ol>
</section>

<section class="content">
  @include('admin.message')
  <div class="row">
    <div class="col-md-12">
      <div class="box box-primary">
        <div class="box-header with-border">
          <h3 class="box-title">{{ __("adminstaticword.Add") }} {{ __("adminstaticword.Hiearchy") }} for {{$course_template_header_name}}</h3>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
          <div class="form-group">
            <form action="{{route('coursetemplate.store')}}" method="post" enctype="multipart/form-data">
              {{ csrf_field() }} 
              <input type="hidden" name="course_template_header_name" value="{{$course_template_header_name}}">
              <div class="row">
                <div class="col-md-12">
                  <div class="box box-solid">
                    <div class="row mt-10">
                      <div class="col-md-12 pull-right">
                        <div class="form-group">
                          <div class="row">
                            <div class="col-md-8">
                              <div class="course-hierarchy-1">
                              <label for="exampleInputTitle">Tag for Level 1</label>
                              <input type="title" class="form-control course-hierarchy-label" name="title" id="exampleInputTitle" placeholder="{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Title') }}" value="{{ __('adminstaticword.Course') }}" disabled>
                              </div>
                            </div>
                            <div class="col-md-4">
                              <div class="pull-right" style="height:38px">
                                
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>

                    <div id="courseHierarchy"></div>

                    <div class="row">
                      <div class="col-md-12">
                        <div class="form-group pull-right">
                          <a href="javascript:void(0);" id="addHeiarchy"><i class="fa fa-plus"></i> &nbsp; {{ __("adminstaticword.Add") }} {{ __("adminstaticword.Hiearchy") }}</a>
                        </div>
                      </div>
                    </div>
                  </div>

                </div>
              </div>

              <div class="row">
                <div class="col-md-12">
                  <div class="form-group pull-right">
                    <button type="submit" class="btn btn-primary btn-question-action">Save Template</button>
                  </div>
                </div>
              </div>

            </form>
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

@endsection

@section('script')
<script>
var heiarchy_depth = 1;
var heiarchy = [];
$("#addHeiarchy").on('click', function() {
  heiarchy_depth++;
  var html = '<div class="row mt-10" id="courseHierarchyEntity'+heiarchy_depth+'" data-depth="'+heiarchy_depth+'">\
                <div class="col-md-12 pull-right">\
                  <div class="form-group">\
                    <div class="row">\
                      <div class="col-md-8">\
                        <div class="course-hierarchy-'+heiarchy_depth+'">\
                        <label for="exampleInputTitle">Tag for Level '+heiarchy_depth+'</label>\
                        <input type="text" class="form-control course-hierarchy-label" name="name['+(heiarchy_depth-2)+']" id="exampleInputTitle" placeholder="{{ __('adminstaticword.Level') }} {{ __('adminstaticword.Title') }}" value="" required>\
                        </div>\
                        <div class="pull-right">\
                          <label class="radio-inline">\
                            <a href="javascript:void(0);" class="removeHeiarchy" data-depth="'+heiarchy_depth+'"><i class="fa fa-close pull-right"></i></a>\
                            </label>\
                        </div>\
                      </div>\
                    </div>\
                  </div>\
                </div>\
              </div>';
  $("#courseHierarchy").append(html);
});

$(document).on("click",".removeHeiarchy", function() {
  Swal.fire({
      title: 'Warning!',text: "Are you sure you want to delete?",icon: 'warning',showCancelButton: true,confirmButtonText: 'Yes',cancelButtonText: 'No'
  }).then((result) => {
    /* Read more about isConfirmed, isDenied below */
    if (result.isConfirmed) {
      var heiarchy_depth_temp = $(this).attr('data-depth');
      for(var i=heiarchy_depth_temp; i<=heiarchy_depth; i++)
      {
        $("#courseHierarchyEntity"+i).remove();
      }
      heiarchy_depth = heiarchy_depth_temp-1;
    } 
  })
})
</script>
@endsection