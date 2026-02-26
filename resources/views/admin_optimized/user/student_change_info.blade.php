@extends(theme_admin.'/layouts.master')
@section('parent_url', $route_list)
@section('parent_title', $parent_title)
@section('title', $title)
@section('stylesheets')
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-select-bs5/select.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/datatables-buttons-bs5/buttons.bootstrap5.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/toastr/toastr.min.css")}}' />
  <link rel="stylesheet" href='{{asset(theme."assets/vendor/libs/select2/select2.min.css")}}' />
@endsection
@section('body')
<style type="text/css">
</style>
@if ($errors->any())
<div class="alert alert-danger">
    <strong>Whoops!</strong> There were some problems with your input.<br><br>
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
@if(Session::has('success'))
<div class="alert alert-success alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-success me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">{{Session::get('success')}}</h5>
    @if(Session::has('success_details'))
    <p class="mb-0 text-black-50">
      {{Session::get('success_details')}}
    </p>
    @php Session::forget('success_details'); @endphp
    @endif
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('success'); @endphp
@endif

<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h5 class="card-title mb-0">{{ __('adminstaticword.Change') }} {{ __('adminstaticword.Academic') }} {{ __('adminstaticword.Information') }}</h5>
      </div>
      <div class="card-body">
        @if(isset($program_students) && $program_students->where('is_active', 'y')->count() > 0)
          @foreach($program_students as $index => $program_student)
            <div class="card program-form-card mb-4">
              <div class="card-body">
                <form id="academicForm_{{ $program_student->program_student_id }}" method="POST" action="{{ route('student.UpdateAcadmicInfo') }}">
                  @csrf
                  <input type="hidden" name="program_student_id" value="{{ $program_student->program_student_id }}">
                  <div class="row">
                    {{-- Term Dropdown --}}
                    <div class="col-md-3">
                      <div class="form-group mb-3">
                        <label class="form-label" for="term_id_{{ $program_student->program_student_id }}">{{ __('adminstaticword.Term') }} <span class="text-danger">*</span></label>
                        <select id="term_id_{{ $program_student->program_student_id }}" data-id="term_id" name="term_id" class="form-select select2" data-allow-clear="false" data-placeholder="{{ __('adminstaticword.Select') }}">
                          <option value="">{{ __('adminstaticword.Select') }}</option>
                          @if(isset($term_list))
                            @foreach($term_list as $value)
                              <option value="{{ $value->term_id ?? '' }}" {{ (isset($program_student) && $program_student->term_id == ($value->term_id ?? '')) ? 'selected' : '' }}>
                                {{ $value->term_name ?? 'Unknown Term' }}
                              </option>
                            @endforeach
                          @endif
                        </select>
                      </div>
                    </div>

                    {{-- Program Dropdown --}}
                    <div class="col-md-3">
                      <div class="form-group mb-3">
                        <label class="form-label" for="university_program_id_{{ $program_student->program_student_id }}">{{ __('adminstaticword.Program') }} <span class="text-danger">*</span></label>
                        <select id="university_program_id_{{ $program_student->program_student_id }}" data-id="university_program_id" name="university_program_id" class="form-select filter_data select2" data-next-url="{{ route('ajax.getTermCategoryByProgram') }}" data-next-id="program_id_{{ $program_student->program_student_id }}" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }}">
                          <option value="">{{ __('adminstaticword.Select') }}</option>
                          @if(isset($programs))
                            @foreach($programs as $program)
                              <option value="{{ $program->university_program_id }}" {{ (!empty($program_student->university_program_id) && $program->university_program_id == $program_student->university_program_id) ? 'selected' : '' }}>
                                {{ $program->name ?? 'Unknown Program' }} ({{ $program->code }})
                              </option>
                            @endforeach
                          @endif
                        </select>
                      </div>
                    </div>

                    {{-- Semester Dropdown --}}
                    <div class="col-md-3">
                      <div class="form-group mb-3">
                        <label class="form-label" for="program_id_{{ $program_student->program_student_id }}">{{ __('adminstaticword.Semester') }} <span class="text-danger">*</span></label>
                        <select id="program_id_{{ $program_student->program_student_id }}" data-id="program_id" name="program_id" class="form-select filter_data select2 required" data-next-url="{{ route('ajax.getSectionBySemTermCategory') }}" data-next-id="section_id_{{ $program_student->program_student_id }}" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }}">
                          <option value="">{{ __('adminstaticword.Select') }}</option>
                          @php $selected_program_id = $program_student->program_id ?? old('program_id'); @endphp
                          @if(isset($semester))
                            @foreach($semester as $value)
                              <option value="{{ $value->program_id }}" {{ ($selected_program_id == $value->program_id) ? 'selected' : '' }}>
                                {{ $value->name ?? 'Unknown Semester' }}
                              </option>
                            @endforeach
                          @endif
                        </select>
                      </div>
                    </div>

                    {{-- Section Dropdown --}}
                    <div class="col-md-3">
                      <div class="form-group mb-3">
                        <label class="form-label" for="section_id_{{ $program_student->program_student_id }}">{{ __('adminstaticword.Section') }} <span class="text-danger">*</span></label>
                        <select id="section_id_{{ $program_student->program_student_id }}" data-id="section_id" name="section_id" class="form-select select2 required section-required" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }}">
                          <option value="">{{ __('adminstaticword.Select') }}</option>
                          @if(isset($sections))
                            @foreach($sections as $section)
                              <option value="{{ $section->section_id }}" {{ ($program_student->section_id ?? old('section_id')) == $section->section_id ? 'selected' : '' }}>
                                {{ $section->name ?? 'Unknown Section' }}
                              </option>
                            @endforeach
                          @endif
                        </select>
                      </div>
                    </div>
                  </div>

                  {{-- Next Button --}}
                  <div class="row mb-3">
                    <div class="col-12">
                      <button type="button" class="btn btn-info next-button" data-program-student-id="{{ $program_student->program_student_id }}">
                        <i class="ti ti-arrow-right me-1"></i>
                        {{ __('adminstaticword.Next') }}
                      </button>
                    </div>
                  </div>

                  {{-- Courses Table --}}
                  <div class="row mb-4">
                    <div class="col-12">
                      <div class="card border-secondary">
                        <div class="card-body">
                          @php
                            $courses = $result[$program_student->program_student_id] ?? [];
                          @endphp
                          <div class="table-responsive">
                            <table class="table table-bordered datatables-ajax" data-ajax-url="{{ route('student.ChangeAcadmicInfo', ['id' => $row->id]) }}">
                              <thead>
                                <tr>
                                  <th width="5%">#</th>
                                  <th>{{ __('adminstaticword.Course') }}</th>
                                  <th>{{ __('adminstaticword.Section') }}</th>
                                </tr>
                              </thead>
                              <tbody>
                                @if(!empty($courses))
                                  @foreach($courses as $courseIndex => $course)
                                    <tr>
                                      <td>{{ $courseIndex + 1 }}</td>
                                      <td>{{ $course->title ?? 'N/A' }} ({{ $course->course_code }})</td>
                                      <td>{{ $course->section_name ?? 'N/A' }}</td>
                                    </tr>
                                  @endforeach
                                @else
                                  <tr>
                                    <td colspan="3" class="text-center text-muted">{{ __('No Data Available') }}</td>
                                  </tr>
                                @endif
                              </tbody>
                            </table>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>

                  {{-- Action Buttons --}}
                  <div class="row">
                    <div class="col-12">
                      <button type="submit" class="btn btn-primary update-button">
                        <i class="ti ti-check me-1"></i>
                        {{ __('adminstaticword.Update') }}
                      </button>
                      <button type="button" class="btn btn-outline-secondary ms-2" onclick="resetForm('{{ $program_student->program_student_id }}')">
                        <i class="ti ti-refresh me-1"></i>
                        {{ __('adminstaticword.Reset') }}
                      </button>

                      {{-- Only show delete button if there are multiple active records --}}
                      @php
                        $activeRecordsCount = $program_students->where('is_active', 'y')->where('is_delete', 'n')->count();
                      @endphp
                      
                      @if($activeRecordsCount > 1)
                        <button type="button" class="btn btn-outline-danger" 
                                onclick="deleteAcademicInfo('{{ $program_student->program_student_id }}', '{{ $user->full_name ?? 'this student' }}')">
                          <i class="ti ti-trash me-1"></i>
                          {{ __('adminstaticword.Delete') }}
                        </button>
                      @endif
                    </div>
                  </div>

                </form>
              </div>
            </div>
          @endforeach
        @else
          {{-- Single form for new enrollment --}}
          <div class="card program-form-card">
            <div class="card-header">
              <h6 class="mb-0"><i class="ti ti-school me-2"></i>{{ __('adminstaticword.Add') }} {{ __('adminstaticword.New') }} {{ __('adminstaticword.Program') }}</h6>
            </div>
            <div class="card-body">
              <form id="academicForm_new" method="POST" action="">
                @csrf

                <div class="row">
                  {{-- Term --}}
                  <div class="col-md-3">
                    <div class="form-group mb-3">
                      <label class="form-label" for="term_id">{{ __('adminstaticword.Term') }} <span class="text-danger">*</span></label>
                      <select id="term_id" name="term_id" class="form-select filter_data select2" data-allow-clear="false" data-placeholder="{{ __('adminstaticword.Select') }}">
                        <option value="">{{ __('adminstaticword.Select') }}</option>
                        @if(isset($term_list))
                          @foreach($term_list as $value)
                            <option value="{{ $value->term_id }}" {{ ($value->is_admission=='y') ? 'selected' : '' }}>{{ $value->term_name }}</option>
                          @endforeach
                        @endif
                      </select>
                    </div>
                  </div>

                  {{-- Program --}}
                  <div class="col-md-3">
                    <div class="form-group mb-3">
                      <label class="form-label" for="university_program_id">{{ __('adminstaticword.Program') }} <span class="text-danger">*</span></label>
                      <select id="university_program_id" name="university_program_id" class="form-select filter_data select2" data-next-url="{{ route('ajax.getTermCategoryByProgram') }}" data-next-id="program_id" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }}">
                        <option value="">{{ __('adminstaticword.Select') }}</option>
                        @if(isset($programs))
                          @foreach($programs as $program)
                            <option value="{{ $program->university_program_id }}">{{ $program->name }}</option>
                          @endforeach
                        @endif
                      </select>
                    </div>
                  </div>

                  {{-- Semester --}}
                  <div class="col-md-3">
                    <div class="form-group mb-3">
                      <label class="form-label" for="program_id">{{ __('adminstaticword.Semester') }} <span class="text-danger">*</span></label>
                      <select id="program_id" name="program_id" class="form-select filter_data select2 required" data-next-url="{{ route('ajax.getSectionByTermCategory') }}" data-next-id="section_id" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }}">
                        <option value="">{{ __('adminstaticword.Select') }}</option>
                        @if(isset($semester))
                          @foreach($semester as $value)
                            <option value="{{ $value->program_id }}">{{ $value->name }}</option>
                          @endforeach
                        @endif
                      </select>
                    </div>
                  </div>

                  {{-- Section --}}
                  <div class="col-md-3">
                    <div class="form-group mb-3">
                      <label class="form-label" for="section_id">{{ __('adminstaticword.Section') }} <span class="text-danger">*</span></label>
                      <select id="section_id" name="section_id" class="form-select select2 required" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }}">
                        <option value="">{{ __('adminstaticword.Select') }}</option>
                        @if(isset($sections))
                          @foreach($sections as $section)
                            <option value="{{ $section->section_id }}">{{ $section->name }}</option>
                          @endforeach
                        @endif
                      </select>
                    </div>
                  </div>
                </div>

                {{-- Courses Table (empty for new enrollment) --}}
                <div class="row mb-4">
                  <div class="col-12">
                    <div class="card border-secondary">
                      <div class="card-body">
                        <div class="table-responsive">
                          <table id="courseTable" class="table table-bordered datatables-ajax">
                            <thead>
                              <tr>
                                <th width="5%">#</th>
                                <th>{{ __('adminstaticword.Course') }}</th>
                                <th>{{ __('adminstaticword.Section') }}</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td colspan="3" class="text-center text-muted">{{ __('No Data Available') }}</td>
                              </tr>
                            </tbody>
                          </table>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                {{-- Action Buttons --}}
                <div class="row">
                  <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                      <i class="ti ti-check me-1"></i>
                      {{ __('adminstaticword.Add') }}
                    </button>
                    <button type="button" class="btn btn-outline-secondary ms-2" onclick="resetForm('new')">
                      <i class="ti ti-refresh me-1"></i>
                      {{ __('adminstaticword.Reset') }}
                    </button>
                  </div>
                </div>

              </form>
            </div>
          </div>
        @endif
      </div>
    </div>
  </div>
</div>

@endsection
@section('scriptsLib')
  <script src='{{asset(theme."assets/vendor/libs/select2/select2.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/datatables-bs5/datatables-bootstrap5.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/flatpickr/flatpickr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/jquery-timepicker/jquery-timepicker.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/pickr/pickr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/toastr/toastr.min.js")}}'></script>
  <script src='{{asset(theme."assets/vendor/libs/sweetalert2/sweetalert2.min.js")}}'></script>
@endsection
@section('scripts')
<script>
    var ajax_route = "{{ $route_change_academic_info }}";
    var ajax_route_delete = "{{ route('student.DeleteAcademicInfo') }}";
    // console.log('ajax_route:', ajax_route);
</script>

<script src='{{asset(theme."assets/page/change_adadmic_info.js?v=".RELEASE_VERSION)}}'></script>
@endsection