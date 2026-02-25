<div class="row">    
    <ul class="list-group">
      <li class="list-group-item d-flex justify-content-between flex-column">
        <div class="row">
          <div class="col-md-6 mb-2">
            <label class="form-label" for="formValidationName">{{ __('adminstaticword.Exam') }} {{ __('adminstaticword.Schedule') }}<span class="text-danger">*</span> </label>
            <div class="form-group">
              <select id="schedule_id" name="schedule_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Exam') }} {{ __('adminstaticword.Schedule') }}"  data-row="1"  next-url="{{route('ajax.getHierarchTagging')}}" >
                <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Exam') }} {{ __('adminstaticword.Schedule') }}</option>
                 @foreach($schedule_list as $val)
                <option value="{{$val->examination_schedule_id}}">{{$val->schedule_title}}</option>
                @endforeach
              </select>
            </div>
          </div>

          <div class="col-md-6 mb-2">
            <label class="form-label" for="formValidationName">{{ __('adminstaticword.Semester') }}</label>
            <div class="form-group">
              <select id="semester_id" name="semester_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Semester') }}"  data-row="1"  next-url="{{route('ajax.getHierarchTagging')}}" >
                <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Semester') }}</option>
                
              </select>
            </div>
          </div>

          <div class="col-md-6 mb-2">
            <label class="form-label" for="formValidationName">{{ __('adminstaticword.Program') }}</label>
            <div class="form-group">
              <select id="program_id" name="program_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Program') }}"  data-row="1"  next-url="{{route('ajax.getHierarchTagging')}}" >
                <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Program') }}</option>
                
              </select>
            </div>
          </div>

          <div class="col-md-6 mb-2">
            <label class="form-label" for="formValidationName">{{ __('adminstaticword.Course') }}</label>
            <div class="form-group">
              <select id="course_id" name="course_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Course') }}"  data-row="1" >
                <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Course') }}</option>
                
              </select>
            </div>
          </div>

          <div class="col-md-6 mb-2">
            <label class="form-label" for="formValidationName">{{ __('adminstaticword.Exam') }} {{ __('adminstaticword.Venue') }}</label>
            <div class="form-group">
              <select id="exam_venue_id" name="exam_venue_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Exam') }} {{ __('adminstaticword.Venue') }}"  data-row="1"  next-url="{{route('ajax.getHierarchTagging')}}" >
                <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Exam') }} {{ __('adminstaticword.Venue') }}</option>
                
              </select>
            </div>
          </div>

          <div class="col-md-6 mb-2">
            <label class="form-label" for="formValidationName">{{ __('adminstaticword.Venue') }} {{ __('adminstaticword.Foil') }} {{ __('adminstaticword.No') }}</label>
            <div class="form-group">
              <select id="venue_foil_id" name="venue_foil_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Venue') }} {{ __('adminstaticword.Foil') }} {{ __('adminstaticword.No') }}"  data-row="1">
                <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Venue') }} {{ __('adminstaticword.Foil') }} {{ __('adminstaticword.No') }}</option>
                
              </select>
            </div>
          </div>


        </div>
        <hr>
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <div class="col-md-12 mb-2">             
                 <div class="mb-3">
                    <label for="formFile" class="form-label">Download Template</label>
                    <a id="exporttemplate" class="form-control btn btn-outline-success waves-effect disablehref" data-ajax-url="{{route('blukexport.getexporturl')}}" href="{{route('blukexport.export',['exam_attendance_upload','exam_attendance_upload'])}}"><i class="fa-solid fa-download"></i>&nbsp;&nbsp; Download Template</a>
                </div>
              </div>
            </div>
          </div>         
          <div class="col-md-6">
            <div class="form-group">
              <div class="col-md-12 mb-2">
                <div class="mb-3">
                    <label for="formFile" class="form-label">Upload file</label>
                    <input class="form-control btn btn-outline-info waves-effect"  type="file" id="formFile" name="formFile" required>
                </div>
              </div>
            </div>
          </div>
        </div>
      </li>
    </ul>
</div>

