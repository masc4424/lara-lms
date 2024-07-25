
<div class="row">    
    <ul class="list-group">
      <li class="list-group-item d-flex justify-content-between flex-column">
        <div class="row">

          <div class="col-md-6 mb-2">
            <label class="form-label" for="formValidationName"> Question Type <span class="text-danger">*</span> </label>
            <div class="form-group">
              <select id="question_type_id" name="question_type_id" class="form-select" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Type') }}" required>
                <option value="">Select Question Type</option>
                
                @foreach($question_type_option as $raw)
                  <option value="{{$raw->question_type_id}}" >{{ str_limit($raw->name, 45, '...') }}</option>
                @endforeach
              </select>
            </div>
          </div>

          <div class="col-md-6 mb-2">
             <label class="form-label" for="formValidationName"> Examination <span class="text-danger">*</span> </label>
            <div class="form-group">
              <select id="examination_name_id" name="examination_name_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Examination') }}" required>
                <option value="">{{ __('adminstaticword.Examination') }}</option>
                @foreach($examination_name_list as $role)
                  <option value="{{$role->examination_name_id}}" >{{$role->name}}</option>
                @endforeach
              </select>
            </div>
          </div>

          <div class="col-md-6 mb-2">
             <label class="form-label" for="formValidationName"> Semester <span class="text-danger">*</span> </label>
            <div class="form-group">
              <select id="Program_id" name="program_id" class="form-select select2 filter_data" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Semester') }}" data-next-id="course_id" data-next-url="{{route('ajax.getCoursesByProgram')}}" data-next-value="course_id" required >
                <option value="">{{ __('adminstaticword.Semester') }}</option>
                @foreach($program_list as $row)
                  <option value="{{$row->program_id}}" {{!empty($course) && $course->program_id == $row->program_id ? 'selected' : ''}}>{{$row->name}}</option>
                @endforeach
              </select>
            </div>
          </div>

          <div class="col-md-6 mb-2">
            <label class="form-label" for="formValidationName"> Question Categories <span class="text-danger">*</span> </label>
            <div class="form-group">
              <select id="question_categories_id" name="question_categories_id" class="form-select" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.QuestionCategories') }}" required>
                <option value="">{{ __('adminstaticword.QuestionCategories') }}</option>
                @foreach($question_categories_list as $row)
                  <option value="{{$row->question_categories_id}}" >{{$row->name}}</option>
                @endforeach
              </select>
            </div>
          </div>

          <div class="col-md-6 mb-2">
            <label class="form-label" for="formValidationName"> Difficulty <span class="text-danger">*</span> </label>
            <div class="form-group">
              <select id="question_difficulty_id" name="question_difficulty_id" class="form-select" data-allow-clear="true" data-placeholder="Difficulty" required>
               
                @foreach($question_difficulty_option as $row)
                  <option value="{{$row->question_difficulty_id}}" >{{$row->name}}</option>
                @endforeach
              </select>
            </div>
          </div>

          <div class="col-md-6 mb-2">
            <label class="form-label" for="formValidationName"> Course <span class="text-danger">*</span> </label>
            <div class="form-group">
              <select id="course_id" name="course_id" class="form-select hierarch_tagging select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Course') }}"  data-row="1"  next-url="{{route('ajax.getHierarchTagging')}}"  required>
                
                @foreach($course_list as $row)
                  <option value="{{$row->id}}" {{!empty($course) && $course->id == $row->id ? 'selected' : ''}}>{{$row->title}}</option>
                @endforeach


              </select>
            </div>
          </div>

          <div id="dynamic_course_Structure_1">


          </div>
        </div>
        <hr>
        <div class="row">

          <div class="col-md-6">
            <div class="form-group">
              <div class="col-md-12 mb-2">             
                <div class="mb-3">
                  <label for="formFile" class="form-label">{{ __('adminstaticword.DownloadTemplate') }}</label>
                  <a id="exporttemplate" class="form-control btn btn-outline-success waves-effect disablehref" data-ajax-url="{{route('blukexport.getexporturl')}}" href="{{route('blukexport.export',['question','question'])}}"><i class="fa-solid fa-download"></i>&nbsp;&nbsp; {{ __('adminstaticword.DownloadTemplate') }}</a>
                </div>
              </div>
            </div>
          </div>

         
          <div class="col-md-6">
            <div class="form-group">
              <div class="col-md-12 mb-2">
                <div class="mb-3">
                    <label for="formFile" class="form-label">{{ __('adminstaticword.Upload') }} {{ __('adminstaticword.file') }}</label>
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