<input type="hidden" name="course_template_id" value="">
<input type="hidden" name="course_id" value="{{$id}}">
<input type="hidden" name="parent_course_structure_id" value="">
<input type="hidden" name="section_id" value="">
<div class="text-center mb-4">
  <p class="text-muted">{{$course->title}} > {{$breadcrumb}}</p>
</div>
@if($type == 'all')
  <div class="row">
    @foreach($media_types as $media_type)
    <div class="col-md-3 mb-3">
      <div class="form-check custom-option custom-option-icon">
        @if($media_type->special_case=='y')
          @if($media_type->code=='poll')
            {{-- @if(permissionCheck(['course_content_poll_create','All Permission'])) --}}
              <a href="{{route('poll.create',[$id,$structure->course_structure_id])}}">
            {{-- @endif --}}
          @elseif($media_type->code=='survey')
            {{-- @if(permissionCheck(['course_content_survey_create','All Permission'])) --}}
              <a href="{{route('survey.survey_create',[$id,$structure->course_structure_id])}}">
            {{-- @endif --}}
          @else
            {{-- @if(permissionCheck(['course_content_quiz_or_assignment_create','All Permission'])) --}}
              <a href="{{route('course_contain_exam_setup.create',[$media_type->code,$id,$structure->course_structure_id])}}">
            {{-- @endif --}}
          @endif
          <label class="form-check-label custom-option-content" data-action="{{route('course.content_data',[$id,$structure->course_structure_id])}}" 
              data-template-id="{{$structure->course_template_id}}" 
              data-parent-structure="{{$structure->course_structure_id}}" 
              data-parent-template-id="{{$structure->course_template_id}}"
              data-course-structure="{{$structure->course_structure_id}}"
              data-type="{{$media_type->code}}"
              data-title="{{__('adminstaticword.New')}} {{$media_type->name}}">
            <span class="custom-option-body">
            <i class="text-primary ti ti-{{$media_type->icon}}"></i>
            <span class="custom-option-title">{{$media_type->name}}</span>
            </span>
          </label>
          </a>
        @else
          <label class="form-check-label custom-option-content form-open" data-action="{{route('course.content_data',[$id,$structure->course_structure_id])}}" 
              data-template-id="{{$structure->course_template_id}}" 
              data-parent-structure="{{$structure->course_structure_id}}" 
              data-parent-template-id="{{$structure->course_template_id}}"
              data-course-structure="{{$structure->course_structure_id}}"
              data-type="{{$media_type->code}}"
              data-title="{{__('adminstaticword.New')}} {{$media_type->name}}">
            <span class="custom-option-body">
            <i class="text-primary ti ti-{{$media_type->icon}}"></i>
            <span class="custom-option-title">{{$media_type->name}}</span>
            </span>
          </label>
        @endif
      </div>
    </div>
    @endforeach
  </div>
