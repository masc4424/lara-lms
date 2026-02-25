@extends(view_admin.'/layouts.master')


@section('parent_title', __('adminstaticword.Assign_student'))
@section('parent_url', __('#'))


@section('title', __('adminstaticword.Assign_student').' Program')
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



<div class="nav-align-top mb-2">
    <div class="card text-center">
        <div class="card-header py-2">
            <ul class="nav nav-pills nav-fill" role="tablist">
                <li class="nav-item" role="presentation">
                    <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#examination_list" data-exam-type="e" aria-controls="examination_list" aria-selected="true">
                        {{ __('adminstaticword.assign') }} {{ __('adminstaticword.student') }}
                        <!-- <span class="badge rounded-pill badge-center h-px-20 w-px-20 bg-danger ms-1">12</span> -->
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#quiz_list" data-exam-type="q" aria-controls="quiz_list" aria-selected="false" tabindex="-1">
                        {{ __('adminstaticword.student') }} {{ __('adminstaticword.list') }}
                        <!-- <span class="badge rounded-pill badge-center h-px-20 w-px-20 bg-label-danger ms-1">1</span> -->
                    </button>
                </li>
            </ul>
        </div>
    </div>
    <div class="tab-content px-0 bg-transparent shadow-none">

        <div class="tab-pane fade show active" id="examination_list" role="tabpanel">
            

            <div class="row g-2 mb-2">
                <div class="accordion mt-2" id="accordionExample">
                    <div class="card accordion-item">
                        <h2 class="accordion-header" id="headingTwo">
                            <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordionTwo" aria-expanded="true" aria-controls="accordionTwo">
                                {{ __('adminstaticword.Advance') }} {{ __('adminstaticword.Search') }}
                            </button>
                        </h2>
                        <div id="accordionTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                <div class="row justify-content-center1">


                                    <div class="col-md-3">
                                        <select id="active_term_id" name="active_term_id" class="form-select select2 term_search" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} by term" style="width:100%">
                                            <option value="">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Term') }}</option>
                                            @foreach($active_term as $value)
                                            <option value="{{$value->term_id}}">{{$value->term_name}}</option>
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


            <div class="card">
                <div class="card-datatable table-responsive" data-ajax-url="{{route('universityprogram.assignStudent', $id)}}" data-exam-type="e" data-page="{{ __('adminstaticword.Exam') }}">
                    <table class="datatables-ajax-e table">
                        <thead>
                            <tr>
                                <th></th>
                                <th>{{ __('adminstaticword.student') }} {{ __('adminstaticword.Name') }}</th>
                                <th>Email ID</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>

        <div class="tab-pane fade" id="quiz_list" role="tabpanel">
            

            <div class="row g-2 mb-2">
                <div class="accordion mt-2" id="accordionExample">
                    <div class="card accordion-item">
                        <h2 class="accordion-header" id="headingTwo">
                            <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordionTwo" aria-expanded="true" aria-controls="accordionTwo">
                                Advance Search
                            </button>
                        </h2>
                        <div id="accordionTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                <div class="row justify-content-center1">


                                    <div class="col-md-3">
                                        <select id="term_id" name="term_id" class="form-select select2 term_search" data-allow-clear="true" data-placeholder="Search by term" style="width:100%">
                                            <option value="">Select Term</option>
                                            @foreach($term_list as $value)
                                            <option value="{{$value->term_id}}">{{$value->term_name}}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-3">
                                        <select id="university_program_id" name="university_program_id" class="form-select select2 term_search" data-allow-clear="true" data-placeholder="Search by Program" style="width:100%">
                                            <option value="">Select Program</option>
                                            @foreach($programs as $value)
                                            <option value="{{$value->university_program_id}}">{{$value->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                </div>
                                <div class="justify-content-center mt-3 text-center">
                                    <a href="" class="btn btn-label-primary waves-effect">
                                        Reset
                                    </a>
                                    <button type="button" name="search2" id="search2" class="btn btn-primary waves-effect waves-light m-1">Search</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            

            <form id="validation-form" class="g-3" method="post" action="{{route('universityprogram.assignStudentIntoTerm')}}" success-url="{{route('universityprogram.assignStudent', $id)}}">
            {{ csrf_field() }}

            <input type="hidden" name="program_id" value="{{$id}}">

            <div class="card">
                <div class="card-datatable table-responsive" data-ajax-url="{{route('universityprogram.assignStudent', $id)}}" data-exam-type="q" data-page="{{ __('adminstaticword.Quiz') }}">
                    <table class="datatables-ajax-q table">
                        <thead>
                            <tr>
                                <th></th>
                                <th>Student Name</th>
                                <th>Email ID</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>

            <div class="row g-2 mb-2">
                <div class="col-3 mt-4">
                    <select id="program_term_id" name="program_term_id" class="form-select select2 filter_multi" data-next-id="course_id" data-allow-clear="true" data-placeholder="Select term" style="width:100%" data-next-url="{{route('ajax.getCourseListByTerm')}}" required>
                        <option value="">Select Term</option>
                        @foreach($program_term as $value)
                        <option value="{{$value->term_id}}">{{$value->term_name}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-3 mt-4">
                    <select id="course_id" name="course_id" class="form-select select2 filter_multi" data-next-id="section_id" data-allow-clear="true" data-placeholder="Select course" style="width:100%" data-next-url="{{route('ajax.getSectionListByCourse')}}" required>
                        <option value="">Select Course</option>
                    </select>
                </div>
                <div class="col-3 mt-4">
                    <select id="section_id" name="section_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select section" style="width:100%" required>
                        <option value="">Select Section</option>
                    </select>
                </div>

                <div class="col-3">                
                    <button class="btn btn-primary mt-3 waves-effect waves-light float-end" type="submit" data-bs-toggle="modal" data-bs-target="#pricingModal">
                        Assign
                    </button>
                </div>
            </div>

        </form>
        </div>

    </div>
</div>


@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/university_program_assign_student.js")}}'></script>
@endsection