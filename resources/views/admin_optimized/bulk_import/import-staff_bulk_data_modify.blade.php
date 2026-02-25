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

     
          @if($slug == 'staff_bulk_data_modify')


          <div class="col-md-12 mb-3">
            <label for="account" class="form-label">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Account') }}</label>
            <ul class="list-group">
              <li class="list-group-item d-flex justify-content-between flex-column">
                <div class="row">
                  <div class="col-md-6 mb-2">
                    <label for="dobBackdrop" class="form-label">{{ __('adminstaticword.Account') }} <span class="text-danger">*</span></label>
                    <div class="form-group">
                      <select id="academic_struct_id" name="academic_struct_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Account') }}">
                        <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Account') }}</option>
                        @if(isset($academic_structure) && !empty($academic_structure))
                          @foreach($academic_structure as $strc)
                          <option value="{{$strc->academic_struct_id}}" {{(isset($row) && ($strc->academic_struct_id==$row->academic_struct_id)) ? 'selected="selected"' : ''}}>{{$strc->name}}</option>
                          @endforeach
                        @endif
                      </select>
                    </div>
                  </div>
                  <div class="col-md-6 mb-2">
                   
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
                    <a id="exporttemplate" class="form-control btn btn-outline-success waves-effect disablehref" data-ajax-url="{{route('blukexport.getexporturl')}}" href="{{route('blukexport.export',['staff_bulk_data_modify'])}}"><i class="fa-solid fa-download"></i>&nbsp;&nbsp; {{ __('adminstaticword.DownloadTemplate') }}</a>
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

<script>


$(document).on('change','#academic_struct_id',function(){

    //var role=$(this).val();
    var academic_struct_id=$(this).find(":selected").val();
    var ajaxurl=$("#exporttemplate").data('ajax-url');
    
    if (academic_struct_id) {
      $.ajax({
        url: ajaxurl,
        data: {
          academic_struct_id: academic_struct_id,
          slug:'staff_bulk_data_modify'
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
    } else {
      $("#exporttemplate").addClass('disablehref');
      $("#exporttemplate").removeAttr('href');
  }

  });
</script>