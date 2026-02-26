
<div class="row">    
    <ul class="list-group">
      <li class="list-group-item d-flex justify-content-between flex-column">

        <div class="row">
          <div class="col-md-6 mb-2">
             <label class="form-label" for="formValidationName"> Term <span class="text-danger">*</span> </label>
            <div class="form-group">
              <select id="course_criteria_term_id" name="term_id" class="form-select select2 filter_multi " data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Term') }}" required >
                <option value="">{{ __('adminstaticword.Term') }}</option>
                @foreach($program_list as $row)
                  <option value="{{$row->term_id}}" >{{$row->term_name}}</option>
                @endforeach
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
                    <label class="form-label">{{ __('adminstaticword.DownloadTemplate') }}</label>
                    <a id="exporttemplate" class="form-control btn btn-outline-success waves-effect disablehref" data-ajax-url="{{route('blukexport.getexporturl')}}" href="{{route('blukexport.export',['course_criteria','course_criteria'])}}"><i class="fa-solid fa-download"></i>&nbsp;&nbsp; {{ __('adminstaticword.DownloadTemplate') }}</a>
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