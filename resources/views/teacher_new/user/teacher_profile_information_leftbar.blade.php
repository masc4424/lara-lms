<div class="card mb-4">
  <div class="card-body">

    <div class="info-container">
      <small class="d-block pt-0 fw-normal text-uppercase text-muted my-3">ABOUT</small>
        <ul class="list-unstyled">
          <li class="mb-3">
            <span class="fw-medium me-2"><i class="tf-icons ti ti-user ti-xs me-1"></i> Full {{ __('adminstaticword.Name') }}:</span>
            <span>{{$row->full_name}}</span>
          </li>

          <li class="mb-3">
            <span class="fw-medium me-2"><i class="ti ti-checkup-list me-1"></i> {{ __('adminstaticword.DOB') }}:</span>
            <span>{{date('d-M-Y',strtotime($row->dob))}}</span>
          </li>

          <li class="mb-3">
            <span class="fw-medium me-2"><i class="ti ti-check me-1"></i> {{ ($row->user_type == 's') ? __('adminstaticword.rollNo') : __('adminstaticword.EmployeeId') }}:</span>
            <span>  
                {{ ($row->employee_id ? $row->employee_id : 'N/A') }}</span>
          </li>

          <li class="mb-3">
            <span class="fw-medium me-2"><i class="ti ti-crown text-heading"></i> {{ __('adminstaticword.Role') }}:</span>
            <span>  
                {{ $roles }}</span>
          </li>

          <li class="mb-3">
            <span class="fw-medium me-2"><i class="ti ti-flag text-heading"></i> {{ __('adminstaticword.Country') }}:</span>
            <span>{{$row->country_name ? $row->country_name : 'N/A'}}</span>
          </li>
          <li class="mb-3">
            <span class="fw-medium me-2"><i class="ti ti-check text-heading"></i> {{ __('adminstaticword.Status') }}:</span>
            @if($row->status)
            <span class="badge bg-label-success">{{ __('adminstaticword.Active') }}</span>
            @else
            <span class="badge bg-label-danger">{{ __('adminstaticword.Deactive') }}</span>
            @endif
          </li>
        </ul>

        <small class="d-block pt-3 fw-normal text-uppercase text-muted my-3">CONTACTS</small>
        <ul class="list-unstyled">
          <li class="mb-3">
            <span class="fw-medium me-2"><i class="ti ti-phone-call"></i> {{ __('adminstaticword.Contact') }}:</span>
            <span>{{$row->mobile ? $row->mobile : 'N/A'}}</span>
          </li>

          <li class="mb-3">
            <span class="fw-medium me-2"><i class="ti ti-mail"></i> {{ __('adminstaticword.Email') }}:</span>
            <span>{{$row->email}}</span>
          </li>
      </ul>
    </div>
    
  </div>
</div>