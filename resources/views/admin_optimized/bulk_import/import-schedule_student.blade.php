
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

         

        </div>
        <hr>
        <div class="row">

    
          <div class="col-md-6">
            <div class="form-group">
              <div class="col-md-12 mb-2">             
                 <div class="mb-3">
                    <label for="formFile" class="form-label">Download Template</label>
                    <a id="exporttemplate" class="form-control btn btn-outline-success waves-effect disablehref" data-ajax-url="{{route('blukexport.getexporturl')}}" href="{{route('blukexport.export',['schedule_student','schedule_student'])}}"><i class="fa-solid fa-download"></i>&nbsp;&nbsp; Download Template</a>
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
          console.log(data.status);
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
          }
          else
          {
            var html_semester = "<option value=''>Select {{ __('adminstaticword.Semester') }}</option>";
            levelSelector_semester.html(html_semester);
            var html_program = "<option value=''>Select Program</option>";
            levelSelector_program.html(html_program);
          }
        }
      });
    }
    else
    {
            var html_semester = "<option value=''>Select {{ __('adminstaticword.Semester') }}</option>";
            levelSelector_semester.html(html_semester);
            var html_program = "<option value=''>Select Program</option>";
            levelSelector_program.html(html_program);
    }
  });

$(document).on('change', '#schedule_id', function() {
    $("#exporttemplate").addClass('disablehref');
    var schedule_id=$(this).find(":selected").val();
    var semester_id=$("select#semester_id").find(":selected").val();
    var program_id=$("select#program_id").find(":selected").val();
    var ajaxurl=$("#exporttemplate").data('ajax-url');
    if(schedule_id)
    {

      if (program_id === '') {
        program_id = '0';
      }
      if (semester_id === '') {
        semester_id = '0';
      }

      $.ajax({
        url: ajaxurl,
        data: {
          schedule_id : schedule_id,
          semester_id : semester_id,
          program_id : program_id,
          slug:'schedule_student'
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


  });

$(document).on('change', '#semester_id', function() {
    $("#exporttemplate").addClass('disablehref');
    var schedule_id=$("select#schedule_id").find(":selected").val();
    var semester_id=$(this).find(":selected").val();
    var program_id=$("select#program_id").find(":selected").val();
    var ajaxurl=$("#exporttemplate").data('ajax-url');
    

      if (program_id === '') {
        program_id = '0';
      }
      if (semester_id === '') {
        semester_id = '0';
      }

      $.ajax({
        url: ajaxurl,
        data: {
          schedule_id : schedule_id,
          semester_id : semester_id,
          program_id : program_id,
          slug:'schedule_student'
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



  });

$(document).on('change', '#program_id', function() {
    $("#exporttemplate").addClass('disablehref');
    var schedule_id=$("select#schedule_id").find(":selected").val();
    var semester_id=$("select#semester_id").find(":selected").val();
    var program_id=$(this).find(":selected").val();
    var ajaxurl=$("#exporttemplate").data('ajax-url');


      if (semester_id === '') {
        semester_id = '0';
      }
      if (program_id === '') {
        program_id = '0';
      }

      $.ajax({
        url: ajaxurl,
        data: {
          schedule_id : schedule_id,
          semester_id : semester_id,
          program_id : program_id,
          slug:'schedule_student'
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
  


  });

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