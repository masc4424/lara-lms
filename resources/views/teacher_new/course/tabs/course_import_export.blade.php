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
           <button class="btn bg-label-primary d-grid w-100 mb-2 mt-3 waves-effect waves-light img-upload" data-bs-toggle="offcanvas" data-bs-target="#sendInvoiceOffcanvas" data-title="Course Image" data-url="{{route('teacher.course.image_upload')}}"  data-course-id="{{$row->id}}">
                        <span class="d-flex align-items-center justify-content-center text-nowrap"><i class="ti ti-exchange ti-xs me-2"></i>Change</span>
          </button>
  </div>
</div>

<form id="validation-form" class="row g-1" method="post" enctype="multipart/form-data">
  {{ csrf_field() }}
  <div class="col-md-8">

    <div class="card">
      <div class="card-body pt-0">
        <ul class="nav nav-tabs ml-4 mr-4 mb-4" role="tablist">
          <li class="nav-item">
            <a href="{{route('teacher.course.edit',$id)}}" class="nav-link " role="tab">
              Basic
            </a>
          </li>      
          <li class="nav-item">
            <a href="#" class="nav-link active" role="tab">
              Import/Export Course
            </a>
          </li>
        </ul>

        <div class="row mb-2">
          <div class="col mb-0">
            <div class="form-group mb-2">


              <div class="form-check form-check-inline mt-1">
                <input class="form-check-input" type="radio" name="import_type" id="import_a_course" value="Import a course" checked>
                <label class="form-check-label" for="common">Import a course</label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="import_type" id="export_this_course" value="Export this course" data-url="{{route('teacher.get_all_course_teacher')}}">
                <label class="form-check-label" for="unique">Export this course</label>
              </div>
            </div>
          </div>
        </div>

        @if($row->contain_seperation == 'n' && count($sections_list))

          <div class="col mb-0">
            <label for="emailBackdrop" class="form-label course-imp-title">Select to course section</label>
            <div class="form-group mb-2">
              <select id="course_section_id" name="course_section_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select a course">
                @foreach($sections_list as $key=>$value)
                  <option value="{{$value->section_id}}">{{$value->name}}</option>
                @endforeach 
                
              </select>
            </div>
          </div>
        @endif  
  


        <div id="university_program_id_wrapper">

          <div class="row mb-2">
            <div class="col mb-0">
              <label for="emailBackdrop" class="form-label">{{ __('adminstaticword.Program') }}</label>
              <div class="form-group mb-2">
                <select id="university_program_id" name="university_program_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select a program" data-url="{{route('teacher.settings_get_term_by_program')}}">
                  <option value="">Select a program</option>
                  @foreach($university_programs as $program)
                  <option value="{{$program->university_program_id}}">{{$program->name}} ({{$program->code}})</option>
                  @endforeach
                </select>
              </div>
            </div>
          </div>

          <div class="row mb-0">
            <div class="col mb-0">
              <label for="emailBackdrop" class="form-label terms-title">Import from term</label>
              <div class="form-group mb-2">
                <select id="terms_id" name="terms_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select a term" data-url="{{route('teacher.settings_get_course_by_terms_id')}}" data-cur_course_id="{{$id}}">
                  <option value="">Select a term</option>
                  
                </select>
              </div>
            </div>
          </div>

        </div>

        <div class="row mb-0">
          <div class="col mb-0">
            <label for="emailBackdrop" class="form-label course-title">Import from course</label>
            <div class="form-group mb-2">
              <select id="course_id" name="course_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select a course"  data-url="{{route('teacher.get_section_course_id')}}">
                <option value="">Select a course</option>
                
              </select>
            </div>
          </div>
        </div>

        
        <p class="mb-4 all-content-msg"><i class="ti ti-info-circle ti-sm"></i> All content will be <strong>copied</strong> from this course</p>

        <div class="row mb-0">
          <div class="col mb-0">
            <label for="emailBackdrop" class="form-label for-section">Import from section</label>
            <div class="form-group mb-2">
              <select id="section_id" name="section_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select a section" >
                <option value="">Select a section</option>
                
              </select>
            </div>
          </div>
        </div>

        <div class="col-12 fv-plugins-icon-container">
          <div class="form-check">
            <input type="checkbox" class="form-check-input" id="formValidationCheckbox" name="formValidationCheckbox">
            <label class="form-check-label" for="formValidationCheckbox"><span class="checkbox-content">Import</span> existing quizzes & assignments as new content</label>
          <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback"></div></div>
        </div>
        <div class="col-12">
          <button id="import-export-button" class="btn btn-primary mt-3 waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#pricingModal">
            Save and Import
          </button>
          <button class="btn btn-label-secondary cancel-subscription me-2 mt-3 waves-effect float-end">Reset</button>
        </div>

      </div>
    </div>    
  </div>




  <div class="col-md-4">

    <div class="d-flex align-items-start gap-5">
      @if(!empty($row->preview_image)  && App\Helpers\ImageHelper::file_exists_check('course/'.$row->preview_image))
        <img src="{{App\Helpers\ImageHelper::file_get_path('course/'.$row->preview_image)}}" alt="user-avatar" class="d-block setting-cover-image rounded" id="uploadedAvatar">
      @else
      {{--<img src="{{ Avatar::create($row->title)->toBase64() }}" alt="user-avatar" class="d-block w-px-100 h-px-100 rounded" id="uploadedAvatar">
      <img src="{{AWS_PATH_SHOW}}/course_default_image/default_cover_image.png" alt="course default image" class="d-block w-px-100 h-px-100 rounded" id="uploadedAvatar"> !--}}

      {!! default_course_image('d-block ml-2 setting-cover-image') !!}



      @endif
    {{--  <div class="button-wrapper">
        <label for="upload" class="btn btn-primary me-2 mb-3 waves-effect waves-light" tabindex="0">
          <span class="d-none d-sm-block">@if(!empty($row->preview_image)) Update @else Add @endif photo</span>
          <i class="ti ti-upload d-block d-sm-none"></i>
          <input type="file" id="upload" name="preview_image" class="account-file-input" hidden="" accept="image/png, image/jpeg">
        </label>
        <button type="button" class="btn btn-label-secondary account-image-reset mb-3 waves-effect">
          <i class="ti ti-refresh-dot d-block d-sm-none"></i>
          <span class="d-none d-sm-block">Reset</span>
        </button>
        <div class="text-muted">Allowed JPG, GIF or PNG. Max size of 800K</div>
      </div> !--}}
    </div>
 
  </div>
</form>

{{--
 
<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-3 mb-3">
      <h5 class="card-header">Import/Export History</h5>
    </div>
  </div>
</div>

<div class="card">      
  <div class="card-datatable table-responsive border pb-0">
      <table class="datatables-ajax-1 table">
        <thead>
          <tr>
            <th></th>
            <th>{{ __('adminstaticword.Course') }}</th>
            <th>{{ __('adminstaticword.Person') }} </th>
            <th>{{ __('adminstaticword.Date') }}</th>
            <th>{{ __('adminstaticword.Status') }}</th>
          </tr>
        </thead>
        <body>
          <tr>
            <td></td>
            <td>sdf</td>
            <td>fg</td>
            <td>f</td>
            <td>d</td>
          </tr>
        </body>
      </table>
  </div>
</div>

!--}}