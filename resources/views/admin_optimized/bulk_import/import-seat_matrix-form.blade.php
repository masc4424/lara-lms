<div class="row">    
    <ul class="list-group">
      <li class="list-group-item d-flex justify-content-between flex-column">
        <div class="row">

        <div class="col-md-12 mb-2">
          <label class="form-label" for="formValidationName">{{ __('adminstaticword.Schedule') }} <span class="text-danger">*</span></label>
          <div class="form-group">
            <select id="examinationschedule_seatmat_id" name="examinationschedule_seatmat_id" 
                class="form-select select2"
                required
                data-allow-clear="true" 
                data-placeholder="{{__('adminstaticword.Schedule')}}" >
              <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Schedule')}}</option>
              @foreach($schedules as $val)
                <option value="{{$val->examination_schedule_id}}" >
                    {{$val->schedule_title}}
                </option>
              @endforeach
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
