@foreach($slots as $key => $slot)
  <div class="accordion mb-3" id="examSlotAccordion{{ $key }}">
    <div class="accordion-item">
      <h2 class="accordion-header mb-4" id="headingSlot{{ $key }}">
        <button class="accordion-button px-3 py-2 d-flex justify-content-between align-items-center"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#collapseSlot{{ $key }}"
                aria-expanded="true"
                aria-controls="collapseSlot{{ $key }}">

          <div class="align-items-center d-flex justify-content-between w-100">
            <div class="d-flex flex-column me-3">
              <div class="fw-bold">
                {{ $slot->slot_name }} 
                <a class="text-primary text-decoration-none ms-2 info-icon-link side_modal_open" data-action="{{route('teacher.examination.exam_information')}}" data-invigilator-id="{{ $slot->exam_slot_invigilator_id }}">
                  <i class="ti ti-info-circle"></i>
                </a>
              </div>

              <div class="d-flex align-items-center mt-2">
                @if(!empty($slot->user_img) && App\Helpers\ImageHelper::file_exists_check('profile_img/'.$slot->user_img))
                  <img src="{{ AWS_PATH_SHOW }}/profile_img/{{ $slot->user_img }}" alt="user-avatar" class="avatar me-2 rounded-circle" id="uploadedAvatar">
                @else
                  {!! default_user_profile_image($slot->invigilator_full_name[0],'avatar me-2 rounded-circle avatar-img','uploadedAvatar') !!}
                @endif
                <small class="text-muted">{{ $slot->invigilator_full_name }}</small>
              </div>
            </div>

            <div class="text-end me-3" style="margin-top: -20px;">
              <div class="fw-semibold">{{ $slot->total_students }} Students</div>
            </div>

            <div class="text-end me-3">
              <div class="fw-semibold">{{ \Carbon\Carbon::parse($slot->exam_start_at)->format('h:i A') }}</div>
              <small class="text-muted">on {{ \Carbon\Carbon::parse($slot->exam_start_at)->format('d-M-Y') }}</small>
            </div>

            <div class="text-end me-3">
              <div class="fw-semibold">{{ \Carbon\Carbon::parse($slot->exam_end_at)->format('h:i A') }}</div>
              <small class="text-muted">on {{ \Carbon\Carbon::parse($slot->exam_end_at)->format('d-M-Y') }}</small>
            </div>

            {{-- Only show Zoom meeting button for 'today' filter --}}
            @if($filterType === 'today')
                <a href="" target="_blank" class="btn d-flex align-items-center text-decoration-none create-zoom-meeting" data-invigilator-id="{{ $slot->exam_slot_invigilator_id }}">
                    <div class="me-4">
                        <i class="fas fa-video fs-4 text-primary"></i>
                    </div>
                </a>
            @else
                <a href="" target="_blank" class="btn d-flex align-items-center text-decoration-none disabled" data-invigilator-id="{{ $slot->exam_slot_invigilator_id }}">
                    <div class="me-4">
                        <i class="fas fa-video fs-4 text-primary"></i>
                    </div>
                </a>
            @endif
          </div>

        </button>
      </h2>
      <div id="collapseSlot{{ $key }}" class="accordion-collapse collapse show"
           aria-labelledby="headingSlot{{ $key }}" data-bs-parent="#examSlotAccordion{{ $key }}">
        <div class="accordion-body">
          <div class="border rounded">
            <div class="card-datatable table-responsive">
              <table class="datatables-ajax table" data-slot-id="{{ $slot->exam_slot_id }}">
                <thead>
                  <tr>
                    <th>{{ __('adminstaticword.Exam') }} {{ __('adminstaticword.Name') }}</th>
                    <th class="text-center">{{ __('adminstaticword.Student') }} Count</th>
                    <th>{{ __('adminstaticword.Status') }}</th>
                    <th>{{ __('adminstaticword.Duration') }}</th>
                    <th>{{ __('adminstaticword.Marks') }}</th>
                    <th class="text-center">{{ __('adminstaticword.Action') }}</th>
                  </tr>
                </thead>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endforeach