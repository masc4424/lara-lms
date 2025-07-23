@extends('admin/layouts.master')
@section('title', 'Edit '.__('adminstaticword.Course').' - Admin')
@section('body')

<section class="content-header">
  <h1>
    {{ __('adminstaticword.Edit') }} {{ __('adminstaticword.Course') }}
  </h1>
  <ol class="breadcrumb">
    <li><a href="{{Route('admin.index')}}"><i class="fa fa-home"></i>{{ __('adminstaticword.Home') }}</a></li>
    <li><a href="{{Route('course.index')}}">{{ __('adminstaticword.Course') }}</a></li>
    <li class="active">{{ __('adminstaticword.Edit') }}</li>
  </ol>
</section>

<section class="content">
  {{-- @include('admin.message') --}}
  <div class="row">
    <!-- left column -->
    <div class="col-xs-12">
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
        <!-- general form elements -->
        <div class="box-header with-border">
          <h3 class="box-title">Basic Information of {{ __('adminstaticword.Course') }}</h3>
        </div>
        <!-- /.box-header -->
        <div class="box-body">
          <div class="form-group">
            <form action="{{route('course.update',$cor->id)}}" method="post" enctype="multipart/form-data">
              {{ csrf_field() }}  
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="exampleInputTit1e">{{ __('adminstaticword.Title') }}: <span class="redstar">*</span></label>
                    <input type="text" class="form-control" name="title" id="courseTitle" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Title') }}" value="{{ $cor->title }}" required>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="exampleInputSlug">{{ __('adminstaticword.Slug') }}: <span class="redstar">*</span></label>
                    <input pattern="[/^\S*$/]+"  type="text" class="form-control" name="slug" id="courseSlug" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Slug') }}" value="{{$cor->slug}}" required>
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col-md-6 col-xs-6">
                  <div class="form-group">
                    <label>{{ __('adminstaticword.AcademicStructure') }} {{ __('adminstaticword.Group') }}: <span class="redstar">*</span></label>
                    <select name="academic_group_id" id="academic_group_id" class="form-control js-example-basic-single" required>
                      <option value="">{{ __('adminstaticword.NothingSelected') }}</option>
                      @foreach($academic_structure_group as $group)
                        <option value="{{$group->academic_group_id}}" @if($cor->academic_group_id == $group->academic_group_id) selected="selected" @endif>{{$group->name}}</option>
                      @endforeach
                    </select>
                  </div>
                </div>
                <div class="col-md-6 col-xs-6">
                  <div class="form-group">
                    <label>{{ __('adminstaticword.AcademicStructure') }} {{ __('adminstaticword.Level') }}: <span class="redstar">*</span></label>
                    <select name="academic_struct_id" id="academic_struct_id" class="form-control js-example-basic-single" required>
                      <option value="">{{ __('adminstaticword.SelectanOption') }}</option>
                      @foreach($academic_structure as $struct)
                        <option value="{{$struct->academic_struct_id}}" @if($cor->academic_struct_id == $struct->academic_struct_id) selected="selected" @endif>{{$struct->struct_name}}</option>
                      @endforeach
                    </select>
                  </div>
                </div>
              </div>
        
              <div class="row">
                <div class="col-md-12">
                  <label>{{ __('adminstaticword.Template') }} (Choose any one) : <span class="redstar">*</span></label>
                </div>
                @foreach($templates as $template)
                <div class="col-md-3">
                  <div class="box box-custom">
                    <div class="box-body">
                      <label><input type="radio" class="minimal" name="course_template_header_id" value="{{$template->course_template_header_id}}" @if($template->course_template_header_id == $cor->course_template_header_id) checked="checked" @endif><span class="ml-5 mr-5">{{ __('adminstaticword.Template') }} {{ __('adminstaticword.For') }} {{$template->name}}</span></label>
                      <a href="javascript:void(0)" class="course-template pull-right" data-id="{{$template->course_template_header_id}}" data-name="{{$template->name}}"><i class="fa fa-sitemap"></i> View</a>
                    </div>
                  </div>
                </div>
                @endforeach
              </div>

              <div class="row">
                <div class="col-md-12">
                  <div class="form-group">
                    <label for="exampleInputDetails">{{ __('adminstaticword.Description') }}: <span class="redstar">*</span></label>
                    <textarea id="detail" name="detail" rows="3" class="form-control">{!! $cor->detail !!}</textarea>
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col-md-3">
                  <label>{{ __('adminstaticword.PreviewImage') }}:</label> 
                  <br> 
                  <input type="file" name="image" id="image" class="inputfile inputfile-1"  />
                  <label for="image"><svg xmlns="http://www.w3.org/2000/svg" width="10" height="7" viewBox="0 0 20 17"><path d="M10 0l-5.2 4.9h3.3v5.1h3.8v-5.1h3.3l-5.2-4.9zm9.3 11.5l-3.2-2.1h-2l3.4 2.6h-3.5c-.1 0-.2.1-.2.1l-.8 2.3h-6l-.8-2.2c-.1-.1-.1-.2-.2-.2h-3.6l3.4-2.6h-2l-3.2 2.1c-.4.3-.7 1-.6 1.5l.6 3.1c.1.5.7.9 1.2.9h16.3c.6 0 1.1-.4 1.3-.9l.6-3.1c.1-.5-.2-1.2-.7-1.5z"/></svg> <span>{{ __('adminstaticword.Chooseafile') }}&hellip;</span>
                  </label>
                  <br>
                  @if($cor['preview_image'] !== NULL && $cor['preview_image'] !== '')
                      <img src="{{ url('/images/course/'.$cor->preview_image) }}" height="70px;" width="70px;"/>
                  @else
                      <img src="{{ Avatar::create($cor->title)->toBase64() }}" alt="course" class="img-fluid">
                  @endif 
                </div>
                <div class="col-md-3">
                  <div class="form-group">
                    <div class="checkbox-wrapper-34 d-inline-flex">
                      <label class="mr-5">{{ __('adminstaticword.Featured') }}</label>
                      <input class="tgl tgl-ios" id="featured" type="checkbox" name="featured" value="1" {{ $cor->featured==1 ? 'checked' : '' }}>
                      <label class="tgl-btn" for="featured"></label>
                    </div>
                  </div>
                </div> 
                <div class="col-md-3">
                  <div class="form-group">
                    <div class="checkbox-wrapper-34 active-inactive d-inline-flex">
                      <label class="mr-5">{{ __('adminstaticword.Status') }}</label>
                      <input class="tgl tgl-ios" id="status" type="checkbox" name="status" value="1" {{ $cor->status==1 ? 'checked' : '' }}>
                      <label class="tgl-btn" for="status"></label>
                    </div>
                  </div>  
                </div>
              </div>
              <br>
              <div class="box-footer pl-0">
                <button type="submit" class="btn btn-primary btn-question-action" name="submit" value="submit">
                  {{ __('adminstaticword.Save') }}
                </button>
              </div>
         
            </form>
          </div>
        </div>
        <!-- /.box-body -->
      </div>
      <!-- /.box -->
    </div>
    <!--/.col (right) -->
  </div>
  <!-- /.row -->
