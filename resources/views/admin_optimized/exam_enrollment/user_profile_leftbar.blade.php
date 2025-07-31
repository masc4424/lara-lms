<div class="card mb-4">
  <div class="card-body">
    <div class="customer-avatar-section">
      <div class="d-flex align-items-center flex-column">
        @if(!empty($user->user_img) && App\Helpers\ImageHelper::file_exists_check('profile_img/'.$user->user_img))
          <img src="{{AWS_PATH_SHOW}}/profile_img/{{$user->user_img}}" alt="user-avatar" class="d-block w-px-100 h-px-100 rounded" id="uploadedAvatar">
        @else
        @php
          $full_name = $user->full_name;
        @endphp
          {!! default_user_profile_image($full_name,'w-px-100 h-px-100','uploadedAvatar') !!}
        @endif    
          <div class="customer-info text-center">
            <h4 class="mb-1">{{$user->full_name}}</h4>       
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
    <p class="mb-0 fw-medium">{{$user->program_name}}</p>
    <small>{{$user->semester_name}}</small>
  </div>
</div>
      <div class="d-flex align-items-center gap-2 mb-3">
  <div class="avatar">
    <div class="avatar-initial rounded bg-label-primary">
      <i class="ti ti-briefcase ti-md"></i>
    </div>
  </div>
  <div class="gap-0 d-flex flex-column user-profile-details">
    <p class="mb-0 fw-medium">{{$user->account_name}}</p>
    <small>Student</small>
  </div>
</div>
    </div>
    <div class="info-container">
      @php
        $firstCourse = $courses->first();
      @endphp
      @if($firstCourse)

        <ul class="list-unstyled">
          <li class="mb-3">
            <span class="fw-medium me-2 text-secondary">Exam Type</span>
            <span>{{$firstCourse->exam_type}}</span>
          </li>
          <li class="mb-3">
            <span class="fw-medium me-2 text-secondary">Term</span>
            <span>{{$firstCourse->term}}</span>
          </li>
          <li class="mb-3">
            <span class="fw-medium me-2 text-secondary">Start Date</span>
            <span>{{ \Carbon\Carbon::parse($firstCourse->start_date)->format('d-m-Y') }}</span>
          </li>
          <li class="mb-3">
            <span class="fw-medium me-2 text-secondary">End Date</span>
            <span>{{ \Carbon\Carbon::parse($firstCourse->end_date)->format('d-m-Y') }}</span>
          </li>
          {{-- <li class="mb-3">
            <span class="fw-medium me-2 text-secondary">Status</span>
            <span class="badge bg-label-info">In Progress</span>
          </li> --}}
          @php
            $badgeClass = match (strtolower($application_status)) {
                'p' => 'secondary', // Incomplete
                'sa' => 'warning',  // Approval Pending
                'wp'=> 'info',      // Approved
                'c' => 'success',   // Payment Success
                'r' => 'danger',    //Rejected
                default => 'secondary',
            };

            $statusName = match (strtolower($application_status)) {
                'p' => 'Incomplete',
                'sa' => 'Approval Pending',
                'wp'=> 'Approved',
                'c' => 'Payment Success',
                'r' => 'Rejected',
                default => 'Incomplete',
            };
          @endphp

          <li class="mb-3">
            <span class="fw-medium me-2 text-secondary">Status</span>
            <span class="badge bg-label-{{ $badgeClass }}">{{ $statusName }}</span>
          </li>

        </ul>
      @endif
    </div>
  </div>
</div>