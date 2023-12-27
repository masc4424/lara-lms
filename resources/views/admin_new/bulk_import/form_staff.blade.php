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
        @if(isset($row))
        <div class="card-body pb-0">
          <div class="col-12">
            <h6>Basic Information</h6>
            <hr class="mt-0" />
          </div>
          
        </div>
        @endif
        <!-- <h5 class="card-header">FormValidation</h5> -->
        <div class="card-body">
          @if(!isset($row))
          <div class="col-12">
            <h6>Basic Information</h6>
            <hr class="mt-0" />
          </div>
          @endif
          <div class="row">
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.FirstName') }}  <span class="text-danger">*</span></label>
                <input type="text" id="c1" class="form-control only-text" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.FirstName') }}" name="c1" maxlength="32" @if(!empty($row->c1)) value="{{$row->c1}}" @else value="{{old('c1')}}" @endif />
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.MiddleName') }} </label>
                <input type="text" id="c2" class="form-control only-text" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.MiddleName') }}" name="c2" maxlength="32" @if(!empty($row->c2)) value="{{$row->c2}}" @else value="{{old('c2')}}" @endif />
              </div>
            </div>
            
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.LastName') }}  <span class="text-danger">*</span></label>
                <input type="text" id="c3" class="form-control only-text" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.LastName') }}" name="c3" maxlength="32" @if(!empty($row->c3)) value="{{$row->c3}}" @else value="{{old('c3')}}" @endif />
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Gender') }}  <span class="text-danger">*</span></label>
                <select id="c4" name="c4" class="form-select select2" data-allow-clear="true" data-placeholder="Select" required>
                  <option value="">Select</option>
                  @php $selected_gender = isset($row->c4) ? $row->c4 : old('gender'); @endphp
                  @foreach(GenderHelper::get() as  $gender)
                  <option value="{{$gender->gender_id}}" {{($selected_gender==$gender->gender_id) ? 'selected="selected"' : ''}}>{{$gender->name}}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Email') }}  <span class="text-danger">*</span></label>
                <input type="email" id="c5" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Email') }}" name="c5" maxlength="64" @if(!empty($row->c5)) value="{{$row->c5}}" @else value="{{old('c5')}}" @endif />
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Mobile') }}  <span class="text-danger">*</span></label>
                <input type="text" id="c6" class="form-control only-number" placeholder="{{ __('adminstaticword.Enter') }} 10-digit {{ __('adminstaticword.Mobile') }}" name="c6" maxlength="10" @if(!empty($row->c6)) value="{{$row->c6}}" @else value="{{old('c6')}}" @endif />
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.DOB') }} <span class="text-danger">*</span></label>
                <input type="text" id="c7" class="form-control datepicker-disable-future" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.DOB') }} (DD/MM/YYYY)" name="c7" @if(!empty($row->c7)) value="{{date('d-m-Y',strtotime($row->c7))}}" @else value="{{old('c7')}}" @endif />
              </div>
            </div>

            
						


            {{--<div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.SelectRole') }} @if($required_role) <span class="text-danger">*</span> @endif</label>
                <select id="c8" name="c8[]" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.SelectRole') }}" multiple>
                  <option value="">{{ __('adminstaticword.SelectRole') }}</option>

                  @php $selected_role = isset($user_roles) ? $user_roles : old('c8'); @endphp

                  @foreach($role as $key=>$value)
                  <option value="{{$value->id}}" {{ (!empty($selected_role) && in_array($value->id, $selected_role))  ? 'selected' : ''}}>{{$value->c8}}</option>
                  @endforeach
                </select>
              </div>
            </div>!--}}

            @if($is_student)
            @if(!empty($program_students->program_id))
            <input type="hidden" name="hidden_program_id" value="{{$program_students->program_id}}">
            @endif
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.rollNo') }}  <span class="text-danger">*</span></label>
                <input required type="text" id="c8" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.rollNo') }}" name="roll_no" maxlength="16" @if(!empty($program_students->c8)) value="{{$program_students->c8}}" @else value="{{old('c8')}}" @endif />
              </div>
            </div>
            @if(empty($program_students->program_id))

            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Programs') }} <span class="text-danger">*</span></label>
                <select id="program_id" name="program_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }}">
                  <option value="">{{ __('adminstaticword.Select') }}</option>
                  @foreach ($programs as $program)
                  <option value="{{ $program->program_id }}" {{ (!empty($program_students->program_id) && $program->program_id==$program_students->program_id) ? 'selected' : ''}}>{{ $program->name }}</option>
                  @endforeach
                </select>
              </div>
            </div>

            @else
            @if($term_id == $program_students->term_id)
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Programs') }} <span class="text-danger">*</span></label>
                <select id="program_id" name="program_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }}">
                  <option value="">{{ __('adminstaticword.Select') }}</option>
                  @foreach ($programs as $program)
                  <option value="{{ $program->program_id }}" {{ (!empty($program_students->program_id) && $program->program_id==$program_students->program_id) ? 'selected' : ''}}>{{ $program->name }}</option>
                  @endforeach
                </select>
              </div>
            </div>
            @else
            <input type="hidden" name="program_id" id="program_id" value="{{!empty($program_students->program_id) ? $program_students->program_id : ''}}">

            @endif
            @endif
            @else
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.EmployeeId') }}  <span class="text-danger">*</span></label>
                <input type="text" id="c9" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.EmployeeId') }}" name="c9" maxlength="16" @if(!empty($row->c9)) value="{{$row->c9}}" @else value="{{old('c9')}}" @endif />
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Availability') }} </label>
                <select id="c24" name="c24" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }}">
                  <option value="">{{ __('adminstaticword.Select') }}</option>

                  @php $selected_availability = isset($row->c24) ? $row->c24 : old('c24'); @endphp

                  @foreach(AVAILABILITY as $key=>$value)
                  <option value="{{$key}}" {{ (!empty($selected_availability) && $selected_availability == $key) ? 'selected' : '' }}>{{$value}}</option>
                  @endforeach
                </select>
              </div>
            </div>
            @endif
          </div>

          <div class="col-md-12">
            <div class="form-group mb-3">
              <label class="form-label" for="detail">{{ __('adminstaticword.Description') }}</label>
              <textarea rows="3" class="form-control" placeholder="Please provide a description (if any)"  name="c11" maxlength="150">@if(!empty($row->c11)) {{$row->c11}} @endif</textarea>
            </div>
          </div>

          <div class="row">
            <div class="col-md-2">
              <label class="switch">
                <input type="checkbox" class="switch-input" name="c12" value="1"  {{ !empty($row->c12) && $row->c12 == '1' ? 'checked' : ''}}>
                <span class="switch-label px-0">{{ __('adminstaticword.Status') }}</span>
                <span class="switch-toggle-slider mx-1">
                  <span class="switch-on"></span>
                  <span class="switch-off"></span>
                </span>
              </label>
            </div>
            
            <div class="col-md-2">
              <label class="switch">
                <input type="checkbox" class="switch-input" name="c13" value="1" {{ !empty($row->c13) && $row->c13 == '1' ? 'checked' : ''}}>
                <span class="switch-label px-0">{{ __('adminstaticword.Verified') }}</span>
                <span class="switch-toggle-slider mx-1">
                  <span class="switch-on"></span>
                  <span class="switch-off"></span>
                </span>
              </label>
            </div>
          </div>

        </div>
      </div>
      <div class="card mt-2">
        <div class="card-body">
          <div class="col-12">
            <h6 class="mt-2 mb-4">Local Address</h6>
            <hr class="mt-2" />
          </div>
          
          <div class="col-md-12">
            <div class="form-group mb-3">
              <label class="form-label" for="Address">{{ __('adminstaticword.Address') }}</label>
              <textarea rows="3" class="form-control copy-same" data-copy-id="#raddress" placeholder="Please provide a address" id="c14" name="c14" maxlength="255">@if(!empty($row->c14)) {{$row->c14}} @endif</textarea>
            </div>
          </div>
         
          <div class="row">
            <div class="col-md-3">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Country') }} </label>
                <select id="c15" name="c15" class="form-select select2 copy-same country-state-city" data-next-url="{{ url('country/dropdown') }}" data-next-id="state_id" data-copy-id="#rcountry_id" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }}">
                  <option value="">{{ __('adminstaticword.Select') }}</option>
                  @foreach ($countries as $coun)
                  <option value="{{ $coun->country_id }}" {{(isset($row) && ($row->c15==$coun->country_id)) ? 'selected="selected"' : ''}}>{{ $coun->nicename }}</option>
                  @endforeach
                </select>
              </div>  
            </div>
             
            <div class="col-md-3">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.State') }} </label>
                <select id="c16" name="c16" class="form-select select2 copy-same country-state-city" data-next-url="{{ url('country/gcity') }}" data-next-id="city_id" data-copy-id="#rstate_id" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }}">
                  <option value="">{{ __('adminstaticword.Select') }}</option>
                  @if(isset($row))
                  @foreach ($states as $s)
                  <option value="{{ $s->state_id}}" {{(isset($row) && ($row->c16==$s->state_id)) ? 'selected="selected"' : ''}}>{{ $s->name}}</option>
                  @endforeach
                  @endif
                </select>
              </div>  
            </div>
            
            <div class="col-md-3">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.City') }} </label>
                <select id="c17" name="c17" class="form-select select2 copy-same" data-copy-id="#rcity_id" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }}">
                  <option value="">{{ __('adminstaticword.Select') }}</option>
                  @if(isset($row))
                  @foreach ($cities as $c)
                    <option value="{{ $c->id }}" {{(isset($row) && ($row->c17==$c->id)) ? 'selected="selected"' : ''}}>{{ $c->name }}</option>
                  @endforeach
                  @endif
                </select>
              </div>  
            </div>

            <div class="col-md-3">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Pincode') }} </label>
                <input type="text" id="c18" class="form-control only-number copy-same" data-copy-id="#rpin_code" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Pincode') }}" name="c18" maxlength="6" @if(!empty($row->c18)) value="{{$row->c18}}" @endif />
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
              Residential Address
              <div class="form-check form-check-inline mb-3 float-end">
                <input class="form-check-input selectModule" type="checkbox" id="copy_element" value="1">
                <label class="form-check-label" for="copy_element">Same As Local Address</label>
              </div>
            </h6>
            <hr class="mt-2" />
          </div>
          
          <div class="col-md-12">
            <div class="form-group mb-3">
              <label class="form-label" for="Address">{{ __('adminstaticword.Address') }}</label>
              <textarea rows="3" class="form-control" placeholder="Please provide a address" id="c19" name="c19" maxlength="255">@if(!empty($row->c19)) {{$row->c19}} @endif</textarea>
            </div>
          </div>

          <div class="row">
            <div class="col-md-3">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Country') }} </label>
                <select id="c20" name="c20" class="form-select select2 country-state-city" data-next-url="{{ url('country/dropdown') }}" data-next-id="rstate_id" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }}">
                  <option value="">{{ __('adminstaticword.Select') }}</option>
                  @foreach ($countries as $coun)
                  <option value="{{ $coun->country_id }}" {{(isset($row) && ($row->c20==$coun->country_id)) ? 'selected="selected"' : ''}}>{{ $coun->nicename }}</option>
                  @endforeach
                </select>
              </div>  
            </div>
            <div class="col-md-3">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.State') }} </label>
                <select id="c21" name="c21" class="form-select select2 country-state-city" data-next-url="{{ url('country/gcity') }}" data-next-id="rcity_id" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }}">
                  <option value="">{{ __('adminstaticword.Select') }}</option>
                  @if(isset($row))
                  @foreach ($states as $s)
                  <option value="{{ $s->state_id}}" {{(isset($row) && ($row->c21==$s->state_id)) ? 'selected="selected"' : ''}}>{{ $s->name}}</option>
                  @endforeach
                  @endif
                </select>
              </div>  
            </div>

            <div class="col-md-3">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.City') }} </label>
                <select id="c22" name="c22" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }}">
                  <option value="">{{ __('adminstaticword.Select') }}</option>
                  @if(isset($row))
                  @foreach ($cities as $c)
                    <option value="{{ $c->id }}" {{(isset($row) && ($row->c22==$c->id)) ? 'selected="selected"' : ''}}>{{ $c->name }}</option>
                  @endforeach
                  @endif
                </select>
              </div>  
            </div>
            <div class="col-md-3">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Pincode') }} </label>
                <input type="text" id="c23" class="form-control only-number" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Pincode') }}" name="c23" maxlength="6" @if(!empty($row->c23)) value="{{$row->c23}}" @endif />
              </div>
            </div>
          </div>

        </div>
      </div>

      <div class="col-12">
        <button class="btn btn-primary mt-3 waves-effect waves-light float-end" type="submit">
          @if(!empty($row)) Save Changes @else Save @endif
        </button>
        <a href="{{ $route_list }}" class="btn btn-label-secondary cancel-subscription me-2 mt-3 waves-effect float-end">Cancel</a>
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
    requiredRole = "{{ $required_role }}";
</script>
<script src='{{asset(theme."assets/page/user.js?v=".time())}}'></script>
@endsection