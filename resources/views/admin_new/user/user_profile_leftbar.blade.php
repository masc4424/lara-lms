<div class="card mb-4">
  <div class="card-body">
    <div class="customer-avatar-section">
      <div class="d-flex align-items-center flex-column">
        @if(!empty($row->user_img) && App\Helpers\ImageHelper::file_exists_check('profile_img/'.$row->user_img))
          <img src="{{App\Helpers\ImageHelper::file_get_path('profile_img/'.$row->user_img)}}" alt="user-avatar" class="d-block w-px-100 h-px-100 rounded" id="uploadedAvatar">
        @else
          {!! default_user_profile_image($row->short_name,'w-px-100 h-px-100','uploadedAvatar') !!}
        @endif
        <div class="customer-info text-center">
          <h4 class="mb-1">{{$row->full_name}}</h4>
          <small>
              {{ ($row->user_type == 's') ? __('adminstaticword.rollNo') : __('adminstaticword.EmployeeId') }} :  
              {{ ($row->user_type == 's') ? ($row->identification_number ? $row->identification_number : 'N/A') : ($row->employee_id ? $row->employee_id : 'N/A') }}
          </small>        
        </div>
      </div>
    </div>
    <div class="flex-wrap my-4">
      @if($row->user_type=='s')
      <div class="d-flex align-items-center gap-2 mb-3">
        <div class="avatar">
          <div class="avatar-initial rounded bg-label-primary">
            <i class="ti ti-stack-2 ti-md"></i>
          </div>
        </div>
        <div class="gap-0 d-flex flex-column user-profile-details">
          <p class="mb-0 fw-medium">{{$row->program_name}}</p>
          <small>{{$row->semester_name}}</small>
        </div>
      </div>
      @endif
      <div class="d-flex align-items-center gap-2 mb-3">
        <div class="avatar">
          <div class="avatar-initial rounded bg-label-primary">
            <i class="ti ti-briefcase ti-md"></i>
          </div>
        </div>
        <div class="gap-0 d-flex flex-column user-profile-details">
          <p class="mb-0 fw-medium"> {{ ($row->suppot_user_type=='c') ? __('adminstaticword.Client') : $row->account_name}}</p>
          <small>{{ ($row->suppot_user_type=='c') ? __('adminstaticword.Administrator') : $roles}}</small>
        </div>
      </div>
    </div>

    <div class="info-container">
      <small class="d-block pt-4 border-top fw-normal text-uppercase text-muted my-3">DETAILS</small>
      <ul class="list-unstyled">
        <!-- <li class="mb-3">
          <span class="fw-medium me-2">{{ __('adminstaticword.Name') }}:</span>
          <span>{{$row->full_name}}</span>
        </li> -->
        <li class="mb-3">
          <span class="fw-medium me-2">{{ __('adminstaticword.Email') }}:</span>
          <span>{{$row->email}}</span>
        </li>
        <li class="mb-3">
          <span class="fw-medium me-2">{{ __('adminstaticword.Status') }}:</span>
          @if($row->status)
          <span class="badge bg-label-success">{{ __('adminstaticword.Active') }}</span>
          @else
          <span class="badge bg-label-danger">{{ __('adminstaticword.Deactive') }}</span>
          @endif
        </li>
        <li class="mb-3">
          <span class="fw-medium me-2">{{ __('adminstaticword.DOB') }}:</span>
          <span>{{date('d-M-Y',strtotime($row->dob))}}</span>
        </li>
        <li class="mb-3">
          <span class="fw-medium me-2">{{ __('adminstaticword.Contact') }}:</span>
          <span>{{$row->mobile ? $row->mobile : 'N/A'}}</span>
        </li>
        <li class="mb-3">
          <span class="fw-medium me-2">{{ __('adminstaticword.Country') }}:</span>
          <span>{{$row->country_name ? $row->country_name : 'N/A'}}</span>
        </li>
      </ul>
      <div class="d-flex justify-content-center">
        <a href="{{$route_edit}}" class="btn btn-primary me-3 waves-effect waves-light">{{ __('adminstaticword.Edit') }}</a>
      </div>
    </div>
  </div>
</div>