<div class="row">    
    <ul class="list-group">
      <li class="list-group-item d-flex justify-content-between flex-column">
        <div class="row">

        <div class="col-md-6 mb-2">
            <label class="form-label" for="formValidationName">{{ __('adminstaticword.Term') }} <span class="text-danger">*</span></label>
            <div class="form-group">
              <select id="routine_term_id_1" name="term_id" 
                  class="form-select select2 filter_data"
                  required
                  data-allow-clear="true" 
                  data-placeholder="{{__('adminstaticword.Term')}}" data-id="term_id" data-next-id="examinationschedule_id" data-next-url="{{ route('ajax.getScheduleExamByTerm') }}" >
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
          <label class="form-label" for="formValidationName">{{ __('adminstaticword.Schedule') }} <span class="text-danger">*</span></label>
          <div class="form-group">
            <select id="examinationschedule_id" name="examinationschedule_id" 
                class="form-select select2 filter_data"
                required
                data-allow-clear="true" 
                data-placeholder="{{__('adminstaticword.Schedule')}}" 
                data-id="examinationschedule_seatmat_id" data-next-id="exam_routine_university_program" data-next-url="{{ route('ajax.getUniversityProgramByExamSchedule') }}"
                >
              <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Schedule')}}</option>
              
            </select>
          </div>
      </div>

      <div class="col-md-6 mb-2">
             <label class="form-label" for="formValidationName">{{ __('adminstaticword.Program') }} <span class="text-danger">*</span></label>
              <div class="form-group">
                <select id="exam_routine_university_program" name="university_program" 
                  class="form-select select2 filter_data"
                  required
                  data-allow-clear="true" 
                  data-placeholder="All Programs"
                  data-id="university_program_id"
                  data-next-id="exam_routine_program"
                  data-next-url="{{ route('ajax.getScheduleExamSemesterByUniversityProgram') }}">
                  <option value="">{{ __('adminstaticword.Program') }}</option>
                                  
                </select>
              </div>
          </div>


          <div class="col-md-6 mb-2">
             <label class="form-label" for="formValidationName">{{ __('adminstaticword.Semester') }} <span class="text-danger">*</span></label>
              <div class="form-group">
                <select id="exam_routine_program" name="program" class="form-select select2" 
                  data-allow-clear="true" 
                  required
                  data-placeholder="{{ __('adminstaticword.Semester') }}">
                    <option value="">{{ __('adminstaticword.Semester') }}</option>                  
                  </select>
              </div>
          </div>

          <div class="col-md-12 mb-2">
             <label class="form-label" for="formValidationName">{{ __('adminstaticword.exclude_existing_data') }} <span class="text-danger">*</span></label>
              <div class="form-group">
                <select id="exclude_existing_data" name="exclude_existing_data" class="form-select select2" 
                  data-allow-clear="true" 
                  required
                  data-placeholder="{{ __('adminstaticword.exclude_existing_data') }}">
                    <option value="y">YES</option>
                    <option value="n">NO</option>                   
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
