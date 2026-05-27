<div class="row">
  <div class="col-8">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-3 mb-3">
      <h6 class="card-header mt-2">{{__('adminstaticword.Settings')}}</h6>
    </div>
  </div>
  <div class="col-2">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-3">
      <h6 class="card-header mt-2">{{__('adminstaticword.Course')}} {{__('adminstaticword.Cover')}} {{__('adminstaticword.Image')}}</h6>
    </div>
  </div>
  <div class="col-2">
    @if(permissionCheck(['active_course_update','All Permission'])) 
      <button class="btn bg-label-primary d-grid w-100 mb-2 mt-3 waves-effect waves-light img-upload" data-bs-toggle="offcanvas" data-bs-target="#sendInvoiceOffcanvas" data-title="Course Image" data-url="{{route('course.image_upload')}}"  data-course-id="{{$id}}">
        <span class="d-flex align-items-center justify-content-center text-nowrap"><i class="ti ti-exchange ti-xs me-2"></i>Change</span>
      </button> 
    @endif
  </div>
</div>
<form id="validation-form" class="row g-1" method="post" enctype="multipart/form-data">
  {{ csrf_field() }}
  <div class="col-md-8">
    <div class="card">
      <div class="card-body pt-0">
        <ul class="nav nav-tabs ml-4 mr-4 mb-4" role="tablist">
          <li class="nav-item">
            <a href="javascript:void(0)" class="nav-link active" role="tab">
              Basic
            </a>
          </li>
          <li class="nav-item">
            <a href="{{route('course.settings_course_import_export',$id)}}" class="nav-link" role="tab">
              Import/Export Course
            </a>
          </li>      
        </ul>
        <div class="row">
          <div class="col-md-9">
            <div class="form-group mb-2">
              <label for="status" class="form-label">{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Status') }}</label>
            </div>
          </div>
          <div class="col-md-3">
            <a href="javascript:void(0);" class="form-group mb-3 float-end change-status" data-id="{{$row->id}}" data-inverse-status="{{($row->is_active=='n' ? 'y' : 'n')}}">
              @if($row->is_active == 'y')
              <span class="badge bg-label-success">Published</span>
              @else
              <span class="badge bg-label-danger">Unpublished</span>
              @endif
            </a>
          </div>
        </div>
        <div class="row">
          <div class="col-md-12">
            <div class="form-group mb-2">
              <label for="title" class="form-label">{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Title') }} <span class="text-danger">*</span></label>
              <input type="text" id="title" name="title" class="form-control" placeholder="Enter a course title" value="{{isset($course_title) ? $course_title : ''}}">
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-6">
            <div class="form-group mb-2">
              <label for="title" class="form-label">{{ __('adminstaticword.Award') }} </label>
                <select id="award_id" name="award_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select a level">
                  <option value="">Select {{ __('adminstaticword.Award') }} </option>
                  @foreach($award_list as $award)
                    <option value="{{$award->award_id}}" {{$row->award_id == $award->award_id ? 'selected="selected"' : ''}} >{{$award->name}}
                  @endforeach
                </select>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group mb-2">
              <label for="title" class="form-label">{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Type') }} </label>
                <select id="course_type_id" name="course_type_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select a level">
                  <option value="">Select a Course Type</option>
                  @foreach($course_type_list as $course_type)
                    <option value="{{$course_type->course_type_id}}" {{$row->course_type_id == $course_type->course_type_id ? 'selected="selected"' : ''}} >{{$course_type->name}} </option>
                  @endforeach
                </select>
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group mb-2">
              <label class="form-label" for="detail">{{ __('adminstaticword.Description') }}</label>
              <textarea rows="3" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Description') }}"  name="short_detail">@if(!empty($row->short_detail)) {{$row->short_detail}} @endif</textarea>
            </div>
          </div>
        </div>
        <div class="row mb-2">
          <div class="col mb-0">
            <label for="emailBackdrop" class="form-label">{{ __('adminstaticword.Template') }} <span class="text-danger">*</span></label>
            <div class="form-group mb-2">
              <select id="course_template_header_id" name="course_template_header_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select a template" disabled>
                <option value="">Select a template</option>
                @foreach($templates as $template)
                <option value="{{$template->course_template_header_id}}" {{(isset($row) && ($template->course_template_header_id==$row->course_template_header_id)) ? 'selected="selected"' : ''}}>{{$template->name}}</option>
                @endforeach
              </select>
            </div>
          </div>
        </div>
        <div class="row mb-2">
          <div class="col mb-0">
            <label for="emailBackdrop" class="form-label">{{ __('adminstaticword.Content') }} {{ __('adminstaticword.Separation') }} {{ __('adminstaticword.Configuration') }} <span class="text-danger">*</span></label>
            <div class="form-group mb-2">
              <div class="form-check form-check-inline mt-1">
                <input class="form-check-input" type="radio" name="contain_seperation" id="contain_seperation_common" value="y" {{ (old('contain_seperation') == 'y' || old('contain_seperation') == null)  || $row->contain_seperation == 'y' ? 'checked' : '' }}>
                <label class="form-check-label" for="common">{{ __('adminstaticword.Common') }}</label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="contain_seperation" id="contain_seperation_uniqu" value="n" {{(old('contain_seperation') == 'n') || $row->contain_seperation == 'n' ? 'checked' : ''}} >
                <label class="form-check-label" for="unique">{{ __('adminstaticword.Unique') }}</label>
              </div>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col mb-3">
            <div class="form-group">
              <label for="course_code" class="form-label">{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Code') }} <span class="text-danger">*</span></label>
              <input type="text" id="course_code" name="course_code" class="form-control" placeholder="Enter course code" value="{{isset($row) ? $row->course_code : ''}}" disabled>
            </div>
          </div>
          <div class="col mb-3">
            <div class="form-group">
              <label for="course_credits" class="form-label">{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Credits') }} <span class="text-danger">*</span></label>
              <input required type="text" id="course_credits" name="course_credits" class="form-control" placeholder="Enter course credits" value="{{isset($row) ? $row->course_credits : ''}}">
            </div>
          </div>
        </div>

        <div class="row align-items-end">
          <div class="col-md-3 mb-3">
            <div class="form-group">
              <label for="course_due_date" class="form-label d-block mb-1" style="min-height: 38px;">
                Course Due Date
              </label>
              <input 
                type="date" 
                id="course_due_date" 
                name="course_due_date" 
                class="form-control" 
                value="{{ !empty($row->course_due_date) ? date('Y-m-d', strtotime($row->course_due_date)) : '' }}"
              >
            </div>
          </div>

          <div class="col-md-3 mb-3">
            <div class="form-group">
              <label for="course_duration" class="form-label d-block mb-1" style="min-height: 38px;">
                Course Duration <small class="text-muted">(in minutes)</small>
              </label>
              <input 
                type="number" 
                id="course_duration" 
                name="course_duration" 
                class="form-control" 
                placeholder="Example: 60"
                min="0"
                step="1"
                value="{{ isset($row->course_duration) ? $row->course_duration : '' }}"
              >
            </div>
          </div>

          <div class="col-md-3 mb-3">
            <div class="form-group">
              <label for="reactivate_course_yr" class="form-label d-block mb-1" style="min-height: 38px;">
                Reactivate Course After Years
              </label>
              <input 
                type="number" 
                id="reactivate_course_yr" 
                name="reactivate_course_yr" 
                class="form-control" 
                placeholder="Example: 1.0"
                min="0"
                step="0.1"
                value="{{ isset($row->reactivate_course_yr) ? $row->reactivate_course_yr : '' }}"
              >
            </div>
          </div>

          <div class="col-md-3 mb-3">
            <div class="form-group">
              <label for="course_due_date_reset_month" class="form-label d-block mb-1" style="min-height: 38px;">
                Course Due Date Reset <small class="text-muted">(in months)</small>
              </label>
              <input 
                type="number" 
                id="course_due_date_reset_month" 
                name="course_due_date_reset_month" 
                class="form-control" 
                placeholder="Example: 12"
                min="0"
                step="1"
                value="{{ isset($row->course_due_date_reset_month) ? $row->course_due_date_reset_month : '' }}"
              >
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-md-12 col-xs-12">
            <div class="card m-1">
              <div class="card-body px-2 py-2">
                <div class="d-flex align-items-md-center justify-content-md-between justify-content-start flex-md-row flex-column">
                  <label class="form-label" for="is_student_assign_semester_split">Is Student Assigned in Semester Split? <span class="text-danger">*</span></label>
                  <div class="btn-group" role="group" aria-label="Basic radio toggle button group">
                    <input type="radio" class="btn-check" name="is_student_assign_semester_split" id="is_student_assign_semester_split1" value="on" {{ $row->is_student_assign_semester_split == "y" ? "checked" : '' }}>
                    <label class="btn btn-outline-primary btn-sm waves-effect" for="is_student_assign_semester_split1">Yes</label>
                    <input type="radio" class="btn-check" name="is_student_assign_semester_split" id="is_student_assign_semester_split2" value="off" {{ $row->is_student_assign_semester_split == "n" ? "checked" : '' }}>
                    <label class="btn btn-outline-primary btn-sm waves-effect" for="is_student_assign_semester_split2">No</label>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col mb-3">
            <ul class="list-group">
              <li class="d-flex justify-content-between flex-column">
                <div class="row">
                  <div class="col-md-6 mb-2">
                  <label for="dobBackdrop" class="form-label">{{ __('adminstaticword.Account') }} <span class="text-danger">*</span></label>
                    <div class="form-group">
                      <select id="academic_struct_id" class="form-select select2" disabled>
                        <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Account') }}</option>
                        @if(isset($academic_structure) && !empty($academic_structure))
                          @foreach($academic_structure as $strc)
                            <option value="{{$strc->academic_struct_id}}" {{(isset($row) && ($strc->academic_struct_id == $row->academic_struct_id)) ? 'selected="selected"' : ''}}>
                              {{$strc->name}}
                            </option>
                          @endforeach
                        @endif
                      </select>
                      
                      <input type="hidden" name="academic_struct_id" value="{{ isset($row) ? $row->academic_struct_id : '' }}"> 
                    </div>
                  </div>
                </div>
              </li>
            </ul>
          </div>
        </div>
        <div class="row mb-2">
          <div class="col mb-0">
            <label for="certificate_header_id" class="form-label">Certificate</label>
            <div class="form-group mb-2">
              <select id="certificate_header_id" name="certificate_header_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select a certificate">
                <option value="">Select a Certificate</option>
                @foreach($certificates as $certificate)
                  <option value="{{$certificate->certificate_header_id}}" 
                    {{(isset($certificateMap) && $certificateMap->certificate_header_id == $certificate->certificate_header_id) ? 'selected="selected"' : ''}}>
                    {{$certificate->name}}
                  </option>
                @endforeach
              </select>
            </div>
          </div>
        </div>
        <hr>
        <div class="row">
          <div class="col col-md-6 mb-3">
            <label for="account" class="form-label">{{ __('adminstaticword.Periods_per_week') }}</label>
            <ul class="list-group">
              <li class="list-group-item d-flex justify-content-between flex-column">
                <div class="row">
                  <div class="col-md-4 mb-2">
                    <label for="emailBackdrop" class="form-label">L</label>
                    <div class="form-group">
                      <input type="text" name="Periods_per_week_L" id="Periods_per_week_L" class="form-control" value="{{$row->l}}">
                    </div>
                  </div>
                  <div class="col-md-4 mb-2">
                    <label for="dobBackdrop" class="form-label">T</label>
                    <div class="form-group">
                      <input type="text" name="Periods_per_week_T" id="Periods_per_week_T" class="form-control" value="{{$row->t}}">
                    </div>
                  </div>
                  <div class="col-md-4 mb-2">
                    <label for="dobBackdrop" class="form-label">P</label>
                    <div class="form-group">
                      <input type="text" name="Periods_per_week_P" id="Periods_per_week_P" class="form-control" value="{{$row->p}}">
                    </div>
                  </div>
                </div>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
    <div class="col-12">
      @if(in_array($row->academic_struct_id,$ChildAccount) || empty($ParentAccount))
        @if(permissionCheck(['active_course_update','All Permission'])) 
          <button class="btn btn-primary mt-3 waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#pricingModal">
            Save
          </button>
        @endif
      <button class="btn btn-label-primary waves-effect me-2 mt-3 float-end">Cancel</button>
      @endif
    </div>
  </div>
  <div class="col-md-4">
    <div class="d-flex align-items-start gap-5">
      @if(!empty($row->preview_image)  && App\Helpers\ImageHelper::file_exists_check('course/'.$row->preview_image))
        <img src="{{App\Helpers\ImageHelper::file_get_path('course/'.$row->preview_image)}}" alt="user-avatar" class="d-block setting-cover-image rounded" id="uploadedAvatar">
      @else
      {!! default_course_image('d-block ml-2 setting-cover-image') !!}
      @endif
      <div class="button-wrapper" style="display: none;">
        <label for="upload" class="btn btn-primary me-2 mb-3 waves-effect waves-light" tabindex="0">
           @if(in_array($row->academic_struct_id,$ChildAccount) || empty($ParentAccount))
          <span class="d-none d-sm-block">@if(!empty($row->preview_image)) Update @else Add @endif photo</span>
          @endif
          <i class="ti ti-upload d-block d-sm-none"></i>
          <input type="file" id="upload" name="preview_image" class="account-file-input" hidden="" accept="image/png, image/jpeg">
        </label>
         @if(in_array($row->academic_struct_id,$ChildAccount) || empty($ParentAccount))
        <button type="button" class="btn btn-label-secondary account-image-reset mb-3 waves-effect">
          <i class="ti ti-refresh-dot d-block d-sm-none"></i>
          <span class="d-none d-sm-block">Reset</span>
        </button>
        @endif
        <div class="text-muted">Allowed JPG, GIF or PNG. Max size of 800K</div>
      </div>
    </div>
  </div> 
</form>