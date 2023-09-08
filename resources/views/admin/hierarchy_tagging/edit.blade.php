@extends('admin.layouts.master')
@section('body')
@section('title', __('adminstaticword.Add').' '. __('adminstaticword.HierarchyTagging') )



<div class="box">
  <section class="content-header">
    <h3 >{{ __('adminstaticword.HierarchyTagging') }}
        <i class="fa fa-snowflake-o" aria-hidden="true"></i> <small>{{ __('adminstaticword.Update') }} </small> 
    </h3>

    <ol class="breadcrumb">
      <li><i class="fa fa-home"></i><a href="{{Route('admin.index')}}"> {{ __('adminstaticword.Home') }}</a></li>

      <li><i class="fa fa-reply" aria-hidden="true"></i><a href="{{Route('question-master.subject.index')}}">{{ __('adminstaticword.Back') }} </a></li>

    </ol>
  </section>
  <div class="box-body">
    @if($errors->any())
    <div class="alert alert-danger">
      <ul>
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
    @endif
  </div>    
</div>
 
<section class="content">
  <div class="row">
    <div class="col-md-12">
      <div class="box box-solid">
        
        <div class="panel-body">
          <form action="{{ route('hierarchy_tagging.edit',$per_info->hierarch_tagging_id) }}" method="POST" id="createquestionfrom" enctype="multipart/form-data">
            {{ csrf_field() }}


            <div class="row">

              <div class="col-md-6"> 
                <label for="role">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Course') }}: <sup class="redstar">*</sup></label>
                <select class="form-control js-example-basic-single" name="course_id" id="course_id" required>
                  <option value="" selected > 
                   {{ __('adminstaticword.Select') }}
                  </option>

                  @foreach($course_option as $key=>$value)
                  <option value="{{$value->id}}" {{$value->id == $per_info->courses_id ? 'selected' : '' }}>{{$value->title}}</option>

                  @endforeach
                 
                </select>
              </div>
             
              <div class="col-md-6"> 
                <label for="role">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.subject') }}: <sup class="redstar">*</sup></label>
                <select class="form-control js-example-basic-single" name="subject_id" id="subject_id" required>
                  <option value="" selected > 
                   {{ __('adminstaticword.Select') }}
                  </option>

                  @foreach($subject_option as $key=>$value)
                  <option value="{{$value->id}}" {{$value->id == $per_info->subject_id ? 'selected' : '' }}>{{$value->name}}</option>

                  @endforeach
                 
                </select>
              </div>

             

            </div>
            <br>

            <div class="row">

              <div class="col-md-6"> 
                <label for="role">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.module') }}: </label>
                <select class="form-control js-example-basic-single" name="module_id" id="module_id" >
                  <option value="" selected > 
                   {{ __('adminstaticword.Select') }}
                  </option>

                  @foreach($module_option as $key=>$value)
                  <option value="{{$value->id}}" {{$value->id == $per_info->module_id ? 'selected' : '' }}>{{$value->name}}</option>

                  @endforeach
                 
                </select>
              </div> 

              <div class="col-md-6"> 
                <label for="role">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.chapter') }}: </label>
                <select class="form-control js-example-basic-single" name="chapter_id" id="chapter_id" >
                  <option value="none" selected disabled hidden> 
                   {{ __('adminstaticword.Select') }}
                  </option>

                  @foreach($chapter_option as $key=>$value)
                  <option value="{{$value->id}}" {{$value->id == $per_info->chapter_id ? 'selected' : '' }}>{{$value->name}}</option>

                  @endforeach
                 
                </select>
              </div>

             

            </div>
            <br>
            <div class="row">
              
               <div class="col-md-6"> 
                <label for="role">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.topic') }}: </label>
                <select class="form-control js-example-basic-single" name="topic_id" id="topic_id" >
                  <option value="none" selected disabled hidden> 
                   {{ __('adminstaticword.Select') }}
                  </option>

                  @foreach($topic_option as $key=>$value)
                  <option value="{{$value->id}}" {{$value->id == $per_info->topic_id ? 'selected' : '' }}>{{$value->name}}</option>

                  @endforeach
                 
                </select>
              </div> 

            </div>
            <br>


            <div class="box-footer">
              <div class="pull-right">
                <button name="submit" value="submit" type="submit" class="btn btn-primary" id="submit" ><i class="fa fa-pencil" aria-hidden="true"></i> {{ __('adminstaticword.Update') }}</button>

                &nbsp;

                <a href="{{ route('hierarchy_tagging.edit',$per_info->hierarch_tagging_id) }}" class="btn btn-warning"><i class="fa fa-refresh" aria-hidden="true"></i> {{ __('adminstaticword.Reset') }}</a>
              </div>
            </div>
          </form>  
          
        </div>
        <!-- /.panel body -->
      </div>
      <!-- /.box -->
    </div>
    <!-- /.col -->
  </div>
  <!-- /.row -->




</section>

@endsection


@section('scripts')

 <script src="{{ url('admin/ckeditor/ckeditor.js')}}"></script>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/mathjax/2.7.4/MathJax.js?config=TeX-AMS_HTML"></script>

 



<script>

(function($) {
  "use strict";

  

})(jQuery);
</script>

@endsection