<script>
$(document).on('change', 'select#schedule_id', function() {
  
  var id =$(this).val();
  var levelSelector_semester = $('select#semester_id');
  var levelSelector_program = $('select#program_id');
  var levelSelector_course = $('select#course_id');
  var levelSelector_exam_venue = $('select#exam_venue_id');
  var levelSelector_venue_foil = $('select#venue_foil_id');

  if(id) 
  {
    var ajaxUrl = APP_URL+"/bulk-import/get_semester_with_program/"+id;
    
    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      url: ajaxUrl,
      dataType: "json",
      success:function(data){
        if(data.status == 'true')
        {
          var html_semester = "<option value=''>Select {{ __('adminstaticword.Semester') }}</option>";
          $.each(data.semester_details, function(key, value) {
            html_semester+= "<option value='"+ value.program_id +"'>"+ value.semester +"</option>"
          });
          levelSelector_semester.html(html_semester);

          var html_program = "<option value=''>Select Program</option>";
          $.each(data.program_details, function(key, value) {
            html_program+= "<option value='"+ value.university_program_id +"'>"+ value.program +"</option>"
          });
          levelSelector_program.html(html_program);

          var html_course = "<option value=''>Select Course</option>";
          $.each(data.courses_details, function(key, value) {
            html_course+= "<option value='"+ value.examination_schedule_details_id +"'>"+ value.course_name +"</option>"
          });
          levelSelector_course.html(html_course);          
        }
        else
        {
          var html_semester = "<option value=''>Select {{ __('adminstaticword.Semester') }}</option>";
          levelSelector_semester.html(html_semester);
          var html_program = "<option value=''>Select Program</option>";
          levelSelector_program.html(html_program);
          var html_course = "<option value=''>Select Course</option>";
          levelSelector_course.html(html_course);
          var html_course = "<option value=''>Select Exam Vanue</option>";
          levelSelector_exam_venue.html(html_course);
          var html_venue_foil = "<option value=''>Select Vanue Foil</option>";
          levelSelector_venue_foil.html(html_venue_foil);
          $("#exporttemplate").removeClass('disablehref');
        }
      },
      complete: function() {
        generate_url();
      }
    });
  }
  else
  {
          var html_semester = "<option value=''>Select {{ __('adminstaticword.Semester') }}</option>";
          levelSelector_semester.html(html_semester);
          var html_program = "<option value=''>Select Program</option>";
          levelSelector_program.html(html_program);
          var html_course = "<option value=''>Select Course</option>";
          levelSelector_course.html(html_course);
          var html_course = "<option value=''>Select Exam Vanue</option>";
          levelSelector_exam_venue.html(html_course);
          var html_venue_foil = "<option value=''>Select Vanue Foil</option>";
          levelSelector_venue_foil.html(html_venue_foil);
          $("#exporttemplate").addClass('disablehref');
          // generate_url();
  }
});

$(document).on('change', '#semester_id, #program_id, #venue_foil_id', function() {
  generate_url();
});

$(document).on('change', '#course_id', function() {
    $("#exporttemplate").addClass('disablehref');

    var id = $(this).val();
    var ajaxUrl = APP_URL+"/bulk-import/exam_venue_by_course_id/"+id;

    var levelSelector_exam_venue = $('select#exam_venue_id');
    var levelSelector_venue_foil = $('select#venue_foil_id');

    if(id) 
    {
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: ajaxUrl,
        dataType: "json",
        success: function(data) {
          if(data.status == 'true')
          {
            var html_course = "<option value=''>Select Exam Vanue</option>";
            $.each(data.schedule_venue, function(key, value) {
              html_course+= "<option value='"+ value.venue_id +"'>"+ value.venue_name +"</option>"
            });
            levelSelector_exam_venue.html(html_course);

            var html_venue_foil = "<option value=''>Select Vanue Foil</Course>";
            levelSelector_venue_foil.html(html_venue_foil);

            $("#exporttemplate").removeClass('disablehref');
          }
          else
          {
            var html_course = "<option value=''>Select Exam Vanue</Course>";
            levelSelector_exam_venue.html(html_course);

            var html_venue_foil = "<option value=''>Select Vanue Foil</Course>";
            levelSelector_venue_foil.html(html_venue_foil);
            $("#exporttemplate").removeClass('disablehref');
          }
        },
          complete: function() {
              generate_url();
          },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
        }
      });
  
    }
    else
    {
           var html_course = "<option value=''>Select Exam Vanue</Course>";
            levelSelector_exam_venue.html(html_course);

            var html_venue_foil = "<option value=''>Select Vanue Foil</Course>";
            levelSelector_venue_foil.html(html_venue_foil);
            $("#exporttemplate").removeClass('disablehref');
            generate_url();
    }

  });

