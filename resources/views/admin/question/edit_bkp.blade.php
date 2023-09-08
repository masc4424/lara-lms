@extends('admin.layouts.master')
@section('body')
@section('title', 'Edit - Question')

@if ($errors->any())
<div class="alert alert-danger">
  <ul>
    @foreach ($errors->all() as $error)
    <li>{{ $error }}</li>
    @endforeach
  </ul>
</div>
@endif
 
<section class="content">
  <div class="row">
    <div class="col-md-12">
      <div class="box box-primary">
        <div class="box-header with-border">
          <h3 class="box-title"> {{ __('adminstaticword.Add') }} {{ __('adminstaticword.question') }}</h3>



        </div>
        <div class="panel-body">
          <form action="{{ route('question.updatestore',$question_header->question_id) }}" method="POST" id="createquestionfrom" enctype="multipart/form-data">
            {{ csrf_field() }}


            <div class="row">
              <div class="col-md-6"> 
                <label for="role">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.question_type') }}: <sup class="redstar">*</sup></label>
                <select class="form-control js-example-basic-single" name="" id="" disabled>
                  <option value="none" selected disabled hidden> 
                   {{ __('adminstaticword.Select') }}
                  </option>

                  @foreach($question_type_option as $key=>$value)
                  <option value="{{$value->id}}" {{($question_header->question_type_id == $value->id) ? 'selected="selected"' : ''}}>{{$value->name}}</option>

                  @endforeach
                 
                </select>
                <input type="hidden" name="question_type_id" id="question_type_id" value="{{$question_header->question_type_id}}">
              </div>


             

           

            </div>
           

            <hr>

            

            <div id="question_body">
              <center>
                <p class="label-danger"><b>Please Select question type</b></p>
              </center>  


            </div>
            <br>
            <br>
            <div class="box-footer">
              <button name="submit" value="submit" type="submit" class="btn btn-md col-md-1 btn-primary" id="submit" >Save</button>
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




<!--Model start-->
<div class="modal fade" id="myModalJ" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">



    </div>
  </div>
</div>
<!--Model close --> 
</section>

@endsection


@section('scripts')


 <script src="{{ url('admin/ckeditor/ckeditor.js')}}"></script>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/mathjax/2.7.4/MathJax.js?config=TeX-AMS_HTML"></script>

 



<script>

function abc(lenth)
{

  for(i=1;i<=lenth;i++)
  {


    var editor = 'editor'+i;

    CKEDITOR.replace(editor, {
      extraPlugins: 'mathjax',
      mathJaxLib: 'https://cdnjs.cloudflare.com/ajax/libs/mathjax/2.7.4/MathJax.js?config=TeX-AMS_HTML',
      height: 100,
      removeButtons: 'PasteFromWord'
    });

  }

  if (CKEDITOR.env.ie && CKEDITOR.env.version == 8) {
    document.getElementById('ie8-warning').className = 'tip alert';
  }

}


function abcInd(lenth)
{

  var editor = 'editor'+lenth;

  CKEDITOR.replace(editor, {
    extraPlugins: 'mathjax',
    mathJaxLib: 'https://cdnjs.cloudflare.com/ajax/libs/mathjax/2.7.4/MathJax.js?config=TeX-AMS_HTML',
    height: 100,
    removeButtons: 'PasteFromWord'
  });



  if (CKEDITOR.env.ie && CKEDITOR.env.version == 8) {
    document.getElementById('ie8-warning').className = 'tip alert';
  }

}


$('#question_type_id').on('change',function(){

  $('#question_body').html('');
  $('#submit').attr('disabled',true);
  $('#download_template').attr('disabled',true);
  var urlLike = "{{route('ajax.getQuestionTemplate')}}";
  var question_type_id = $('#question_type_id').val();

  $.ajax({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type:"GET",
    url: urlLike,
    data: {question_type_id: question_type_id},
    success:function(data){   
      $('#question_body').append(data);
      $('#submit').attr('disabled',false);
      $('#today_add_qustion').hide();

      var table_lenth = $('#i').val();

      table_lenth = parseInt(table_lenth)+2;

      abc(table_lenth);

    },
    error: function(XMLHttpRequest, textStatus, errorThrown) {
      console.log(XMLHttpRequest);
    }
  });
}); 

$('#question_body').on('click','.is_correct_redio',function(){
  $('.is_correct_redio').prop('checked', false);
  $(this).prop('checked', true);
  var module_data = $(this).attr('module-data');
  $('#is_correct_mcq').val(module_data);
});



$('#question_body').on('click','#rem_qua',function(){

  var i = parseInt($('#i').val()) - 1;
  $('#i').val(i);
  $('#dynamic_table tr:last-child').remove();
});

