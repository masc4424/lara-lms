<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-3 mb-3">
      <h5 class="card-header">{{__('adminstaticword.Settings')}}</h5>
    </div>
  </div>
</div>

<form id="validation-form" class="row g-1" method="post">
  {{ csrf_field() }}
  <div class="col-md-8">
    <div class="card">
      <div class="card-body">
        <div class="row">
          <div class="col-md-9">
            <div class="form-group mb-2">
              <label for="status" class="form-label">{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Status') }}</label>
            </div>
          </div>
          <div class="col-md-3">
            <a href="javascript:void(0);" class="form-group mb-3 float-end change-status" data-id="{{$row->id}}" data-inverse-status="{{($row->is_active=='n' ? 'y' : 'n')}}">
              @if($row->is_active == 'y')
              <span class="badge bg-label-success">{{ __('adminstaticword.Published') }}</span>
              @else
              <span class="badge bg-label-danger">{{ __('adminstaticword.Unpublished') }}</span>
              @endif
            </a>
          </div>
        </div>
        <div class="row">
          <div class="col-md-12">
            <div class="form-group mb-2">
              <label for="title" class="form-label">{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Title') }} <span class="text-danger">*</span></label>
              <input type="text" id="title" name="title" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} a {{ __('adminstaticword.course') }} {{ __('adminstaticword.title') }}" value="{{isset($row) ? $row->title : ''}}">
            </div>
          </div>
          <div class="col-md-12">
            <div class="form-group mb-2">
              <label class="form-label" for="detail">{{ __('adminstaticword.Description') }}</label>
              <textarea rows="3" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Description') }}"  name="short_detail">@if(!empty($row->short_detail)) {{$row->short_detail}} @endif</textarea>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col mb-3">
            <div class="form-group">
              <label for="course_code" class="form-label">{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Code') }} <span class="text-danger">*</span></label>
              <input type="text" id="course_code" name="course_code" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.course') }} {{ __('adminstaticword.code') }}" value="{{isset($row) ? $row->course_code : ''}}" disabled>
            </div>
          </div>
          <div class="col mb-3">
            <div class="form-group">
              <label for="course_credits" class="form-label">{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Credits') }} <span class="text-danger">*</span></label>
              <input type="text" id="course_credits" name="course_credits" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.course') }} {{ __('adminstaticword.credits') }}" value="{{isset($row) ? $row->course_credits : ''}}">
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
                      <select id="academic_group_id" name="academic_group_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.agroup') }}">
                        <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.agroup') }}</option>
                        @foreach($academic_structure_group as $group)
                        <option value="{{$group->academic_group_id}}" {{(isset($row) && ($group->academic_group_id==$row->academic_group_id)) ? 'selected="selected"' : ''}}>{{$group->name}}</option>
                        @endforeach
                      </select>
                    </div>
                  </div>
                  <div class="col-md-6 mb-2">
                    <label for="dobBackdrop" class="form-label">{{ __('adminstaticword.Level') }} <span class="text-danger">*</span></label>
                    <div class="form-group">
                      <select id="academic_struct_id" name="academic_struct_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} a {{ __('adminstaticword.level') }}">
                        <option value="">{{ __('adminstaticword.Select') }} a {{ __('adminstaticword.level') }}</option>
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
            <label for="emailBackdrop" class="form-label">{{ __('adminstaticword.Template') }} <span class="text-danger">*</span></label>
            <div class="form-group mb-2">
              <select id="course_template_header_id" name="course_template_header_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.atemplate') }}" disabled>
                <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.atemplate') }}</option>
                @foreach($templates as $template)
                <option value="{{$template->course_template_header_id}}" {{(isset($row) && ($template->course_template_header_id==$row->course_template_header_id)) ? 'selected="selected"' : ''}}>{{$template->name}}</option>
                @endforeach
              </select>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-12">
      <button class="btn btn-primary mt-3 waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#pricingModal">
      {{ __('adminstaticword.Save') }}
      </button>
      <button class="btn btn-label-secondary cancel-subscription me-2 mt-3 waves-effect float-end">{{ __('adminstaticword.Cancel') }}</button>
    </div>
  </div>
  <div class="col-md-4">
  </div>
</form>