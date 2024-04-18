<div class="row">    
    <ul class="list-group">
      <li class="list-group-item d-flex justify-content-between flex-column">
        <div class="row">
          <div class="col-md-6 mb-2">
            <label class="form-label" for="formValidationName">{{ __('adminstaticword.Exam') }} {{ __('adminstaticword.Schedule') }}<span class="text-danger">*</span> </label>
            <div class="form-group">
              <select id="course_id" name="course_id" class="form-select hierarch_tagging select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Exam') }} {{ __('adminstaticword.Schedule') }}"  data-row="1"  next-url="{{route('ajax.getHierarchTagging')}}" >
                <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Exam') }} {{ __('adminstaticword.Schedule') }}</option>
                
              </select>
            </div>
          </div>

          <div class="col-md-6 mb-2">
            <label class="form-label" for="formValidationName">{{ __('adminstaticword.Semester') }}<span class="text-danger">*</span> </label>
            <div class="form-group">
              <select id="course_id" name="course_id" class="form-select hierarch_tagging select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Semester') }}"  data-row="1"  next-url="{{route('ajax.getHierarchTagging')}}" >
                <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Semester') }}</option>
                
              </select>
            </div>
          </div>

          <div class="col-md-6 mb-2">
            <label class="form-label" for="formValidationName">{{ __('adminstaticword.Course') }}<span class="text-danger">*</span> </label>
            <div class="form-group">
              <select id="course_id" name="course_id" class="form-select hierarch_tagging select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Course') }}"  data-row="1"  next-url="{{route('ajax.getHierarchTagging')}}" >
                <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Course') }}</option>
                
              </select>
            </div>
          </div>

          <div class="col-md-6 mb-2">
            <label class="form-label" for="formValidationName">{{ __('adminstaticword.Question') }} {{ __('adminstaticword.Paper') }} {{ __('adminstaticword.Set') }}<span class="text-danger">*</span> </label>
            <div class="form-group">
              <select id="course_id" name="course_id" class="form-select hierarch_tagging select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Question') }} {{ __('adminstaticword.Paper') }} {{ __('adminstaticword.Set') }}"  data-row="1"  next-url="{{route('ajax.getHierarchTagging')}}" >
                <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Question') }} {{ __('adminstaticword.Paper') }} {{ __('adminstaticword.Set') }}</option>
                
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
                    <a id="exporttemplate" class="form-control btn btn-outline-success waves-effect" data-ajax-url="{{route('blukexport.getexporturl')}}" href="{{route('blukexport.export',['question_wise_marks_entry','question_wise_marks_entry'])}}"><i class="fa-solid fa-download"></i>&nbsp;&nbsp; Download Template</a>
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