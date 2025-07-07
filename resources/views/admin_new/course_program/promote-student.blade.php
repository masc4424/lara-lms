@extends(view_admin.'/layouts.master')


@section('parent_title', 'Term Category')
@section('parent_url', __('#'))


@section('title', 'Promote Student')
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
    
   

        <div>
        <form id="validation-form" class="g-3" method="post" action="{{route('courseprogram.updatePromoteStudent')}}" success-url="{{route('courseprogram.promoteStudent', $id)}}">
            {{ csrf_field() }}   

            <div class="row g-2 mb-2">
                <div class="accordion mt-2" id="accordionExample">
                    <div class="card accordion-item">
                        <h2 class="accordion-header" id="headingTwo">
                            <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordionTwo" aria-expanded="true" aria-controls="accordionTwo">
                                Promote From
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
                                        <select id="program_id" name="program_id" class="form-select select2 term_search" data-allow-clear="true" data-placeholder="Select Term Category" style="width:100%">
                                            <option value="">Select Term Category</option>
                                            @foreach($programs as $value)
                                            <option value="{{$value->program_id}}">{{$value->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-3">
                                        <select id="university_program_id" name="university_program_id" class="form-select select2 term_search" data-allow-clear="true" data-placeholder="Select Program" style="width:100%">
                                            <option value="">Select Program</option>
                                            @foreach($university_programs as $program)
                                            <option value="{{$program->university_program_id}}">{{$program->name}}</option>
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
            

            

            <div class="card">
                <div class="card-datatable table-responsive" data-ajax-url="{{route('courseprogram.promoteStudent', $id)}}" data-exam-type="e" data-page="Promote Student">
                    <table class="datatables-ajax-e table">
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

                <h5 class="alert-heading mb-0 mt-4">Promote To</h5>

                <div class="col-2 mt-3">
                    <select id="program_term_id" name="program_term_id" class="form-select select2 filter_multi" data-allow-clear="true" data-placeholder="Select Term" style="width:100%" required>
                        <option value="">Select Term</option>
                        @foreach($program_term as $value)
                        <option value="{{$value->term_id}}">{{$value->term_name}}</option>
                        @endforeach
                    </select>
                </div>
           {{--     <div class="col-3 mt-3">
                    <select id="course_id" name="course_id" class="form-select select2 filter_multi" data-next-id="section_id" data-allow-clear="true" data-placeholder="Select course" style="width:100%" data-next-url="{{route('ajax.getSectionListByCourse')}}" required>
                        <option value="">Select Course</option>
                    </select>
                </div> !--}}

                <div class="col-2 mt-3">
                    <select id="u_program_id" name="u_program_id" class="form-select select2 term_search" data-allow-clear="true" data-placeholder="Select Program" style="width:100%" required>
                        <option value="">Select Program</option>
                        @foreach($university_programs as $program)
                        <option value="{{$program->university_program_id}}">{{$program->name}}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-2 mt-3">
                    <select id="section_id" name="section_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select School Type" style="width:100%" >
                        <option value="">Select School Type</option>
                        @foreach($sections as $section)
                          <option value="{{$section->section_id}}">{{$section->name}}</option>
                          @endforeach
                    </select>
                </div>

                <div class="col-2 mt-3">
                    <select id="section_id_2" name="section_id_2" class="form-select select2" data-allow-clear="true" data-placeholder="Select Section" style="width:100%" >
                        <option value="">Select Section</option>
                        @foreach($sections as $section)
                          <option value="{{$section->section_id}}">{{$section->name}}</option>
                          @endforeach
                    </select>
                </div>

                <div class="col-2 mt-3">
                    <select id="section_id_3" name="section_id_3" class="form-select select2" data-allow-clear="true" data-placeholder="Select Stream" style="width:100%" >
                        <option value="">Select Stream</option>
                        @foreach($sections as $section)
                          <option value="{{$section->section_id}}">{{$section->name}}</option>
                          @endforeach
                    </select>
                </div>

                <div class="col-1 ms-2">                
                    <button class="btn btn-primary mt-2 ml-2 waves-effect waves-light float-end" type="submit" data-bs-toggle="modal" data-bs-target="#pricingModal">
                        Promote
                    </button>
                </div>
            </div>

        </form>
        </div>

    
</div>


@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/promote_student.js")}}'></script>
@endsection