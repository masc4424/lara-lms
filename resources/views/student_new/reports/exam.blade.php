@extends(view_student.'/layouts.master')
@section('title', __('adminstaticword.My').' '.__('adminstaticword.ExaminationPerformance'))
@section('parent_url', 'javascript:void(0);')
@section('parent_title', 'Reports & Analytics')
@section('body')

<style type="text/css">
#navs-top-profile #exam_summary
{
  display: none;
}
.card-inner .card {
  box-shadow: 0 0.25rem 1.125rem rgba(75, 70, 92, 0.27);
}
</style>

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
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">{{__('adminstaticword.My')}} {{__('adminstaticword.ExaminationPerformance')}}</h5>
    </div>
  </div>
</div>

<form class="row g-2" id="validation-form" method="get" action="{{route('student.reports.exam')}}" enctype="multipart/form-data">
  
  <div class="col-md-2 mb-3">
    <div class="form-group">
      <select id="term_id" name="term_id" class="form-select select2 filter_multi" data-next-id="program_id" data-next-url="{{route('ajax.getProgramListByTerm')}}" data-next-value="{{$program_id}}" data-success-next-id="course_id" data-success-next-url="{{route('ajax.course_by_programterm_user')}}" data-success-next-value="{{$course_id}}" data-allow-clear="true" data-placeholder="Select {{__('adminstaticword.Term')}}">
        <option value="">{{__('adminstaticword.Term')}}</option>
        @foreach($terms as $key => $term)
          <option value="{{$term->term_id}}"
            @if($term->term_id == $term_id || (!isset($term_id) && $key == 0)) selected @endif>
            {{$term->term_name}}
          </option>
        @endforeach
      </select>
    </div>
  </div>

  <div class="col-md-2 mb-3">
    <div class="form-group">
      <select id="program_id" name="program_id" class="form-select select2 filter_multi" data-next-id="course_id" data-next-url="{{route('ajax.course_by_programterm_user')}}" data-next-value="{{$course_id}}" data-success-next-id="exam_id" data-success-next-url="{{route('ajax.get_exam_program_term_course_user')}}" data-success-next-value="{{$exam_id}}" data-allow-clear="true" data-placeholder="Select {{__('adminstaticword.Semester')}}">
        <option value="">{{__('adminstaticword.Programme')}}</option>
        @foreach($programs as $program)
        <option value="{{$program->program_id}}" {{($program->program_id==$program_id) ? 'selected' : ''}}>{{$program->name}}</option>
        @endforeach
      </select>
    
    </div>
  </div>

  <div class="col-md-2 mb-3">
    <div class="form-group">
      <select id="course_id" name="course_id" class="form-select select2 filter_multi" data-next-id="exam_id" data-next-url="{{route('ajax.get_exam_program_term_course_user')}}" data-next-value="{{$exam_id}}"  data-allow-clear="true" data-placeholder="Select {{__('adminstaticword.Course')}}">
        <option value="">{{__('adminstaticword.Course')}}</option>
      </select>
    </div>
  </div>
  <div class="col-md-2 mb-3">
    <div class="form-group">
      <select id="exam_id" name="exam_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select {{__('adminstaticword.Exam')}}">
        <option value="">{{__('adminstaticword.Select')}} {{__('adminstaticword.Exam')}}</option>
        @foreach($list_exam as $key=>$exam)
        <option value="{{$key}}" {{($key==$exam_id) ? 'selected' : ''}}>{{$exam}}</option>
        @endforeach
      </select>
    </div>
  </div>
  <div class="col-md-2 mb-3">
    <button class="btn btn-primary waves-effect waves-light" type="submit" id="showReport">
      <i class="ti ti-eye me-1"></i>{{__('adminstaticword.ShowReport')}}
    </button>
  </div>
