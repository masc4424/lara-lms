@extends(view_teacher.'/layouts.master')
@section('title', __('adminstaticword.custommarks'))
@section('body')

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


<div class="row g-2 mb-2">
  <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
    <h4 class="card-header">{{__('adminstaticword.custommarks')}}</h4>   
  </div>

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
          Advance filter for courses
        </button>
      </h2>
      <div
        id="accordionTwo"
        class="accordion-collapse collapse"
        aria-labelledby="headingTwo"
        data-bs-parent="#accordionExample">
        <div class="accordion-body">
          <div class="row justify-content-center1">
            <!-- Term -->
            <div class="col-md-4 mb-2">
              <label for="term_id">{{ __('adminstaticword.Term') }}</label>
              <select id="term_id" name="term_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="Select a Term">
                @foreach($terms as $term)
                <option value="{{$term->term_id}}" >{{$term->term_name}} @if($term->is_admission=='y') - Current @endif</option>
                @endforeach
              </select>
            </div>          

            <!-- Program -->
            <div class="col-md-4 mb-2">
              <label for="university_program_id">{{ __('adminstaticword.Program') }} </label>
              <select id="university_program_id" name="university_program_id" class="form-select select2 filter_data" data-next-url="{{ route('ajax.getSemesterTypeSemListByProgram') }}" data-next-id="program_id" data-next-value="program_id" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Program') }}">
                <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Program') }}</option>
                  @foreach($programs as $program)
                    <option value="{{ $program->university_program_id }}">{{ $program->name }} ({{ $program->code }})</option>
                  @endforeach
              </select>
            </div>

            <div class="col-md-4 mb-2">
              <label for="program_id">{{__('adminstaticword.Semester')}}</label>
              <select id="program_id" name="program_id" class="form-select select2" data-allow-clear="true" data-placeholder="{{__('adminstaticword.Select')}} {{__('adminstaticword.Semester')}}">
                <option value="">{{__('adminstaticword.All')}} {{__('adminstaticword.Semester')}}</option>
                  
              </select>
            </div>
            <div class="col-md-4 mb-2">
              <label for="program_id">{{__('adminstaticword.Course')}} {{__('adminstaticword.Name')}}</label>
              <input type="text" name="name" id="name" value="" placeholder="{{__('adminstaticword.Name')}}" class="form-control">
            </div>
            <div class="col-md-4 mb-2">
               <label for="program_id">{{__('adminstaticword.Course')}} {{__('adminstaticword.Code')}}</label>
              <input type="text" name="code" id="code" value="" placeholder="{{__('adminstaticword.Code')}}" class="form-control">
            </div>

          <div class="justify-content-center mt-3 text-center">
            <a href="" class="btn btn-label-primary waves-effect">
              Reset
            </a>
            <button type="button" name="search" id="search" class="btn btn-primary waves-effect waves-light m-1">Search Courses</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>


<div class="card">
  <div class="card-datatable table-responsive" data-ajax-url="{{route('teacher.custom-marks.index')}}" data-page="{{__('adminstaticword.course')}}">
    <table class="datatables-ajax table">
      <thead>
        <tr>
          <th>{{ __('adminstaticword.code') }}</th>
          <th>{{ __('adminstaticword.course') }} {{ __('adminstaticword.name') }}</th>   
          {{-- <th>Marks Submission</th>  --}}     
          <th>{{ __('adminstaticword.Action') }}</th>
        
        </tr>
      </thead>
    </table>
  </div>
</div>

@endsection

@section('scripts')
<script>
  var markSubmit = "{{ route('teacher.custom-marks.submit') }}";

</script>
<script src='{{asset(theme."assets/page/teacher/custom_marks.js")}}'></script>
@endsection