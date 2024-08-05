
<div class="row">    
    <ul class="list-group">
      <li class="list-group-item d-flex justify-content-between flex-column">
        <div class="row">


          <div class="col-md-12 mb-2">
             <label class="form-label" for="formValidationName">{{ __('adminstaticword.Program') }} <span class="text-danger">*</span></label>
            <div class="form-group">
              
                <select id="program_id" name="program_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Program') }}">
                  <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Program') }}</option>
                  @foreach ($programs as $program)
                  <option value="{{ $program->university_program_id }}" {{ (!empty($program_students->program_id) && $program->university_program_id==$program_students->program_id) ? 'selected' : ''}}>{{ $program->name }}</option>
                  @endforeach
                </select>
            </div>
          </div>

          <div class="col-md-6">
            <div class="form-group">
              <div class="col-md-12 mb-2">             
                 <div class="mb-3">
                     <label for="formFile" class="form-label">{{ __('adminstaticword.DownloadTemplate') }}</label>
                    <a id="exporttemplate" class="form-control btn btn-outline-success waves-effect disablehref" ><i class="fa-solid fa-download"></i>&nbsp;&nbsp; {{ __('adminstaticword.DownloadTemplate') }}</a>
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

$(document).on('click', '#exporttemplate', function() {

  const university_program_id=$('#program_id').find(":selected").val();

  if(university_program_id==''){
    toastr.error("Please select prgram");
  } else {
    var url = "{{route('blukexport.export',['student_register','student_register', ':university_program_id'])}}";

    url = url.replace(':university_program_id', university_program_id);

    //console.log(url);return false;

    window.location.href = url;
  }
  


});


 
</script>