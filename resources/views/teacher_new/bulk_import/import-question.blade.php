
<div class="row">    
    <ul class="list-group">
      <li class="list-group-item d-flex justify-content-between flex-column">
        <div class="row">

          <div class="col-md-6 mb-2">
            <label class="form-label" for="formValidationName"> {{ __('adminstaticword.question_type') }} <span class="text-danger">*</span> </label>
            <div class="form-group">
              <select id="question_type_id" name="question_type_id" class="form-select" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Type') }}" required>
                <option value="">{{ __('adminstaticword.select_question_type') }}</option>
                
                @foreach($question_type_option as $raw)
                  <option value="{{$raw->question_type_id}}" >{{$raw->name}}</option>
                @endforeach
              </select>
            </div>
          </div>

          <div class="col-md-6 mb-2">
             <label class="form-label" for="formValidationName"> {{ __('adminstaticword.Examination') }} <span class="text-danger">*</span> </label>
            <div class="form-group">
              <select id="examination_name_id" name="examination_name_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Examination') }}" required>
                <option value="">Select {{ __('adminstaticword.Examination') }}</option>
                @foreach($examination_name_list as $role)
                  <option value="{{$role->examination_name_id}}" >{{$role->name}}</option>
                @endforeach
              </select>
            </div>
          </div>

    {{--      <div class="col-md-6 mb-2">
             <label class="form-label" for="formValidationName"> {{ __('adminstaticword.Examination') }} <span class="text-danger">*</span> </label>
            <div class="form-group">
              <select id="Program_id" name="program_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Semester') }}" required>
                <option value="">Select {{ __('adminstaticword.Examination') }}</option>
                @foreach($program_list as $row)
                  <option value="{{$row->program_id}}" >{{$row->name}}</option>
                @endforeach
              </select>
            </div>
          </div>  !--}}

          <div class="col-md-6 mb-2">
             <label class="form-label" for="formValidationName"> Term <span class="text-danger">*</span> </label>
            <div class="form-group">
              <select id="program_term_id" name="program_term_id" data-id="term_id" data-next-url="{{route('ajax.getCourseByTermOrUniversityProgram')}}" data-next-id="course_id"  class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Term') }}" required >
                <option value="">{{ __('adminstaticword.Term') }}</option>
                @foreach($terms as $row)
                  <option value="{{$row->term_id}}" >{{$row->term_name}}</option>
                @endforeach
              </select>
            </div>
          </div>

          <div class="col-md-6 mb-2">
            <label class="form-label" for="formValidationName"> {{ __('adminstaticword.QuestionCategories') }} <span class="text-danger">*</span> </label>
            <div class="form-group">
              <select id="question_categories_id" name="question_categories_id" class="form-select" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.QuestionCategories') }}" required>
                <option value="">Select {{ __('adminstaticword.QuestionCategories') }}</option>
                @foreach($question_categories_list as $row)
                  <option value="{{$row->question_categories_id}}" >{{$row->name}}</option>
                @endforeach
              </select>
            </div>
          </div>

          <div class="col-md-6 mb-2">
            <label class="form-label" for="formValidationName"> {{ __('adminstaticword.difficulty') }} <span class="text-danger">*</span> </label>
            <div class="form-group">
              <select id="question_difficulty_id" name="question_difficulty_id" class="form-select" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.difficulty') }}" required>
              <option value="">Select Question Type</option>
                @foreach($question_difficulty_option as $row)
                  <option value="{{$row->question_difficulty_id}}" >{{$row->name}}</option>
                @endforeach
              </select>
            </div>
          </div>

          <div class="col-md-6 mb-2">
              <label class="form-label" for="form-repeater-1-1">{{__('adminstaticword.Programs')}} :</label>
              <select id="university_program_id" data-id="university_program_id" data-row="1" name="university_program_id" class="form-select select2 select2-hidden-accessible filter_multi"  data-allow-clear="true" data-next-url="{{route('ajax.getCourseByTermOrUniversityProgram')}}" data-next-id="course_id" data-allow-clear="true" data-next-id="course_id">
                <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Programs')}}</option>
                @foreach($university_programs as $program)
                <option value="{{$program->university_program_id}}" >{{$program->name}}</option>
                @endforeach
              </select>
            </div>


      {{--    <div class="col-md-6 mb-2">
            <label class="form-label" for="formValidationName"> {{ __('adminstaticword.Course') }} <span class="text-danger">*</span> </label>
            <div class="form-group">
              <select id="course_id" name="course_id" class="form-select hierarch_tagging select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Course') }}"  data-row="1"  next-url="{{route('ajax.getHierarchTagging')}}"  required>
                <option value="">Select {{ __('adminstaticword.Course') }}</option>
                @foreach($course_list as $row)
                  <option value="{{$row->id}}" >{{$row->title}}</option>
                @endforeach
              </select>
            </div>
          </div>

          <div id="dynamic_course_Structure_1">


          </div> !--}}

          <div class="col-md-6 mb-2">
            <label class="form-label" for="formValidationName"> Course <span class="text-danger">*</span> </label>
            <div class="form-group">
              <select id="course_id" name="course_id" class="form-select hierarch_tagging select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Course') }}"  data-row="1"  next-url="{{route('ajax.getHierarchTagging')}}"  required>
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
                  <label class="form-label">{{ __('adminstaticword.Download') }} {{ __('adminstaticword.Template') }}</label>
                  <a id="exporttemplate" class="form-control btn btn-outline-success waves-effect disablehref" data-ajax-url="{{route('teacher.blukexport.getexporturl')}}" href="{{route('teacher.blukexport.export',['question','question'])}}"><i class="fa-solid fa-download"></i>&nbsp;&nbsp; {{ __('adminstaticword.Download') }} {{ __('adminstaticword.Template') }}</a>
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

/*get hierarch_tagging*/
  $('.modal-body').on('change','.hierarch_tagging',function() {
    var hierarch_tagging = $(this);
    var row = $(this).attr('data-row');

    $('#dynamic_course_Structure_'+row).html('');

    var dataSet = '';

    var course_id = $(this).val();
   
    //var urlLike = "{{route('ajax.getHierarchTagging')}}";
    var urlLike = $(this).attr('next-url');

    console.log(urlLike);
    $.ajax({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"GET",
      url: urlLike,
      data: {course_id:course_id,row:row},
      success:function(data) {
        
       $('#dynamic_course_Structure_'+row).append(data);
        
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        console.log(XMLHttpRequest);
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