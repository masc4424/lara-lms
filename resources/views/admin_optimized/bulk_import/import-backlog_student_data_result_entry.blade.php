
<div class="row">    
    <ul class="list-group">
      <li class="list-group-item d-flex justify-content-between flex-column">
        <div class="row">          
          <div class="col-md-6 mb-2">
             <label class="form-label" for="formValidationName"> Term <span class="text-danger">*</span> </label>
            <div class="form-group">
              <select id="program_term_id" name="program_term_id"  data-id="term_id" class="form-select select2 filter_multi" data-next-url="{{route('ajax.getCourseByTermOrUniversityProgram')}}" data-next-id="course_id" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Term') }}" required >
                <option value="">{{ __('adminstaticword.Term') }}</option>
                @foreach($terms as $row)
                  <option value="{{$row->term_id}}" >{{$row->term_name}}</option>
                @endforeach
              </select>
            </div>
          </div>
          <div class="col-md-6 mb-2">
              <label class="form-label" for="form-repeater-1-1">{{__('adminstaticword.Programs')}}  <span class="text-danger">*</span> </label>
              <select id="university_program_id" data-id="university_program_id" data-row="1" name="university_program_id" class="form-select select2 select2-hidden-accessible filter_multi"  data-allow-clear="true"  data-next-url="{{route('ajax.getCourseByTermOrUniversityProgram')}}" data-next-id="course_id" data-allow-clear="true" data-next-id="course_id" required>
                <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Programs')}}</option>
                @foreach($university_programs as $program)
                <option value="{{$program->university_program_id}}" >{{$program->name}}</option>
                @endforeach
              </select>
            </div>
          <div class="col-md-6 mb-2">
            <label class="form-label" for="formValidationName"> Course <span class="text-danger">*</span> </label>
            <div class="form-group">
              <select id="course_id" name="course_id" class="form-select hierarch_tagging1 select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Course') }}"  data-row="1"  next-url="{{route('ajax.getHierarchTagging')}}"  required>
                <option value="">{{ __('adminstaticword.Course') }}</option>
                @if (count($course_list) > 0)
                  @foreach($course_list as $course)
                    <option value="{{$course->id}}" >{{$course->title}}</option>
                  @endforeach                
                @endif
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
                  <label class="form-label">{{ __('adminstaticword.DownloadTemplate') }}</label>
                  <a id="exporttemplate" class="form-control btn btn-outline-success waves-effect " data-ajax-url="{{route('blukexport.getexporturl')}}"  href="javascript:void(0)"><i class="fa-solid fa-download"></i>&nbsp;&nbsp; {{ __('adminstaticword.DownloadTemplate') }}</a>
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

  const university_program_id=$('#university_program_id').find(":selected").val();
  const course_id=$('#course_id').find(":selected").val();
  const program_term_id=$('#program_term_id').find(":selected").val();

  if(university_program_id=='' || course_id=='' || program_term_id==''){
    toastr.error("Please select all the fields");
  } else {
    var url = "{{route('blukexport.export',['backlog_student_data_result_entry','backlog_student_data_result_entry', ':course_id', ':program_term_id'])}}";

    url = url.replace(':course_id', course_id);
    url = url.replace(':program_term_id', program_term_id);
    //console.log(url);

    window.location.href = url;
  }
  


});


 
</script>