@else
  <input type="hidden" name="course_structure_id" value="{{$structure->course_structure_id}}"/>
  <input type="hidden" name="media_type_id" @if(isset($media_types->media_type_id)) value="{{$media_types->media_type_id}}" @endif/>
  @if(isset($row->course_structure_content_session_id))
    <input type="hidden" name="course_structure_content_session_id" value="{{$row->course_structure_content_session_id}}"/>
  @endif
  <div class="row">
    <div class="col mb-3">
      <div class="form-group">
        <label for="title" class="form-label">{{ __('adminstaticword.Title') }} <span class="text-danger">*</span></label>
        <input type="text" id="title" name="media_title" class="form-control" placeholder="Enter the title" value="{{isset($row) ? $row->media_title : ''}}" required>
      </div>
    </div>
  </div>
  @if($media_types->code == 'page')
  <div class="row g-2">
    <div class="col">
      <div class="form-group mb-3">
        <label class="form-label" for="detail">{{ __('adminstaticword.Content') }}</label>
        <textarea rows="3" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Description') }}" id="detail" name="media_content">{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade(isset($row) ? $row->media_content : '') !!}</textarea>
      </div>
    </div>
  </div>
  @elseif(in_array($media_types->code,['document','audio','scorm']))
  <div class="row g-2">
    <div class="col">
      <div class="form-group mb-3">
        @if($media_types->code=='document')
        <label for="formFile" class="form-label">{{ __('adminstaticword.Upload') }} {{$media_types->name}}: <span class="text-danger">* </span> (File type allowed: PDF, JPG / PNG, TXT, PPT, PPTX, XLS, XLSM, CSV, DOC, DOCX, XLSX | File Size: {{MAX_FILE_UPLOAD_SIZE}} MB)</label>
        <input class="form-control" type="file" id="formFile" name="media_path" accept="image/png,image/jpg,image/jpeg,application/pdf,text/plain,application/vnd.ms-powerpoint,application/vnd.ms-excel,text/csv,application/vnd.ms-excel.sheet.macroEnabled.12,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.openxmlformats-officedocument.presentationml.presentation" onchange="validateFileSize(this)">
        @elseif($media_types->code=='audio')
        <label for="formFile" class="form-label">{{ __('adminstaticword.Upload') }} {{ __('adminstaticword.Audio') }}: <span class="text-danger">* </span> (File type allowed: MP3 | File Size: {{MAX_FILE_UPLOAD_SIZE}} MB)</label>
        <input class="form-control" type="file" id="formFile" name="media_path" accept="audio/*" onchange="validateFileSize(this)">
        @elseif($media_types->code=='scorm')
        <label for="formFile" class="form-label">{{ __('adminstaticword.Upload') }} Scorm File: <span class="text-danger">* </span> (File type allowed: zip | File Size: {{MAX_FILE_UPLOAD_SIZE}} MB)</label>
        <input class="form-control" type="file" id="formFile" name="media_path" accept=".zip,application/zip,application/x-zip-compressed" onchange="validateFileSize(this)">
        @endif
      </div>
    </div>
    @php
    $file_name = '';
    if(isset($row->media_path) && $row->media_path && App\Helpers\ImageHelper::file_exists_check('course_content/'.$row->media_path))
    {
      $media_path = basename($row->media_path); // To get file name
      $ext = pathinfo($media_path, PATHINFO_EXTENSION); // To get extension
      $file_name = pathinfo($media_path, PATHINFO_FILENAME).'.'.$ext;
      if(in_array($ext,['jpg','png','jpeg','jfif']))
      {
        $file_name = '<img src="'.App\Helpers\ImageHelper::file_get_path('course_content/'.$row->media_path).'" class="w-100">';
      }
      if(in_array($ext,['mp3']))
      { 
        $file_name = '<audio class="w-100" id="plyr-audio-player" controls>
          <source src="'.App\Helpers\ImageHelper::file_get_path('course_content/'.$row->media_path).'" type="audio/mp3">
          Your browser does not support the video tag.
        </audio>';
      }
    }
    @endphp
    @if($file_name)
    <div class="col">
      <label for="formFile" class="form-label text-center">Uploaded {{$media_types->name}}</label>
      <div class="form-group mb-3 w-100">
        {!! $file_name !!}
      </div>
    </div>
    @endif
  </div>
  @elseif($media_types->code == 'video')
  @if(!isset($row->media_path) && !isset($row->media_content))
  <div class="row g-2">
    <div class="col">
      <div class="form-group mb-3">
        @if(permissionCheck(['course_content_video_file_upload','All Permission']))
        <div class="form-check form-check-inline mt-1">
          <input class="form-check-input" type="radio" name="media_path_mode" id="offline" value="off" checked>
          <label class="form-check-label" for="offline">File Upload</label>
        </div>
        @endif
        @if(permissionCheck(['course_content_video_url','All Permission']))
        <div class="form-check form-check-inline">
          <input class="form-check-input" type="radio" name="media_path_mode" id="online" value="on">
          <label class="form-check-label" for="online">URL</label>
        </div>
        @endif
      </div>
    </div>
  </div>
  @endif
  <div class="row g-2">
    @if(permissionCheck(['course_content_video_file_upload','All Permission']))
    <div class="col offline-fields @if(isset($row->media_content) && $row->media_content) d-none @endif">
      <div class="form-group mb-3">
        <label for="formFile" class="form-label">Upload file: <span class="text-danger">* </span> (File type allowed: MP4 | File Size: {{MAX_FILE_UPLOAD_SIZE}} MB)</label>
        <input class="form-control" type="file" id="formFile" name="media_path" accept="video/mp4" onchange="validateFileSize(this)" @if(isset($row->media_content) && $row->media_content) disabled="disabled" @endif onchange="validateFileSize(this)">
      </div>
    </div>
    @endif
    @if(permissionCheck(['course_content_video_url','All Permission']))
    <div class="col online-fields @if((isset($row->media_path) && $row->media_path) || !isset($row->media_content)) d-none @endif">
      <div class="form-group mb-3">
        <label class="form-label" for="detail">{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Video') }}  {{ __('adminstaticword.Url') }}<span class="text-danger">*</span></label>
        <input type="url" id="media_content" name="media_content_url" class="form-control" placeholder="E.g. https://www.youtube.com/watch?v=oVikwJteFwI" value="{{isset($row) ? $row->media_content : ''}}" @if((isset($row->media_path) && $row->media_path) || !isset($row->media_content)) disabled="disabled" @endif>
      </div>
    </div>
    @endif
    @php
    $file_name = '';
    if(isset($row->media_path) && $row->media_path && App\Helpers\ImageHelper::file_exists_check('course_content/'.$row->media_path))
    {
      $media_path = basename($row->media_path); // To get file name
      $ext = pathinfo($media_path, PATHINFO_EXTENSION); // To get extension
      $file_name = pathinfo($media_path, PATHINFO_FILENAME).'.'.$ext;
      if(in_array($ext,['mp4']))
      { 
        $file_name = '<video class="w-100" controls>
          <source src="'.App\Helpers\ImageHelper::file_get_path('course_content/'.$row->media_path).'" type="video/mp4">
          Your browser does not support the video tag.
        </video>';
      }
    }
    else if(isset($row->media_content) && $row->media_content)
    {
      $embeddedURL = \App\Helpers\CourseStructureHelper::getYoutubeEmbedUrl($row->media_content);
      $file_name = '<iframe width="400" height="215" src="'.$embeddedURL.'"></iframe>';
    }
    @endphp
    @if($file_name)
    <div class="col">
      <label for="formFile" class="form-label text-center">Uploaded {{$media_types->name}}</label>
      <div class="form-group mb-3 w-100">
        {!! $file_name !!}
      </div>
    </div>
    @endif
  </div>
  @elseif($media_types->code == 'link')
  <div class="row g-2">
    <div class="col">
      <div class="form-group mb-3">
        <label class="form-label" for="detail">{{ __('adminstaticword.WebURL') }}<span class="text-danger">*</span></label>
        <input type="url" id="media_content" name="media_content_url" class="form-control" placeholder="Enter web url" value="{{isset($row) ? $row->media_content : ''}}">
      </div>
    </div>
  </div>
  @elseif($media_types->code == 'image')
    <div class="row g-2">
      <div class="col-12">
        <div class="form-group mb-3">
          <label for="imageFiles" class="form-label">
            Upload Images: <span class="text-danger">*</span>
            (File types allowed: JPG, JPEG, PNG | Hold Ctrl/Shift to select multiple in order | File Size: {{MAX_FILE_UPLOAD_SIZE}} MB each)
          </label>
          {{-- Hidden input to store selection order --}}
          <input type="hidden" name="image_files_order" id="imageFilesOrder" value="">
          <input class="form-control" type="file" id="imageFiles" name="image_files[]"
              accept="image/png,image/jpg,image/jpeg"
              multiple>
        </div>
      </div>
    </div>

    {{-- Preview Grid --}}
    <div id="imgPrevBox" class="row g-2 mt-1">
      @if(isset($row->course_content_id))
        @php
          $existing_images = \App\CourseContentImageModel::where('course_content_id', $row->course_content_id)
                              ->where('is_active','y')
                              ->orderBy('ordering','asc')
                              ->get();
        @endphp
        @foreach($existing_images as $img)
          <div class="col-6 col-md-3">
            <div class="card h-100 shadow-sm">
              <img src="{{ \App\Helpers\ImageHelper::file_get_path($img->image_path) }}"
                  class="card-img-top" style="height:120px;object-fit:cover;">
              <div class="card-body p-1 text-center">
                <small class="text-muted d-block text-truncate">Order: {{ $img->ordering }}</small>
              </div>
            </div>
          </div>
        @endforeach
      @endif
    </div>
  @endif
@endif