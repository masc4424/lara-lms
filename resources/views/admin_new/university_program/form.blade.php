<div class="row">
  <div class="col-md-12">
    <div class="form-group mb-3">
      <label class="form-label" for="formValidationName">{{ __('adminstaticword.Title') }}  <span class="text-danger">*</span></label>
      <input type="text" id="name" class="form-control" maxlength="150" required placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Title') }}" name="name" @if(!empty($row->name)) value="{{$row->name}}" @endif />
    </div>
  </div>
</div>






<div class="row">
  <div class="col-md-6 mb-2">
    <label for="dobBackdrop" class="form-label">{{ __('adminstaticword.Department') }} <span class="text-danger">*</span></label>
    <div class="form-group">
      <select id="department_id" name="department_id" class="form-select select2 required" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Department') }}">
        <option value="">Select {{ __('adminstaticword.Department') }}</option>
        @if(isset($department))
        @foreach($department as $value)
          <option value="{{$value->department_id}}"{{(isset($row) && ($value->department_id==$row->academic_struct_id)) ? 'selected="selected"' : ''}}>{{$value->department_name}}</option>
        @endforeach
        @endif
      </select>
    </div>
  </div>
  
  <div class="col-md-6">
    <div class="form-group mb-3">
      <label class="form-label" for="formValidationName">{{ __('adminstaticword.Program') }} {{ __('adminstaticword.ID') }} <span class="text-danger">*</span></label>
      <input type="text" id="code" class="form-control" maxlength="150" required placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Program') }} {{ __('adminstaticword.ID') }}" name="code" @if(!empty($row->code)) value="{{$row->code}}" @endif />
    </div>
  </div>

 
</div>



<div class="row">

  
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
      <label class="form-label" for="formValidationName">{{ __('adminstaticword.Degree') }}  <span class="text-danger">*</span></label>
      <div class="form-group">
        <select id="degree_type_id" name="degree_type_id" class="form-select select2 required" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Degree') }}" >
          <option value="">Select {{ __('adminstaticword.Degree') }}</option>
          @foreach($degree_types as $value)
          <option value="{{$value->degree_type_id}}" {{(isset($row) && ($value->degree_type_id==$row->degree_type_id)) ? 'selected="selected"' : ''}}>{{$value->name}}</option>
          @endforeach
        </select>
      </div>
    </div>
  </div>

</div>

<div class="row">
   <div class="col-md-6">
    <div class="form-group mb-3">
      <label class="form-label" for="formValidationName">{{ __('adminstaticword.Duration') }}  <span class="text-danger">*</span></label>

        <select id="program_id" name="program_id" class="form-select select2 required" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Duration') }}" >
          <option value="">Select {{ __('adminstaticword.Duration') }}</option>
          @foreach($duration as $value)
          <option value="{{$value->program_id}}" {{(isset($row) && ($value->program_id==$row->duration)) ? 'selected="selected"' : ''}}>{{$value->name}}</option>
          @endforeach
        </select>


    </div>
  </div>
</div>

<div class="col-md-12">
  <div class="form-group mb-3">
    <label class="form-label" for="detail">{{ __('adminstaticword.Description') }}</label>
    <textarea rows="3" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Description') }}"  name="description">@if(!empty($row->description)) {{$row->description}} @endif</textarea>
  </div>
</div>

