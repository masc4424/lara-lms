<div class="row">
  <div class="col-md-6">
    <div class="form-group mb-3">
      <label class="form-label" for="formValidationName">{{ __('adminstaticword.Title') }}  <span class="text-danger">*</span></label>
      <input type="text" id="name" class="form-control" maxlength="128" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Title') }}" name="name" @if(!empty($row->name)) value="{{$row->name}}" @endif />
    </div>
  </div>
  <div class="col-md-6">
    <div class="form-group mb-3">
      <label class="form-label" for="formValidationName">{{ __('adminstaticword.Nick') }} {{ __('adminstaticword.Name') }} </label>
      <input type="text" id="naick_name" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Nick') }} {{ __('adminstaticword.Name') }}" name="naick_name" @if(!empty($row->naick_name)) value="{{$row->naick_name}}" @endif />
    </div>
  </div>
  <div class="col-md-6">
    <div class="form-group mb-3">
      <label class="form-label" for="formValidationName">{{ __('adminstaticword.SemesterType') }}  <span class="text-danger">*</span></label>
      <div class="form-group">
        <select id="semester_type_id" name="semester_type_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.SemesterType') }}" >
          <option value="">Select {{ __('adminstaticword.SemesterType') }}</option>
          @foreach($examination_name_list as $key=>$value)
          <option value="{{$value->semester_type_id}}" {{(isset($row) && ($value->semester_type_id==$row->semester_type_id)) ? 'selected="selected"' : ''}}> {{$value->name}}</option>
          @endforeach
        </select>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="form-group mb-3">
      <label class="form-label" for="formValidationName">{{ __('adminstaticword.Promote') }} {{ __('adminstaticword.From') }} </label>
      <div class="form-group">
        <select id="promote_from_id" name="promote_from_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Promote') }} {{ __('adminstaticword.From') }}" >
          <option value="">Select {{ __('adminstaticword.Promote') }} {{ __('adminstaticword.From') }}</option>
          @if(isset($semester))
            @foreach($semester as $key=>$value)
              <option value="{{$value->program_id}}" {{(isset($row) && ($value->program_id==$row->promote_from_id)) ? 'selected="selected"' : ''}}> {{$value->name}}</option>
            @endforeach
          @endif
        </select>
      </div>
    </div>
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