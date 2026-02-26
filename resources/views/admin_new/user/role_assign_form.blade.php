<input type="hidden" value="{{$user_id}}" name="user_id" >
<div class="row">
  <div class="col mb-3">
    <label for="account" class="form-label">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Account') }}</label>
    <ul class="list-group">
      <li class="list-group-item d-flex justify-content-between flex-column">
        <div class="row">

          <div class="col-md-6 mb-2">
            <label for="emailBackdrop" class="form-label">{{ __('adminstaticword.Academic') }} {{ __('adminstaticword.Structure') }} <span class="text-danger">*</span></label>
            <div class="form-group">
              <select id="academic_group_id" name="academic_group_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} a group" required>
                <option value="">{{ __('adminstaticword.Select') }} a group</option>
                @foreach($academic_structure_group as $group)
                <option value="{{$group->academic_group_id}}" {{(isset($row) && ($group->academic_group_id==$row->academic_group_id)) ? 'selected="selected"' : ''}}>{{$group->name}}</option>
                @endforeach
              </select>
            </div>
          </div>

          <div class="col-md-6 mb-2">
            <label for="dobBackdrop" class="form-label">{{ __('adminstaticword.Level') }} <span class="text-danger">*</span></label>
            <div class="form-group">
              <select id="academic_struct_id" name="academic_struct_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} a level" required>
                <option value="">{{ __('adminstaticword.Select') }} a level</option>
                @if(isset($row) && $row->academic_struct_id)
                @foreach($academic_structure as $struct)
                  <option value="{{$struct->academic_struct_id}}" {{($row->academic_struct_id == $struct->academic_struct_id) ? 'selected="selected"' : ''}}>{{$struct->struct_name}}</option>
                @endforeach
                @endif
              </select>
            </div>
          </div>

          <div class="col-md-6 mb-2">
            <label for="dobBackdrop" class="form-label">{{ __('adminstaticword.SelectRole') }} <span class="text-danger">*</span></label>
            <div class="form-group">
                <select id="role_id" name="role_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.SelectRole') }}" required>
                    <option value="">{{ __('adminstaticword.SelectRole') }}</option>

                    @php $selected_role = isset($row->role_id) ? $row->role_id : old('role_id'); @endphp

                    @foreach($role as $key=>$value)
                    <option value="{{$value->id}}" {{ $value->id == $selected_role  ? 'selected' : ''}}>{{$value->name}}</option>
                    @endforeach
                </select>
            </div>
          </div>



        </div>

      </li>
    </ul>
  </div>
</div>
