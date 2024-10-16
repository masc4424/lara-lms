@extends(view_admin.'/layouts.master')

@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Setup</a>
</li>

@endsection


@section('title', __('adminstaticword.data_information'))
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





<div class="card">
  <div class="table-responsive" >
    <table class="table">
      <thead>
        <tr>
          <th>{{ __('adminstaticword.Step') }} {{ __('adminstaticword.No') }}</th>
          <th>{{ __('adminstaticword.Entity') }} </th>
          <th>{{ __('adminstaticword.Breadcrumbs') }} </th>
          <th>{{ __('adminstaticword.Status') }}</th>

          @if(permissionCheck(['step_of_lms_action','All Permission']))
          <th class="text-center">{{ __('adminstaticword.Action') }}</th>
          @endif
        </tr>
      </thead>
      <tbody>

        @php
        $sl = 0;
        @endphp
        <tr>
          <td>{{$sl += 1}}.</td>
          <td>Examination Name</td>
          <td>Home <i class="ti ti-chevron-right ti-xs"></i> Master Setup <i class="ti ti-chevron-right ti-xs"></i> Examination</td>
          <td>
            @if($examination_name)
            <span class="badge  bg-label-success">Data added</span>
            @else
            <span class="badge  bg-label-danger">Data Missing</span>
            @endif
          </td>
          @if(permissionCheck(['step_of_lms_action','All Permission'])) 
          <td class="text-center"> <a href="{{route('master_setup.index')}}"><i class="btn btn-primary btn-xs waves-effect waves-light menu-icon tf-icons ti ti-chevron-right"></i></a> </td>        

          {{-- <td class="text-center">
            <a href="{{ route('master_setup.index', ['code' => 'master_setup_question_categories']) }}">
                <i class="btn btn-primary btn-xs waves-effect waves-light menu-icon tf-icons ti ti-chevron-right"></i>
            </a>
          </td> --}}
          @endif
        </tr>
        <tr>
          <td>{{$sl += 1}}.</td>
          <td>Question Difficulty</td>
          <td>Home <i class="ti ti-chevron-right ti-xs"></i> Master Setup <i class="ti ti-chevron-right ti-xs"></i> Question Difficulty</td>
          <td>
            @if($question_difficulty)
            <span class="badge  bg-label-success">Data added</span>
            @else
            <span class="badge  bg-label-danger">Data Missing</span>
            @endif
          </td>
          @if(permissionCheck(['step_of_lms_action','All Permission'])) 
          <td class="text-center">
            <a href="{{ route('master_setup.index', ['code' => 'master_setup_question_difficulty']) }}">
                <i class="btn btn-primary btn-xs waves-effect waves-light menu-icon tf-icons ti ti-chevron-right"></i>
            </a>
          </td>

          @endif
        </tr>

        <tr>
          <td>{{$sl += 1}}.</td>
          <td>Question Categories</td>
          <td>Home <i class="ti ti-chevron-right ti-xs"></i> Master Setup <i class="ti ti-chevron-right ti-xs"></i> Question Categories</td>
          <td>
            @if($question_categories)
            <span class="badge  bg-label-success">Data added</span>
            @else
            <span class="badge  bg-label-danger">Data Missing</span>
            @endif
          </td>
          @if(permissionCheck(['step_of_lms_action','All Permission'])) 
          <td class="text-center">
            <a href="{{ route('master_setup.index', ['code' => 'master_setup_question_categories']) }}">
                <i class="btn btn-primary btn-xs waves-effect waves-light menu-icon tf-icons ti ti-chevron-right"></i>
            </a>
          </td>

          @endif
        </tr>

        <tr>
          <td>{{$sl += 1}}.</td>
          <td>Gender</td>
          <td>Home <i class="ti ti-chevron-right ti-xs"></i> Master Setup <i class="ti ti-chevron-right ti-xs"></i> Gender</td>
          <td>
            @if($question_gender)
            <span class="badge  bg-label-success">Data added</span>
            @else
            <span class="badge  bg-label-danger">Data Missing</span>
            @endif
          </td>
          @if(permissionCheck(['step_of_lms_action','All Permission'])) 
          {{-- <td class="text-center"> <a href="{{route('master_setup.index')}}"><i class="btn btn-primary btn-xs waves-effect waves-light menu-icon tf-icons ti ti-chevron-right"></i></a> </td>         --}}
          <td class="text-center">
            <a href="{{ route('master_setup.index', ['code' => 'master_setup_gender']) }}">
                <i class="btn btn-primary btn-xs waves-effect waves-light menu-icon tf-icons ti ti-chevron-right"></i>
            </a>
          </td>

          @endif
        </tr>

        <tr>
          <td>{{$sl += 1}}.</td>
          <td>Section</td>
          <td>Home <i class="ti ti-chevron-right ti-xs"></i> Master Setup <i class="ti ti-chevron-right ti-xs"></i> Section</td>
          <td>
            @if($section)
            <span class="badge  bg-label-success">Data added</span>
            @else
            <span class="badge  bg-label-danger">Data Missing</span>
            @endif
          </td>
          @if(permissionCheck(['step_of_lms_action','All Permission'])) 
          {{-- <td class="text-center"> <a href="{{route('master_setup.index')}}"><i class="btn btn-primary btn-xs waves-effect waves-light menu-icon tf-icons ti ti-chevron-right"></i></a> </td>         --}}
          <td class="text-center">
            <a href="{{ route('master_setup.index', ['code' => 'master_setup_section']) }}">
                <i class="btn btn-primary btn-xs waves-effect waves-light menu-icon tf-icons ti ti-chevron-right"></i>
            </a>
          </td>

          @endif
        </tr>

        <tr>
          <td>{{$sl += 1}}.</td>
          <td>{{__('adminstaticword.AcademicStructure')}}</td>
          <td>Home <i class="ti ti-chevron-right ti-xs"></i> {{__('adminstaticword.AcademicStructure')}}</td>
          <td>
            @if($academic_structure)
            <span class="badge  bg-label-success">Data added</span>
            @else
            <span class="badge  bg-label-danger">Data Missing</span>
            @endif
          </td>
          @if(permissionCheck(['step_of_lms_action','All Permission'])) 
          <td class="text-center"> <a href="{{route('academic_structure.group.index')}}"><i class="btn btn-primary btn-xs waves-effect waves-light menu-icon tf-icons ti ti-chevron-right"></i></a>         


          @endif</td>
        </tr>



        <tr>
          <td>{{$sl += 1}}.</td>
          <td>{{__('adminstaticword.Terms')}}</td>
          <td>Home <i class="ti ti-chevron-right ti-xs"></i> {{__('adminstaticword.Curriculum')}} <i class="ti ti-chevron-right ti-xs"></i> {{__('adminstaticword.Terms')}}</td>
          <td>
            @if($terms)
            <span class="badge  bg-label-success">Data added</span>
            @else
            <span class="badge  bg-label-danger">Data Missing</span>
            @endif
          </td>
          @if(permissionCheck(['step_of_lms_action','All Permission'])) 
          <td class="text-center"> <a href="{{route('terms.index')}}"><i class="btn btn-primary btn-xs waves-effect waves-light menu-icon tf-icons ti ti-chevron-right"></i></a> </td>        


          @endif
        </tr>




        <tr>
          <td>{{$sl += 1}}.</td>
          <td>{{__('adminstaticword.Semester')}}</td>
          <td>Home <i class="ti ti-chevron-right ti-xs"></i> {{__('adminstaticword.Semester')}}</td>
          <td>
            @if($program)
            <span class="badge  bg-label-success">Data added</span>
            @else
            <span class="badge  bg-label-danger">Data Missing</span>
            @endif
          </td>
          @if(permissionCheck(['step_of_lms_action','All Permission'])) 
          <td class="text-center"> <a href="{{route('courseprogram.index')}}"><i class="btn btn-primary btn-xs waves-effect waves-light menu-icon tf-icons ti ti-chevron-right"></i></a>         


            @endif
          </td>
        </tr>


        <tr>
          <td>{{$sl += 1}}.</td>
          <td>{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Template') }}</td>
          <td>Home <i class="ti ti-chevron-right ti-xs"></i> {{__('adminstaticword.Curriculum')}} <i class="ti ti-chevron-right ti-xs"></i> {{ __('adminstaticword.Course') }} {{ __('adminstaticword.Template') }}</td>
          <td>
            @if($course_template)
            <span class="badge  bg-label-success">Data added</span>
            @else
            <span class="badge  bg-label-danger">Data Missing</span>
            @endif
          </td>
          @if(permissionCheck(['step_of_lms_action','All Permission'])) 
          <td class="text-center"> <a href="{{route('coursetemplate.index')}}"><i class="btn btn-primary btn-xs waves-effect waves-light menu-icon tf-icons ti ti-chevron-right"></i></a>       


            @endif</td>
        </tr>




        <tr>
          <td>{{$sl += 1}}.</td>
          <td>{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Master') }}</td>
          <td>Home <i class="ti ti-chevron-right ti-xs"></i> {{__('adminstaticword.Curriculum')}} <i class="ti ti-chevron-right ti-xs"></i> {{ __('adminstaticword.Course') }} {{ __('adminstaticword.Master') }}</td>
          <td>
            @if($course_master)
            <span class="badge  bg-label-success">Data added</span>
            @else
            <span class="badge  bg-label-danger">Data Missing</span>
            @endif
          </td>

          @if(permissionCheck(['step_of_lms_action','All Permission'])) 
          <td class="text-center"> <a href="{{route('course-mst.index')}}"><i class="btn btn-primary btn-xs waves-effect waves-light menu-icon tf-icons ti ti-chevron-right"></i></a> </td>        


          @endif

        </tr>


      


        <tr>
          <td>{{$sl += 1}}.</td>
          <td>{{ __('adminstaticword.RolesAndPermissions') }}  </td>
          <td>Home <i class="ti ti-chevron-right ti-xs"></i> {{__('adminstaticword.RolesAndPermissions')}}  </td>
          <td>
     
            <span class="badge  bg-label-success">Data added</span>
          
          </td>
          @if(permissionCheck(['step_of_lms_action','All Permission'])) 
          <td class="text-center"> <a href="{{route('role.index')}}"><i class="btn btn-primary btn-xs waves-effect waves-light menu-icon tf-icons ti ti-chevron-right"></i></a> </td>
          @endif
        </tr>

        <tr>
          <td>{{$sl += 1}}.</td>
          <td>{{ __('adminstaticword.Staff') }}  </td>
          <td>Home <i class="ti ti-chevron-right ti-xs"></i> {{__('adminstaticword.Users')}} <i class="ti ti-chevron-right ti-xs"></i> {{__('adminstaticword.Staff')}}  </td>
          <td>
     
            <span class="badge  bg-label-success">Data added</span>
          
          </td>

          @if(permissionCheck(['step_of_lms_action','All Permission'])) 

          <td class="text-center"> <a href="{{route('user.index')}}"><i class="btn btn-primary btn-xs waves-effect waves-light menu-icon tf-icons ti ti-chevron-right"></i></a> </td>

          @endif
        </tr>


        
        <tr>
          <td>{{$sl += 1}}.</td>
          <td>{{ __('adminstaticword.Teacher') }}  </td>
          <td>Home <i class="ti ti-chevron-right ti-xs"></i> {{__('adminstaticword.Users')}} <i class="ti ti-chevron-right ti-xs"></i> {{__('adminstaticword.Teacher')}}  </td>

          <td>

            @if($teacher)
            <span class="badge  bg-label-success">Data added</span>
            @else
            <span class="badge  bg-label-danger">Data Missing</span>
            @endif
          </td>
          @if(permissionCheck(['step_of_lms_action','All Permission'])) 

          <td class="text-center"> <a href="{{route('adminteacher.index' )}}"><i class="btn btn-primary btn-xs waves-effect waves-light menu-icon tf-icons ti ti-chevron-right"></i></a> </td>

          @endif
        </tr>

        <tr>
          <td>{{$sl += 1}}.</td>
          <td>{{ __('adminstaticword.Active') }} {{ __('adminstaticword.Course') }} </td>
          <td>Home <i class="ti ti-chevron-right ti-xs"></i> {{__('adminstaticword.Curriculum')}} <i class="ti ti-chevron-right ti-xs"></i> {{ __('adminstaticword.Active') }} {{ __('adminstaticword.Course') }} </td>
          <td>
            @if($courses)
            <span class="badge  bg-label-success">Data added</span>
            @else
            <span class="badge  bg-label-danger">Data Missing</span>
            @endif
          </td>
          @if(permissionCheck(['step_of_lms_action','All Permission'])) 
          <td class="text-center"> <a href="{{route('course.index')}}"><i class="btn btn-primary btn-xs waves-effect waves-light menu-icon tf-icons ti ti-chevron-right"></i></a> </td>        

          @endif
        </tr>

        <tr>
          <td>{{$sl += 1}}.</td>

          <td>{{ __('adminstaticword.Student') }}  </td>
          <td>Home <i class="ti ti-chevron-right ti-xs"></i> {{__('adminstaticword.Users')}} <i class="ti ti-chevron-right ti-xs"></i> {{__('adminstaticword.Student')}}  </td>

          <td>

            @if($student)
            <span class="badge  bg-label-success">Data added</span>
            @else
            <span class="badge  bg-label-danger">Data Missing</span>
            @endif
          </td>
          @if(permissionCheck(['step_of_lms_action','All Permission'])) 

          <td class="text-center"> <a href="{{route('student.index')}}"><i class="btn btn-primary btn-xs waves-effect waves-light menu-icon tf-icons ti ti-chevron-right"></i></a> </td>
            @endif
        </tr>




        <tr>
          <td>{{$sl += 1}}.</td>
          <td>{{ __('adminstaticword.O.M.P')}} {{ __('adminstaticword.Details')}}</td>
          <td>Home <i class="ti ti-chevron-right ti-xs"></i> {{ __('adminstaticword.Routine') }} {{ __('adminstaticword.Management') }} <i class="ti ti-chevron-right ti-xs"></i> {{ __('adminstaticword.O.M.P')}} {{ __('adminstaticword.Details')}}</td>
          <td>
            @if($omp)
            <span class="badge  bg-label-success">Data added</span>
            @else
            <span class="badge  bg-label-danger">Data Missing</span>
            @endif
          </td>
          @if(permissionCheck(['step_of_lms_action','All Permission'])) 
          <td class="text-center"> <a href="{{route('omp.index')}}"><i class="btn btn-primary btn-xs waves-effect waves-light menu-icon tf-icons ti ti-chevron-right"></i></a> </td>        


          @endif
        </tr>

        <tr>
          <td>{{$sl += 1}}.</td>
          <td>{{ __('adminstaticword.Routine')}} {{ __('adminstaticword.Schedule')}} </td>
          <td>Home <i class="ti ti-chevron-right ti-xs"></i> {{ __('adminstaticword.Routine') }} {{ __('adminstaticword.Management') }} <i class="ti ti-chevron-right ti-xs"></i> {{ __('adminstaticword.Routine')}} {{ __('adminstaticword.Schedule')}} </td>
          <td>
            @if($routine_shedule)
            <span class="badge  bg-label-success">Data added</span>
            @else
            <span class="badge  bg-label-danger">Data Missing</span>
            @endif
          </td>
          @if(permissionCheck(['step_of_lms_action','All Permission'])) 
          <td class="text-center"> <a href="{{route('routine.route_schedule')}}"><i class="btn btn-primary btn-xs waves-effect waves-light menu-icon tf-icons ti ti-chevron-right"></i></a>        


            @endif


          </td>
        </tr>




        <tr>
          <td>{{$sl += 1}}.</td>
          <td>{{ __('adminstaticword.Question') }} {{ __('adminstaticword.Bank') }} </td>
          <td>Home <i class="ti ti-chevron-right ti-xs"></i> {{__('adminstaticword.Examinations')}} <i class="ti ti-chevron-right ti-xs"></i> {{ __('adminstaticword.Question') }} {{ __('adminstaticword.Bank') }}</td>
          <td>
            @if($question_back)
            <span class="badge  bg-label-success">Data added</span>
            @else
            <span class="badge  bg-label-danger">Data Missing</span>
            @endif
          </td>
          @if(permissionCheck(['step_of_lms_action','All Permission'])) 
          <td class="text-center"> <a href="{{route('question.index')}}"><i class="btn btn-primary btn-xs waves-effect waves-light menu-icon tf-icons ti ti-chevron-right"></i></a> </td>        


          @endif
        </tr>

        <tr>
          <td>{{$sl += 1}}.</td>
          <td>{{ __('adminstaticword.Libraries') }} </td>
          <td>Home <i class="ti ti-chevron-right ti-xs"></i> {{__('adminstaticword.Examinations')}} <i class="ti ti-chevron-right ti-xs"></i> {{ __('adminstaticword.Libraries') }} </td>
          <td>
            @if($libraries)
            <span class="badge  bg-label-success">Data added</span>
            @else
            <span class="badge  bg-label-danger">Data Missing</span>
            @endif
          </td>
          @if(permissionCheck(['step_of_lms_action','All Permission'])) 
          <td class="text-center"> <a href="{{route('library')}}"><i class="btn btn-primary btn-xs waves-effect waves-light menu-icon tf-icons ti ti-chevron-right"></i></a> </td>        


          @endif
        </tr>


        <tr>
          <td>{{$sl += 1}}.</td>
          <td>{{ __('adminstaticword.Exam') }} {{__('adminstaticword.Templates') }} </td>
          <td>Home <i class="ti ti-chevron-right ti-xs"></i> {{__('adminstaticword.Examinations')}} <i class="ti ti-chevron-right ti-xs"></i> {{ __('adminstaticword.Exam') }} {{__('adminstaticword.Templates') }} </td>
          <td>
            @if($exam_template)
            <span class="badge  bg-label-success">Data added</span>
            @else
            <span class="badge  bg-label-danger">Data Missing</span>
            @endif
          </td>
          @if(permissionCheck(['step_of_lms_action','All Permission'])) 
          <td class="text-center"> <a href="{{route('exam_template')}}"><i class="btn btn-primary btn-xs waves-effect waves-light menu-icon tf-icons ti ti-chevron-right"></i></a> </td>        


          @endif
        </tr>


        <tr>
          <td>{{$sl += 1}}.</td>
          <td>{{ __('adminstaticword.Examination') }} {{__('adminstaticword.Centre') }} </td>
          <td>Home <i class="ti ti-chevron-right ti-xs"></i> {{__('adminstaticword.Examinations')}} <i class="ti ti-chevron-right ti-xs"></i> {{ __('adminstaticword.Examination') }} {{__('adminstaticword.Centre') }} </td>
          <td>
            @if($exam_center)
            <span class="badge  bg-label-success">Data added</span>
            @else
            <span class="badge  bg-label-danger">Data Missing</span>
            @endif
          </td>
          @if(permissionCheck(['step_of_lms_action','All Permission'])) 
          <td class="text-center"> <a href="{{route('exam_setup')}}"><i class="btn btn-primary btn-xs waves-effect waves-light menu-icon tf-icons ti ti-chevron-right"></i></a> </td>        


          @endif
        </tr>








      </tbody>
    </table>
  </div>
</div>



@endsection

@section('scripts')


@endsection