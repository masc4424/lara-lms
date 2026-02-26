@extends(view_student.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{route('student.course.index')}}">{{__('adminstaticword.Course')}}</a>
</li>
<li class="breadcrumb-item">
  <a href="{{route('student.course.content',$row->id)}}">{{$row->title}}</a>
</li>
@endsection
@section('hasCollapsedMenu', 'layout-menu-collapsed')
@section('title', $title)
@section('body')
<div class="row invoice-preview mt-3 poll-container" data-total-questions="{{$pollTotalQuestions}}">
  <div class="col-9 mb-md-0 mb-4">
    @foreach($pollQuestions as $key => $question)
    <div class="poll-question @if($key==0) active @endif" data-question-number="{{$key+1}}" data-poll-content-id="{{$question->poll_content_id}}">
      <form class="examination" id="poll_{{$key+1}}" action="{{route('student.poll.submit')}}" method="post">
        <div class="card">
        <div class="card-header">
          <div class="d-flex justify-content-between">
            <div class="d-flex">
              <a href="{{ route('student.course.content', $row->id) }}"><i class="ti ti-arrow-left ti-sm me-2"></i></a>
              <h5>Poll</h5>
              @if(!$isPollExpired)
                <span class="btn btn-label-primary btn-sm h-75 ms-2">{{ $pollExpirationMessage }}</p>
              @else
               <span class="btn btn-label-secondary btn-sm h-75 ms-2">Expired</span>
              @endif
            </div>
            <div>
              {!! $content_navigation !!}
            </div>
          </div>
          <div class="d-flex justify-content-center">
            <a class="prev-poll" href="javascript:void(0);"><i class="ti ti-chevron-left ti-sm"></i></a>
            <div class="current-poll px-3">{{ $key + 1 }}/{{ $pollTotalQuestions }}</div>
            <a class="next-poll" href="javascript:void(0);"><i class="ti ti-chevron-right ti-sm"></i></a>
          </div>
        </div>

          <!-- <div class="card-body">
            <div class="mb-2 gap-1">
              <div class="me-1">
                <h5 class="mb-1">{{$question->question_txt}}</h5>
              </div>
              @switch($question->question_type)
                @case('mcq')
                  <p class="mt-4">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.anyoneofthefollowing') }}-  </p>
                  <div class="w-100">
                    @for($i=1;$i<=$question->maxoption;$i++)
                    @php $option_id = 'option_id_'.$i; $option_value = 'option_'.$i; $option_checked = 'option_checked_'.$i; $option_total = 'option_total_'.$i; $option_user = 'option_user_'.$i; @endphp
                    <div class="plan-statistics mt-3">
                      <div class="d-flex justify-content-between">
                        <div class="form-check">
                          <input class="form-check-input answer-option" type="radio" value="{{$question->$option_id}}" name="answer_option[{{$question->poll_content_id}}]" id="pollAns{{$question->$option_id}}" @if($question->$option_checked) checked="checked" @endif>
                          <label class="form-check-label" for="pollAns{{$question->$option_id}}"> {{$question->$option_value}} </label>
                        </div>
                        <h6 class="mb-1">
                          <div class="d-flex align-items-center avatar-group">
                            @php
                              $counter = 0;  
                              $voteUsers = ($question->$option_user) ? explode(',',$question->$option_user) : [];
                              $countVoteUsers = count($voteUsers);
                              $moreVoteUsers = count($voteUsers)>3 ? count($voteUsers)-3 : count($voteUsers);
                            @endphp
                            @foreach($voteUsers as $key => $value)
                              @php
                              $counter++;
                              // Split the string by '|' and take the first part
                              $user = explode('|', $value);
                              // Extract and trim the name part
                              $name = trim($user[0]);
                              
                              // Determine the image path
                              if (!empty($user[1]) && App\Helpers\ImageHelper::file_exists_check('profile_img/'.$user[1])) {
                                $image_path = App\Helpers\ImageHelper::file_get_path('profile_img/'.$user[1]);
                              } else {
                                $shortname = strtoupper(substr($name, 0, 1));
                                $image_path = Avatar::create($shortname)->toBase64();
                              }
                              @endphp
                              <div class="avatar">
                              @if($peer_response == 'y')
                                <img src="{{$image_path}}" alt="Avatar" class="rounded-circle pull-up" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="{{$name}}">
                              @endif
                              </div>
                              @if($counter > 2) @break @endif
                            @endforeach
                            @if($countVoteUsers>3)
                            <div class="avatar">
                              <span class="avatar-initial rounded-circle pull-up" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="{{$moreVoteUsers}} more">+ {{$moreVoteUsers}}</span>
                            </div>
                            @elseif($countVoteUsers==0)
                            <div class="avatar">
                              @if($peer_response == 'y')
                                <span class="avatar-initial rounded-circle pull-up" data-bs-toggle="tooltip1" data-bs-placement="top" data-bs-original-title="0">0</span>
                              @endif
                            </div>
                            @endif
                          </div>
                        </h6>
                      </div>
                      @if($total_students_by_course>0 && $question->$option_total)
                        @php $votePercentage = round(($question->$option_total*100)/$total_students_by_course); @endphp
                        @if($peer_response == 'y')
                          <div class="progress">
                            <div class="progress-bar" role="progressbar" aria-valuenow="{{$votePercentage}}" aria-valuemin="0" aria-valuemax="100" style="width:{{$votePercentage}}%"></div>
                          </div>
                        @endif
                      @else
                        @if($peer_response == 'y')
                          <div class="progress">
                            <div class="progress-bar w-0" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                          </div>
                        @endif
                      @endif              
                    </div>
                    @endfor
                  </div>
                  @break
                @case('msq')
                  <p class="mt-4">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.oneormoreoptions') }}- </p>
                  <div class="w-100">
                    @for($i=1;$i<=$question->maxoption;$i++)
                    @php $option_id = 'option_id_'.$i; $option_value = 'option_'.$i; $option_checked = 'option_checked_'.$i; $option_total = 'option_total_'.$i; $option_user = 'option_user_'.$i; @endphp
                    <div class="plan-statistics mt-3">
                      <div class="d-flex justify-content-between">
                        <div class="form-check">
                          <input class="form-check-input answer-option" type="checkbox" value="{{$question->$option_id}}" name="answer_option[{{$question->poll_content_id}}][]" id="pollAns{{$question->$option_id}}" @if($question->$option_checked) checked="checked" @endif>
                          <label class="form-check-label" for="pollAns{{$question->$option_id}}"> {{$question->$option_value}} </label>
                        </div>
                        <h6 class="mb-1">
                          <div class="d-flex align-items-center avatar-group">
                            @php
                              $counter = 0;  
                              $voteUsers = ($question->$option_user) ? explode(',',$question->$option_user) : [];
                              $countVoteUsers = count($voteUsers);
                              $moreVoteUsers = count($voteUsers)>3 ? count($voteUsers)-3 : count($voteUsers);
                            @endphp
                            @foreach($voteUsers as $key => $value)
                              @php
                              $counter++;
                              $user = explode('-',$value);
                              if(!empty($user[1]) && App\Helpers\ImageHelper::file_exists_check('profile_img/'.$user[1])) {
                                $image_path = App\Helpers\ImageHelper::file_get_ath('profile_img/'.$user[1]);
                              } else {
                                $shortname = strtoupper(substr($user[0], 0, 1));
                                $image_path = Avatar::create($shortname)->toBase64();
                              }
                              @endphp
                              <div class="avatar">
                                <img src="{{$image_path}}" alt="Avatar" class="rounded-circle pull-up" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="{{$user[0]}}">
                              </div>
                              @if($counter>2) @break @endif
                            @endforeach
                            @if($countVoteUsers>3)
                            <div class="avatar">
                              <span class="avatar-initial rounded-circle pull-up" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="{{$moreVoteUsers}} more">+ {{$moreVoteUsers}}</span>
                            </div>
                            @elseif($countVoteUsers==0)
                            <div class="avatar">
                              <span class="avatar-initial rounded-circle pull-up" data-bs-toggle="tooltip1" data-bs-placement="top" data-bs-original-title="0">0</span>
                            </div>
                            @endif
                          </div>
                        </h6>
                      </div>
                      @if($total_students_by_course>0 && $question->$option_total)
                        @php $votePercentage = round(($question->$option_total*100)/$total_students_by_course); @endphp
                        <div class="progress">
                          <div class="progress-bar" role="progressbar" aria-valuenow="{{$votePercentage}}" aria-valuemin="0" aria-valuemax="100" style="width:{{$votePercentage}}%"></div>
                        </div>
                      @else
                        <div class="progress">
                          <div class="progress-bar w-0" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                      @endif              
                    </div>
                    @endfor
                  </div>
                  @break
              @endswitch
            </div>
          </div> -->
          <div class="card-body">
            <div class="mb-2 gap-1">
              <div class="me-1">
                <h5 class="mb-1">{{$question->question_txt}}</h5>
              </div>
              @switch($question->question_type)
                @case('mcq')
                  <p class="mt-4">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.anyoneofthefollowing') }}-</p>
                  <div class="w-100">
                    @for($i = 1; $i <= $question->maxoption; $i++)
                      @php
                        $option_id = 'option_id_' . $i;
                        $option_value = 'option_' . $i;
                        $option_checked = 'option_checked_' . $i;
                      @endphp
                      <div class="plan-statistics mt-3">
                        <div class="d-flex justify-content-between">
                          <div class="form-check">
                            <input
                              class="form-check-input answer-option"
                              type="radio"
                              value="{{$question->$option_id}}"
                              name="answer_option[{{$question->poll_content_id}}]"
                              id="pollAns{{$question->$option_id}}"
                              @if($question->$option_checked) checked="checked" @endif
                              @if($isPollExpired) disabled @endif
                            >
                            <label class="form-check-label" for="pollAns{{$question->$option_id}}">
                              {{$question->$option_value}}
                            </label>
                          </div>
                        </div>
                      </div>
                    @endfor
                  </div>
                  @break

                @case('msq')
                  <p class="mt-4">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.oneormoreoptions') }}-</p>
                  <div class="w-100">
                    @for($i = 1; $i <= $question->maxoption; $i++)
                      @php
                        $option_id = 'option_id_' . $i;
                        $option_value = 'option_' . $i;
                        $option_checked = 'option_checked_' . $i;
                      @endphp
                      <div class="plan-statistics mt-3">
                        <div class="d-flex justify-content-between">
                          <div class="form-check">
                            <input
                              class="form-check-input answer-option"
                              type="checkbox"
                              value="{{$question->$option_id}}"
                              name="answer_option[{{$question->poll_content_id}}][]"
                              id="pollAns{{$question->$option_id}}"
                              @if($question->$option_checked) checked="checked" @endif
                              @if($isPollExpired) disabled @endif
                            >
                            <label class="form-check-label" for="pollAns{{$question->$option_id}}">
                              {{$question->$option_value}}
                            </label>
                          </div>
                        </div>
                      </div>
                    @endfor
                  </div>
                  @break
              @endswitch
            </div>
          </div>

        </div>
      </form>
    </div>
    @endforeach
  </div>
  <div class="col-3 ">
    <div class="accordion stick-top accordion-bordered course-content-fixed" id="collapse0">
      {!!$structure_hierarchy!!}      
    </div>
  </div>
</div>
@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/student/".$custom_js."?v=".time())}}'></script>
@endsection