@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{ route('development_mode.api_import') }}">Api Import Module</a>
</li>
<li class="breadcrumb-item">
  <a href="{{ route('development_mode.viewLogdata',[$breadcrumbs->module_name,$breadcrumbs->api_import_header_id]) }}">{{$parent_title}}</a>
</li>
@endsection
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
    <form id="validation-form" class="g-3" method="post">
      {{ csrf_field() }}
      <div class="card">
        <!-- <h5 class="card-header">FormValidation</h5> -->
        <div class="card-body">
          <div class="col-12">
            <h6 class="mt-2 mb-4">Basic Information</h6>
            <hr class="mt-2" />
          </div>
          <div class="row">
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Centre') }} </label>
                <select id="c2" name="accountErpId" class="form-select filter_multi select2">
                  <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Centre') }}</option>
                  @foreach($school as $a)
                    <option value="{{ $a->erp_id }}" @if(!empty($row->c3) && $row->c3 == $a->erp_id) selected @endif>{{ $a->name }}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Erpid') }}  {{-- <span class="text-danger">*</span> !--}}</label>
                <input type="text" id="c1" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Erpid') }}" name="erpId" maxlength="32" @if(!empty($row->c1)) value="{{$row->c1}}" @else value="{{old('c1')}}" @endif required  />
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Venue') }} {{ __('adminstaticword.Name') }}  {{-- <span class="text-danger">*</span> !--}}</label>
                <input type="text" id="c2" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Venue') }} {{ __('adminstaticword.Name') }}" name="venueName" maxlength="32" @if(!empty($row->c2)) value="{{$row->c2}}" @else value="{{old('c2')}}" @endif required  />
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Room') }} {{ __('adminstaticword.Code') }}  {{-- <span class="text-danger">*</span> !--}}</label>
                <input type="text" id="c4" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Venue') }} {{ __('adminstaticword.Code') }}" name="venueCode" maxlength="32" @if(!empty($row->c4)) value="{{$row->c4}}" @else value="{{old('c4')}}" @endif required  />
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Code') }} {{ __('adminstaticword.Numeric') }} </label>
                <input type="text" id="c5" class="form-control" placeholder="{{ __('adminstaticword.Code') }} {{ __('adminstaticword.Numeric') }}" name="venueCodeNumeric"  @if(!empty($row->c5)) value="{{$row->c5}}" @else value="{{old('c5')}}" @endif />
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Total') }} {{ __('adminstaticword.Capacity') }}  {{-- <span class="text-danger">*</span> !--}}</label>
                <input type="text" pattern="[0-9]*" oninput="this.value = this.value.replace(/\D/g, '').substring(0, 6)" maxlength="6" id="c6" class="form-control" placeholder="{{ __('adminstaticword.Total') }} {{ __('adminstaticword.Capacity') }}" name="totalCapacity" @if(!empty($row->c6)) value="{{$row->c6}}" @else value="{{old('c6')}}" @endif required />
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Actual') }} {{ __('adminstaticword.Capacity') }}  {{-- <span class="text-danger">*</span> !--}}</label>
                <input type="text" pattern="[0-9]*" oninput="this.value = this.value.replace(/\D/g, '').substring(0, 6)" maxlength="6" id="c7" class="form-control" placeholder="{{ __('adminstaticword.Actual') }} {{ __('adminstaticword.Capacity') }}" name="actualCapacity" @if(!empty($row->c7)) value="{{$row->c7}}" @else value="{{old('c7')}}" @endif required />
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Contact') }} {{ __('adminstaticword.Person') }} </label>
                <input type="text" id="c8" class="form-control" placeholder="{{ __('adminstaticword.Contact') }} {{ __('adminstaticword.Person') }}" name="contactPerson" @if(!empty($row->c8)) value="{{$row->c8}}" @else value="{{old('c8')}}" @endif />
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Phone') }}</label>
                <input type="text" id="c9" class="form-control" placeholder="{{ __('adminstaticword.Phone') }}" pattern="[0-9]*" oninput="this.value = this.value.replace(/\D/g, '').substring(0, 10)" maxlength="10" name="contactNumber" @if(!empty($row->c9)) value="{{$row->c9}}" @else value="{{old('c9')}}" @endif />
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Altenative') }} {{ __('adminstaticword.Phone') }}</label>
                <input type="text" id="c12" class="form-control" placeholder="{{ __('adminstaticword.Altenative') }} {{ __('adminstaticword.Phone') }}" pattern="[0-9]*" oninput="this.value = this.value.replace(/\D/g, '').substring(0, 10)" maxlength="10" name="contactAlternativePhone" @if(!empty($row->c12)) value="{{$row->c12}}" @else value="{{old('c12')}}" @endif />
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Email') }}</label>
                <input type="email" id="c10" class="form-control" placeholder="{{ __('adminstaticword.Email') }} " name="contactEmail" @if(!empty($row->c10)) value="{{$row->c10}}" @else value="{{old('c10')}}" @endif />
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Altenative') }} {{ __('adminstaticword.Email') }}</label>
                <input type="email" id="c11" class="form-control" placeholder="{{ __('adminstaticword.Altenative') }} {{ __('adminstaticword.Email') }}" name="contactAlternativeEmail" @if(!empty($row->c11)) value="{{$row->c11}}" @else value="{{old('c11')}}" @endif />
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">Camera</label>
                <select id="c13" name="cameraErpId" class="form-select select2" data-placeholder="{{ __('adminstaticword.Select') }} Camera">
                  <option value="">{{ __('adminstaticword.Select') }} Camera</option>
                  @foreach ($camera_data as $val)
                    <option value="{{ $val->erp_id }}" {{(isset($row) && ($row->c13 == $val->erp_id)) ? 'selected="selected"' : ''}}>{{ $val->name }}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">RFID</label>
                <select id="c14" name="rfidErpId" class="form-select select2 " data-placeholder="{{ __('adminstaticword.Select') }} RFID">
                  <option value="">{{ __('adminstaticword.Select') }} RFID</option>
                  @foreach ($rfid_data as $rf_val)
                    <option value="{{ $rf_val->erp_id }}" {{(isset($row) && ($row->c14==$rf_val->erp_id)) ? 'selected="selected"' : ''}}>{{ $rf_val->name }}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <hr class="mt-0" />
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Country') }}</label>
                <select id="c15" name="country_id" class="form-select select2 copy-same country-state-city" data-next-url="{{ url('country/dropdown') }}" data-next-id="state_id" data-copy-id="#rcountry_id" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }}" >
                  <option value="">{{ __('adminstaticword.Select') }}</option>
                  @foreach ($countries as $coun)
                    <option value="{{ $coun->id }}" {{(isset($row) && $row->c15 == $coun->id) ? 'selected' : ''}}>{{ $coun->nicename }}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.State') }}</label>
                <select id="c16" name="state_id" class="form-select select2 copy-same country-state-city" data-next-url="{{ url('country/gcity') }}" data-next-id="city_id" data-copy-id="#rstate_id" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }}" >
                  <option value="">{{ __('adminstaticword.Select') }}</option>
                  @foreach ($states as $s)
                  <option value="{{ $s->state_id}}" {{(isset($row) && ($row->c16==$s->state_id)) ? 'selected="selected"' : ''}}>{{ $s->name}}</option>
                  @endforeach
                </select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.City') }}</label>
                <select id="c17" name="city_id" class="form-select select2 copy-same" data-copy-id="#rcity_id" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }}" >
                  <option value="">{{ __('adminstaticword.Select') }}</option>
                  @if(isset($row))
                  @foreach ($cities as $c)
                    <option value="{{ $c->id }}" {{(isset($row) && ($row->c17==$c->id)) ? 'selected="selected"' : ''}}>{{ $c->name }}</option>
                  @endforeach
                  @endif
                </select>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Pin') }}</label>
                <input type="text" pattern="[0-9]*" oninput="this.value = this.value.replace(/\D/g, '').substring(0, 6)" maxlength="6" id="c19" class="form-control" placeholder="{{ __('adminstaticword.Pin') }}" name="pincode" @if(!empty($row->c19)) value="{{$row->c19}}" @else value="{{old('c19')}}" @endif />
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group mb-3">
                <label class="form-label" for="Address">{{ __('adminstaticword.Address') }}</label>
                <textarea rows="3" class="form-control copy-same" data-copy-id="#raddress" placeholder="Please provide a address" id="c18" name="address" maxlength="255" >@if(!empty($row->c18)) {{$row->c18}} @endif</textarea>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-12">
        <button class="btn btn-primary mt-3 waves-effect waves-light float-end" type="submit" name="create_routine" value="save">
          Save
        </button>    
        <a href="{{ $route_list }}" class="btn btn-label-primary waves-effect me-2 mt-3 float-end">Cancel</a>
      </div>
    </form>
  </div>
</div>

@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/venue_api.js?v=".time())}}'></script>
@endsection