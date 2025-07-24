<input type="hidden" name="course_template_id" value="">
<input type="hidden" name="course_id" value="{{$id}}">
<input type="hidden" name="parent_course_structure_id" value="">
<div class="text-center mb-4">
  <p class="text-muted">{{$course->title}} > {{$breadcrumb}}</p>
</div>
@if($type == 'all')
  <div class="row">
    @foreach($media_types as $media_type)
    <div class="col-md mb-md-0 mb-3">
      <div class="form-check custom-option custom-option-icon">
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
        <input type="text" id="title" name="media_title" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.the') }} {{ __('adminstaticword.title') }}" value="{{isset($row) ? $row->media_title : ''}}">
      </div>
    </div>
  </div>
  @if($media_types->code == 'page')
  <div class="row g-2">
    <div class="col">
      <div class="form-group mb-3">
        <label class="form-label" for="detail">{{ __('adminstaticword.Content') }}</label>
        <textarea rows="3" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Description') }}" id="detail" name="media_content">{{isset($row) ? $row->media_content : ''}}</textarea>
      </div>
    </div>
  </div>
  @elseif($media_types->code == 'document')
  <div class="row g-2">
    <div class="col-md-8">
      <div class="form-group mb-3">
        <label for="formFile" class="form-label">{{ __('adminstaticword.Upload') }} {{ __('adminstaticword.Document') }}: <span class="text-danger">* </span> ({{ __('adminstaticword.File') }} ({{ __('adminstaticword.type') }} {{ __('adminstaticword.allowed') }}: {{ __('adminstaticword.filetypes') }})</label>
        <input class="form-control" type="file" id="formFile" name="media_path" accept="image/*,.pdf,.txt">
      </div>
    </div>
    <div class="col-md-4">
      <label for="formFile" class="form-label">{{ __('adminstaticword.Uploaded') }} {{ __('adminstaticword.Document') }}</label>
      <div class="form-group mb-3 w-100">
      @php
      $file_name = '';
      if(isset($row->media_path) && $row->media_path)
      {
        $media_path = basename($row->media_path); // To get file name
        $ext = pathinfo($media_path, PATHINFO_EXTENSION); // To get extension
        $file_name = pathinfo($media_path, PATHINFO_FILENAME).'.'.$ext;
        if(in_array($ext,['jpg','png','jpeg']))
        {
          $file_name = '<img src="' . App\Helpers\ImageHelper::file_get_path($row->media_path) . '" class="w-100">';
        }
      }
      @endphp
      {!! $file_name !!}
      </div>
    </div>
  </div>
  @elseif($media_types->code == 'video')
  <div class="row g-2">
    <div class="col">
      <div class="form-group mb-3">
        <label for="formFile" class="form-label">{{ __('adminstaticword.Upload') }} {{ __('adminstaticword.Video') }}: <span class="text-danger">* </span> ({{ __('adminstaticword.File') }} ({{ __('adminstaticword.type') }} {{ __('adminstaticword.allowed') }}: {{ __('adminstaticword.MP4') }})</label>
        <input class="form-control" type="file" id="formFile" name="media_path" accept="mp4">
      </div>
    </div>
    <div class="col">
      <label for="formFile" class="form-label">{{ __('adminstaticword.Uploaded') }} {{ __('adminstaticword.Video') }}</label>
      @php
      $file_name = '';
      if(isset($row->media_path) && $row->media_path)
      {
        $media_path = basename($row->media_path); // To get file name
        $ext = pathinfo($media_path, PATHINFO_EXTENSION); // To get extension
        $file_name = pathinfo($media_path, PATHINFO_FILENAME).'.'.$ext;
        if(in_array($ext,['mp4']))
        { 
          $file_name = '<video class="w-100" controls>
            <source src="' . App\Helpers\ImageHelper::file_get_path($row->media_path) . '" type="video/mp4">
            {{ __('adminstaticword.browserdoesnotsupport') }}
          </video>';
        }
      }
      @endphp
      {!! $file_name !!}
    </div>
  </div>
  @elseif($media_types->code == 'link')
  <div class="row g-2">
    <div class="col">
      <div class="form-group mb-3">
        <label class="form-label" for="detail">{{ __('adminstaticword.WebURL') }}</label>
        <input type="text" id="media_content" name="media_content" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.weburl') }}" value="{{isset($row) ? $row->media_content : ''}}">
      </div>
    </div>
  </div>
  @endif
@endif