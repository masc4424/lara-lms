

<div class="row">

  <div class="col-md-6">
    <div class="form-group mb-3">
      <label class="form-label" for="formValidationName">{{ __('adminstaticword.Award') }} <span class="text-danger">*</span></label>
      <div class="form-group">
        <select id="award_id" name="award_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Award') }}" required>
          <option value="">Select {{ __('adminstaticword.Award') }}</option>
          @foreach($award as $value)
          <option value="{{$value->award_id}}" {{(isset($row) && ($value->award_id==$row->award_id)) ? 'selected="selected"' : ''}}>{{$value->name}}</option>
          @endforeach
        </select>
      </div>
    </div>
  </div>

  <div class="col-md-6">
    <div class="form-group mb-3">
      <label class="form-label" for="formValidationName">{{ __('adminstaticword.Degree_Type') }} </label>
      <div class="form-group">
        <select id="degree_type_id" name="degree_type_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Degree_Type') }}" >
          <option value="">Select {{ __('adminstaticword.Degree_Type') }}</option>
          @foreach($degree_types as $value)
          <option value="{{$value->degree_type_id}}" {{(isset($row) && ($value->degree_type_id==$row->degree_type_id)) ? 'selected="selected"' : ''}}>{{$value->name}}</option>
          @endforeach
        </select>
      </div>
    </div>
  </div>

</div>

<div class="row">
  <div class="col-md-12">
    <div class="form-group mb-3">
      <label class="form-label" for="formValidationName">{{ __('adminstaticword.Title') }}  <span class="text-danger">*</span></label>
      <input type="text" id="name" class="form-control" maxlength="150" required placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Title') }}" name="name" @if(!empty($row->name)) value="{{$row->name}}" @endif />
    </div>
  </div>
</div>


<div class="row">
  <div class="col-md-6">
    <div class="form-group mb-3">
      <label class="form-label" for="formValidationName">{{ __('adminstaticword.Code') }}  <span class="text-danger">*</span></label>
      <input type="text" id="code" class="form-control" maxlength="150" required placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.code') }}" name="code" @if(!empty($row->code)) value="{{$row->code}}" @endif />
    </div>
  </div>

  <div class="col-md-6">
    <div class="form-group mb-3">
      <label class="form-label" for="formValidationName">{{ __('adminstaticword.Duration') }}  <span class="text-danger">*</span></label>
      <input type="text" id="duration" class="form-control" maxlength="150" required placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Duration') }}" name="duration" @if(!empty($row->duration)) value="{{$row->duration}}" @endif />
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
              <select id="academic_group_id" name="academic_group_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select a group" >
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

@if($setting->number_of_specialization_course)
<div class="row">
  <div class="col mb-3">
    <label for="account" class="form-label">{{ __('adminstaticword.Specialization') }}</label>
    <ul class="list-group">
      <li class="list-group-item d-flex justify-content-between flex-column">
        <div class="row">
          @for($i=1; $i<=$setting->number_of_specialization_course; $i++)
          @php $specialization_id = 'specialization_id_'.$i @endphp
          <div class="col-md-6 mb-2">
            <label for="emailBackdrop" class="form-label">{{ __('adminstaticword.Specialization').' '.$i }} </label>
            <div class="form-group">
              <select id="specialization_id_{{$i}}" name="specialization_id_{{$i}}" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Specialization').' '.$i }}" >
                <option value="">Select {{ __('adminstaticword.Specialization').' '.$i }}</option>
                @foreach($specializations as $value)
                <option value="{{$value->specialization_id}}" {{(isset($row) && ($value->specialization_id==$row->$specialization_id)) ? 'selected="selected"' : ''}}>{{$value->name}}</option>
                @endforeach
              </select>
            </div>
          </div>
          @endfor
        </div>
      </li>
    </ul>
  </div>
</div>
@endif
<div class="col-md-12">
  <div class="form-group mb-3">
    <label class="form-label" for="detail">{{ __('adminstaticword.Description') }}</label>
    <textarea rows="3" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Description') }}"  name="description">@if(!empty($row->description)) {{$row->description}} @endif</textarea>
  </div>
</div>

