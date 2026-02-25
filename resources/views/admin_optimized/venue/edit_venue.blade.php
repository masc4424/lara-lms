@extends(theme_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.Examinations')}}</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Pre-Examination</a>
</li>
<li class="breadcrumb-item">
  <a href="{{route('venue.index')}}">{{__('adminstaticword.Venue')}}</a>
</li>
@endsection
@section('title', $title)
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
  <style>
    .switch .switch-input:checked ~ .switch-toggle-slider::after {
        left: 3.15rem;
    }
  </style>
@endsection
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
    <form id="validation-form" class="g-3" method="post" enctype="multipart/form-data">
      {{ csrf_field() }}
      <div class="card">
        @if(isset($row))
        <div class="card-body pb-0">
          <div class="col-12">
            <h6>{{$title}}</h6>
            <hr class="mt-0" />
          </div>
        </div>
        @endif
        <div class="card-body">
          @if(!isset($row))
          <div class="col-12">
            <h6>{{$title}}</h6>
            <hr class="mt-0" />
          </div>
          @endif
          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Center') }} <span class="text-danger">*</span></label>
                 <select id="account_struct_id" name="account_struct_id" class="form-select select2" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Center') }}" required>
                  <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Center') }}</option>
                  @foreach ($school as $val)
                  <option value="{{ $val->school_id }}" {{(isset($row) && ($row->account_struct_id==$val->school_id)) ? 'selected="selected"' : ''}}>{{ $val->school_name }}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Venue') }} {{ __('adminstaticword.Type') }} <span class="text-danger">*</span></label>
                 <select id="venue_type_id" name="venue_type_id" class="form-select select2" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Venue') }} {{ __('adminstaticword.Type') }}" required>
                  <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Venue') }} {{ __('adminstaticword.Type') }}</option>
                  @foreach ($venue_type_list as $val)
                  <option value="{{ $val->venue_type_id }}" {{(isset($row) && ($row->venue_type_id==$val->venue_type_id)) ? 'selected="selected"' : ''}}>{{ $val->name }}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div id="dynamic_room_type">
              {!! $parent_venue_html ?? '' !!}
            </div>

            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Venue {{ __('adminstaticword.Name') }} <span class="text-danger">*</span></label>
                <input type="text" id="venue_name" class="form-control" placeholder="Venue {{ __('adminstaticword.Name') }}" name="venue_name"
                @if(!empty($row->name)) value="{{$row->name}}" @else value="{{old('venue_name')}}" @endif required />
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Room') }} {{ __('adminstaticword.Code') }} </label>
                <input type="text" id="code" class="form-control" placeholder="{{ __('adminstaticword.Room') }} {{ __('adminstaticword.Code') }}" name="code"

                 @if(!empty($row->code)) value="{{$row->code}}" @else value="{{old('code')}}" @endif
                  />
              </div>
            </div>
            @if(permissionCheck(['non_mandatory_venue_information','All Permission']))
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Code') }} {{ __('adminstaticword.Numeric') }}</label>
                <input type="text" id="code_numeric" class="form-control" placeholder="{{ __('adminstaticword.Code') }} {{ __('adminstaticword.Numeric') }}" name="code_numeric"
                @if(!empty($row->code_numeric)) value="{{$row->code_numeric}}" @else value="{{old('code_numeric')}}" @endif />
              </div>
            </div>
            @endif
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Total') }} {{ __('adminstaticword.Capacity') }}  </label>
                <input type="text" pattern="[0-9]*" oninput="this.value = this.value.replace(/\D/g, '').substring(0, 6)" maxlength="6" id="total_capacity" class="form-control" placeholder="{{ __('adminstaticword.Total') }} {{ __('adminstaticword.Capacity') }}" name="total_capacity"
                @if(!empty($row->total_capacity)) value="{{$row->total_capacity}}" @else value="{{old('total_capacity')}}" @endif  />
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Actual') }} {{ __('adminstaticword.Capacity') }} </label>
                <input type="text" pattern="[0-9]*" oninput="this.value = this.value.replace(/\D/g, '').substring(0, 6)" maxlength="6" id="actual_capacity" class="form-control" placeholder="{{ __('adminstaticword.Actual') }} {{ __('adminstaticword.Capacity') }}" name="actual_capacity"
                @if(!empty($row->actual_capacity)) value="{{$row->actual_capacity}}" @else value="{{old('actual_capacity')}}" @endif  />
              </div>
            </div>
            @if(permissionCheck(['non_mandatory_venue_information','All Permission']))
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Contact') }} {{ __('adminstaticword.Person') }} </label>
                <input type="text" id="contact_person" class="form-control" placeholder="{{ __('adminstaticword.Contact') }} {{ __('adminstaticword.Person') }}" name="contact_person"
                 @if(!empty($row->contact_person)) value="{{$row->contact_person}}" @else value="{{old('contact_person')}}" @endif />
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Phone') }}</label>
                <input type="text" id="phone" class="form-control" placeholder="{{ __('adminstaticword.Phone') }}" pattern="[0-9]*" oninput="this.value = this.value.replace(/\D/g, '').substring(0, 10)" maxlength="10" name="phone"
                @if(!empty($row->phone)) value="{{$row->phone}}" @else value="{{old('phone')}}" @endif />
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Altenative') }} {{ __('adminstaticword.Phone') }}</label>
                <input type="text" id="altenative_phone" class="form-control" placeholder="{{ __('adminstaticword.Altenative') }} {{ __('adminstaticword.Phone') }}" pattern="[0-9]*" oninput="this.value = this.value.replace(/\D/g, '').substring(0, 10)" maxlength="10" name="altenative_phone"
                @if(!empty($row->altenative_phone)) value="{{$row->altenative_phone}}" @else value="{{old('altenative_phone')}}" @endif />
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Email') }}</label>
                <input type="email" id="email" class="form-control" placeholder="{{ __('adminstaticword.Email') }} " name="email"
                @if(!empty($row->email)) value="{{$row->email}}" @else value="{{old('email')}}" @endif />
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Altenative') }} {{ __('adminstaticword.Email') }}</label>
                <input type="email" id="alternative_email" class="form-control" placeholder="{{ __('adminstaticword.Altenative') }} {{ __('adminstaticword.Email') }}" name="alternative_email"
                @if(!empty($row->alternative_email)) value="{{$row->alternative_email}}" @else value="{{old('alternative_email')}}" @endif />
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Camera</label>
                <select id="camera_id" name="camera_id" class="form-select select2" data-placeholder="{{ __('adminstaticword.Select') }} Camera">
                  <option value="">{{ __('adminstaticword.Select') }} Camera</option>
                  @foreach ($camera_data as $val)
                  <option value="{{ $val->camera_id }}" {{(isset($row) && ($row->camera_id==$val->camera_id)) ? 'selected="selected"' : ''}}>{{ $val->name }}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">RFID</label>
                <select id="rfid_id" name="rfid_id" class="form-select select2 " data-placeholder="{{ __('adminstaticword.Select') }} RFID">
                  <option value="">{{ __('adminstaticword.Select') }} RFID</option>
                  @foreach ($rfid_data as $rf_val)
                    <option value="{{ $rf_val->rfid_id }}" {{(isset($row) && ($row->rfid_id==$rf_val->rfid_id)) ? 'selected="selected"' : ''}}>{{ $rf_val->name }}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <hr class="mt-0" />
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Country') }}</label>
                <select id="country_id" name="country_id" class="form-select select21 copy-same country-state-city" data-next-url="{{ url('country/dropdown') }}" data-next-id="state_id" data-copy-id="#rcountry_id" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }}" >
                  <option value="">{{ __('adminstaticword.Select') }}</option>
                  @foreach ($countries as $coun)
                  <option value="{{ $coun->country_id }}" {{(isset($row) && ($row->country==$coun->country_id)) ? 'selected="selected"' : ''}}>{{ $coun->nicename }}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.State') }}</label>
                <select id="state_id" name="state_id" class="form-select select2 copy-same country-state-city" data-next-url="{{ url('country/gcity') }}" data-next-id="city_id" data-copy-id="#rstate_id" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }}" >
                  <option value="">{{ __('adminstaticword.Select') }}</option>
                  @if(isset($row))
                  @foreach ($states as $s)
                  <option value="{{ $s->state_id}}" {{(isset($row) && ($row->state_id==$s->state_id)) ? 'selected="selected"' : ''}}>{{ $s->name}}</option>
                  @endforeach
                  @endif
                </select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.City') }}</label>
                <select id="city_id" name="city_id" class="form-select select2 copy-same" data-copy-id="#rcity_id" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }}" >
                  <option value="">{{ __('adminstaticword.Select') }}</option>
                  @if(isset($row))
                  @foreach ($cities as $c)
                    <option value="{{ $c->id }}" {{(isset($row) && ($row->city==$c->id)) ? 'selected="selected"' : ''}}>{{ $c->name }}</option>
                  @endforeach
                  @endif
                </select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Pin') }}</label>
                <input type="text" pattern="[0-9]*" oninput="this.value = this.value.replace(/\D/g, '').substring(0, 6)" maxlength="6" id="pin" class="form-control" placeholder="{{ __('adminstaticword.Pin') }}" name="pin"

                 @if(!empty($row->pincode)) value="{{$row->pincode}}" @else value="{{old('pincode')}}" @endif
                  />
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group mb-3">
                <label class="form-label" for="Address">{{ __('adminstaticword.Address') }}</label>
              <textarea rows="3" class="form-control copy-same" data-copy-id="#raddress" placeholder="Please provide a address" id="address" name="address" maxlength="255" >@if(!empty($row->address_1)) {{$row->address_1}} @endif</textarea>
              </div>
            </div>
            @endif
            <label class="form-check-label">{{ __('adminstaticword.Is') }} {{ __('adminstaticword.Active') }}</label>
            <div class="col mt-2">
              <div class="form-check form-check-inline">
                <input name="is_active" class="form-check-input" type="radio" value="y" {{ ($row->is_active=="y")? "checked" : "" }} >
                <label class="form-check-label" for="collapsible-address-type-home">{{ __('adminstaticword.Yes') }}</label>
              </div>
              <div class="form-check form-check-inline">
                <input name="is_active" class="form-check-input" type="radio" value="n" {{ ($row->is_active=="n")? "checked" : "" }} >
                <label class="form-check-label" for="collapsible-address-type-office">
                  {{ __('adminstaticword.No') }}
                </label>
              </div>
            </div>
          </div>            
        </div>
      </div>
      <div class="col-12">
        @if(permissionCheck(['exam_venue.edit','All Permission']))
          <button class="btn btn-primary mt-3 waves-effect waves-light float-end" type="submit">
            @if(!empty($row)) {{ __('adminstaticword.Save') }} {{ __('adminstaticword.Changes') }} @else {{ __('adminstaticword.Save') }} @endif
          </button>
        @endif
        <a href="{{ $route_list }}" class="btn btn-label-primary waves-effect me-2 mt-3 float-end">{{ __('adminstaticword.cancel') }}</a>
      </div>
    </form>
  </div>
</div>
@endsection
@section('scriptsLib')
<script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
@endsection
@section('scripts')
<script>
  var roomType = "{{route('venue.room_type')}}"
</script>
<script src='{{asset(theme."assets/page/venue.js?v=".time())}}'></script>
@endsection