@if($lesson_plan_count == 0)
    <div class="card text-center mt-3">
        <div class="card-body d-flex flex-column align-items-center justify-content-center">
            <h5>No lesson plans found.</h5>
            <img src="{{ asset('images/lesson_plan/Group.png') }}" alt="No {{ __('adminstaticword.Discussions') }} found" class="img-fluid mb-4" style="width: 100px;">
            <p class="mt-2 mb-4"> Lesson plans are created for </p>
            <div class="d-flex flex-wrap justify-content-center gap-2 mb-2">
                <span class="badge rounded-pill bg-label-secondary text-body">
                <img src="{{ asset('images/lesson_plan/fi_1271773.svg') }}" alt="Q&A" class="me-1">Structuring Learning
                </span>
                <span class="badge rounded-pill bg-label-secondary text-body">
                <img src="{{ asset('images/lesson_plan/question-2 1.svg') }}" alt="Q&A" class="me-1">Meeting Learning Objectives
                </span>
                <span class="badge rounded-pill bg-label-secondary text-body">
                <img src="{{ asset('images/lesson_plan/fi_8916410.svg') }}" alt="Q&A" class="me-1">Enhanced Student Understanding
                </span>  
            </div>
            <div class="d-flex flex-wrap justify-content-center gap-2 mb-5">
                <span class="badge rounded-pill bg-label-secondary text-body">
                <img src="{{ asset('images/lesson_plan/fi_18739995.svg') }}" alt="Q&A" class="me-1">Efficient Time Management
                </span>
                <span class="badge rounded-pill bg-label-secondary text-body">
                <img src="{{ asset('images/lesson_plan/fi_10433945.svg') }}" alt="Q&A" class="me-1">Measurable Learning Progress
                </span>
            </div>
            @if(permissionCheck(['lesson_plan_choose_course','All Permission'])) 
                <a href="{{route('teacher.lesson_plan.index')}}" class="btn btn-primary mt-xxl-n4">
                    <i class="fas fa-plus"></i> Create
                </a>
            @endif
        </div>
    </div>
@else
    <div class="row mt-3">
        @foreach($lesson_plans as $lesson)
            <div class="col-md-4 col-sm-12 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <span class="badge btn bg-label-info mb-2">{{ $lesson->cos_count }} COs & {{ $lesson->blooms_count }} BLs</span>
                            <div class="d-flex justify-content-end">
                                @if(permissionCheck(['lesson_plan_edit','All Permission'])) 
                                    <a href="{{ route('teacher.lesson_plan.edit_lesson_plan', ['tlpc_id' => $lesson->tlpc_id, 'id' => $lesson->lesson_plan_id]) }}">
                                        <i class="ti ti-pencil text-black"></i>
                                    </a>
                                @endif
                                <!-- <form class="form-delete" action="" method="POST" data-title="Lesson Plan" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="text-black border-0 bg-transparent">
                                        <i class="text-black ti ti-trash ti-sm"></i>
                                    </button>
                                </form> -->
                                <!-- <a href="javascript:void(0);" class="text-black"><i class="ti ti-trash"></i></a> -->
                            </div>
                        </div>
                        <h6 class="card-title">{{ $lesson->module_title }}</h6>
                        <span class="mb-1"><i class="ti ti-clock mb-1"></i> {{ $lesson->unit_count }} Units</span>
                        <div class="mt-3">
                            @if(permissionCheck(['lesson_plan_view_details','All Permission'])) 
                                <a href="javascript:void(0)" aria-controls="offcanvasEnd" 
                                    data-action="{{ route('teacher.course.add_lesson_modal', ['tlpc_id' => $lesson->tlpc_id, 'lesson_plan_id' => $lesson->lesson_plan_id]) }}"
                                    class="btn bg-label-primary me-2 side_modal_open w-100">
                                    {{ __('adminstaticword.View') }} {{ __('adminstaticword.Detail') }}
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif