
@if(isset($academic_structure_group) && count($academic_structure_group) == 0)
{{--<div class="alert-warning alert-dismissible" role="alert">!--}}
<span class="text-danger">
  * Before create new term , you have to add <a href="{{route('academic_structure.group.index')}}">Academic Structure</a>.
</span>
{{--</div>!--}}
@endif
<div class="row">
  <div class="col-md-6">
    <div class="col mb-3">
      <div class="form-group">
        <label for="term_name" class="form-label">{{ __('adminstaticword.Title') }} <span class="text-danger">*</span></label>
        <input type="text" id="term_name" name="term_name" class="form-control" placeholder="Enter the title for the term" value="{{isset($row) ? $row->term_name : ''}}" maxlength="50">
      </div>
    </div>
  </div>

  <div class="col-md-6">
    <div class="form-group mb-3">
      <label class="form-label" for="formValidationName">{{ __('adminstaticword.Semester') }} {{__('Type')}} <span class="text-danger">*</span></label>
      <div class="form-group">
        <select id="semester_type_id" name="semester_type_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Semester') }} {{__('Type')}}" >
          <option value="">Select {{ __('adminstaticword.Semester') }} {{__('Type')}}</option>

          @foreach($examination_name_list as $key=>$value)

          <option value="{{$value->semester_type_id}}" {{(isset($row) && ($value->semester_type_id==$row->semester_type_id)) ? 'selected="selected"' : ''}}> {{$value->name}}</option>
          @endforeach
         
        </select>
      </div>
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
<div class="row g-2">
  <div class="col mb-0">
    <label for="start_date" class="form-label">{{ __('adminstaticword.Term') }} {{ __('adminstaticword.StartsOn') }} <span class="text-danger">*</span></label>
    <div class="form-group">
      <div class="input-group datepicker has-end-datepicker" id="datepickerStart" data-enddatepicker=".end-datepicker">
        <input type="text" id="start_date" name="start_date" class="form-control" placeholder="DD-MM-YYYY" value="{{isset($row) ? date('d-m-Y', strtotime($row->start_date)) : ''}}" autocomplete="off" data-input>
        <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
      </div>
    </div>
  </div>
  <div class="col mb-0">
    <label for="end_date" class="form-label">{{ __('adminstaticword.Term') }} {{ __('adminstaticword.EndsOn') }} <span class="text-danger">*</span></label>
    <div class="form-group">
      <div class="input-group datepicker end-datepicker" id="datepickerEnd">
        <input type="text" id="end_date" name="end_date" class="form-control datepicker" placeholder="DD-MM-YYYY" value="{{isset($row) ? date('d-m-Y', strtotime($row->end_date)) : ''}}" autocomplete="off" data-input>
        <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
      </div>
    </div>
  </div>
</div>