$('#question_body').on('click','#add_qua',function(){

  var question_type_id = $('#question_type_id').val();
  var i = parseInt($('#i').val()) + 1;
  $('#i').val(i);
  var urlLike = "{{route('ajax.getQuestionRowTemplate')}}";

  $.ajax({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type:"GET",
    url: urlLike,
    data: {question_type: question_type_id,i:i},
    success:function(data){   
      $('#dynamic_table tbody').append(data);

      var table_lenth = $('#i').val();
      table_lenth = parseInt(table_lenth)+2;
      abcInd(table_lenth);

    },
    error: function(XMLHttpRequest, textStatus, errorThrown) {
      console.log(XMLHttpRequest);
    }
  });
});





/*deficalty qution course*/



$('#question_body').on('click','#rem_qua_dificalty',function(){

  var i = parseInt($('#i_dificalty').val()) - 1;
  $('#i_dificalty').val(i);
  $('#deficalty_question_course_table tr:last-child').remove();
});

$('#question_body').on('click','#add_qua_dificalty',function(){

  var i = parseInt($('#i_dificalty').val()) + 1;
  $('#i_dificalty').val(i);
  var urlLike = "{{route('ajax.getDefficultyRow')}}";

  $.ajax({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type:"GET",
    url: urlLike,
    data: {i:i},
    success:function(data){   
      $('#deficalty_question_course_table tbody').append(data);
    },
    error: function(XMLHttpRequest, textStatus, errorThrown) {
      console.log(XMLHttpRequest);
    }
  });
});



/* Matching Question */

$('#question_body').on('click','#rem_qua_match',function(){

  var i = parseInt($('#i_match').val()) - 1;
  $('#i_match').val(i);
  $('#matching_option tr:last-child').remove();
});

$('#question_body').on('click','#add_qua_match',function(){

  var question_type_id = $('#question_type_id').val();
  var i = parseInt($('#i_match').val()) + 1;
  $('#i_match').val(i);
  var urlLike = "{{route('ajax.getMatchingOptionRowTemplate')}}";

  $.ajax({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type:"GET",
    url: urlLike,
    data: {question_type: question_type_id,i:i},
    success:function(data){   
      $('#matching_option tbody').append(data);
    },
    error: function(XMLHttpRequest, textStatus, errorThrown) {
      console.log(XMLHttpRequest);
    }
  });
});

/*get hierarch_tagging course*/
$('#question_body').on('change','.courses_id',function(){

  var ths = $(this);
  var courses_class = ths.closest('tr').find('.courses_id');
  var subject_class = ths.closest('tr').find('.subject_id');
  var module_class = ths.closest('tr').find('.module_id');
  var chapter_class = ths.closest('tr').find('.chapter_id');
  var topic_class = ths.closest('tr').find('.topic_id');


  var course_id =  courses_class.val();
  var subject_id = subject_class.val();
  var module_id =  module_class.val();
  var chapter_id = chapter_class.val();
  var topic_id =   topic_class.val()
 
  var urlLike = "{{route('ajax.getHierarchTagging')}}";
 
  $.ajax({
  headers: {
  'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
  },
  type:"GET",
  url: urlLike,
  data: {course_id: course_id},

  
  success:function(data){ 

    subject_class.empty().prepend('<option value="null">Select Module</option>');
    module_class.empty().prepend('<option value="null">Select Module</option>');
    chapter_class.empty().prepend('<option value="null">Select Chapter</option>');
    topic_class.empty().prepend('<option value="null">Select Topic</option>');
   

    $.each(data.subject, function(i, v){

      subject_class.append('<option value="'+i+'">'+v+'</option>');

    });

    $.each(data.model, function(i, v){

      module_class.append('<option value="'+i+'">'+v+'</option>');

    });

    $.each(data.capter, function(i, v){

      chapter_class.append('<option value="'+i+'">'+v+'</option>');

    });

    $.each(data.topic, function(i, v){

      topic_class.append('<option value="'+i+'">'+v+'</option>');

    });


  },
  error: function(XMLHttpRequest, textStatus, errorThrown) {
  console.log(XMLHttpRequest);
  }
  });

});



