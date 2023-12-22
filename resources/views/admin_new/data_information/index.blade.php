@extends(view_admin.'/layouts.master')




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
          
          <th class="text-center">{{ __('adminstaticword.Action') }}</th>
        </tr>
      </thead>
      <tbody>

        @php
        $sl = 0;
        @endphp
        <tr>
          <td>{{$sl += 1}}.</td>
          <td>Examination Name</td>
          <td>Home > Master Setup > Examination</td>
          <td>
            @if($examination_name)
            <span class="badge  bg-label-success">Add Data</span>
            @else
            <span class="badge  bg-label-danger">In-Complete</span>
            @endif
          </td>
          <td> <a href="{{route('master_setup.index')}}"><i class="menu-icon tf-icons ti ti-speakerphone"></i></a> </td>
        </tr>
        <tr>
          <td>{{$sl += 1}}.</td>
          <td>Question Difficulty</td>
          <td>Home > Master Setup > Question Difficulty</td>
          <td>
            @if($question_difficulty)
            <span class="badge  bg-label-success">Add Data</span>
            @else
            <span class="badge  bg-label-danger">In-Complete</span>
            @endif
          </td>
          <td> <a href="{{route('master_setup.index')}}"><i class="menu-icon tf-icons ti ti-speakerphone"></i></a> </td>
        </tr>

        <tr>
          <td>{{$sl += 1}}.</td>
          <td>Question Categories</td>
          <td>Home > Master Setup > Question Categories</td>
          <td>
            @if($question_categories)
            <span class="badge  bg-label-success">Add Data</span>
            @else
            <span class="badge  bg-label-danger">In-Complete</span>
            @endif
          </td>
          <td> <a href="{{route('master_setup.index')}}"><i class="menu-icon tf-icons ti ti-speakerphone"></i></a> </td>
        </tr>

        <tr>
          <td>{{$sl += 1}}.</td>
          <td>Gender</td>
          <td>Home > Master Setup > Gender</td>
          <td>
            @if($question_gender)
            <span class="badge  bg-label-success">Add Data</span>
            @else
            <span class="badge  bg-label-danger">In-Complete</span>
            @endif
          </td>
          <td> <a href="{{route('master_setup.index')}}"><i class="menu-icon tf-icons ti ti-speakerphone"></i></a> </td>
        </tr>

        <tr>
          <td>{{$sl += 1}}.</td>
          <td>Section</td>
          <td>Home > Master Setup > Section</td>
          <td>
            @if($section)
            <span class="badge  bg-label-success">Add Data</span>
            @else
            <span class="badge  bg-label-danger">In-Complete</span>
            @endif
          </td>
          <td> <a href="{{route('master_setup.index')}}"><i class="menu-icon tf-icons ti ti-speakerphone"></i></a> </td>
        </tr>

        <tr>
          <td>{{$sl += 1}}.</td>
          <td>{{__('adminstaticword.AcademicStructure')}}</td>
          <td>Home > {{__('adminstaticword.AcademicStructure')}}</td>
          <td>
            @if($academic_structure)
            <span class="badge  bg-label-success">Add Data</span>
            @else
            <span class="badge  bg-label-danger">In-Complete</span>
            @endif
          </td>
          <td> <a href="{{route('academic_structure.group.index')}}"><i class="menu-icon tf-icons ti ti-speakerphone"></i></a> </td>
        </tr>



        <tr>
          <td>{{$sl += 1}}.</td>
          <td>{{__('adminstaticword.Terms')}}</td>
          <td>Home > {{__('adminstaticword.Curriculum')}} > {{__('adminstaticword.Terms')}}</td>
          <td>
            @if($terms)
            <span class="badge  bg-label-success">Add Data</span>
            @else
            <span class="badge  bg-label-danger">In-Complete</span>
            @endif
          </td>
          <td> <a href="{{route('terms.index')}}"><i class="menu-icon tf-icons ti ti-speakerphone"></i></a> </td>
        </tr>




        <tr>
          <td>{{$sl += 1}}.</td>
          <td>{{__('adminstaticword.Programs')}}</td>
          <td>Home > {{__('adminstaticword.Programs')}}</td>
          <td>
            @if($program)
            <span class="badge  bg-label-success">Add Data</span>
            @else
            <span class="badge  bg-label-danger">In-Complete</span>
            @endif
          </td>
          <td> <a href="{{route('courseprogram.index')}}"><i class="menu-icon tf-icons ti ti-speakerphone"></i></a> </td>
        </tr>


        <tr>
          <td>{{$sl += 1}}.</td>
          <td>{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Template') }}</td>
          <td>Home > {{__('adminstaticword.Curriculum')}} > {{ __('adminstaticword.Course') }} {{ __('adminstaticword.Template') }}</td>
          <td>
            @if($course_template)
            <span class="badge  bg-label-success">Add Data</span>
            @else
            <span class="badge  bg-label-danger">In-Complete</span>
            @endif
          </td>
          <td> <a href="{{route('coursetemplate.index')}}"><i class="menu-icon tf-icons ti ti-speakerphone"></i></a> </td>
        </tr>

        <tr>
          <td>{{$sl += 1}}.</td>
          <td>{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Master') }}</td>
          <td>Home > {{__('adminstaticword.Curriculum')}} > {{ __('adminstaticword.Course') }} {{ __('adminstaticword.Master') }}</td>
          <td>
            @if($course_master)
            <span class="badge  bg-label-success">Add Data</span>
            @else
            <span class="badge  bg-label-danger">In-Complete</span>
            @endif
          </td>
          <td> <a href="{{route('course-mst.index')}}"><i class="menu-icon tf-icons ti ti-speakerphone"></i></a> </td>

        </tr>


      


        <tr>
          <td>{{$sl += 1}}.</td>
          <td>{{ __('adminstaticword.RolesAndPermissions') }}  </td>
          <td>Home > {{__('adminstaticword.RolesAndPermissions')}}  </td>
          <td>
     
            <span class="badge  bg-label-success">Add Data</span>
          
          </td>
          <td> <a href="{{route('role.index')}}"><i class="menu-icon tf-icons ti ti-speakerphone"></i></a> </td>
        </tr>

        <tr>
          <td>{{$sl += 1}}.</td>
          <td>{{ __('adminstaticword.Staff') }}  </td>
          <td>Home > {{__('adminstaticword.Users')}} > {{__('adminstaticword.Staff')}}  </td>
          <td>
     
            <span class="badge  bg-label-success">Add Data</span>
          
          </td>
          <td> <a href="{{route('user.index')}}"><i class="menu-icon tf-icons ti ti-speakerphone"></i></a> </td>
        </tr>


        
        <tr>
          <td>{{$sl += 1}}.</td>
          <td>{{ __('adminstaticword.Teacher') }}  </td>
          <td>Home > {{__('adminstaticword.Users')}} > {{__('adminstaticword.Teacher')}}  </td>

          <td>

            @if($teacher)
            <span class="badge  bg-label-success">Add Data</span>
            @else
            <span class="badge  bg-label-danger">In-Complete</span>
            @endif
          </td>

          <td> <a href="{{route('adminteacher.index')}}"><i class="menu-icon tf-icons ti ti-speakerphone"></i></a> </td>
        </tr>

        <tr>
          <td>{{$sl += 1}}.</td>
          <td>{{ __('adminstaticword.Student') }}  </td>
          <td>Home > {{__('adminstaticword.Users')}} > {{__('adminstaticword.Student')}}  </td>

          <td>

            @if($student)
            <span class="badge  bg-label-success">Add Data</span>
            @else
            <span class="badge  bg-label-danger">In-Complete</span>
            @endif
          </td>

          <td> <a href="{{route('student.index')}}"><i class="menu-icon tf-icons ti ti-speakerphone"></i></a> </td>
        </tr>

        <tr>
          <td>{{$sl += 1}}.</td>
          <td>{{ __('adminstaticword.Active') }} {{ __('adminstaticword.Course') }} </td>
          <td>Home > {{__('adminstaticword.Curriculum')}} > {{ __('adminstaticword.Active') }} {{ __('adminstaticword.Course') }} </td>
          <td>
            @if($courses)
            <span class="badge  bg-label-success">Add Data</span>
            @else
            <span class="badge  bg-label-danger">In-Complete</span>
            @endif
          </td>
          <td> <a href="{{route('course.index')}}"><i class="menu-icon tf-icons ti ti-speakerphone"></i></a> </td>
        </tr>




        <tr>
          <td>{{$sl += 1}}.</td>
          <td>{{ __('adminstaticword.O.M.P')}} {{ __('adminstaticword.Details')}}</td>
          <td>Home > {{ __('adminstaticword.Routine') }} {{ __('adminstaticword.Management') }} > {{ __('adminstaticword.O.M.P')}} {{ __('adminstaticword.Details')}}</td>
          <td>
            @if($omp)
            <span class="badge  bg-label-success">Add Data</span>
            @else
            <span class="badge  bg-label-danger">In-Complete</span>
            @endif
          </td>
          <td> <a href="{{route('omp.index')}}"><i class="menu-icon tf-icons ti ti-speakerphone"></i></a> </td>
        </tr>

        <tr>
          <td>{{$sl += 1}}.</td>
          <td>{{ __('adminstaticword.Routine')}} {{ __('adminstaticword.Schedule')}} </td>
          <td>Home > {{ __('adminstaticword.Routine') }} {{ __('adminstaticword.Management') }} > {{ __('adminstaticword.Routine')}} {{ __('adminstaticword.Schedule')}} </td>
          <td>
            @if($routine_shedule)
            <span class="badge  bg-label-success">Add Data</span>
            @else
            <span class="badge  bg-label-danger">In-Complete</span>
            @endif
          </td>
          <td> <a href="{{route('routine.route_schedule')}}"><i class="menu-icon tf-icons ti ti-speakerphone"></i></a> </td>
        </tr>




        <tr>
          <td>{{$sl += 1}}.</td>
          <td>{{ __('adminstaticword.Question') }} {{ __('adminstaticword.Bank') }} </td>
          <td>Home > {{__('adminstaticword.Examinations')}} > {{ __('adminstaticword.Question') }} {{ __('adminstaticword.Bank') }}</td>
          <td>
            @if($question_back)
            <span class="badge  bg-label-success">Add Data</span>
            @else
            <span class="badge  bg-label-danger">In-Complete</span>
            @endif
          </td>
          <td> <a href="{{route('question.index')}}"><i class="menu-icon tf-icons ti ti-speakerphone"></i></a> </td>
        </tr>

        <tr>
          <td>{{$sl += 1}}.</td>
          <td>{{ __('adminstaticword.Libraries') }} </td>
          <td>Home > {{__('adminstaticword.Examinations')}} > {{ __('adminstaticword.Libraries') }} </td>
          <td>
            @if($libraries)
            <span class="badge  bg-label-success">Add Data</span>
            @else
            <span class="badge  bg-label-danger">In-Complete</span>
            @endif
          </td>
          <td> <a href="{{route('library')}}"><i class="menu-icon tf-icons ti ti-speakerphone"></i></a> </td>
        </tr>


        <tr>
          <td>{{$sl += 1}}.</td>
          <td>{{ __('adminstaticword.Exam') }} {{__('adminstaticword.Templates') }} </td>
          <td>Home > {{__('adminstaticword.Examinations')}} > {{ __('adminstaticword.Exam') }} {{__('adminstaticword.Templates') }} </td>
          <td>
            @if($exam_template)
            <span class="badge  bg-label-success">Add Data</span>
            @else
            <span class="badge  bg-label-danger">In-Complete</span>
            @endif
          </td>
          <td> <a href="{{route('exam_template')}}"><i class="menu-icon tf-icons ti ti-speakerphone"></i></a> </td>
        </tr>


        <tr>
          <td>{{$sl += 1}}.</td>
          <td>{{ __('adminstaticword.Examination') }} {{__('adminstaticword.Centre') }} </td>
          <td>Home > {{__('adminstaticword.Examinations')}} > {{ __('adminstaticword.Examination') }} {{__('adminstaticword.Centre') }} </td>
          <td>
            @if($exam_center)
            <span class="badge  bg-label-success">Add Data</span>
            @else
            <span class="badge  bg-label-danger">In-Complete</span>
            @endif
          </td>
          <td> <a href="{{route('exam_setup')}}"><i class="menu-icon tf-icons ti ti-speakerphone"></i></a> </td>
        </tr>








      </tbody>
    </table>
  </div>
</div>



@endsection

@section('scripts')


@endsection