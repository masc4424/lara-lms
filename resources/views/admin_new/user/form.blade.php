@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{ __("adminstaticword.Users") }}</a>
</li>
<li class="breadcrumb-item">
  <a href={{$route_list}}>{{$parent_title}}</a>
</li>
@endsection
{{-- @section('parent_url', $route_list)
@section('parent_title', $parent_title) --}}
@section('title', $title)
@section('body')

@if(Session::has('success'))
<div class="alert alert-success alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-success me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">{{Session::get('success')}}</h5>
    @if(Session::has('success_details'))
    <p class="mb-0 text-black-50">
      {{Session::get('success_details')}}
    </p>
    @php Session::forget('success_details'); @endphp
    @endif
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('success'); @endphp
@endif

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
    <form id="validation-form-1" class="g-3" method="post" enctype="multipart/form-data">
      {{ csrf_field() }}
      <div class="card">
        @if(isset($row))
        <div class="card-body pb-0">
          <div class="col-12">
            <h6>Basic Information</h6>
            <hr class="mt-0" />
          </div>
          <div class="row align-items-start">
            {{-- Profile Image --}}
            <div class="col-md-6 d-flex align-items-start gap-4">
              @if(!empty($row->user_img) && App\Helpers\ImageHelper::file_exists_check('profile_img/'.$row->user_img))
                <img src="{{App\Helpers\ImageHelper::file_get_path('profile_img/'.$row->user_img)}}" alt="user-avatar" class="d-block w-px-100 h-px-100 rounded" id="uploadedAvatar">
              @else
                {!! default_user_profile_image($row->short_name,'w-px-100 h-px-100','uploadedAvatar') !!}
              @endif
              <div class="button-wrapper">
                <label for="upload" class="btn btn-primary me-2 mb-3 waves-effect waves-light" tabindex="0">
                  <span class="d-none d-sm-block">@if(!empty($row->user_img) && App\Helpers\ImageHelper::file_exists_check('profile_img/'.$row->user_img)) Update @else Add @endif photo</span>
                  <i class="ti ti-upload d-block d-sm-none"></i>
                  <input type="file" id="upload" name="user_img" class="account-file-input" hidden="" accept="image/png, image/jpeg">
                </label>
                <button type="button" class="btn btn-label-secondary account-image-reset mb-3 waves-effect d-none">
                  <i class="ti ti-refresh-dot d-block d-sm-none"></i>
                  <span class="d-none d-sm-block">Reset</span>
                </button>
                <div class="text-muted">Allowed JPG, GIF or PNG. Max size of 800K</div>
              </div>
            </div>
            @if($is_student)
              <div class="col-md-6 d-flex align-items-start gap-4">
                <div class="border border-1 rounded avatar-preview">
                  @if(!empty($row->signature_img) && App\Helpers\ImageHelper::file_exists_check('signature_img/'.$row->signature_img))
                    <img src="{{ App\Helpers\ImageHelper::file_get_path('signature_img/'.$row->signature_img) }}" 
                        alt="Signature" 
                        class="d-block w-px-100 h-px-100 rounded" 
                        id="uploadedSignature">
                  @endif
                </div>
                <div class="button-wrapper">
                  <label for="signature_img" class="btn btn-primary me-2 mb-3 waves-effect waves-light" tabindex="0">
                    <span class="d-none d-sm-block">
                      @if(!empty($row->signature_img) && App\Helpers\ImageHelper::file_exists_check('signature_img/'.$row->signature_img))
                        Update Signature
                      @else
                        Add Signature
                      @endif
                    </span>
                    <i class="ti ti-upload d-block d-sm-none"></i>
                    <input type="file" id="signature_img" name="signature_img" class="account-file-input" hidden="" accept="image/png, image/jpeg, image/jpg" onchange="validateFileSize(this)">
                  </label>
                  <div class="text-muted">Allowed JPG, JPEG or PNG. Max size of 50 KB</div>
                </div>
            </div>

            @endif
          </div>
        </div>
        @endif
        <!-- <h5 class="card-header">FormValidation</h5> -->
        <div class="card-body">
          @if(!isset($row))
          <div class="col-12">
            <h6>Basic {{ __('adminstaticword.Information') }}</h6>
            <hr class="mt-0" />
          </div>
          @endif
          <div class="row">
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.FirstName') }}  <span class="text-danger">*</span></label>
                <input type="text" id="fname" class="form-control only-text" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.FirstName') }}" name="fname" maxlength="32" @if(!empty($row->fname)) value="{{$row->fname}}" @else value="{{old('fname')}}" @endif />
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.MiddleName') }} </label>
                <input type="text" id="mname" class="form-control only-text" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.MiddleName') }}" name="mname" maxlength="32" @if(!empty($row->mname)) value="{{$row->mname}}" @else value="{{old('mname')}}" @endif />
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.LastName') }}  <span class="text-danger">*</span></label>
                <input type="text" id="lname" class="form-control only-text" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.LastName') }}" name="lname" maxlength="32" @if(!empty($row->lname)) value="{{$row->lname}}" @else value="{{old('lname')}}" @endif />
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Gender') }}  <span class="text-danger">*</span></label>
                <select id="gender" name="gender" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Gender') }}">
                  <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Gender') }}</option>
                  @foreach($gender_list as  $gender)
                  <option value="{{$gender->gender_id}}" 
                    

                    @if(old('gender') !== null)
            {{ old('gender') == $gender->gender_id ? 'selected' : '' }}
          @elseif(!empty($row))
            {{ $row->gender_id == $gender->gender_id ? 'selected' : '' }}
          @endif


                    >{{$gender->name}} </option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Email') }}  <span class="text-danger"> @if(isset($is_edit) && $is_edit == "y") ({{ __('adminstaticword.Not') }} Editable) @else * @endif</span></label>
                <input type="email" id="email" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Email') }}" name="email" maxlength="64" @if(!empty($row->email)) value="{{$row->email}}" oninput="
                // only allow valid email characters
                this.value=this.value.replace(/[^a-zA-Z0-9@._%+\-]/g,'');
                // enforce full pattern (something@something.something)
                if(this.value && !/^[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}$/.test(this.value)){
                  this.setCustomValidity('Please enter a valid email');
                } else {
                  this.setCustomValidity('');
                }
              " @else value="{{old('email')}}" @endif  @if(isset($is_edit) && $is_edit == "y") disabled @endif/>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Mobile') }}  <span class="text-danger">*</span></label>
                <input type="text" id="mobile" class="form-control only-number" placeholder="{{ __('adminstaticword.Enter') }} 10-digit {{ __('adminstaticword.Mobile') }}" name="mobile" maxlength="10" @if(!empty($row->mobile)) value="{{$row->mobile}}" @else value="{{old('mobile')}}" @endif />
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.DOB') }} <span class="text-danger">*</span></label>
                <div class="input-group datepicker-disable-future">
                  <input type="text" id="dob" class="form-control" placeholder="DD-MM-YYYY" name="dob" @if(!empty($row->dob)) value="{{date('d-m-Y',strtotime($row->dob))}}" @else value="{{old('dob')}}" @endif autocomplete="off" data-input/>
                  <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
                </div>
              </div>
            </div>
            @if($is_student)
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.rollNo') }}  
                  <span class="text-danger">*</span>
                </label>
                <input  type="text" id="identification_number" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.rollNo') }}" name="identification_number" maxlength="16" @if(!empty($row->identification_number)) value="{{$row->identification_number}}" @else value="{{old('identification_number')}}" @endif />
              </div>
            </div>

            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Fathers') }} {{ __('adminstaticword.Email') }} </label>
                <input type="email" id="father_email" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Email') }}" name="father_email" maxlength="64" @if(!empty($row->father_email)) value="{{$row->father_email}}" oninput="
                // only allow valid email characters
                this.value=this.value.replace(/[^a-zA-Z0-9@._%+\-]/g,'');
                // enforce full pattern (something@something.something)
                if(this.value && !/^[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}$/.test(this.value)){
                  this.setCustomValidity('Please enter a valid email');
                } else {
                  this.setCustomValidity('');
                }
              " @else value="{{old('father_email')}}" @endif />
              </div>
            </div>

            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Fathers') }} {{ __('adminstaticword.Mobile') }} </label>
                <input type="text" id="father_mobile" class="form-control only-number" placeholder="{{ __('adminstaticword.Enter') }} 10-digit {{ __('adminstaticword.Mobile') }}" name="father_mobile" maxlength="10" @if(!empty($row->father_mobile)) value="{{$row->father_mobile}}" @else value="{{old('father_mobile')}}" @endif />
              </div>
            </div>

            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Mothers') }} {{ __('adminstaticword.Email') }} </label>
                <input type="email" id="mother_email" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Email') }}" name="mother_email" maxlength="64" @if(!empty($row->mother_email)) value="{{$row->mother_email}}" oninput="
                // only allow valid email characters
                this.value=this.value.replace(/[^a-zA-Z0-9@._%+\-]/g,'');
                // enforce full pattern (something@something.something)
                if(this.value && !/^[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}$/.test(this.value)){
                  this.setCustomValidity('Please enter a valid email');
                } else {
                  this.setCustomValidity('');
                }
              " @else value="{{old('mother_email')}}" @endif />
              </div>
            </div>

            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Mothers') }} {{ __('adminstaticword.Mobile') }} </label>
                <input type="text" id="mother_mobile" class="form-control only-number" placeholder="{{ __('adminstaticword.Enter') }} 10-digit {{ __('adminstaticword.Mobile') }}" name="mother_mobile" maxlength="10" @if(!empty($row->mother_mobile)) value="{{$row->mother_mobile}}" @else value="{{old('mother_mobile')}}" @endif />
              </div>
            </div>
            @endif
            @if(!$is_student)
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.EmployeeId') }} <span class="text-danger">*</span></label>
                <input type="text" id="employee_id" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.EmployeeId') }}" name="employee_id" maxlength="16" @if(!empty($row->employee_id)) value="{{$row->employee_id}}" @else value="{{old('employee_id')}}" @endif />
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Availability') }} </label>
                <select id="availability" name="availability" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Availability') }}">
                  <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Availability') }}</option>
                  {{-- @php $selected_availability = isset($row->availability) ? $row->availability : old('availability'); @endphp
                  @foreach($availability as $value)
                  <option value="{{$value->availability_id}}" {{ (!empty($selected_availability) && $selected_availability == $value->availability_id) ? 'selected' : '' }}>{{$value->name}}</option>
                  @endforeach --}}

                  @php
        $selected_availability = old('availability', $row->availability ?? '');
      @endphp
                  
                  @foreach($availability as $value)
                    <option value="{{$value->availability_id}}" 

                     


                      {{ $selected_availability == $value->availability_id ? 'selected' : '' }}


                      >{{$value->name}}</option>
                  @endforeach
                </select>
              </div>
            </div>
            @endif
          </div>
          <div class="col-md-12">
            <div class="form-group mb-3">
              <label class="form-label" for="detail">{{ __('adminstaticword.Description') }}</label>
              <textarea rows="3" class="form-control" placeholder="Please provide a description (if any)"  name="detail" maxlength="150">{{ old('detail', $row->detail ?? '') }}</textarea>
            </div>
          </div>
          @if($is_edit == 'y')
          <div class="row">
            <div class="col-md-2">
              <label class="switch">
                <input type="checkbox" class="switch-input" name="status" value="1"  {{ !empty($row->status) && $row->status == '1' ? 'checked' : ''}}>
                <span class="switch-label px-0">{{ __('adminstaticword.Status') }}</span>
                <span class="switch-toggle-slider mx-1">
                  <span class="switch-on"></span>
                  <span class="switch-off"></span>
                </span>
              </label>
            </div>
            <div class="col-md-2">
              <label class="switch">
                <input type="checkbox" class="switch-input" name="verified" value="1" {{ !empty($row->verified) && $row->verified == '1' ? 'checked' : ''}}>
                <span class="switch-label px-0">{{ __('adminstaticword.Verified') }}</span>
                <span class="switch-toggle-slider mx-1">
                  <span class="switch-on"></span>
                  <span class="switch-off"></span>
                </span>
              </label>
            </div>
          </div>
          @endif
        </div>
      </div>
      @if(isset($is_edit) && $is_edit != "y")
      <div class="card mt-2">
        <div class="card-body">
          <div class="col-12">
            <h6 class="mt-2 mb-4">{{ $parent_title }} {{ __('adminstaticword.Role') }}</h6>
            <hr class="mt-2" />
          </div>
          <div class="row">
            <div class="col-md-6 mb-2">
              <label for="dobBackdrop" class="form-label">{{ __('adminstaticword.Account') }} <span class="text-danger">*</span></label>
              <div class="form-group">
                <select id="academic_struct_id" name="academic_struct_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Account') }}">
                  <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Account') }}</option>
                  @if(isset($academic_structure) && !empty($academic_structure))
                    @foreach($academic_structure as $strc)
                    <option value="{{$strc->academic_struct_id}}" 
                      
                      @if(old('academic_struct_id') !== null)
                        {{ old('academic_struct_id') == $strc->academic_struct_id ? 'selected' : '' }}
                      @elseif(isset($row) && $strc->academic_struct_id == $row->academic_struct_id)
                        selected
                      @endif


                      >{{$strc->name}}</option>
                    @endforeach
                  @endif
                </select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Role') }} @if($required_role) <span class="text-danger">*</span> @endif</label>
                <select id="role" name="role" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.SelectRole') }}" >
                  <option value="">{{ __('adminstaticword.SelectRole') }}</option>
                  @php $selected_role = isset($row->role) ? $row->role : old('role'); @endphp
                  @foreach($role as $key=>$value)
                  <option value="{{$value->id}}" {{ $value->id == $selected_role  ? 'selected' : ''}}>{{$value->name}}</option>
                  @endforeach
                </select>
              </div>
            </div>
          </div>
        </div>
      </div>
      @endif
      @if($is_student)
        <div class="card mt-2">
          <div class="card-body">
            <div class="col-12">
              <h6 class="mt-2 mb-4">{{ __('adminstaticword.Student') }} {{ __('adminstaticword.Registration') }}</h6>
              <hr class="mt-2" />
            </div>

            @if(isset($is_edit) && $is_edit == "y")
              <!-- Edit Mode - Show program enrollments in loop -->
              @if(isset($program_students) && count($program_students) > 0)
                @foreach($program_students as $index => $program_student)
                <div class="row mb-3 border-bottom pb-3">
                  <div class="col-md-3">
                    <div class="form-group mb-3">
                      <label class="form-label">{{ __('adminstaticword.Term') }}</label>
                      <input type="text" class="form-control" value="{{ $program_student->term_name }}" disabled>
                    </div>
                  </div>
                  <div class="col-md-3">
                    <div class="form-group mb-3">
                      <label class="form-label">{{ __('adminstaticword.Program') }}</label>
                      <input type="text" class="form-control" value="{{ $program_student->program_name }}" disabled>
                    </div>
                  </div>
                  <div class="col-md-3">
                    <div class="form-group mb-3">
                      <label class="form-label">{{ __('adminstaticword.Semester') }}</label>
                      <input type="text" class="form-control" value="{{ $program_student->semester_name }}" disabled>
                    </div>
                  </div>
                  <div class="col-md-3">
                    <div class="form-group mb-3">
                      <label class="form-label">{{ __('adminstaticword.Section') }} <span class="text-danger">*</span></label>
                      <select name="program_sections[{{ $program_student->program_student_id }}]" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }}">
                        <option value="">{{ __('adminstaticword.Select') }}</option>
                        @if(isset($sections))
                        @foreach($sections as $section)
                        <option value="{{ $section->section_id }}" {{ ($program_student->section_id == $section->section_id) ? 'selected' : '' }}>
                          {{ $section->name }}
                        </option>
                        @endforeach
                        @endif
                      </select>
                    </div>
                  </div>
                </div>
                @endforeach
              @else
                <div class="alert alert-info">
                  No program enrollments found for this student.
                </div>
              @endif
            @else
              <!-- Create Mode -->
              <div class="row">
                <div class="col-md-3">
                  <div class="form-group mb-3">
                    <label class="form-label" for="formValidationName">{{ __('adminstaticword.Term') }} <span class="text-danger">*</span></label>
                    <select id="term_id" name="term_id" class="form-select select2" data-allow-clear="false" data-placeholder="{{ __('adminstaticword.Select') }}">
                      <option value="">{{ __('adminstaticword.Select') }}</option>
                      @if(isset($term_list))
                      @foreach($term_list as $value)
                      <option value="{{$value->term_id}}" {{($value->is_admission=='y') ? 'selected="selected"' : ''}}>{{$value->term_name}}</option>
                      @endforeach
                      @endif
                    </select>
                  </div>
                </div>
                @if(!empty($program_students->university_program_id ?? ''))
                  <input type="hidden" name="hidden_university_program_id" value="{{$program_students->university_program_id}}">
                @endif
                @if(empty($program_students->university_program_id ?? ''))
                  <div class="col-md-3">
                    <div class="form-group mb-3">
                      <label class="form-label" for="formValidationName">{{ __('adminstaticword.Program') }} <span class="text-danger">*</span></label>
                      <select id="university_program_id" name="university_program_id" class="form-select filter_data select2" data-next-url="{{ route('ajax.getTermCategoryByProgram') }}" data-next-id="program_id" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }}">
                        <option value="">{{ __('adminstaticword.Select') }}</option>
                        @if(isset($programs))
                        @foreach ($programs as $program)
                        <option value="{{ $program->university_program_id }}" 
                          {{ (old('university_program_id', $program_students->university_program_id ?? '') == $program->university_program_id) ? 'selected' : '' }}
                        >{{ $program->name }} ({{ $program->code }})</option>
                        @endforeach
                        @endif
                      </select>
                    </div>
                  </div>
                @else
                  @if(isset($term_id) && isset($program_students->term_id) && $term_id == $program_students->term_id)
                  <div class="col-md-3">
                    <div class="form-group mb-3">
                      <label class="form-label" for="formValidationName">{{ __('adminstaticword.Program') }} <span class="text-danger">*</span></label>
                      <select id="university_program_id" name="university_program_id" class="form-select filter_data select2" data-next-url="{{ route('ajax.getTermCategoryByProgram') }}" data-next-id="program_id" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }}">
                        <option value="">{{ __('adminstaticword.Select') }}</option>
                        @if(isset($programs))
                        @foreach ($programs as $program)
                        <option value="{{ $program->university_program_id }}" {{ (!empty($program_students->university_program_id ?? '') && $program->university_program_id==$program_students->university_program_id) ? 'selected' : ''}}>{{ $program->name }}</option>
                        @endforeach
                        @endif
                      </select>
                    </div>
                  </div>
                  @else
                    <input type="hidden" name="university_program_id" id="university_program_id" value="{{!empty($program_students->university_program_id ?? '') ? $program_students->university_program_id : ''}}">
                  @endif
                @endif
                <div class="col-md-3">
                  <div class="form-group mb-3">
                    <label class="form-label" for="program_id">{{ __('adminstaticword.Semester') }} <span class="text-danger">*</span></label>
                    <select id="program_id" name="program_id" class="form-select filter_data select2 required" data-next-url="{{ route('ajax.getSectionByTermCategory') }}" data-next-id="section_id" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }}">
                      <option value="">{{ __('adminstaticword.Select') }}</option>
                      @php $selected_program_id = isset($user_semester_term['program_id']) ? $user_semester_term['program_id'] : old('program_id'); @endphp
                      @if(isset($semester))
                      @foreach($semester as $value)
                      <option value="{{$value->program_id}}" {{($selected_program_id==$value->program_id) ? 'selected="selected"' : ''}}>{{$value->name}}</option>
                      @endforeach
                      @endif
                    </select>
                  </div>
                </div>
                <div class="col-md-3">
                  <div class="form-group mb-3">
                    <label class="form-label" for="section_id">{{ __('adminstaticword.Section') }} <span class="text-danger">*</span></label>
                    <select id="section_id" name="section_id" class="form-select select2 required" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }}">
                      <option value="">{{ __('adminstaticword.Select') }}</option>
                      @if(isset($sections))
                      @foreach($sections as $section)
                      <option value="{{$section->section_id}}" {{(old('section_id')==$section->section_id) ? 'selected="selected"' : ''}}>{{$section->name}}</option>
                      @endforeach
                      @endif
                    </select>
                  </div>
                </div>
              </div>
            @endif
          </div>
        </div>
      @endif
      <div class="card mt-2">
        <div class="card-body">
          <div class="col-12">
            <h6 class="mt-2 mb-4">{{ __('adminstaticword.Local') }} {{ __('adminstaticword.Address') }}</h6>
            <hr class="mt-2" />
          </div>
          
          <div class="col-md-12">
            <div class="form-group mb-3">
              <label class="form-label" for="Address">{{ __('adminstaticword.Address') }}</label>
              <textarea rows="3" class="form-control copy-same" data-copy-id="#raddress" placeholder="Please provide a address" id="address" name="address" maxlength="255">@if(!empty($row->address)) {{$row->address}} @endif</textarea>
            </div>
          </div>

          <div class="row">
            <div class="col-md-3">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Country') }} </label>
                <select id="country_id" data-id="catId" name="country_id" class="form-select select2 copy-same filter_data" data-next-url="{{ url('country/dropdown') }}" data-next-id="state_id" data-copy-id="#rcountry_id" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Country') }}">
                  <option value="">{{ __('adminstaticword.Select') }}</option>
                  @foreach ($countries as $coun)
                  <option value="{{ $coun->id }}" {{(isset($row) && ($row->country_id==$coun->id)) ? 'selected="selected"' : ''}}>{{ $coun->nicename }}</option>
                  @endforeach
                </select>
              </div>  
            </div>
            <div class="col-md-3">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.State') }} </label>
                <select id="state_id" data-id="catId" name="state_id" class="form-select select2 copy-next filter_data" data-next-url="{{ url('country/gcity') }}" data-next-id="city_id" data-next-value-id="#rcountry_id" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.State') }}">
                  <option value="">{{ __('adminstaticword.Select') }}</option>
                  @if(isset($row))
                  @foreach ($states as $s)
                  <option value="{{ $s->id}}" {{(isset($row) && ($row->state_id==$s->id)) ? 'selected="selected"' : ''}}>{{ $s->name}}</option>
                  @endforeach
                  @endif
                </select>
              </div>  
            </div>
            <div class="col-md-3">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.City') }} </label>
                <select id="city_id" name="city_id" class="form-select select2 copy-next" data-next-value-id="#rstate_id" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.City') }}">
                  <option value="">{{ __('adminstaticword.Select') }}</option>
                  @if(isset($row))
                  @foreach ($cities as $c)
                    <option value="{{ $c->id }}" {{(isset($row) && ($row->city_id==$c->id)) ? 'selected="selected"' : ''}}>{{ $c->name }}</option>
                  @endforeach
                  @endif
                </select>
              </div>  
            </div>
            <div class="col-md-3">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Pincode') }} </label>
                <input type="text" id="pin_code" class="form-control copy-same" data-copy-id="#rpin_code" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Pincode') }}" name="pin_code" pattern="[0-9]{6}"
                maxlength="6"
                minlength="6" @if(!empty($row->pin_code)) value="{{$row->pin_code}}" @endif />
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="card mt-2">
        <!-- <h5 class="card-header">FormValidation</h5> -->
        <div class="card-body">
          <div class="col-12">
            <h6 class="mt-2 mb-4">
              Residential {{ __('adminstaticword.Address') }}
              <div class="form-check form-check-inline mb-3 float-end">
                <input class="form-check-input selectModule" type="checkbox" id="copy_element" value="1">
                <label class="form-check-label" for="copy_element">Same As {{ __('adminstaticword.Local') }} {{ __('adminstaticword.Address') }}</label>
              </div>
            </h6>
            <hr class="mt-2" />
          </div>
          
          <div class="col-md-12">
            <div class="form-group mb-3">
              <label class="form-label" for="Address">{{ __('adminstaticword.Address') }}</label>
              <textarea rows="3" class="form-control" placeholder="Please provide a address" id="raddress" name="raddress" maxlength="255">@if(!empty($row->raddress)) {{$row->raddress}} @endif</textarea>
            </div>
          </div>

          <div class="row">
            <div class="col-md-3">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Country') }} </label>
                <select id="rcountry_id" data-id="catId" name="rcountry_id" class="form-select select2 filter_data" data-next-url="{{ url('country/dropdown') }}" data-next-id="rstate_id" data-next-value="{{isset($row) ? $row->state_id : ''}}" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Country') }}">
                  <option value="">{{ __('adminstaticword.Select') }}</option>
                  @foreach ($countries as $coun)
                  <option value="{{ $coun->id }}" {{(isset($row) && ($row->rcountry_id==$coun->id)) ? 'selected="selected"' : ''}}>{{ $coun->nicename }}</option>
                  @endforeach
                </select>
              </div>  
            </div>
            <div class="col-md-3">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.State') }} </label>
                <select id="rstate_id" data-id="catId" name="rstate_id" class="form-select select2 filter_data" data-next-url="{{ url('country/gcity') }}" data-next-id="rcity_id"  data-next-value="{{isset($row) ? $row->city_id : ''}}" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.State') }}">
                  <option value="">{{ __('adminstaticword.Select') }}</option>
                  @if(isset($row))
                  @foreach ($rstates as $s)
                  <option value="{{ $s->id}}" {{(isset($row) && ($row->rstate_id==$s->id)) ? 'selected="selected"' : ''}}>{{ $s->name}}</option>
                  @endforeach
                  @endif
                </select>
              </div>  
            </div>
            <div class="col-md-3">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.City') }} </label>
                <select id="rcity_id" name="rcity_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.City') }}">
                  <option value="">{{ __('adminstaticword.Select') }}</option>
                  @if(isset($row))
                  @foreach ($rcities as $c)
                    <option value="{{ $c->id }}" {{(isset($row) && ($row->rcity_id==$c->id)) ? 'selected="selected"' : ''}}>{{ $c->name }}</option>
                  @endforeach
                  @endif
                </select>
              </div>  
            </div>
            <div class="col-md-3">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Pincode') }} </label>
                <input type="text" id="rpin_code" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Pincode') }}" name="rpin_code" pattern="[0-9]{6}"
                maxlength="6"
                minlength="6" @if(!empty($row->rpin_code)) value="{{$row->rpin_code}}" @endif />
              </div>
            </div>
          </div>

        </div>
      </div>

      <div class="col-12">
        <button class="btn btn-primary mt-3 waves-effect waves-light float-end" type="submit">
          @if(!empty($row)) {{ __('adminstaticword.Save') }} {{ __('adminstaticword.Changes') }} @else {{ __('adminstaticword.Save') }} @endif
        </button>
        <a href="{{ $route_list }}" class="btn btn-label-primary waves-effect me-2 mt-3 float-end">{{ __('adminstaticword.cancel') }}</a>
      </div>
    </form>
  </div>
</div>

@endsection

@section('scripts')
<script>
var page = "{{ $title }}",
    ajaxUrl = "{{ $route_list }}",
    isStudent = "{{ $is_student }}",
    ajaxUpdateStatusUrl = "",
    ajaxUrlAccountRole = "",
    requiredRole = "{{ $required_role }}";
</script>
<script>
  var updateSection = "{{ route('student.updateSection') }}"
</script>
<script src='{{asset(theme."assets/page/user.js?v=".time())}}'></script>

@endsection