/*get hierarch_tagging subject*/
$('#question_body').on('change','.subject_id',function(){

  var ths = $(this);
  var courses_class = ths.closest('tr').find('.courses_id');
  var subject_class = ths.closest('tr').find('.subject_id');
  var module_class = ths.closest('tr').find('.module_id');
  var chapter_class = ths.closest('tr').find('.chapter_id');
  var topic_class = ths.closest('tr').find('.topic_id');


  var course_id =  courses_class.val();
  var subject_id = subject_class.val();
  var module_id =  module_class.val();
  var chapter_id = chapter_class.val();
  var topic_id =   topic_class.val()
 
  var urlLike = "{{route('ajax.getHierarchTagging')}}";
 
  $.ajax({
  headers: {
  'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
  },
  type:"GET",
  url: urlLike,
  data: {course_id: course_id,subject_id:subject_id},

  
  success:function(data){ 

  
    module_class.empty().prepend('<option value="null">Select Module</option>');
    chapter_class.empty().prepend('<option value="null">Select Chapter</option>');
    topic_class.empty().prepend('<option value="null">Select Topic</option>');
   

    $.each(data.model, function(i, v){

      module_class.append('<option value="'+i+'">'+v+'</option>');

    });

    $.each(data.capter, function(i, v){

      chapter_class.append('<option value="'+i+'">'+v+'</option>');

    });

    $.each(data.topic, function(i, v){

      topic_class.append('<option value="'+i+'">'+v+'</option>');

    });


  },
  error: function(XMLHttpRequest, textStatus, errorThrown) {
  console.log(XMLHttpRequest);
  }
  });

});




/*get hierarch_tagging module*/
$('#question_body').on('change','.module_id',function(){

  var ths = $(this);
  var courses_class = ths.closest('tr').find('.courses_id');
  var subject_class = ths.closest('tr').find('.subject_id');
  var module_class = ths.closest('tr').find('.module_id');
  var chapter_class = ths.closest('tr').find('.chapter_id');
  var topic_class = ths.closest('tr').find('.topic_id');


  var course_id =  courses_class.val();
  var subject_id = subject_class.val();
  var module_id =  module_class.val();
  var chapter_id = chapter_class.val();
  var topic_id =   topic_class.val()
 
  var urlLike = "{{route('ajax.getHierarchTagging')}}";
 
  $.ajax({
  headers: {
  'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
  },
  type:"GET",
  url: urlLike,
  data: {course_id: course_id,subject_id:subject_id,module_id:module_id},

  
  success:function(data){ 

  
    chapter_class.empty().prepend('<option value="null">Select Chapter</option>');
    topic_class.empty().prepend('<option value="null">Select Topic</option>');
   

   

    $.each(data.capter, function(i, v){

      chapter_class.append('<option value="'+i+'">'+v+'</option>');

    });

    $.each(data.topic, function(i, v){

      topic_class.append('<option value="'+i+'">'+v+'</option>');

    });


  },
  error: function(XMLHttpRequest, textStatus, errorThrown) {
  console.log(XMLHttpRequest);
  }
  });

});


/*get hierarch_tagging chapter*/
$('#question_body').on('change','.chapter_id',function(){

  var ths = $(this);
  var courses_class = ths.closest('tr').find('.courses_id');
  var subject_class = ths.closest('tr').find('.subject_id');
  var module_class = ths.closest('tr').find('.module_id');
  var chapter_class = ths.closest('tr').find('.chapter_id');
  var topic_class = ths.closest('tr').find('.topic_id');


  var course_id =  courses_class.val();
  var subject_id = subject_class.val();
  var module_id =  module_class.val();
  var chapter_id = chapter_class.val();
  var topic_id =   topic_class.val()
 
  var urlLike = "{{route('ajax.getHierarchTagging')}}";
 
  $.ajax({
  headers: {
  'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
  },
  type:"GET",
  url: urlLike,
  data: {course_id: course_id,subject_id:subject_id,module_id:module_id,chapter_id:chapter_id},

  
  success:function(data){ 


    topic_class.empty().prepend('<option value="null">Select Topic</option>');
   


    $.each(data.topic, function(i, v){

      topic_class.append('<option value="'+i+'">'+v+'</option>');

    });


  },
  error: function(XMLHttpRequest, textStatus, errorThrown) {
  console.log(XMLHttpRequest);
  }
  });

});



(function($) {
  "use strict";

  $(function() {

    
      $('#question_body').html('');
       
        $('#download_template').attr('disabled',true);
        var urlLike = "{{route('ajax.getMCQQuestionEditTemplate',$question_header->question_id )}}";
        var question_type_id = $('#question_type_id').val();

        $.ajax({
          headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          },
          type:"GET",
          url: urlLike,
          data: {question_type_id: question_type_id},
          success:function(data){   
            $('#question_body').append(data);
            
            $('#today_add_qustion').hide();
              var table_lenth = $('#i').val();
              table_lenth = parseInt(table_lenth)+2;
              abc(table_lenth);

          },
          error: function(XMLHttpRequest, textStatus, errorThrown) {
            console.log(XMLHttpRequest);
          }
        });
  });


  
})(jQuery);
</script>

@endsection
