@extends('admin/layouts.master')
@section('title', 'Edit Course Include - Admin')
@section('body')



<section class="content">
  <div class="row">
    <!-- left column -->
    <div class="col-xs-12">
      <!-- general form elements -->
      <div class="box box-primary">
        <div class="panel panel-sum">
        <div class="box-header with-border">
          <h3 class="box-title"> {{ __('adminstaticword.Edit') }} {{ __('adminstaticword.question_paper') }}</h3>
        </div>
        <!-- /.box-header -->
        <!-- form start -->
        <div class="box-body">
          <div class="form-group">
            <form id="demo-form" method="post" action="{{route('question_paper.edit',$question_header->question_paper_master_id )}}"data-parsley-validate class="form-horizontal form-label-left">
              {{ csrf_field() }}


              <div class="row">
                <div class="col-md-6  {{($errors->first('name'))?'has-error':''}}">
                  <label for="exampleInputDetails">{{__('adminstaticword.name')}}:</label>
                  <textarea id="editor1" name="name" rows="2"    class="form-control clear_txt editor" placeholder="">{{$question_header->name }}</textarea>

                  <span class="help-block">{{$errors->first('name')}}</span>
                </div>

                <div class="col-md-6  {{($errors->first('details'))?'has-error':''}}">
                  <label for="exampleInputDetails">{{__('adminstaticword.details')}} :</label>
                  <textarea id="editor2" name="details" rows="2"  class="form-control clear_txt editor" placeholder=" ">{{$question_header->description}}</textarea>

                  <span class="help-block">{{$errors->first('details')}}</span>
                </div>
              </div>
              <br>





                <div class="box-footer">

                  <div class="btn pull-right">
                    <button type="submit" name="submit" value="submit" class="btn btn-success">{{ __('adminstaticword.Save') }}</button>&nbsp;

                    <a href="{{route('question_paper')}}" class="btn btn-primary">{{ __('adminstaticword.cancel') }}</a>
                  </div>

                </div>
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
