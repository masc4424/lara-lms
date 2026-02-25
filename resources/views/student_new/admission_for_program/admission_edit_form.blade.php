@extends(view_student.'/layouts.master')
@section('title', __('adminstaticword.programadmission'))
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
      <h5 class="card-header">{{__('adminstaticword.programadmission')}}</h5>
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
          <div class="d-flex align-items-start align-items-sm-center gap-4">
            @if(!empty($row->user_img) && App\Helpers\ImageHelper::file_exists_check('profile_img/'.$row->user_img))
              <img src="{{AWS_PATH_SHOW}}/profile_img/{{$row->user_img}}" alt="user-avatar" class="d-block w-px-100 h-px-100 rounded" id="uploadedAvatar">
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
                <input type="text" id="fname" class="form-control only-text" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.FirstName') }}" name="fname" maxlength="32" @if(!empty($row->fname)) value="{{$row->fname}}" @else value="{{old('fname')}}" @endif disabled/>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.MiddleName') }} </label>
                <input type="text" id="mname" class="form-control only-text" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.MiddleName') }}" name="mname" maxlength="32" @if(!empty($row->mname)) value="{{$row->mname}}" @else value="{{old('mname')}}" @endif disabled/>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.LastName') }}  <span class="text-danger">*</span></label>
                <input type="text" id="lname" class="form-control only-text" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.LastName') }}" name="lname" maxlength="32" @if(!empty($row->lname)) value="{{$row->lname}}" @else value="{{old('lname')}}" @endif disabled/>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Gender') }}  <span class="text-danger">*</span></label>
                <select id="gender" name="gender" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Gender') }}" disabled>
                  <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Gender') }}</option>
                  @foreach($gender_list as  $gender)
                  <option value="{{$gender->gender_id}}" @if(!empty($row))  {{($row->gender_id==$gender->gender_id) ? 'selected="selected"' : ''}} @endif>{{$gender->name}} </option>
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
                <input type="text" id="mobile" class="form-control only-number" placeholder="{{ __('adminstaticword.Enter') }} 10-digit {{ __('adminstaticword.Mobile') }}" name="mobile" maxlength="10" @if(!empty($row->mobile)) value="{{$row->mobile}}" @else value="{{old('mobile')}}" @endif disabled />
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.DOB') }} <span class="text-danger">*</span></label>
                <div class="input-group datepicker-disable-future">
                  <input type="text" id="dob" class="form-control" placeholder="DD-MM-YYYY" name="dob" @if(!empty($row->dob)) value="{{date('d-m-Y',strtotime($row->dob))}}" @else value="{{old('dob')}}" @endif disabled autocomplete="off" data-input/>
                  <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
                </div>
              </div>
            </div>
            
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.rollNo') }}  
                  <span class="text-danger">*</span>
                </label>
                <input  type="text" id="identification_number" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.rollNo') }}" name="identification_number" maxlength="16" @if(!empty($row->identification_number)) value="{{$row->identification_number}}" @else value="{{old('identification_number')}}" @endif disabled />
              </div>
            </div>
            
          </div>
          <div class="col-md-12">
            <div class="form-group mb-3">
              <label class="form-label" for="detail">{{ __('adminstaticword.Description') }}</label>
              <textarea rows="3" class="form-control" placeholder="Please provide a description (if any)"  name="detail" maxlength="150" disabled>@if(!empty($row->detail)) {{$row->detail}} @endif</textarea>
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
      
      <!-- Registration -->
      <div class="card mt-2">
        <div class="card-body">
            <div class="col-12">
                <h6 class="mt-2 mb-4">Admission On</h6>
                <hr class="mt-2" />
            </div>
            <div class="row">
                <!-- Term Field -->
                <div class="col-md-4">
                    <div class="form-group mb-3">
                        <label class="form-label" for="formValidationName">{{ __('adminstaticword.Term') }} <span class="text-danger">*</span></label>
                        <select id="term_id" name="term_id" class="form-select select2 filter_data" data-allow-clear="false" data-placeholder="Select {{ __('adminstaticword.Term') }}">
                            <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Term') }}</option>
                            @foreach($term_list as $value)
                                <option value="{{ $value->term_id }}" {{ ($existingStudent->term_id == $value->term_id) ? 'selected="selected"' : '' }}>{{ $value->term_name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Program Field -->
                <div class="col-md-4">
                    <div class="form-group mb-3">
                        <label class="form-label" for="formValidationName">{{ __('adminstaticword.Program') }} <span class="text-danger">*</span></label>
                        <select id="university_program_id" name="university_program_id" class="form-select select2 filter_data" data-next-url="{{ route('ajax.getSemesterTypeSemListByProgram') }}" data-next-id="program_id" data-next-value="program_id" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Program') }}">
                            <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Program') }}</option>
                            @foreach($programs as $program)
                                <option value="{{ $program->university_program_id }}" {{ ($existingStudent->university_program_id == $program->university_program_id) ? 'selected="selected"' : '' }}>{{ $program->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Semester Field -->
                <div class="col-md-4">
                    <div class="form-group mb-3">
                        <label class="form-label" for="formValidationName">{{ __('adminstaticword.Semester') }} <span class="text-danger">*</span></label>
                        <select id="program_id" name="program_id" class="form-select select2 required" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Semester') }}">
                            <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Semester') }}</option>
                            @foreach($semester as $value)
                                <option value="{{ $value->program_id }}" {{ ($existingStudent->program_id == $value->program_id) ? 'selected="selected"' : '' }}>{{ $value->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>

      
      <div class="card mt-2">
        <div class="card-body">
          <div class="col-12">
            <h6 class="mt-2 mb-4">{{ __('adminstaticword.Local') }} {{ __('adminstaticword.Address') }}</h6>
            <hr class="mt-2" />
          </div>
          
          <div class="col-md-12">
            <div class="form-group mb-3">
              <label class="form-label" for="Address">{{ __('adminstaticword.Address') }}</label>
              <textarea rows="3" class="form-control copy-same" data-copy-id="#raddress" placeholder="Please provide a address" id="address" name="address" maxlength="255" disabled>@if(!empty($row->address)) {{$row->address}} @endif</textarea>
            </div>
          </div>

          <div class="row">
            <div class="col-md-3">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Country') }} </label>
                <select id="country_id" data-id="catId" name="country_id" class="form-select select2 copy-same filter_data" data-next-url="{{ url('country/dropdown') }}" data-next-id="state_id" data-copy-id="#rcountry_id" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Country') }}" disabled>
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
                <select id="state_id" data-id="catId" name="state_id" class="form-select select2 copy-next filter_data" data-next-url="{{ url('country/gcity') }}" data-next-id="city_id" data-next-value-id="#rcountry_id" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.State') }}" disabled>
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
                <select id="city_id" name="city_id" class="form-select select2 copy-same" data-copy-id="#rcity_id" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.City') }}" disabled>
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
                <input type="text" id="pin_code" class="form-control only-number copy-same" data-copy-id="#rpin_code" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Pincode') }}" name="pin_code" maxlength="6" @if(!empty($row->pin_code)) value="{{$row->pin_code}}" @endif disabled />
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
              <textarea rows="3" class="form-control" placeholder="Please provide a address" id="raddress" name="raddress" maxlength="255" disabled>@if(!empty($row->raddress)) {{$row->raddress}} @endif</textarea>
            </div>
          </div>

          <div class="row">
            <div class="col-md-3">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Country') }} </label>
                <select id="rcountry_id" data-id="catId" name="rcountry_id" class="form-select select2 filter_data" data-next-url="{{ url('country/dropdown') }}" data-next-id="rstate_id" data-next-value="{{$row->state_id}}" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Country') }}" disabled>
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
                <select id="rstate_id" data-id="catId" name="rstate_id" class="form-select select2 filter_data" data-next-url="{{ url('country/gcity') }}" data-next-id="rcity_id"  data-next-value="{{$row->city_id}}" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.State') }}" disabled>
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
                <select id="rcity_id" name="rcity_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.City') }}" disabled>
                  <option value="">{{ __('adminstaticword.Select') }}</option>
                  @if(isset($row))
                  @foreach ($cities as $c)
                    <option value="{{ $c->id }}" {{(isset($row) && ($row->rcity_id==$c->id)) ? 'selected="selected"' : ''}}>{{ $c->name }}</option>
                  @endforeach
                  @endif
                </select>
              </div>  
            </div>
            <div class="col-md-3">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Pincode') }} </label>
                <input type="text" id="rpin_code" class="form-control only-number" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Pincode') }}" name="rpin_code" maxlength="6" @if(!empty($row->rpin_code)) value="{{$row->rpin_code}}" @endif disabled/>
              </div>
            </div>
          </div>

        </div>
      </div>

      <div class="col-12">
        <button class="btn btn-primary mt-3 waves-effect waves-light float-end" type="submit">
          @if(!empty($row)) {{ __('adminstaticword.Save') }} {{ __('adminstaticword.Changes') }} @endif
        </button>
        <a href="{{ route('student.programadmission.index') }}" class="btn btn-label-primary waves-effect me-2 mt-3 float-end">{{ __('adminstaticword.cancel') }}</a>
      </div>
    </form>
  </div>
</div>

@endsection

@section('scripts')

<script src='{{asset(theme."assets/page/student/admission_program.js?v=".time())}}'></script>

@endsection