$(document).on('change', '#exam_venue_id', function() {
    $("#exporttemplate").addClass('disablehref');

    var id = $(this).val();
    var ajaxUrl = APP_URL+"/bulk-import/foil_no_by_exam_venue_id/"+id;

    var levelSelector_venue_foil = $('select#venue_foil_id');

    if(id) 
    {
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: ajaxUrl,
        dataType: "json",
        success: function(data) {
          if(data.status == 'true')
          {
            var html_venue_foil = "<option value=''>Select Vanue Foil</option>";
            $.each(data.schedule_foil, function(key, value) {
              html_venue_foil+= "<option value='"+ value.exam_schedule_foil_id +"'>"+ value.foil_no +"</option>"
            });
            levelSelector_venue_foil.html(html_venue_foil);
            $("#exporttemplate").removeClass('disablehref');
          }
          else
          {
            var html_venue_foil = "<option value=''>Select Vanue Foil</Course>";
            levelSelector_venue_foil.html(html_venue_foil);
            $("#exporttemplate").removeClass('disablehref');
          }
        },
          complete: function() {              
              generate_url();
          },        
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
        }
      });
  
    }
    else
    {
            var html_venue_foil = "<option value=''>Select Vanue Foil</Course>";
            levelSelector_venue_foil.html(html_venue_foil);
            $("#exporttemplate").removeClass('disablehref');
            generate_url();
    }

  });


function generate_url() {
    var schedule_id=$("select#schedule_id").find(":selected").val();
    var semester_id=$("select#semester_id").find(":selected").val();
    var program_id=$("select#program_id").find(":selected").val();
    var course_id=$("select#course_id").find(":selected").val();
    var exam_venue_id=$("select#exam_venue_id").find(":selected").val();
    var venue_foil_id=$("select#venue_foil_id").find(":selected").val();

    var ajaxurl=$("#exporttemplate").data('ajax-url');

    $.ajax({
         url: ajaxurl,
         data: {
           schedule_id : schedule_id,
           semester_id : semester_id,
           program_id : program_id,
           course_id : course_id,
           exam_venue_id : exam_venue_id,
           venue_foil_id : venue_foil_id,

           slug:'exam_attendance_upload'
         },
         type: 'get',
         success: function(response) {
           $("#exporttemplate").removeClass('disablehref');
           $("#exporttemplate").attr('href', response);
         },
         error: function(XMLHttpRequest, textStatus, errorThrown) {
           toastr.error("Something went wrong! Please try again");
         }
       });
}

// $(document).on('change', '#schedule_id', function() {
//     $("#exporttemplate").addClass('disablehref');
//     var schedule_id=$(this).find(":selected").val();
//     var semester_id=$("select#semester_id").find(":selected").val();
//     var program_id=$("select#program_id").find(":selected").val();


//     var course_id=$("select#course_id").find(":selected").val();
//     var exam_venue_id=$("select#exam_venue_id").find(":selected").val();
//     var venue_foil_id=$("select#venue_foil_id").find(":selected").val();


//     var ajaxurl=$("#exporttemplate").data('ajax-url');
//     if(schedule_id)
//     {


//       $.ajax({
//         url: ajaxurl,
//         data: {
//           schedule_id : schedule_id,
//           semester_id : semester_id,
//           program_id : program_id,

//           course_id : course_id,
//           exam_venue_id : exam_venue_id,
//           venue_foil_id : venue_foil_id,

//           slug:'exam_attendance_upload'
//         },
//         type: 'get',
//         success: function(response) {
//           $("#exporttemplate").removeClass('disablehref');
//           $("#exporttemplate").attr('href', response);
//         },
//         error: function(XMLHttpRequest, textStatus, errorThrown) {
//           toastr.error("Something went wrong! Please try again");
//         }
//       });
//     }


//   });

// $(document).on('change', '#semester_id', function() {
//     $("#exporttemplate").addClass('disablehref');
//     var schedule_id=$("select#schedule_id").find(":selected").val();
//     var semester_id=$(this).find(":selected").val();
//     var program_id=$("select#program_id").find(":selected").val();

//     var course_id=$("select#course_id").find(":selected").val();
//     var exam_venue_id=$("select#exam_venue_id").find(":selected").val();
//     var venue_foil_id=$("select#venue_foil_id").find(":selected").val();

//     var ajaxurl=$("#exporttemplate").data('ajax-url');
    

     

//       $.ajax({
//         url: ajaxurl,
//         data: {
//           schedule_id : schedule_id,
//           semester_id : semester_id,
//           program_id : program_id,

//           course_id : course_id,
//           exam_venue_id : exam_venue_id,
//           venue_foil_id : venue_foil_id,

//           slug:'exam_attendance_upload'
//         },
//         type: 'get',
//         success: function(response) {
//           $("#exporttemplate").removeClass('disablehref');
//           $("#exporttemplate").attr('href', response);
//         },
//         error: function(XMLHttpRequest, textStatus, errorThrown) {
//           toastr.error("Something went wrong! Please try again");
//         }
//       });



//   });

// $(document).on('change', '#program_id', function() {
//     $("#exporttemplate").addClass('disablehref');

//     var levelSelector_course = $('select#course_id');
//     var levelSelector_exam_venue = $('select#exam_venue_id');
//     var levelSelector_venue_foil = $('select#venue_foil_id');

//     var schedule_id=$("select#schedule_id").find(":selected").val();
//     var semester_id=$("select#semester_id").find(":selected").val();
//     var program_id=$(this).find(":selected").val();
//     var course_id=$("select#course_id").find(":selected").val();
//     var exam_venue_id=$("select#exam_venue_id").find(":selected").val();
//     var venue_foil_id=$("select#venue_foil_id").find(":selected").val();


//     var ajaxurl=$("#exporttemplate").data('ajax-url');

//     if(program_id) 
//     {
      
//       $.ajax({
//         url: ajaxurl,
//         data: {
//           schedule_id : schedule_id,
//           semester_id : semester_id,
//           program_id : program_id,

//           course_id : course_id,
//           exam_venue_id : exam_venue_id,
//           venue_foil_id : venue_foil_id,
          
//           slug:'exam_attendance_upload'
//         },
//         type: 'get',
//         success: function(response) {

//             // var html_course = "<option value=''>Select Exam Vanue</option>";
//             // levelSelector_exam_venue.html(html_course);
//             // var html_venue_foil = "<option value=''>Select Vanue Foil</option>";
//             // levelSelector_venue_foil.html(html_venue_foil);

//           $("#exporttemplate").removeClass('disablehref');
//           $("#exporttemplate").attr('href', response);
//         },
//         error: function(XMLHttpRequest, textStatus, errorThrown) {
//           toastr.error("Something went wrong! Please try again");
//         }
//       });
  
//     }
//     else
//     {
//             // var html_course = "<option value=''>Select Exam Vanue</option>";
//             // levelSelector_exam_venue.html(html_course);
//             // var html_venue_foil = "<option value=''>Select Vanue Foil</option>";
//             // levelSelector_venue_foil.html(html_venue_foil);
//             $("#exporttemplate").removeClass('disablehref');
//     }

//   });



// $(document).on('change', '#course_id', function() {
//     $("#exporttemplate").addClass('disablehref');
//     var schedule_id=$("select#schedule_id").find(":selected").val();
//     var semester_id=$("select#semester_id").find(":selected").val();
//     var program_id=$("select#program_id").find(":selected").val();

//     var course_id=$(this).find(":selected").val();
//     var exam_venue_id=$("select#exam_venue_id").find(":selected").val();
//     var venue_foil_id=$("select#venue_foil_id").find(":selected").val();


//     var ajaxurl=$("#exporttemplate").data('ajax-url');



//       $.ajax({
//         url: ajaxurl,
//         data: {
//           schedule_id : schedule_id,
//           semester_id : semester_id,
//           program_id : program_id,

//           course_id : course_id,
//           exam_venue_id : exam_venue_id,
//           venue_foil_id : venue_foil_id,
          
