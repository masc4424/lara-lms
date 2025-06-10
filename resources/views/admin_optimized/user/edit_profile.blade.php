@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{ __("adminstaticword.Users") }}</a>
</li>
<li class="breadcrumb-item">
  <a href={{$route_list}}>{{$parent_title}}</a>
</li>
@endsection
@section('title', $title)
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.css")}}' />
@endsection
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
<div class="row">
  <div class="col-12">
    <ul class="nav nav-pills" role="tablist">
      <li class="nav-item" role="presentation">
        <a class="nav-link active" 
          href="javascript:void(0);" 
          aria-selected="true">
          <i class="tf-icons ti ti-users ti-xs me-1"></i>
          {{ __('adminstaticword.Account') }}
        </a>
      </li>
      <li class="nav-item" role="presentation">
        <a class="nav-link" 
          href="{{route('user.my_security')}}" 
          aria-selected="true" 
          tabindex="-1">
          <i class="tf-icons ti ti-lock ti-xs me-1"></i>
          {{ __('adminstaticword.Security') }}
        </a>
      </li>
      <li class="nav-item" role="presentation">
        <a class="nav-link" 
          href="{{route('user.switchRoleAccount')}}" 
          aria-selected="true" 
          tabindex="-1">
          <i class="tf-icons ti-xs me-1 ti ti-exchange"></i>
          {{ __('adminstaticword.account_switch') }}
        </a>
      </li>
    </ul>
  </div>
