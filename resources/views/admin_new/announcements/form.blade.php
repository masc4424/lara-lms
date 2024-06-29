@extends(view_admin.'/layouts.master')
@section('parent_url', $route_list)
@section('parent_title', $parent_title)
@section('title', $title)
@section('body')

@if ($errors->any())
<div class="alert alert-danger">
    <strong>Whoops!</strong> There were some problems with your input.<br><br>
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-2 mb-4">
      <h5 class="card-header">{{$title}}</h5>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <form id="validation-form" class="g-3" method="post" enctype="multipart/form-data">
      {{ csrf_field() }}
      <div class="card">
        <div class="card-body">
          <div class="row">
            <div class="col-md-4 col-sm-12 mb-3">
              <div class="form-group">
                <label for="title" class="form-label">{{ __('adminstaticword.Title') }} <span class="text-danger">*</span></label>
                <input type="text" id="name" name="name" class="form-control" placeholder="Enter the title" value="{{isset($row) ? $row->name : ''}}" pattern="[A-Za-z0-9]+" oninput="this.value = this.value.replace(/[^A-Za-z0-9]/g, '')">
              </div>
            </div>
            <div class="col-md-4 col-sm-12 mb-3">
              <div class="form-group">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Semester') }} </label>
                <select id="program_id" name="program_id" class="form-select select2" data-allow-clear="true" data-placeholder="All">
                  <option value="">All</option>
                  @foreach ($programs as $program)
                  <option value="{{ $program->program_id }}" {{ (!empty($row->program_id) && $program->program_id==$row->program_id) ? 'selected' : ''}}>{{ $program->name }}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="col-md-4 col-sm-12 mb-2">
              <label for="emailBackdrop" class="form-label">{{ __('adminstaticword.Account') }} </label>
              <div class="form-group">
                <select id="academic_group_id" name="academic_group_id" class="form-select select2" data-allow-clear="true" data-placeholder="All">
                  <option value="">All</option>
                  @foreach($academic_structure_group as $group)
                  <option value="{{$group->academic_group_id}}" {{(isset($row) && ($group->academic_group_id==$row->academic_group_id)) ? 'selected="selected"' : ''}}>{{$group->name}}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="col-md-4 col-sm-12 mb-2">
              <label for="dobBackdrop" class="form-label">{{ __('adminstaticword.SubAccount') }} </label>
              <div class="form-group">
                <select id="academic_struct_id" name="academic_struct_id" class="form-select select2" data-allow-clear="true" data-placeholder="All" data-next-id="course_id" data-next-url="{{route('course.by_academic_structure')}}" data-next-value="{{isset($row) ? $row->course_id : ''}}">
                  <option value="">All</option>
                  @if(isset($row) && $row->academic_struct_id)
                  @foreach($academic_structure as $struct)
                    <option value="{{$struct->academic_struct_id}}" {{($row->academic_struct_id == $struct->academic_struct_id) ? 'selected="selected"' : ''}}>{{$struct->struct_name}}</option>
                  @endforeach
                  @endif
                </select>
              </div>
            </div>
            <div class="col-md-4 col-sm-12 mb-3">
              <div class="form-group">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Course') }} </label>
                <select id="course_id" name="course_id" class="form-select select2" data-allow-clear="true" data-placeholder="All" data-next-id="section_id" data-next-url="{{route('course.section_by_course')}}" data-next-value="{{isset($row) ? $row->section_id : ''}}">
                  <option value="">All</option>
                </select>
              </div>
            </div>
            <div class="col-md-4 col-sm-12 mb-3">
              <div class="form-group">
                <label for="course_code" class="form-label">{{ __('adminstaticword.Section') }} </label>
                <div class="form-group">
                  <select id="section_id" name="section_id" class="form-select select2" data-allow-clear="true" data-placeholder="All">
                    <option value="">Select a section</option>
                    @foreach($course_sections as $section)
                    <option value="{{$section->section_id}}" {{(isset($row) && $row->section_id == $section->section_id) ? 'selected' : ''}}>{{$section->name}}</option>
                    @endforeach
                  </select>
                </div>
              </div>
            </div>
            <div class="col-md-4 col-sm-12 mb-3">
              <div class="form-group">
                <label for="publish_on" class="form-label">Publish on <span class="text-danger">*</span></label>
                <div class="input-group datepicker-disable-past has-end-datepicker" id="datepickerStart" data-enddatepicker=".end-datepicker">
                  <input type="text" id="publish_on" name="publish_on" class="form-control" placeholder="DD-MM-YYYY" value="{{isset($row) ? date('d-m-Y', strtotime($row->publish_on)) : date('d-m-Y')}}" autocomplete="off" data-input>
                  <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
                </div>
              </div>
            </div>
            <div class="col-md-4 col-sm-12 mb-3">
              <div class="form-group">
                <label for="expires_on" class="form-label">Expires on <span class="text-danger">*</span></label>
                <div class="input-group datepicker-disable-past end-datepicker" id="datepickerEnd">
                  <input type="text" id="expires_on" name="expires_on" class="form-control" placeholder="DD-MM-YYYY" value="{{isset($row) ? date('d-m-Y', strtotime($row->expires_on)) : ''}}" autocomplete="off" data-input>
                  <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
                </div>
              </div>
            </div>
            <div class="col-md-4 col-sm-12 mb-3">
              <div class="form-group">
                <label for="announcement_file" class="form-label">{{ __('adminstaticword.Section') }} {{ __('adminstaticword.File') }}</label>

                  @if(isset($row) && $row->announcement_file!="")
                  @php
                      // Get the base name of the file
                      $filename = basename($row->announcement_file);
                      // Split the filename into name and extension
                      $fileParts = pathinfo($filename);
                      $name = $fileParts['filename'];
                      $extension = $fileParts['extension'];
                      // Truncate the name if it's too long
                      $maxLength = 10; // Set your desired length
                      if (strlen($name) > $maxLength) {
                          $name = substr($name, 0, $maxLength) . '...';
                      }
                      // Combine truncated name with the extension
                      $truncatedFilename = $name . '.' . $extension;
                  @endphp
                  <a href="{{route('course.announcement_download_pdf_file',$row->announcements_id)}}" class="btn btn-xs btn-primary waves-effect waves-light float-end mb-1" title="Download Attachment" target="_blank">
                    <i class="ti ti-download"></i>
                  </a>
                  <p class = "float-end me-2 mb-0">{{ $truncatedFilename }}</p>
                  @endif

                <div class="input-group">
                  <input type="file" class="form-control" id="inputGroupFile04" name="announcement_file" aria-describedby="inputGroupFileAddon04" aria-label="Upload">
                </div>
              </div>
            </div>
          </div>
          <div class="row g-2">
            <div class="col">
              <div class="form-group mb-3">
                <label class="form-label" for="detail">{{ __('adminstaticword.Description') }}</label>
                <textarea rows="3" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Description') }}" id="detail" name="description">{{isset($row) ? $row->description : ''}}</textarea>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-12">
        @if(permissionCheck(['announcement_create','announcement_update','All Permission']))
        <button class="btn btn-primary mt-3 waves-effect waves-light float-end" type="submit">
          @if(!empty($row)) Save Changes @else Save @endif
        </button>
        @endif
        
        <a href="{{ $route_list }}" class="btn btn-label-secondary cancel-subscription me-2 mt-3 waves-effect float-end">{{ __('adminstaticword.cancel') }}</a>
      </div>
    </form>
  </div>
</div>

@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/announcements.js?v=".time())}}'></script>
@endsection