</section> 

<!--Course Structure Model start-->
<div class="modal fade" id="structure_modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close close-structure" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel"></h4>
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
<!--Course Structure Model close --> 

@endsection

@section('scripts')
<script>
(function($) {
"use strict";
  $(function() {
    $('.js-example-basic-single').select2(
      {
        tags: true,
        tokenSeparators: [',', ' ']
      });
  });
  $(function() {
    $("#courseTitle").keyup(function() {
      var Text = $(this).val();
      $("#courseSlug").val(convertToSlug(Text));  
    });
  })
  $(function() {
    $(".course-template").click(function() {
      var myModalLabel = "{{ __('adminstaticword.Template') }} {{ __('adminstaticword.For') }}"+" "+$(this).attr('data-name');
      var id = $(this).attr('data-id');
      var urlAjax = "{{route('coursetemplate.show_heiarchy','id')}}".replace("id", id);
      $.ajax({
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type:"get",
        url: urlAjax,
        success:function(data){ 
          $("#myModalLabel").html(myModalLabel);
          $("#structure_modal .modal-body").html(data);
          $("#structure_modal").modal('show');
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          Swal.fire({title: 'Error!', text: errorThrown, icon: 'warning', confirmButtonText: 'Ok'})
        }
      })
    });
    $(".close-structure").on('click', function() {
      $("#structure_modal").modal('hide');
    });
  })
})(jQuery);
</script>
  
@endsection
