@extends(view_admin.'/layouts.master')
@section('title', $title)
@section('parent_url', 'javascript:void(0);')
@section('parent_title', 'Reports & Analytics')
@section('body')
@section('stylesheets')
<style>
    td[rowspan] {
        vertical-align: middle;
        text-align: center;
    }
</style>
@endsection
<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">{{ $title }}</h5>
      <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-2">

      </div>
    </div>
  </div>
</div>

<div class="row g-2 mb-2">
  <div class="accordion mt-2" id="accordionExample">
    <div class="card accordion-item">
      <h2 class="accordion-header" id="headingTwo">
        <button
          type="button"
          class="accordion-button collapsed"
          data-bs-toggle="collapse"
          data-bs-target="#accordionTwo"
          aria-expanded="true"
          aria-controls="accordionTwo">
          {{ __('adminstaticword.Advance') }} {{ __('adminstaticword.Search') }}
        </button>
      </h2>
      <div
        id="accordionTwo"
        class="accordion-collapse collapse"
        aria-labelledby="headingTwo"
        data-bs-parent="#accordionExample">
        <div class="accordion-body">
          <div class="row justify-content-center1">
            <div class="col-md-3 mb-3">
                <label for="teacher_id">Teachers <span class="text-danger">*</span></label>
                <select id="teacher_id" name="teacher_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select Teacher">
                    <option value="">Select Teacher</option>
                    @foreach($teachers as $teacher)
                    <option value="{{ $teacher->id }}" 
                        @if(request()->get('teacher_id') == $teacher->id) selected @endif>
                        {{ $teacher->full_name }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 mb-3">
              <div class="form-group">
                <label for="term_id">Term</span></label>
                <select id="term_id" data-id="id" name="term_id" class="form-select select2 filter_data" data-next-id="course_id" data-next-url="{{route('teacher.course_by_term')}}" data-next-value="{{$course_id}}" data-allow-clear="true" data-placeholder="Term">
                  <option value="">{{__('adminstaticword.All')}} Term</option>
                  @foreach($terms as $term)
                  <option value="{{$term->term_id}}" {{($term->term_id==$term_id) ? 'selected' : ''}}>{{$term->term_name}}</option>
                  @endforeach
                </select>
              </div>
            </div>

            <div class="col-md-3 mb-3">
                <label for="university_program_id">{{__('adminstaticword.Programs')}}</span></label>

              <select id="university_program_id" name="university_program_id" class="form-select select2 filter_multi"  data-next-url="{{route('ajax.getSemesterTypeSemListByProgram')}}" data-next-id="semester_program_id" data-next-value="semester_program_id" data-allow-clear="true" data-placeholder="{{__('adminstaticword.All')}} {{__('adminstaticword.Programs')}}">
                <option value="">{{__('adminstaticword.All')}} {{__('adminstaticword.Programs')}}</option>
                @foreach($university_programs as $program)
                <option value="{{$program->university_program_id}}">{{$program->name}}</option>
                @endforeach
              </select>
            </div>

            <div class="col-md-3 mb-3">
              <div class="form-group">
              <label for="course_id">Course</span></label>

                <select id="course_id" name="course_id" class="form-select select2 filter_data" data-next-id="section_id" data-next-url="{{route('teacher.section_by_course')}}" data-next-value="{{$section_id}}" data-allow-clear="true" data-placeholder="Course">
                  <option value="">{{__('adminstaticword.All')}} Course</option>
                </select>
              </div>
            </div>

            <div class="col-md-3 mb-3">
                <label for="semester_program_id">{{__('adminstaticword.Semesters')}}</span></label>

              <select id="semester_program_id" name="semester_program_id" class="form-select select2 filter_multi"  data-allow-clear="true" data-placeholder="{{__('adminstaticword.All')}} {{__('adminstaticword.Semesters')}}">
                <option value="">{{__('adminstaticword.All')}} {{__('adminstaticword.Semesters')}}</option>
                @foreach($programs as $program)
                <option value="{{$program->program_id}}">{{$program->name}}</option>
                @endforeach
              </select>
            </div>
          

          </div>
          <div class="justify-content-center mt-3 text-center">
            <a href="" class="btn btn-label-primary waves-effect">
              Reset
            </a>
            <button type="button" name="search" id="search" class="btn btn-primary waves-effect waves-light m-1">{{ __('adminstaticword.Search') }}</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="card mt-4">
  <div class="card-datatable table-responsive mt-2" data-ajax-url="{{route('reports.class_allotment')}}">
    <table class="datatables-ajax table table-bordered">
      <thead>
        <tr>
          <th>Term</th>
          <th>Program</th>
          <th>{{ __('adminstaticword.Semester') }}</th>
          <th>Course</th>
          <th>Weekly</th>
          <th>Monthly</th>
          <th>Term Wise</th>
        </tr>
      </thead>
      <tbody>
      </tbody>
    </table>
  </div>
</div> 


@endsection

@section('scripts')
<script>
  var title = '{{$title}}';
</script>
<script src='{{asset(theme."assets/page/report_class_allotment.js?v=".time())}}'></script>
@endsection