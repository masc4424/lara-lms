@switch($type)
@case('course')
              <div id="repeater_course">
                <div data-repeater-list="items_course">
                  <div data-repeater-item>
                    <div class="row custom-option mt-3">
                            <div class="col-md-4">
                              <div class="form-group mb-3">
                                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Term') }}<span class="text-danger">*</span></label>
                                <select class="form-select select2" data-allow-clear="true" data-placeholder="Select" required>
                                  <option value="">Select</option>
                                 
                                </select>
                              </div>
                            </div>
                            <div class="col-md-8">
                              <div class="form-group mb-3">
                                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Course') }}<span class="text-danger">*</span></label>
                                <select class="form-select select2" data-allow-clear="true" data-placeholder="Select" required>
                                  <option value="">Select</option>
                                 
                                </select>
                              </div>
                            </div>                
                    </div>
                  </div>
                </div>
                <button type="button" class="btn btn-link mt-3" data-repeater-create><i class="ti ti-plus me-1"></i><span class="align-middle">{{ __("adminstaticword.Add") }} {{ __("adminstaticword.Term") }}</span></button>
              </div>
@break
@case('program')
              <div class="row custom-option">
                <div class="col-md-12">
                  <div class="form-group mb-3">
                    <label class="form-label" for="formValidationName">{{ __('adminstaticword.Semester') }}<span class="text-danger">*</span></label>
                    <div class="select2-primary">
                    <select class="form-select select2" data-placeholder="Select" required multiple>
                      <option value="">Select Program</option>
                        @foreach($program_list as $key=>$value)
                          <option value="{{$value->program_id}}" {{request()->program_id == $value->program_id ? 'selected' : ''}}>{{$value->name}}</option>
                        @endforeach
                     
                    </select>
                  </div>
                  </div>
                </div>
              </div>
@break
@case('account')
              <div id="repeater_account">
                <div data-repeater-list="items_account">
                  <div data-repeater-item>
                    <div class="row custom-option mt-3">
                      <div class="col-md-4">
                        <div class="form-group mb-3">
                          <label class="form-label" for="formValidationName">{{ __('adminstaticword.Account') }}<span class="text-danger">*</span></label>
                          <select class="form-select select2" data-allow-clear="true" data-placeholder="Select" required>
                            <option value="">Select</option>
                           
                          </select>
                        </div>
                      </div>
                      <div class="col-md-8">
                        <div class="form-group mb-3">
                          <label class="form-label" for="formValidationName">{{ __('adminstaticword.Sub') }} {{ __('adminstaticword.Account') }}<span class="text-danger">*</span></label>
                          <select class="form-select select2" data-allow-clear="true" data-placeholder="Select" required>
                            <option value="">Select</option>
                           
                          </select>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <button type="button" class="btn btn-link mt-3" data-repeater-create><i class="ti ti-plus me-1"></i><span class="align-middle">{{ __("adminstaticword.Add") }} {{ __("adminstaticword.Account") }}</span></button>
              </div>
    @break
@default
              <div class="row custom-option">
                <div class="col-md-12">
                  <div class="form-group mb-3">
                    <label class="form-label" for="formValidationName">{{ __('adminstaticword.Email') }}<span class="text-danger">*</span></label>
                    <div class="select2-primary">
                    <select class="form-select select2" data-placeholder="Select" required multiple>
                      <option value="">Select</option>
                        
                     
                    </select>
                  </div>
                  </div>
                </div>
              </div>
@endswitch