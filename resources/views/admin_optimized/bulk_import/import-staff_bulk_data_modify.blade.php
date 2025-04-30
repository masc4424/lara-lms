<style type="text/css">
  a:not([href]) {
    color: inherit;
    text-decoration: none;
}
</style>
<div class="row">    
    <ul class="list-group">
      <li class="list-group-item d-flex justify-content-between flex-column">
        <div class="row">

          {{--
          @if(($slug == 'teacher'))
          <div class="col-md-12 mb-3">
            <label for="account" class="form-label">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Account') }}</label>
            <ul class="list-group">
              <li class="list-group-item d-flex justify-content-between flex-column">
                <div class="row">
                  <div class="col-md-6 mb-2">
                    <label for="emailBackdrop" class="form-label">{{ __('adminstaticword.Acadamic') }} {{ __('adminstaticword.Structure') }}<span class="text-danger">*</span></label>
                    <div class="form-group">
                      <select id="academic_group_id" name="academic_group_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Acadamic') }} {{ __('adminstaticword.Structure') }}">
                        <option value="">Select a {{ __('adminstaticword.Acadamic') }} {{ __('adminstaticword.Structure') }} </option>
                        @foreach($academic_structure_group as $group)
                        <option value="{{$group->academic_group_id}}" {{(isset($row) && ($group->academic_group_id==$row->academic_group_id)) ? 'selected="selected"' : ''}}>{{$group->name}}</option>
                        @endforeach
                      </select>
                    </div>
                  </div>
                  <div class="col-md-6 mb-2">
                    <label for="dobBackdrop" class="form-label">{{ __('adminstaticword.Level') }} <span class="text-danger">*</span></label>
                    <div class="form-group">
                      <select id="academic_struct_id" name="academic_struct_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select a level">
                        <option value="">Select a level</option>
                        @if(isset($row) && $row->academic_struct_id)
                        @foreach($academic_structure as $struct)
                          <option value="{{$struct->academic_struct_id}}" {{($row->academic_struct_id == $struct->academic_struct_id) ? 'selected="selected"' : ''}}>{{$struct->struct_name}}</option>
                        @endforeach
                        @endif
                      </select>
                    </div>
                  </div>
                </div>
              </li>
            </ul>
          </div>
          @endif

          !--}}
          @if($slug == 'staff_bulk_data_modify')


          <div class="col-md-12 mb-3">
            <label for="account" class="form-label">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Account') }}</label>
            <ul class="list-group">
              <li class="list-group-item d-flex justify-content-between flex-column">
                <div class="row">
                  <div class="col-md-6 mb-2">
                    <label for="emailBackdrop" class="form-label">{{ __('adminstaticword.Acadamic') }} {{ __('adminstaticword.Structure') }}<span class="text-danger">*</span></label>
                    <div class="form-group">
                      <select id="academic_group_id" name="academic_group_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Acadamic') }} {{ __('adminstaticword.Structure') }}">
                        <option value="">Select a {{ __('adminstaticword.Acadamic') }} {{ __('adminstaticword.Structure') }} </option>
                        @foreach($academic_structure_group as $group)
                        <option value="{{$group->academic_group_id}}" {{(isset($row) && ($group->academic_group_id==$row->academic_group_id)) ? 'selected="selected"' : ''}}>{{$group->name}}</option>
                        @endforeach
                      </select>
                    </div>
                  </div>
                  <div class="col-md-6 mb-2">
                    <label for="dobBackdrop" class="form-label">{{ __('adminstaticword.Level') }} <span class="text-danger">*</span></label>
                    <div class="form-group">
                      <select id="academic_struct_id" name="academic_struct_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select a level">
                        <option value="">Select a level</option>
                        @if(isset($row) && $row->academic_struct_id)
                        @foreach($academic_structure as $struct)
                          <option value="{{$struct->academic_struct_id}}" {{($row->academic_struct_id == $struct->academic_struct_id) ? 'selected="selected"' : ''}}>{{$struct->struct_name}}</option>
                        @endforeach
                        @endif
                      </select>
                    </div>
                  </div>
                </div>
              </li>
            </ul>
          </div>
          
          <div class="col-md-6">
            <div class="form-group">
              <div class="col-md-12 mb-2">             
                 <div class="mb-3">
                    <label class="form-label">{{ __('adminstaticword.DownloadTemplate') }}</label>
                    <a id="exporttemplate" class="form-control btn btn-outline-success waves-effect " data-ajax-url="{{route('blukexport.getexporturl')}}" href="{{route('blukexport.export',['staff_bulk_data_modify'])}}"><i class="fa-solid fa-download"></i>&nbsp;&nbsp; {{ __('adminstaticword.DownloadTemplate') }}</a>
                </div>
              </div>
            </div>
          </div>
          @else
          <div class="col-md-6">
            <div class="form-group">
              <div class="col-md-12 mb-2">             
               <div class="mb-3">
                  <label class="form-label">{{ __('adminstaticword.DownloadTemplate') }}</label>
                  <a id="exporttemplate" class="form-control btn btn-outline-success waves-effect " data-ajax-url="{{route('blukexport.getexporturl')}}" href="{{route('blukexport.export',['teacher','teacher'])}}"><i class="fa-solid fa-download"></i>&nbsp;&nbsp; {{ __('adminstaticword.DownloadTemplate') }}</a>
                </div>
              </div>
            </div>
          </div>
          @endif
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