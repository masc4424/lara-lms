@extends(view_admin.'/layouts.master_admit_card')
@section('title', __('adminstaticword.Admit') . ' ' . __('adminstaticword.Card'))
@section('body')
<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">{{ __('adminstaticword.Print') }} {{ __('adminstaticword.All') }} {{ __('adminstaticword.Student') }} {{ __('adminstaticword.Admit') }} {{__('adminstaticword.Card') }}</h5>
    </div>
  </div>
</div>
<!-- Filter Start -->
<div class="container-fluid bg-white mb-5" id="filters">
  <div class="row g-2 mb-2">
    <div class="col-12">
      <div class="accordion" id="accordionExample">
        <div class="accordion-item">
          <h6 class="accordion-header d-flex align-items-center" id="headingTwo">
            <a href="{{ route('admit_card_print.index') }}" 
               class="btn p-0" 
               title="Back">
              <i class="ti ti-arrow-left"></i>
            </a>
            <button type="button" class="accordion-button" data-bs-toggle="collapse"
              data-bs-target="#accordionTwo" aria-expanded="true" aria-controls="accordionTwo">
              Advance Search
            </button>
          </h6>

          <div id="accordionTwo" class="accordion-collapse show" aria-labelledby="headingTwo"
            data-bs-parent="#accordionExample">
            <div class="accordion-body">
              <div id="filterContainer">
                <div class="row align-items-end">
                  <div class="col-md-4 mb-2">
                    <label for="university_program_id">Program</label>
                    <select id="university_program_id" name="university_program_id"
                      class="form-select select2 filter_multi" data-allow-clear="true"
                      data-placeholder="Select a Program" data-next-id="program_id"
                      data-next-url="{{ route('ajax.getTermCategoryByProgram') }}" required>
                      <option value="">Select Program</option>
                      @foreach($programs as $program)
                        <option value="{{ $program->university_program_id }}"
                          {{ ($university_program_id ?? '') == $program->university_program_id ? 'selected' : '' }}>
                          {{ $program->name }}
                        </option>
                      @endforeach
                    </select>
                  </div>

                  <div class="col-md-4 mb-2">
                    <label for="program_id">Term Category </label>
                    <select id="program_id" name="program_id" class="form-select select2 filter_multi"
                      data-allow-clear="true" data-placeholder="Select" required>
                      <option value="">Select Term Category</option>
                      @foreach($term_categories as $term_category)
                        <option value="{{ $term_category->program_id }}"
                          {{ ($program_id ?? '') == $term_category->program_id ? 'selected' : '' }}>
                          {{ $term_category->name }}
                        </option>
                      @endforeach
                    </select>
                  </div>

                  <div class="col-md-4 mb-2 d-flex justify-content-end gap-2">
                    <a href="{{ route('admit_card_print.all_card_print', $examination_schedule_id) }}"
                      class="btn btn-label-primary waves-effect align-self-end">
                      Reset
                    </a>
                    <a href="#" id="search" class="btn btn-primary waves-effect waves-light align-self-end">
                      Search
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
</div>
<!-- /Filter End -->
@php $viewFile = "front.admit_card.{$client_code}_admit_card"; @endphp
 
@foreach($student_admit_cards as $student_info)
  @include($viewFile, [$student_info,$client_details])
@endforeach

<!-- Print Button -->
<div class="layout-demo-info mt-xl-n4">
  <button class="btn btn-primary waves-effect waves-light float-right" id="printbutton">
    {{__('adminstaticword.Print')}} {{__('adminstaticword.Admit')}} {{__('adminstaticword.Card')}}
  </button>
</div>

@endsection

@section('scripts')
<script>
  examinationScheduleId= "{{ $examination_schedule_id }}";
  admitCardPrintAll = "{{ route('admit_card_print.all_card_print', ['id' => $examination_schedule_id]) }}";
</script>
<script src='{{asset(theme."assets/page/admit_card_print_all.js?v=".RELEASE_VERSION)}}'></script>
@endsection