</div>
<div class="row">
  <div class="col-12">
    <form id="validation-form-1" class="g-3" method="post" enctype="multipart/form-data">
      {{ csrf_field() }}
      @if(!empty($program_students->program_id))
      <input type="hidden" name="hidden_program_id" value="{{$program_students->program_id}}">
      @endif
      <div class="card mt-3">
        <div class="card-body">
          <div class="col-12">
            <h6>{{ __('adminstaticword.Profile') }} {{ __('adminstaticword.Detail') }}</h6>
          </div>
          <div class="d-flex align-items-start align-items-sm-center gap-4">
            @if(!empty($row->user_img) && App\Helpers\ImageHelper::file_exists_check('profile_img/'.$row->user_img))
              <img src="{{App\Helpers\ImageHelper::file_get_path('profile_img/'.$row->user_img)}}" alt="user-avatar" class="d-block w-px-100 h-px-100 rounded" id="uploadedAvatar">
            @else
            <img src="{{ Avatar::create($row->short_name)->toBase64() }}" alt="user-avatar" class="d-block w-px-100 h-px-100 rounded" id="uploadedAvatar">
            @endif
            <div class="button-wrapper">
              <label for="upload" class="btn btn-primary me-2 mb-3 waves-effect waves-light" tabindex="0">
                <span class="d-none d-sm-block">@if(!empty($row->user_img) && App\Helpers\ImageHelper::file_exists_check('profile_img/'.$row->user_img)) Update @else Add @endif photo</span>
                <i class="ti ti-upload d-block d-sm-none"></i>
                <input type="file" id="upload" name="user_img" class="account-file-input" hidden="" accept="image/png, image/jpeg">
              </label>
              <button type="button" class="btn btn-label-secondary account-image-reset mb-3 waves-effect">
                <i class="ti ti-refresh-dot d-block d-sm-none"></i>
                <span class="d-none d-sm-block">Reset</span>
              </button>
              <div class="text-muted">Allowed JPG, GIF or PNG. Max size of 800K</div>
            </div>
          </div>
        </div>
        <hr class="my-0">
        <div class="card-body">
          <div class="row">
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.FirstName') }}  <span class="text-danger">*</span></label>
                <input type="text" id="fname" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.FirstName') }}" name="fname" @if(!empty($row->fname)) value="{{$row->fname}}" @endif />
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.MiddleName') }} </label>
                <input type="text" id="mname" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.MiddleName') }}" name="mname" @if(!empty($row->mname)) value="{{$row->mname}}" @endif />
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.LastName') }}  <span class="text-danger">*</span></label>
                <input type="text" id="lname" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.LastName') }}" name="lname" @if(!empty($row->lname)) value="{{$row->lname}}" @endif />
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Gender') }}  </label>
                <select id="gender" name="gender" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }}">
                  <option value="">{{ __('adminstaticword.Select') }}</option>
                  @foreach(GenderHelper::get() as  $gender)
                  <option value="{{$gender->gender_id}}" {{(isset($row) && ($row->gender_id==$gender->gender_id)) ? 'selected="selected"' : ''}}>{{$gender->name}}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Email') }}  <span class="text-danger">*</span></label>
                <input type="email" id="email" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Email') }}" name="email" @if(!empty($row->email)) value="{{$row->email}}" @endif disabled />
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Mobile') }}  <span class="text-danger">*</span></label>
                <input type="text" id="mobile" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Mobile') }}" name="mobile" @if(!empty($row->mobile)) value="{{$row->mobile}}" @endif />
              </div>
            </div>
          </div>
          <div class="row">
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.DOB') }} <span class="text-danger">*</span></label>
                <div class="input-group datepicker-disable-future">
                  <input type="text" id="dob" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.DOB') }} (DD/MM/YYYY)" name="dob" @if(!empty($row->dob)) value="{{date('d-m-Y',strtotime($row->dob))}}" @else value="{{old('dob')}}" @endif autocomplete="off" data-input/>
                  <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
                </div>
              </div>
            </div>
            <div class="col-md-8">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.SelectRole') }} @if($required_role) <span class="text-danger">*</span> @endif</label>
                <select id="role" name="role[]" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.SelectRole') }}" multiple disabled>
                  <option value="">{{ __('adminstaticword.SelectRole') }}</option>
                  @foreach($role as $key=>$value)
                  <option value="{{$value->id}}" {{ (!empty($user_roles) && in_array($value->id, $user_roles))  ? 'selected' : ''}}>{{$value->name}}</option>
                  @endforeach
                </select>
              </div>
            </div>
          </div>
          @if($is_student)
          @if(!empty($program_students->program_id))
          <input type="hidden" name="hidden_program_id" value="{{$program_students->program_id}}">
          @endif
          <div class="row">
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.rollNo') }}  <span class="text-danger">*</span></label>
                <input type="text" id="roll_no" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.rollNo') }}" name="roll_no" @if(!empty($program_students->roll_no)) value="{{$program_students->roll_no}}" @endif disabled/>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Semester') }} </label>
                <select id="program_id" name="program_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }}" disabled>
                  <option value="">{{ __('adminstaticword.Select') }}</option>
                  @foreach ($programs as $program)
                  <option value="{{ $program->program_id }}" {{ (!empty($program_students->program_id) && $program->program_id==$program_students->program_id) ? 'selected' : ''}}>{{ $program->name }}</option>
                  @endforeach
                </select>
              </div>
            </div>
          </div>
          @else
          <div class="row">
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.EmployeeId') }}  <span class="text-danger">*</span></label>
                <input type="text" id="employee_id" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.EmployeeId') }}" name="employee_id" @if(!empty($employeeDetails->employee_id)) value="{{$employeeDetails->employee_id}}" @endif disabled/>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Availability') }} </label>
                <select id="availability" name="availability" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Availability') }}" disabled>
                  <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Availability') }}</option>
                  @foreach(AVAILABILITY as $key=>$value)
                  <option value="{{$key}}" {{ (!empty($employeeDetails->availability) && $employeeDetails->availability == $key) ? 'selected' : '' }}>{{$value}}</option>
                  @endforeach
                </select>
              </div>
            </div>
          </div>
          @endif
          <div class="col-md-12">
            <div class="form-group mb-3">
              <label class="form-label" for="detail">{{ __('adminstaticword.Description') }}</label>
              <textarea rows="3" class="form-control" placeholder="Please provide a description (if any)"  name="detail">{{$row->detail}}</textarea>
            </div>
          </div>
        </div>
        <hr class="my-0">
        <div class="card-body">
          <div class="col-12">
            <h6 class="mt-2 mb-4">{{ __('adminstaticword.Local') }} {{ __('adminstaticword.Address') }}</h6>
            <hr class="mt-2" />
          </div>
          <div class="col-md-12">
            <div class="form-group mb-3">
              <label class="form-label" for="Address">{{ __('adminstaticword.Address') }}</label>
              <textarea rows="3" class="form-control copy-same" data-copy-id="#raddress" placeholder="Please provide a address" id="address" name="address">@if(!empty($row->address)) {{$row->address}} @endif</textarea>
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
                <input type="text" id="pin_code" class="form-control copy-same" data-copy-id="#rpin_code" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Pincode') }}" name="pin_code" @if(!empty($row->pin_code)) value="{{$row->pin_code}}" @endif />
              </div>
            </div>
          </div>
        </div>
        <hr class="my-0">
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
              <textarea rows="3" class="form-control" placeholder="Please provide a address" id="raddress" name="raddress">@if(!empty($row->raddress)) {{$row->raddress}} @endif</textarea>
            </div>
          </div>
          <div class="row">
            <div class="col-md-3">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Country') }} </label>
                <select id="rcountry_id" data-id="catId" name="rcountry_id" class="form-select select2 filter_data" data-next-url="{{ url('country/dropdown') }}" data-next-id="rstate_id" data-next-value="{{$row->state_id}}" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Country') }}">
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
                <select id="rstate_id" data-id="catId" name="rstate_id" class="form-select select2 filter_data" data-next-url="{{ url('country/gcity') }}" data-next-id="rcity_id"  data-next-value="{{$row->city_id}}" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.State') }}">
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
                <input type="text" id="rpin_code" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Pincode') }}" name="rpin_code" @if(!empty($row->rpin_code)) value="{{$row->rpin_code}}" @endif />
              </div>
            </div>
          </div>
          <div class="mt-2">
            <button type="submit" class="btn btn-primary me-2 waves-effect waves-light">{{ __('adminstaticword.Save') }} {{ __('adminstaticword.Changes') }}</button>
            <a href="{{ $route_list }}" class="btn btn-label-secondary cancel-subscription me-2 waves-effect">{{ __('adminstaticword.cancel') }}</a>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>
@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.js")}}'></script>
@endsection
@section('scripts')
<script>
var page = "{{ $title }}",
    ajaxUrl = "{{ $route_list }}",
    isStudent = "{{ $is_student }}",
    requiredRole = "{{ $required_role }}";
</script>
<script src='{{asset(theme."assets/page/user.js?v=".RELEASE_VERSION)}}'></script>
@endsection