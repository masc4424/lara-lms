<div class="row">
  <div class="col-md-12">
    <div class="form-group mb-3">
      <label class="form-label" for="formValidationName">{{ __('adminstaticword.Role') }} {{ __('adminstaticword.name') }} <span class="text-danger">*</span></label>
      <input type="text" id="role_name" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Role') }} {{ __('adminstaticword.name') }}" name="role_name" maxlength="32"/>
    </div>
  </div>
  <div class="col-md-12">
    <div class="form-group mb-3">
      <label class="form-label" for="detail">{{ __('adminstaticword.Description') }}</label>
      <textarea rows="3" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Description') }}" name="detail" maxlength="128"></textarea>
    </div>
  </div>
  <div class="col-md-12">
    <div class="form-group mb-3">
      <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="role_specific_user" id="inlineRadio1" value="1" checked>
        <label class="form-check-label" for="inlineRadio1">{{ __('adminstaticword.Admin') }} {{ __('adminstaticword.Specific') }}</label>
      </div>
      <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="role_specific_user" id="inlineRadio2" value="2">
        <label class="form-check-label" for="inlineRadio2">{{ __('adminstaticword.Student') }} {{ __('adminstaticword.Specific') }}</label>
      </div>
      <div class="form-check form-check-inline">
        <input class="form-check-input" type="radio" name="role_specific_user" id="inlineRadio3" value="3">
        <label class="form-check-label" for="inlineRadio3">{{ __('adminstaticword.Teacher') }} {{ __('adminstaticword.Specific') }}</label>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="form-group mb-3">
      <label class="form-label" for="detail">Dependency Role</label>  
      <select id="dependency_role" name="dependency_role" class="form-select select2" data-allow-clear="true" data-placeholder="Select a group" >
        <option value="">Select a Role</option>
        @foreach($role_list as $val)
        <option value="{{$val->id}}" >{{$val->role_name}}</option>
        @endforeach
   
      </select>
    </div>
  </div>

  <div class="col-md-6">
    <div class="form-group mb-3">
      <label class="form-label" for="detail">Data Access</label>  
      <select id="show_partial_data" name="show_partial_data" class="form-select select2" data-allow-clear="true" data-placeholder="Select a group" >
        <option value="y" selected>Partial</option>
        <option value="n">Full</option>
       
   
      </select>
    </div>
  </div>


</div>