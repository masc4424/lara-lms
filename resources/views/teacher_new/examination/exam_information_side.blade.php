<div class="offcanvas-header pb-0">
  <h5 id="offcanvasEndLabel" class="offcanvas-title fw-bold fs-4">{{ $slot->slot_name ?? 'Slot Info' }}</h5>
  <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
</div>

<div class="offcanvas-body mx-0 flex-grow-0">
  @if($slot)
  <div>
    <div class="mb-4">
      <h5 class="fw-bold mb-2">Slot Details</h6>
      <div class="row">
        <div class="col-6 mb-2">
          <div class="text-muted small">Duration</div>
          <div class="fw-semibold">{{$slot->exam_configuration_duration}} min</div>
        </div>
        <div class="col-6 mb-2">
          <div class="text-muted small">Exams</div>
          <div class="fw-semibold">{{$slot->total_examinations}}</div>
        </div>
        <div class="col-6 mb-2">
          <div class="text-muted small">Instruction Page Time</div>
          <div class="fw-semibold">{{ $slot->instruction_page_duration }} min</div>
        </div>
        <div class="col-6 mb-2">
          <div class="text-muted small">Answer Upload Time</div>
          <div class="fw-semibold">{{ $slot->ans_sheet_upload_duration }} min</div>
        </div>
      </div>
    </div>

    <div class="mb-2">
      <h5 class="fw-bold mb-4">Invigilator Details</h6>
      <div class="row align-items-center">
        <div class="col-6">
          <div class="d-flex align-items-center gap-2">
            @if(!empty($slot->user_img) && App\Helpers\ImageHelper::file_exists_check('profile_img/'.$slot->user_img))
              <img src="{{ AWS_PATH_SHOW }}/profile_img/{{ $slot->user_img }}" alt="user-avatar" class="rounded-circle" width="32" height="32">
            @else
              <img src="https://ui-avatars.com/api/?name={{ urlencode($slot->invigilator_full_name) }}&background=random&size=32" 
                  alt="Avatar" 
                  class="rounded-circle" width="32" height="32">
            @endif
            <div>
              <div class="text-muted small mb-0">Invigilator Name</div>
              <div class="fw-semibold">{{ $slot->invigilator_full_name }}</div>
              <div class="text-muted small">{{ $slot->user_email }}</div>
            </div>
          </div>
        </div>
        <div class="col-6">
          <div class="text-muted small">Student Assigned</div>
          <div class="fw-semibold">{{ $slot->total_students }}</div>
        </div>
      </div>
    </div>
  </div>
  @else
  <div class="p-4">
    <p class="text-muted">No exam slot found for the selected invigilator.</p>
  </div>
  @endif
</div>
