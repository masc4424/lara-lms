
<div class="row">    
    <ul class="list-group">
      <li class="list-group-item d-flex justify-content-between flex-column">
        <div class="row">

          <input type="hidden" name="course_student_id" value="{{$course_student_id}}">

            <div class="col-md-12 mb-2">
              <label class="form-label" for="formValidationName"> {{ __("adminstaticword.Select") }} {{ __("adminstaticword.Group") }} <span class="text-danger">*</span> </label>
              <div class="form-group">
                <select id="group_id" name="group_id" class="form-select" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Type') }}" required>
                  <option value="">{{ __("adminstaticword.Select") }} {{ __("adminstaticword.Group") }}</option>
                  
                  @foreach($groups as $group)
                    <option value="{{$group->group_id}}" >{{ $group->name }}</option>
                  @endforeach
                </select>
              </div>
            </div>            
        </div>
        
      </li>
    </ul>
</div>