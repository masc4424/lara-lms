<div class="row">    
    <ul class="list-group">
      <li class="list-group-item d-flex justify-content-between flex-column">
        <div class="row">

        <div class="row g-2">
          <div class="col mb-0">
            <label for="start_date" class="form-label">{{ __('adminstaticword.From') }} {{ __('adminstaticword.Date') }} <span class="text-danger">*</span></label>
            <div class="form-group">
              <div class="input-group datepicker has-end-datepicker" id="datepickerStart" data-enddatepicker=".end-datepicker">
                <input required type="text" id="start_date" name="start_date" class="form-control" placeholder="DD-MM-YYYY" autocomplete="off" data-input>
                <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
              </div>
            </div>
          </div>
          <div class="col mb-0">
            <label for="end_date" class="form-label">{{ __('adminstaticword.To') }} {{ __('adminstaticword.Date') }}  <span class="text-danger">*</span></label>
            <div class="form-group">
              <div class="input-group datepicker end-datepicker" id="datepickerEnd">
                <input required type="text" id="end_date" name="end_date" class="form-control datepicker" placeholder="DD-MM-YYYY"  autocomplete="off" data-input>
                <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
              </div>
            </div>
          </div>
        </div>


          <div class="col-md-6 mb-2">
             <label class="form-label" for="formValidationName">{{ __('adminstaticword.Term') }} <span class="text-danger">*</span></label>
              <div class="form-group">
                <select id="term_id_1" name="term_id" 
                    class="form-select select2 filter_multi"
                    required
                    data-allow-clear="true" 
                    data-placeholder="{{__('adminstaticword.Term')}}" data-id="term_id" data-next-id="university_program" data-next-url="{{ route('ajax.getUniversityProgramByTerm') }}"  data-success-next-id="program" data-success-next-url="{{route('ajax.getProgramListByTerm')}}">
                  <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Term')}}</option>
                  @foreach($terms as $term)
                    <option value="{{$term->term_id}}" >
                        {{$term->term_name}}
                    </option>
                  @endforeach
                </select>
              </div>
          </div>
          <div class="col-md-6 mb-2">
             <label class="form-label" for="formValidationName">{{ __('adminstaticword.Program') }} <span class="text-danger">*</span></label>
              <div class="form-group">
                <select id="university_program" name="university_program" 
                  class="form-select select2 filter_multi "
                  required
                  data-allow-clear="true" 
                  data-placeholder="All Programs"
                  data-id="university_program_id"
                  data-next-id="course"
                  data-next-url="{{ route('ajax.getCourseByTermOrUniversityProgram') }}">
                  <option value="">{{ __('adminstaticword.Program') }}</option>
                                  
                </select>
              </div>
          </div>

          <div class="col-md-6 mb-2">
             <label class="form-label" for="formValidationName">{{ __('adminstaticword.Semester') }} <span class="text-danger">*</span></label>
              <div class="form-group">
                <select id="program" name="program" class="form-select select2 filter_data" 
                  data-allow-clear="true" 
                  required
                  data-placeholder="{{ __('adminstaticword.Semester') }}">
                    <option value="">{{ __('adminstaticword.Semester') }}</option>                  
                  </select>
              </div>
          </div>

          <div class="col-md-6 mb-2">
             <label class="form-label" for="formValidationName">{{ __('adminstaticword.Course') }} <span class="text-danger">*</span></label>
              <div class="form-group">
                <select id="course" name="course" 
                  class="form-select select2 filter_multi"
                  required
                  data-allow-clear="true" 
                  data-placeholder="All Courses"
                  data-id="course_id"
                  data-next-id="section"
                  data-next-url="{{ route('ajax.getSectionListByCourse') }}">
                  <option value="">Course</option>                  
                </select>
              </div>
          </div>

          <div class="col-md-6 mb-2">
             <label class="form-label" for="formValidationName">{{ __('adminstaticword.Section') }} <span class="text-danger">*</span></label>
              <div class="form-group">
                <select id="section" name="section" 
                  class="form-select select2 filter_multi"
                  required
                  data-allow-clear="true" 
                  data-placeholder="All Sections"
                  data-id="section_id"
                  data-next-id="group_id"
                  data-next-url="{{route('ajax.get_group_bysections')}}">
                  <option value="">Section</option>
                </select>
              </div>
          </div>
          <div class="col-md-6 mb-2">
             <label class="form-label" for="formValidationName">{{ __('adminstaticword.Group') }} </label>
              <div class="form-group">
                <select id="group_id" name="group_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Group') }}">
                  <option value="">{{ __('adminstaticword.Group') }}</option>
                  
                </select>
              </div>
          </div>

          <div class="col-md-6 mb-2">
             <label class="form-label" for="formValidationName"> Exclude Attendance Routine ? </label>
              <div class="form-group">
                <select id="exclude_data" name="exclude_data" class="form-select select2" data-allow-clear="true" data-placeholder="Exclude Attendance Routine">
                  <option value="yes">YES</option>
                  <option value="no">No</option>
                  
                </select>
              </div>
          </div>

          <div class="col-md-6">
            <div class="form-group">
              <div class="col-md-12 mb-2">             
                 <div class="mb-3">
                     <label class="form-label">{{ __('adminstaticword.DownloadTemplate') }}</label>
                    <a id="exporttemplate" class="form-control btn btn-outline-success waves-effect" data-ajax-url="{{route('blukexport.getexporturl')}}"><i class="fa-solid fa-download"></i>&nbsp;&nbsp; Download Template</a>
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
