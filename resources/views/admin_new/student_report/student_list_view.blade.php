@extends(view_admin.'/layouts.master')
@section('title', 'Student list view')
@section('parent_url', 'javascript:void(0);')
@section('parent_title', 'Reports & Analytics')

@section('body')

<style type="text/css">
@media (min-width: 1400px) {
    .container-xxl, .container-xl, .container-lg, .container-md, .container-sm, .container {
        max-width: 100%;
    }
}
</style>


<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">Student list view</h5>
    </div>
  </div>
</div>
<form class="row g-2" id="validation-form" method="get" action="{{route('reports.student_list')}}" enctype="multipart/form-data">  
  <div class="accordion mt-2" id="accordionExample">
    <div class="card accordion-item active">
      <h2 class="accordion-header" id="headingTwo">
        <button
          type="button"
          class="accordion-button"
          data-bs-toggle="collapse"
          data-bs-target="#accordionTwo"
          aria-expanded="true"
          aria-controls="accordionTwo">
          Advance Search
        </button>
      </h2>
      <div
        id="accordionTwo"
        class="accordion-collapse collapse show"
        aria-labelledby="headingTwo"
        data-bs-parent="#accordionExample">
        <div class="accordion-body">
          <div class="row justify-content-center1">
            <div class="col-md-3 mb-2">
              <input type="text" name="identification_number" class="form-control" id="identification_number" value="{{ isset($search_request->identification_number) ? $search_request->identification_number : '' }}" placeholder="ERP Id">
            </div>
            <div class="col-md-3 mb-2">
              <input type="text" name="full_name" class="form-control" id="full_name" value="{{ isset($search_request->full_name) ? $search_request->full_name : '' }}" placeholder="Student Name">
            </div>
            <div class="col-md-3 mb-2">
              <input type="text" name="email" class="form-control" id="email" value="{{ isset($search_request->email) ? $search_request->email : '' }}" placeholder="Email">
            </div>


            <div class="col-md-3 mb-2"> 
              <div class="form-group">
                <select id="class" name="class" class="form-select select2" data-allow-clear="true" data-placeholder="{{__('adminstaticword.Select')}} {{__('adminstaticword.Program')}}">
                  <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Program')}}</option>
                  @foreach ($university_program as $program)
                    <option value="{{ $program->university_program_id }}"  {{(isset($search_request) && ($program->university_program_id==$search_request->class)) ? 'selected="selected"' : ''}}>{{ $program->name }}</option>
                    @endforeach
                </select>
              </div>
            </div>
            <div class="col-md-3 mb-3">
              <div class="form-group">
                <select id="school_type" name="school_type" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.School') }} {{__('Type')}}" >
                  <option value="">Select School {{__('Type')}}</option>

                   @foreach($sections as $section)
                  <option value="{{$section->section_id}}" {{(isset($search_request) && ($section->section_id==$search_request->school_type)) ? 'selected="selected"' : ''}}>{{$section->name}}</option>
                  @endforeach
                 
                </select>
              </div>
            </div>
            <div class="col-md-3 mb-3">
              <div class="form-group">
                <select id="section" name="section" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Section') }}" >
                  <option value="">Select {{ __('adminstaticword.Section') }}</option>

                  @foreach($sections as $section)
                  <option value="{{$section->section_id}}" {{(isset($search_request) && ($section->section_id==$search_request->section)) ? 'selected="selected"' : ''}}>{{$section->name}}</option>
                  @endforeach
                 
                </select>
              </div>
            </div>
            <div class="col-md-3 mb-3">
              <div class="form-group">
                <select id="stream" name="stream" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{ __('adminstaticword.Stream') }}" >
                  <option value="">Select {{ __('adminstaticword.Stream') }}</option>

                  @foreach($sections as $section)
                  <option value="{{$section->section_id}}" {{(isset($search_request) && ($section->section_id==$search_request->stream)) ? 'selected="selected"' : ''}}>{{$section->name}}</option>
                  @endforeach
                 
                </select>
              </div>
            </div>




          </div>
          <div class="justify-content-center mt-3 text-center">
            <a href="{{route('reports.student_list')}}" class="btn btn-label-primary waves-effect">
              Reset
            </a>
            <button type="submit" class="btn btn-primary waves-effect waves-light m-1">Search</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</form>

<div class="card mt-3">
  <div class="card-datatable table-responsive">
    <table class="datatables-basic table">
      <thead>
        <tr>
          <th>Sl No</th>
          <th>ERP Id</th>
          <th>Student Name</th>
          <th>Email</th>
          <th>Date of birth (dd-mm-yyyy)</th>
          <th>Class</th>
          <th>Section</th>
          <th>School Type</th>
          <th>Stream</th>
        {{--  <th>Action</th> !--}}
        </tr>
      </thead>
      <tbody>
        @php
        $ch = 1;
        @endphp

        @foreach($student_list as $key=>$value)      
          <tr>
            <td> {{$key+1}}</td>
            <td> {{$value->identification_number}}</td>
            <td> {{$value->full_name}}</td>
            <td> {{$value->email}}</td>
            <td> {{ \Carbon\Carbon::parse($value->dob)->format('d-m-Y') }}</td>
            <td> {{$value->class}}</td>
            <td> {{$value->school_type}}</td>
            <td> {{$value->section ?? '-'}}</td>
            <td> {{$value->stream ?? '-'}}</td>
            {{--  <td> </td> !--}}
          </tr>
        @endforeach

 
      </tbody>
    </table>
  </div>
</div>

@endsection
@section('scripts')
<script>
  var title = 'Student details';
  var columns = [0,1,2,3,4,5,6,7];
</script>
<script src='{{asset(theme."assets/page/report_student_list_view.js?v=".time())}}'></script>
@endsection