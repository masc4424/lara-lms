<div class="card mb-4">
  <div class="card-body">
    <div class="customer-avatar-section">
      <div class="d-flex align-items-center flex-column">
        {{-- @if(!empty($row->user_img) && App\Helpers\ImageHelper::file_exists_check('profile_img/'.$row->user_img))
          <img src="{{AWS_PATH_SHOW}}/profile_img/{{$row->user_img}}" alt="user-avatar" class="d-block w-px-100 h-px-100 rounded" id="uploadedAvatar">
        @else --}}
        @php
          $full_name = 'John Doe';
        @endphp
          {!! default_user_profile_image($full_name,'w-px-100 h-px-100','uploadedAvatar') !!}
        {{-- @endif --}}    
          <div class="customer-info text-center">
            <h4 class="mb-1">John Doe</h4>       
          </div>
      </div>
    </div>
    <div class="flex-wrap my-4">
      <div class="d-flex align-items-center gap-2 mb-3">
  <div class="avatar">
    <div class="avatar-initial rounded bg-label-primary">
      <i class="ti ti-stack-2 ti-md"></i>
    </div>
  </div>
  <div class="gap-0 d-flex flex-column user-profile-details">
    <p class="mb-0 fw-medium">Program Name Here</p>
    <small>Semester II</small>
  </div>
</div>
      <div class="d-flex align-items-center gap-2 mb-3">
  <div class="avatar">
    <div class="avatar-initial rounded bg-label-primary">
      <i class="ti ti-briefcase ti-md"></i>
    </div>
  </div>
  <div class="gap-0 d-flex flex-column user-profile-details">
    <p class="mb-0 fw-medium">Account Name Here</p>
    <small>Student</small>
  </div>
</div>
    </div>
    <div class="info-container">
      <ul class="list-unstyled">
        <li class="mb-3">
          <span class="fw-medium me-2 text-secondary">Exam Type</span>
          <span>Unit Test 5</span>
        </li>
        <li class="mb-3">
          <span class="fw-medium me-2 text-secondary">Term</span>
          <span>Mid Term</span>
        </li>
        <li class="mb-3">
          <span class="fw-medium me-2 text-secondary">Start Date</span>
          <span>04/25/2018</span>
        </li>
        <li class="mb-3">
          <span class="fw-medium me-2 text-secondary">End Date</span>
          <span>04/25/2018</span>
        </li>
        <li class="mb-3">
          <span class="fw-medium me-2 text-secondary">Status</span>
          <span class="badge bg-label-info">In Progress</span>
        </li>
      </ul>
    </div>
  </div>
</div>