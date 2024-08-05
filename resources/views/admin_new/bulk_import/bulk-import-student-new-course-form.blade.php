
<div class="row">    
    <ul class="list-group">
      <li class="list-group-item d-flex justify-content-between flex-column">
        <div class="row">     

          <input type="hidden" name="course_id" id="course_id">
          <input type="hidden" name="section_id" id="section_id">

          <div class="col-md-6 mb-2">
            <label class="form-label" for="formValidationName"> Program <span class="text-danger">*</span> </label>
            <div class="form-group">
              <select id="university_program_id" data-url="{{route('ajax.getCourseByProgram')}}" name="university_program_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Program') }}"  data-row="1"  required>
                <option value="">Select {{ __('adminstaticword.Program') }}</option>
                @foreach($programs as $row)
                  <option value="{{$row->university_program_id}}" >{{$row->name}}</option>
                @endforeach
              </select>
            </div>
          </div>

          <div class="col-md-6 mb-2">
            <label class="form-label" for="formValidationName"> Course <span class="text-danger">*</span> </label>
            <div class="form-group">
              <select id="program_course_id" name="program_course_id" data-url="{{route('ajax.getSectionsListByCourse')}}" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Course') }}"  data-row="1"   required>
              </select>
            </div>
          </div>

          <div class="col-md-12 mb-2">
            <label class="form-label" for="formValidationName"> Section <span class="text-danger">*</span> </label>
            <div class="form-group">
              <select id="course_section_id" name="course_section_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Section') }}"  data-row="1">
              </select>
            </div>
          </div>
          
          <div class="col-md-6">
            <div class="form-group">
              <div class="col-md-12 mb-2">             
               <div class="mb-3">
                  <label for="formFile" class="form-label">Download Template</label>
                  <a id="exporttemplate" class="form-control btn btn-outline-success waves-effect" data-ajax-url="{{route('blukexport.getexporturl')}}" href="javascript:void(0)"><i class="fa-solid fa-download"></i>&nbsp;&nbsp; Download Template</a>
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

$(document).on('click', '#exporttemplate', function() {

  const university_program_id=$('#university_program_id').find(":selected").val();
  const program_course_id=$('#program_course_id').find(":selected").val();
  const course_section_id=$('#course_section_id').find(":selected").val();

  if(university_program_id=='' || program_course_id=='' || course_section_id==''){
    toastr.error("Please select all the fields");
  } else {
    var url = "{{route('blukexport.export',['course_student','course_student', ':program_course_id', ':course_section_id'])}}";

    url = url.replace(':program_course_id', program_course_id);
    url = url.replace(':course_section_id', course_section_id);
    //console.log(url);

    window.location.href = url;
  }
  


});


 
</script>