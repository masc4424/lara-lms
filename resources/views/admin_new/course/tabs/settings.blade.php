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
         <button class="btn bg-label-primary d-grid w-100 mb-2 mt-3 waves-effect waves-light img-upload" data-bs-toggle="offcanvas" data-bs-target="#sendInvoiceOffcanvas" data-title="Course Image" data-url="{{route('course.image_upload')}}"  data-course-id="{{$id}}">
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
              <input type="text" id="title" name="title" class="form-control" placeholder="Enter a course title" value="{{isset($row) ? $row->title : ''}}">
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
              <label for="title" class="form-label">{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Type') }} <span class="text-danger">*</span></label>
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

        <div class="row">
          <div class="col-md-6 col-xs-12">
            <div class="card m-1">
              <div class="card-body px-2 py-2">
                <div class="d-flex align-items-md-center justify-content-md-between justify-content-start flex-md-row flex-column">
                  <label class="form-label" for="have_theory_marks">Have Theory Marks? <span class="text-danger">*</span></label>
                  <div class="btn-group" role="group" aria-label="Basic radio toggle button group">
                    <input type="radio" class="btn-check" name="have_theory_marks" id="have_theory_marks1" value="on" {{ $row->have_theory_marks == "y" ? "checked" : '' }}>
                    <label class="btn btn-outline-primary btn-sm waves-effect" for="have_theory_marks1">Yes</label>
                    <input type="radio" class="btn-check" name="have_theory_marks" id="have_theory_marks2" value="off" {{ $row->have_theory_marks == "n" ? "checked" : '' }}>
                    <label class="btn btn-outline-primary btn-sm waves-effect" for="have_theory_marks2">No</label>
                  </div>
                </div>
              </div>
            </div>
            <div class="form-group mt-2 px-1">
              <input type="number" step="1" min="1" name="theory_marks" value="{{ $row->have_theory_marks == "y" ? $row->theory_marks : 'off' }}" id="theory_marks" class="form-control" placeholder="Enter Theory Marks" {{ $row->have_theory_marks == "n" ? "disabled" : '' }}>
            </div>
          </div>
          <div class="col-md-6 col-xs-12">
            <div class="card m-1">
              <div class="card- px-2 py-2">
                <div class="d-flex align-items-md-center justify-content-md-between justify-content-start flex-md-row flex-column">
                  <label class="form-label" for="have_practical_marks">Have Practical Marks? <span class="text-danger">*</span></label>
                  <div class="btn-group" role="group" aria-label="Basic radio toggle button group">
                    <input type="radio" class="btn-check" name="have_practical_marks" id="have_practical_marks1" value="on" {{ $row->have_practical_marks == "y" ? "checked" : '' }}>
                    <label class="btn btn-outline-primary btn-sm waves-effect" for="have_practical_marks1">Yes</label>
                    <input type="radio" class="btn-check" name="have_practical_marks" id="have_practical_marks2" value="off" {{ $row->have_practical_marks == "n" ? "checked" : '' }}>
                    <label class="btn btn-outline-primary btn-sm waves-effect" for="have_practical_marks2">No</label>
                  </div>
                </div>
              </div>
            </div>
            <div class="form-group mt-2 px-1">
              <input type="number" step="1" min="1" value="{{ $row->have_practical_marks == "y" ? $row->practical_marks : 'off' }}" name="practical_marks" id="practical_marks" class="form-control" placeholder="Enter Practical Marks" {{ $row->have_practical_marks == "n" ? "disabled" : '' }}>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-md-6 col-xs-12">
            <div class="card m-1">
              <div class="card-body px-2 py-2">
                <div class="d-flex align-items-md-center justify-content-md-between justify-content-start flex-md-row flex-column">
                  <label class="form-label" for="have_viva_marks">Have Viva Marks? <span class="text-danger">*</span></label>
                  <div class="btn-group" role="group" aria-label="Basic radio toggle button group">
                    <input type="radio" class="btn-check" name="have_viva_marks" id="have_viva_marks1" value="on" {{ $row->have_viva_marks == "y" ? "checked" : '' }}>
                    <label class="btn btn-outline-primary btn-sm waves-effect" for="have_viva_marks1">Yes</label>
                    <input type="radio" class="btn-check" name="have_viva_marks" id="have_viva_marks2" value="off" {{ $row->have_viva_marks == "n" ? "checked" : '' }}>
                    <label class="btn btn-outline-primary btn-sm waves-effect" for="have_viva_marks2">No</label>
                  </div>
                </div>
              </div>
            </div>
            <div class="form-group mt-2 px-1">
              <input type="number" step="1" min="1" name="viva_marks" value="{{ $row->have_viva_marks == "y" ? $row->viva_marks : 'off' }}" id="viva_marks" class="form-control" placeholder="Enter Practical Marks" {{ $row->have_viva_marks == "n" ? "disabled" : '' }}>
            </div>
          </div>
          <div class="col-md-6 col-xs-12">
            <div class="card m-1">
              <div class="card- px-2 py-2">
                <div class="d-flex align-items-md-center justify-content-md-between justify-content-start flex-md-row flex-column">
                  <label class="form-label" for="have_internal_marks">Have Internal Marks? <span class="text-danger">*</span></label>
                  <div class="btn-group" role="group" aria-label="Basic radio toggle button group">
                    <input type="radio" class="btn-check" name="have_internal_marks" id="have_internal_marks1" value="on" {{ $row->have_internal_marks == "y" ? "checked" : '' }}>
                    <label class="btn btn-outline-primary btn-sm waves-effect" for="have_internal_marks1">Yes</label>
                    <input type="radio" class="btn-check" name="have_internal_marks" id="have_internal_marks2" value="off" {{ $row->have_internal_marks == "n" ? "checked" : '' }}>
                    <label class="btn btn-outline-primary btn-sm waves-effect" for="have_internal_marks2">No</label>
                  </div>
                </div>
              </div>
            </div>
            <div class="form-group mt-2 px-1">
              <input type="number" step="1" min="1" value="{{ $row->have_internal_marks == "y" ? $row->internal_marks : 'off' }}"  name="internal_marks" id="internal_marks" class="form-control" placeholder="Enter Internal Marks" {{ $row->have_internal_marks == "n" ? "disabled" : '' }}>
            </div>
          </div>
        </div>


        <div class="row">
          <div class="col mb-3">
            <label for="account" class="form-label">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Account') }}</label>
            <ul class="list-group">
              <li class="list-group-item d-flex justify-content-between flex-column">
                <div class="row">
                  <div class="col-md-6 mb-2">
                    <label for="emailBackdrop" class="form-label">{{ __('adminstaticword.Group') }} <span class="text-danger">*</span></label>
                    <div class="form-group">
                      <select id="academic_group_id" name="academic_group_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select a group">
                        <option value="">Select a group</option>
                        @foreach($academic_structure_group as $group)
                        <option value="{{$group->academic_group_id}}" {{(isset($row) && ($group->academic_group_id==$row->academic_group_id)) ? 'selected="selected"' : ''}}>{{$group->name}}</option>
                        @endforeach
                      </select>
                    </div>
                  </div>
                  <div class="col-md-6 mb-2">
                    <label for="dobBackdrop" class="form-label">{{ __('adminstaticword.Level') }} <span class="text-danger">*</span></label>
                    <div class="form-group">
                      <select id="academic_struct_id" name="academic_struct_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select a level">
                        <option value="">Select a level</option>
                        @if(isset($row) && $row->academic_struct_id)
                        @foreach($academic_structure as $struct)
                          <option value="{{$struct->academic_struct_id}}" {{($row->academic_struct_id == $struct->academic_struct_id) ? 'selected="selected"' : ''}}>{{$struct->struct_name}}</option>
                        @endforeach
                        @endif
                      </select>
                    </div>
                  </div>
                </div>
              </li>
            </ul>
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
      <button class="btn btn-primary mt-3 waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#pricingModal">
        Save
      </button>
      <button class="btn btn-label-secondary cancel-subscription me-2 mt-3 waves-effect float-end">Cancel</button>
    </div>
  </div>




  <div class="col-md-4">

    <div class="d-flex align-items-start gap-5">
      @if(!empty($row->preview_image)  && file_exists(AWS_PATH.'/course/'.$row->preview_image))
        <img src="{{AWS_PATH_SHOW}}/course/{{$row->preview_image}}" alt="user-avatar" class="d-block setting-cover-image rounded" id="uploadedAvatar">
      @else
      {{--<img src="{{ Avatar::create($row->title)->toBase64() }}" alt="user-avatar" class="d-block w-px-100 h-px-100 rounded" id="uploadedAvatar">
      <img src="{{AWS_PATH_SHOW}}/course_default_image/default_cover_image.png" alt="course default image" class="d-block w-px-100 h-px-100 rounded" id="uploadedAvatar"> !--}}

      {!! default_course_image('d-block ml-2 setting-cover-image') !!}



      @endif
      <div class="button-wrapper" style="display: none;">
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
      </div>
    </div>
 
  </div> 
</form>