@extends('admin/layouts.master')
@section('title', 'Edit Course Include - Admin')
@section('body')
@php
$_name = old('name') ? old('name') : $per_info->name;
$_details = old('details') ? old('details') : $per_info->description; 
@endphp

<section class="content-header">
  <h1>
  {{ __('adminstaticword.Edit') }} {{ __('adminstaticword.Library') }}
    <small>{{ $project_title }}</small>
  </h1>
  <ol class="breadcrumb">
    <li><a href="{{Route('admin.index')}}"><i class="fa fa-home"></i>{{ __('adminstaticword.Home') }}</a></li>
    <li><a href="{{Route('library')}}">{{ __('adminstaticword.Library') }}</a></li>
    <li class="active">{{ __('adminstaticword.Edit') }} {{ __('adminstaticword.Library') }}</li>
  </ol>
</section>

<section class="content">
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
					<h3 class="box-title">Basic Information</h3>
				</div>
          <!-- form start -->
          <div class="box-body">
            <div class="form-group">

              <form id="subject_create" method="post" action="{{ route('library.edit',$per_info->library_id) }}" data-parsley-validate class="form-horizontal form-label-left">
                {{ csrf_field() }}
             
                <div class="row">

                  <div class="col-md-6">


                    <div class="col-md-12 {{($errors->first('name'))?'has-error':''}}">
                      <label for="exampleInputDetails">{{__('adminstaticword.name')}}:</label>
                      <input type="text"  value="{{$_name}}" name="name"     class="form-control" placeholder="">
                      <span class="help-block">{{$errors->first('name')}}</span>
                    </div>



                    <div class="col-md-12">


                      <br>
                      <div class="box-header with-border">
                        <div class="btn pull-right">
                        <input type="hidden" name="i" id="i" value="{{count($course_subject)}}">
                       
                        <input type="button" name="btn_add_dificalty" value="Add More Course" id="add_tr" class="btn btn-success bW">
                        </div>
                      </div>

                      <div class="table-responsive">
                        <table  id="course_subject" class="table table-bordered table-striped table-responsive display nowrap">

                          <thead>
                            <tr>
                              
                              <th>{{ __('adminstaticword.Course') }}</th>
                              
                              <th>{{ __('adminstaticword.Action') }}</th>
                            </tr>
                          </thead>

                          <tbody>
                            @foreach($course_subject as $cs=>$cs_value)
                            <tr>
                             
                              <td>
                                <select class="form-control js-example-basic-single courses_id hierarch_tagging" name="courses_id[]" required="">
                                <option  value="">Select Course</option>
                                @foreach($course_list as $key=>$value)
                                <option value="{{$value->id}}" {{$cs_value->courses_id ==$value->id ? 'selected' : '' }}> {{$value->title}} </option>
                                @endforeach

                                </select>
                              </td>
                             
                              <td>

                                <input type="button" name="btn_rem_dificalty" value="Remove Course"  class="btn btn-danger bW remove_course">
                                
                              </td>
                            </tr>
                            @endforeach
                          </tbody>

                        </table>
                      </div>
                      
                    </div>

                  </div>

                  <div class="col-md-6">
                    <label for="exampleInputDetails">{{__('adminstaticword.details')}} :</label>
                    <textarea id="detail" name="details" rows="2"  class="form-control clear_txt editor" placeholder=" ">{{$_details}}</textarea>
                  </div>
                </div>
                <br>

                <br>
                <div class="box-footer">
                 
                  


                  <button value="submit" name="submit" type="submit" class="btn btn-primary" id="submit" ><i class="fa fa-floppy-o"></i> Save</button>

                  <a  href="{{route('library')}}" class="btn btn-default" > {{ __('adminstaticword.cancel') }} </a>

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

 <script type="text/javascript">

$('#add_tr').on('click',function(){



  var i = parseInt($('#i').val()) + 1;
  $('#i').val(i);
  var urlLike = "{{route('ajax.getCourseSubjectEdit')}}";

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


$('#course_subject').on('click','.remove_course',function(){

  var i = parseInt($('#i').val()) - 1;
  $('#i').val(i);
  $(this).parent().parent().remove();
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
