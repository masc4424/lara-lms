@extends('admin/layouts.master')
@section('title', 'Add Role')
@section('body')

<style>
  /*progressbar*/
#progressbar {
    margin-bottom: 30px;
    overflow: hidden;
    color: lightgrey;
}

#progressbar .active {
    color: #000000;
}

#progressbar li {
    list-style-type: none;
    font-size: 12px;
    width: 50%;
    float: left;
    position: relative; text-align: center;
}

/*Icons in the ProgressBar*/
#progressbar #account:before {
    font-family: FontAwesome;
    content: "1";
}

#progressbar #personal:before {
    font-family: FontAwesome;
    content: "2";
}

/*ProgressBar before any progress*/
#progressbar li:before {
    width: 50px;
    height: 50px;
    line-height: 45px;
    display: block;
    font-size: 18px;
    color: #ffffff;
    background: lightgray;
    border-radius: 50%;
    margin: 0 auto 10px auto;
    padding: 2px;position: relative;
    z-index: 9;
}

/*ProgressBar connectors*/
#progressbar li:after {
    content: '';
    width: 100%;
    height: 2px;
    background: lightgray;
    position: absolute;
    left: 0;
    top: 25px;
    /*z-index: -1;*/
}

/*Color number of the step and the connector before it*/
#progressbar li.active:before, #progressbar li.active:after {
    background: #506FE4;
}
</style>

<section class="content-header">
  <h1>
  {{ __('adminstaticword.Add') }} {{ __('adminstaticword.Role') }}
  </h1>
  <ol class="breadcrumb">
    <li><a href="{{Route('admin.index')}}"><i class="fa fa-home"></i>{{ __('adminstaticword.Home') }}</a></li>
    <li><a href="{{Route('role.index')}}">{{ __('adminstaticword.RolesAndPermissions') }}</a></li>
    <li class="active">{{ __('adminstaticword.Add') }}</li>
  </ol>
</section>

<section class="content">
  @include('admin.message')
  <div class="row">
    <!-- left column -->
    <div class="col-xs-12">
      @if($errors->any())
      <div class="alert alert-danger">
        <ul>
          @foreach($errors->all() as $error)
          <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
      @endif
      <!-- general form elements -->
      <div class="box box-primary">
        <div class="box-header with-border">
          <h3 class="box-title">Basic information</h3>
        </div>
        <div class="box-body">
          <div class="form-group">

            <form id="subject_create" method="post" action="{{ route('role.create') }}" data-parsley-validate class="form-horizontal form-label-left">
              {{ csrf_field() }}

              <ul id="progressbar">
                <li class="active" id="account" style="50%"><strong>Add Role</strong></li>
                <li id="personal" style="50%"><strong>Assign Permission</strong></li>
              </ul>
   
              <div class="row">
                <div class="col-md-6">
                  <label for="">{{ __('adminstaticword.Role') }} {{ __('adminstaticword.name') }}:<sup class="redstar">*</sup></label>
                  <input type="text" name="role_name" class="form-control clear_txt"  value="" >
                  <span class="help-block">{{$errors->first('name')}}</span>
                </div>



                <div class="col-md-3">
                  <label for="is_student_specific">{{ __('adminstaticword.Student') }} {{ __('adminstaticword.Specific') }}:  <sup class="redstar">*</sup></label>
                  <select id="is_student_specific" class="form-control js-example-basic-single" name="is_student_specific" required>

                    <option {{old('is_student_specific') == 'y' ? 'selected' : ''}} value="y"> 
                      Yes
                    </option>
                   
                    <option {{old('is_student_specific') == 'n' ? 'selected' : ''}} value="n"> 
                      No
                    </option>
                   

                   
                  </select>
                </div>

                <div class="col-md-3">
                  <label for="is_teacher_specific">{{ __('adminstaticword.Teacher') }} {{ __('adminstaticword.Specific') }}:  <sup class="redstar">*</sup></label>
                  <select id="is_teacher_specific" class="form-control js-example-basic-single" name="is_teacher_specific" required>

                    <option {{old('is_teacher_specific') == 'y' ? 'selected' : ''}} value="y"> 
                      Yes
                    </option>
                   
                    <option {{old('is_teacher_specific') == 'n' ? 'selected' : ''}} value="n"> 
                      No
                    </option>
                   

                   
                  </select>
                </div>

              </div>
              <br>

              <div class="row">
                <div class="col-md-12">
                  <label for="exampleInputDetails">{{ __('adminstaticword.Description') }}:</label>
                  <textarea id="detail" name="detail" rows="3"  class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Detail') }}"></textarea>
                </div>
              </div>
              <br>

              <div class="box-footer pl-0">
                <button type="submit" name="submit" value="submit" class="btn btn-primary">{{ __('adminstaticword.SaveAndNext') }} <i class="fa fa-long-arrow-right ml-5" aria-hidden="true"></i></button>
              </div>
             
            </form>
          



          </div>
      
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






$('#add_tr').on('click',function(){



  var i = parseInt($('#i').val()) + 1;
  $('#i').val(i);
  var urlLike = "{{route('ajax.getCourseSubject')}}";

  $.ajax({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type:"GET",
    url: urlLike,
    data: {i:i},
    success:function(data){   
      $('#course_subject tbody').append(data);
    },
    error: function(XMLHttpRequest, textStatus, errorThrown) {
      console.log(XMLHttpRequest);
    }
  });
});



/*deficalty qution course*/


$('#rem_tr').on('click',function(){

  var i = parseInt($('#i').val()) - 1;
  $('#i').val(i);
  $('#course_subject tr:last-child').remove();
}); 




/*get hierarch_tagging course*/
$('#course_subject').on('change','.courses_id',function(){

  var ths = $(this);
  var courses_class = ths.closest('tr').find('.courses_id');
  var subject_class = ths.closest('tr').find('.subject_id');



  var course_id =  courses_class.val();

 
  var urlLike = "{{route('ajax.getHierarchTagging')}}";
 
  $.ajax({
  headers: {
  'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
  },
  type:"GET",
  url: urlLike,
  data: {course_id: course_id},

  
  success:function(data){ 

    subject_class.empty().prepend('<option value="">Select Subject</option>');
   

    $.each(data.subject, function(i, v){

      subject_class.append('<option value="'+i+'">'+v+'</option>');

    });
  },
  error: function(XMLHttpRequest, textStatus, errorThrown) {
  console.log(XMLHttpRequest);
  }
  });

});


/*Check Combination Allready Exit*/

$('#course_subject').on('change','.subject_id',function(){

var ths = $(this);
var courses = ths.parent().parent().find('.courses_id');
var subject_id_val = ths.val();
var courses_id_val = courses.val();
var ch=0;
//console.log(subject_id_val,courses_id_val);
$('.subject_id').each(function(){
 var  corrent_subject_id = $(this).val();
 var corrent_courses_id = $(this).parent().parent().find('.courses_id').val();
 //console.log(corrent_subject_id,courses_ourses_id);
 if(subject_id_val ==corrent_subject_id && courses_id_val == corrent_courses_id)
 {
  ch = ch+1;
  if(ch > 1)
  {
    Swal.fire({title: 'Error!',text: "Can not select more than one Course or Subject Combination",icon: 'error',confirmButtonText: 'Ok'})
    $(this).val('');
    $(this).parent().parent().find('.courses_id').val('');


  }
 }

});

});

</script>

@endsection  