</form>
@if($exam_id)
<div class="card text-center card-inner">
  <div class="card-body">
    <h4 class="card-title mb-0">{{$exam_info->name}}</h4>
    <div class="nav-align-top mb-4">
      <ul class="nav nav-tabs" role="tablist">
        <li class="nav-item" role="presentation">
          <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#navs-top-home" aria-controls="navs-top-home" aria-selected="true">
          {{ __('adminstaticword.Exam') }} {{ __('adminstaticword.Summary') }}
          </button>
        </li>
        <li class="nav-item" role="presentation">
          <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-top-profile" aria-controls="navs-top-profile" aria-selected="false" tabindex="-1">
          {{ __('adminstaticword.Ranks') }}
          </button>
        </li>
      </ul>
      <div class="tab-content px-0">
        <div class="tab-pane fade show active" id="navs-top-home" role="tabpanel">
          <div class="row">
            <div class="col-12">
              <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
                <div class="d-flex justify-content-between align-items-start">
                  <div class="me-4">
                    <h5 class="mb-0"> {{__('adminstaticword.My')}} {{__('adminstaticword.Result')}} <span class="badge {{$my_rank->pass_marks <= $my_rank->get_marks ? 'bg-label-success' : 'bg-label-danger' }} ms-1">{{$my_rank->pass_marks <= $my_rank->get_marks ? 'Pass' : 'Fail' }}</span> </h5>
                  </div>
                  <div class="me-4">
                    <h5 class="mb-0"> {{__('adminstaticword.My')}} {{ __('adminstaticword.Rank') }} <span class="badge bg-label-primary ms-1">{{$my_rank->student_rank}}<sub>/{{count($Rank_list)}}</sub></span> </h5>
                  </div>
                  <div class="me-4">
                    <h5 class="mb-0"> {{__('adminstaticword.My')}} {{ __('adminstaticword.Score') }} <span class="badge bg-label-primary ms-1">{{ sprintf('%.1f', $my_rank->get_marks) }}<sub>/{{ sprintf('%.1f', $my_rank->total_marks) }}</sub></span> </h5>
                  </div>
                  <div>
                    <h5 class="mb-0"> {{__('adminstaticword.HighestScore')}} <span class="badge bg-label-primary ms-1">{{ sprintf('%.1f', $Rank_list[0]->get_marks) }}<sub>/{{ sprintf('%.1f', $my_rank->total_marks) }}</sub></span> </h5>
                  </div>
                </div>
                <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light form-open" data-action="" id="exam_summary" data-title="{{ __('adminstaticword.New') }} {{ __('adminstaticword.AcademicStructure') }}">
                  <i class="ti ti-download me-1"></i>{{__('adminstaticword.DownloadReport')}}
                </a>
              </div>
            </div>
          </div>
          <div class="table-responsive text-nowrap border mb-3">
            <table class="table">
              <thead>
                <tr>
                  <th class="border-bottom">{{ __('adminstaticword.PassingMarks') }}</th>
                  <th class="border-bottom">{{ __('adminstaticword.Attempted') }}</th>
                  <th class="border-bottom">{{ __('adminstaticword.Correct') }}</th>
                  <th class="border-bottom">{{ __('adminstaticword.Partially') }} {{ __('adminstaticword.Correct') }}</th>
                  <th class="border-bottom">{{ __('frontstaticword.Incorrect') }}</th>
                  <th class="border-bottom">{{ __('adminstaticword.Not') }} {{ __('adminstaticword.Attempted') }}</th>
                  {{-- <th class="border-bottom">Time Taken</th> !--}}
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td class="py-3">{{$exam_info->pass_marks}}</td>

                  <td class="py-3">{{ $my_rank->attempted}}<sub>/{{$exam_info->max_attempt_question}}</sub></td>
                  <td class="py-3">{{$my_rank->get_correct}}<sub>/{{$exam_info->max_attempt_question}}</sub></td>
                  <td class="py-3">{{$my_rank->get_pertial_correct}}<sub>/{{$exam_info->max_attempt_question}}</sub></td>
                  <td class="py-3">{{$my_rank->get_incorrect}}<sub>/{{$exam_info->max_attempt_question}}</sub></td>
                  <td class="py-3">{{$exam_info->max_attempt_question - $my_rank->attempted}}<sub>/{{$exam_info->max_attempt_question}}</sub></td>

                  {{-- <td class="py-3">5 min<sub>/{{$exam_info->duration}} min</sub></td> !--}}
                </tr>
              </tbody>
            </table>
          </div>
          <div class="row d-flex">
            <div class="col-md-6 col-sm-12">
              <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                  <div>
                    <h5 class="card-title mb-0">{{ __('adminstaticword.My') }} {{ __('frontstaticword.Response') }} {{ __('adminstaticword.Analysis') }}</h5>
                  </div>
                </div>
                <div class="card-body">
                  <div id="analysisChart"></div>
                </div>
              </div>
            </div>
            <div class="col-md-6 col-sm-12">
              <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                  <div>
                    <h5 class="card-title mb-0">{{ __('adminstaticword.Accuracy') }}</h5>
                  </div>
                </div>
                <div class="card-body">
                  <div id="accuracyChart"></div>
                </div>
              </div>

              <div class="card mt-2">
                <div class="card-header d-flex align-items-center justify-content-between">
                  <div>
                    <h5 class="card-title mb-0">{{ __('adminstaticword.percentile') }}</h5>
                  </div>
                </div>
                <div class="card-body">
                  <div id="percentileChart"></div>
                </div>
              </div>
            </div>
          </div>


          <div class="card mt-4">

            @if($result_summary_details)
            <div class="table-responsive text-nowrap">
              <table class="table">
                <thead>
                  <tr>
                    
                    <th>{{ __('adminstaticword.Section') }}</th>
                    <th>{{ __('adminstaticword.YourScore') }}</th>
                    <th>{{ __('adminstaticword.Correct') }}</th>
                    <th class="border-bottom">Partially Correct</th>
                    <th>{{ __('adminstaticword.In') }} {{ __('adminstaticword.Correct') }}</th>
                    <th>{{ __('adminstaticword.Not') }} {{ __('adminstaticword.Attempted') }}</th>
                    {{-- <th>{{ __('adminstaticword.Time') }} {{ __('adminstaticword.Taken') }}</th> !--}}
                    {{-- <th class="text-center">{{ __('adminstaticword.Result') }}</th> !--}}
                  </tr>
                </thead>
                <tbody>
                        @foreach($result_summary_details as $key=>$value)
                        <tr>
                        <td>{{$value->group_name ? $value->group_name : $value->configuration_name}}</td>
                        <td><b>{{ sprintf('%.1f', $value->get_marks) }}/</b>{{ sprintf('%.1f', $value->total_marks) }}</td>
                        <td><b>{{$value->get_correct}}/</b>{{$value->total_question}}</td>
                        
                        <td><b>{{$value->get_pertial_correct}}/</b>{{$value->total_question}}</td>
                        
                        <td><b>{{$value->get_incorrect}}/</b>{{$value->total_question}}</td>
                        <td><b>{{$value->not_attempted}}/</b>{{$value->total_question}}</td>
                        {{-- <td><b>23/</b>90 min</td> !--}}
                        {{-- 
                        @if($value->pass_marks <= $value->get_marks)
                        <td class="text-center"><sapan class="text-success">{{ __('adminstaticword.Pass') }}</sapan></td>
                        @else
                        <td class="text-center"><sapan class="text-danger">{{ __('adminstaticword.Faild') }}</sapan></td>
                        @endif
                        !--}}
                        </tr>
                        @endforeach
                        
                      </tbody>
              </table>
            </div>
            @else
              <p class="p-5 text-danger">{{ __('adminstaticword.Result') }} {{ __('adminstaticword.Not') }} {{ __('adminstaticword.to') }} {{ __('adminstaticword.Publish') }}</p>
            @endif
          </div>

        </div>


        <div class="tab-pane fade" id="navs-top-profile" role="tabpanel">
          <div class="row">
            <div class="col-12">
              <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
                <div class="d-flex justify-content-between align-items-start">
                  <div class="me-4">
                    <h5 class="mb-0"> {{ __('adminstaticword.My') }} {{ __('adminstaticword.Result') }} <span class="badge {{$my_rank->pass_marks <= $my_rank->get_marks ? 'bg-label-success' : 'bg-label-danger' }} ms-1">{{$my_rank->pass_marks <= $my_rank->get_marks ? 'Pass' : 'Fail' }}</span> </h5>
                  </div>
                  <div class="me-4">
                    <h5 class="mb-0"> {{ __('adminstaticword.My') }} {{ __('adminstaticword.Rank') }} <span class="badge bg-label-primary ms-1">{{$my_rank->student_rank}}</span> </h5>
                  </div>
                  <div class="me-4">
                    <h5 class="mb-0"> {{ __('adminstaticword.My') }} {{ __('adminstaticword.Score') }} <span class="badge bg-label-primary ms-1">{{$my_rank->get_marks}}<sub>/{{$my_rank->total_marks}}</sub></span> </h5>
                  </div>
                  <div>
                    <h5 class="mb-0"> {{ __('adminstaticword.HighestScore') }} <span class="badge bg-label-primary ms-1">{{$Rank_list[0]->get_marks}}<sub>/{{$my_rank->total_marks}}</sub></span> </h5>
                  </div>
                </div>
                <!-- <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light form-open" data-title="{{ __('adminstaticword.New') }} {{ __('adminstaticword.AcademicStructure') }}">
                  <i class="ti ti-download me-1"></i>Download Report
                </a> -->
              </div>
            </div>
          </div>
          <div class="card-datatable table-responsive border">
            <table class="datatables table">
              <thead>
                <tr>
                  <th>{{ __('adminstaticword.Rank') }}</th>
                  <th>{{ __('adminstaticword.Student') }}</th>
                  <th>{{ __('adminstaticword.Score') }}</th>
                </tr>
              </thead>
              <tbody>

                @foreach($Rank_list as $key=>$value)
                <tr>
                  <td><div class="d-flex justify-content-start align-items-center user-name">{{$value->student_rank}}</div></td>
                  <td>
                    <div class="d-flex justify-content-start align-items-center user-name">
                      <div class="avatar-wrapper">
                        <div class="avatar me-2">

                          @if(!empty($value->user_img))
              <img src="{{App\Helpers\ImageHelper::file_get_path('profile_img/'.$value->user_img)}}" alt="user-avatar" class="rounded-circle" id="uploadedAvatar">
            @else
            <img src="{{ Avatar::create($value->fname)->toBase64() }}" alt="user-avatar" class="rounded-circle" id="uploadedAvatar">
            @endif

                        </div>
                      </div>
                      <div class="d-flex flex-column">
                        <span class="emp_name text-truncate">{{$value->fname}} {{$value->mname}} {{$value->lname}} </span>
                      </div>
                    </div>
                  </td>
                  <td><div class="d-flex justify-content-start align-items-center user-name">{{$value->get_marks}}</div></td>
                </tr>
                @endforeach
                
              </tbody>
            </table>
          </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@else
<div class="card mt-2 text-center">
  <div class="card-body py-5">
    <h5 class="card-title">{{ __('adminstaticword.Noexamreportlinedup') }}</h5>
    <p class="card-text">{{ __('adminstaticword.Examreports') }}</p>
  </div>
</div>
@endif

@endsection

@section('scripts')
<script>
  var chartData = JSON.parse('{!!$chartData!!}');
  var columns = [0,1];

  // $("#navs-top-profile .btn-primary").css("display", "none");
</script>

<script type="text/JavaScript" src="https://cdnjs.cloudflare.com/ajax/libs/jQuery.print/1.6.0/jQuery.print.js"></script>
<script src='{{asset(theme."assets/page/student/report_exam.js?v=".time())}}'></script>
@endsection