//           slug:'exam_attendance_upload'
//         },
//         type: 'get',
//         success: function(response) {
//           $("#exporttemplate").removeClass('disablehref');
//           $("#exporttemplate").attr('href', response);
//         },
//         error: function(XMLHttpRequest, textStatus, errorThrown) {
//           toastr.error("Something went wrong! Please try again");
//         }
//       });
  


//   });
// $(document).on('change', '#exam_venue_id', function() {
//     $("#exporttemplate").addClass('disablehref');
//     var schedule_id=$("select#schedule_id").find(":selected").val();
//     var semester_id=$("select#semester_id").find(":selected").val();
//     var program_id=$("select#program_id").find(":selected").val();

//     var course_id=$("select#course_id").find(":selected").val();
//     var exam_venue_id=$(this).find(":selected").val();
//     var venue_foil_id=$("select#venue_foil_id").find(":selected").val();


//     var ajaxurl=$("#exporttemplate").data('ajax-url');


     
//       $.ajax({
//         url: ajaxurl,
//         data: {
//           schedule_id : schedule_id,
//           semester_id : semester_id,
//           program_id : program_id,

//           course_id : course_id,
//           exam_venue_id : exam_venue_id,
//           venue_foil_id : venue_foil_id,
          
//           slug:'exam_attendance_upload'
//         },
//         type: 'get',
//         success: function(response) {
//           $("#exporttemplate").removeClass('disablehref');
//           $("#exporttemplate").attr('href', response);
//         },
//         error: function(XMLHttpRequest, textStatus, errorThrown) {
//           toastr.error("Something went wrong! Please try again");
//         }
//       });
  


//   });

// $(document).on('change', '#venue_foil_id', function() {
//     $("#exporttemplate").addClass('disablehref');
//     var schedule_id=$("select#schedule_id").find(":selected").val();
//     var semester_id=$("select#semester_id").find(":selected").val();
//     var program_id=$("select#program_id").find(":selected").val();

//     var course_id=$("select#course_id").find(":selected").val();
//     var exam_venue_id=$("select#exam_venue_id").find(":selected").val();
//     var venue_foil_id=$(this).find(":selected").val();


//     var ajaxurl=$("#exporttemplate").data('ajax-url');


      
//       $.ajax({
//         url: ajaxurl,
//         data: {
//           schedule_id : schedule_id,
//           semester_id : semester_id,
//           program_id : program_id,

//           course_id : course_id,
//           exam_venue_id : exam_venue_id,
//           venue_foil_id : venue_foil_id,
          
//           slug:'exam_attendance_upload'
//         },
//         type: 'get',
//         success: function(response) {
//           $("#exporttemplate").removeClass('disablehref');
//           $("#exporttemplate").attr('href', response);
//         },
//         error: function(XMLHttpRequest, textStatus, errorThrown) {
//           toastr.error("Something went wrong! Please try again");
//         }
//       });
  


//   });

// $('#validation-form').validate({
//     errorElement: "span",
//     rules: {
//         role: {
//         required: true,
//         },
//         formFile: {
//         required: true,
//         //extensionempty: 'xls|xlsx'
//         },
//     },
//     messages: {
//         role: {
//         required: "Please select role",
//         },
//         formFile: {
//         required: "Please select upload .xls file",
//         //extensionempty:"Please select .xls file",
//         },
//     },
//     submitHandler: function (form) {
//         //return true;
//         var formData = new FormData(form); // Create a FormData object from the form
//         $.ajax({
//             type: 'POST',
//             url: "{{route('bulkimport.blukImporStaff')}}",
//             headers: {
//                 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
//             },
//             data: formData,
//             cache: false,
//             contentType: false,
//             processData: false,
//             success: function(response) {
//                 $('.modal[data-id="commonModal"]').modal('hide');
//                 loadDT(dt_ajax_table, config);
//                 Swal.fire({
//                     title: response.success,
//                     text:  response.success_details,
//                     icon: 'success',
//                     customClass: {
//                     confirmButton: 'btn btn-primary'
//                     },
//                     buttonsStyling: false
//                 }); 
//             },
//                 error: function(XMLHttpRequest, textStatus, errorThrown) {
//                 toastr.error("Something went wrong! Please try again");
//             }
//         });
//     }
// });

 
</script>