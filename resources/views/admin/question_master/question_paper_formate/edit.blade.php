@extends('admin/layouts.master')
@section('title', 'Edit Course Include - Admin')
@section('body')
@php
$_name = old('name') ? old('name') : $per_info->name;
$_details = old('details') ? old('details') : $per_info->description;
$_have_group = old('have_group') ? old('have_group') : $per_info->have_group; 
@endphp




<section class="content">
  <div class="row">
    <!-- left column -->
    <div class="col-xs-12">
      <!-- general form elements -->
      <div class="box box-primary">
        <div class="panel panel-sum">
          <div class="box-header with-border">
            <h3 class="box-title"> {{ __('adminstaticword.Edit') }} {{ __('adminstaticword.Paper') }} {{ __('adminstaticword.Structure') }}</h3>
          </div>
          <!-- /.box-header -->
          <!-- form start -->
          <div class="box-body">
            <div class="form-group">

              <form id="subject_create" method="post" action="{{ route('question-master.paper_formate.edit',$per_info->paper_structure_id) }}" data-parsley-validate class="form-horizontal form-label-left">
                {{ csrf_field() }}
             
                <div class="row">
                  <div class="col-md-6">
                    <div class="row">
                      <div class="col-md-12 {{($errors->first('name'))?'has-error':''}}">
                        <label for="exampleInputDetails">{{__('adminstaticword.name')}}:</label>
                        <input type="text"  value="{{$_name}}" name="name"     class="form-control" placeholder="">
                        <span class="help-block">{{$errors->first('name')}}</span>
                      </div>

                      <div class="col-md-12">
                        <label for="exampleInputDetails">{{__('adminstaticword.Have')}} {{__('adminstaticword.Group')}} {{__('adminstaticword.Question')}}:</label>
                          <select class="form-control js-example-basic-single" name="have_group" id="have_group" required>
                          <option value="on" {{$_have_group=="on" ? 'selected' : ''}}>Yes</option>
                          <option value="off" {{$_have_group=="off" ? 'selected' : ''}}>No</option>
                          </select>
                      </div>
                    </div>
                  </div>

                  <div class="col-md-6">
                    <label for="exampleInputDetails">{{__('adminstaticword.details')}} :</label>
                    <textarea id="editor2" name="details" rows="2"  class="form-control clear_txt editor" placeholder=" ">{{$_details}}</textarea>
                  </div>
                </div>
                <br>

                <br>
                <div class="box-footer">
                 
                  <a  href="{{route('question_paper')}}" class="btn btn-warning" > {{ __('adminstaticword.Canceled') }} </a>


                  <button value="submit" name="submit" type="submit" class="btn btn-primary" id="submit" >Save</button>

                </div>


              </form>
            



            </div>
        
          </div>
          <!-- /.box -->
        </div>
        <!-- /.box -->
      </div>
      <!--/.col (right) -->
    </div>
  </div>
  <!-- /.row -->
</section> 

@endsection

@section('scripts')


 <script src="{{ url('admin/ckeditor/ckeditor.js')}}"></script>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/mathjax/2.7.4/MathJax.js?config=TeX-AMS_HTML"></script>

 <script type="text/javascript">
  function editor(){

    CKEDITOR.replaceAll('editor', {
        extraPlugins: 'mathjax',
        mathJaxLib: 'https://cdnjs.cloudflare.com/ajax/libs/mathjax/2.7.4/MathJax.js?config=TeX-AMS_HTML',
        height: 100,
        removeButtons: 'PasteFromWord'
    });

    if (CKEDITOR.env.ie && CKEDITOR.env.version == 8) {
      document.getElementById('ie8-warning').className = 'tip alert';
    }
  }

 editor(); 
</script>

@endsection  
