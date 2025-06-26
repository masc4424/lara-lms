<div class="exam-action-btn fixed-footer-button-group mt-3 bg-default">
  <div class="row mb-5">
    @if($exam_screen_name == 'zoom_livestream_exam')
      {{-- Show only Leave, Submit, and Calculator --}}
      <div class="col-md-12 text-center">
        <div class="d-flex justify-content-center flex-wrap">
          @if($exam_session['has_manual_submit'] == 'y' || Auth::User()->user_type != 's')
            @if($exam_config_details->is_live_streaming_required == 'n')
              <button type="button" class="btn btn-custom-primary btn-question-action-2 mb-2 mr-2" id="leave_exam" data-href="{{ route('myexams.show') }}">
                <i class="fa fa-sign-out fa-rotate-180 mr-1"></i> {{ __('frontstaticword.LeaveExam') }}
              </button>
            @endif
          @endif
          
          <button type="button" class="btn btn-custom-primary btn-question-action btn-calculator mb-2 mr-2" id="calculator">
            <i class="fa fa-calculator mr-1"></i>
          </button>
          <button type="button" class="btn btn-custom-primary btn-question-action btn-zoom mb-2 mr-2" id="zoom_enable">
            <i class="fa fa-video-camera mr-1"></i>
          </button>

          @if($exam_session['has_manual_submit'] == 'y')
            <button type="button" class="btn btn-primary btn-save-finish btn-question-action-2 mb-2 mr-2" id="save_finish">
              <i class="fa fa-check-circle-o mr-1"></i> {{ __('frontstaticword.SubmitExam') }}
            </button>
          @endif
        </div>
      </div>

    @else
      {{-- Show full set of buttons --}}
      <div class="col-md-2 col-sm-12 text-md-left">
        <button type="button" class="btn btn-primary btn-question-action btn-prev-next mb-2 mr-1" id="prev">
          <i class="fa fa-chevron-left mr-2"></i> {{ __('frontstaticword.Previous') }}
        </button>
      </div>

      <div class="col-md-4 col-sm-12 text-md-center">
        <button type="button" class="btn btn-custom-primary btn-question-action mb-2 mr-1" id="mark_for_review">
          <i class="fa fa-pencil-square-o mr-1"></i> {{ __('frontstaticword.MarkForReview') }}
        </button>
        <button type="button" class="btn btn-custom-primary btn-question-action mb-2 mr-1" id="clear_answer">
          <i class="fa fa-eraser mr-1"></i> {{ __('frontstaticword.ClearResponse') }}
        </button>
        <button type="button" class="btn btn-custom-primary btn-question-action btn-calculator mb-2 mr-1" id="calculator">
          <i class="fa fa-calculator mr-1"></i>
        </button>
      </div>

      <div class="col-md-2 col-sm-12 text-md-right">
        <button type="button" class="btn btn-primary btn-question-action btn-prev-next mb-2 mr-1" id="next">
          {{ __('frontstaticword.Next') }} <i class="fa fa-chevron-right ml-2"></i>
        </button>
      </div>

      <div class="col-md-3 col-sm-12">
        <div class="row">
          <div class="col-md-5 px-2">
            @if($exam_settings->schedule_type == 'pt')
              <button type="button" class="btn btn-custom-primary btn-block btn-question-action-2 mb-2" id="pause_time">
                <i class="fa fa-pause mr-1"></i> {{ __('frontstaticword.PauseExam') }}
              </button>
            @elseif($exam_session['has_manual_submit'] == 'y' || Auth::User()->user_type != 's')
              <button type="button" class="btn btn-custom-primary btn-block btn-question-action-2 mb-2" id="leave_exam" data-href="{{ route('myexams.show') }}">
                <i class="fa fa-sign-out fa-rotate-180 mr-1"></i> {{ __('frontstaticword.LeaveExam') }}
              </button>
            @endif
          </div>

          @if($exam_session['has_manual_submit'] == 'y')
            <div class="col-md-5 px-2">
              <button type="button" class="btn btn-primary btn-block btn-save-finish btn-question-action-2 mb-2" id="save_finish">
                <i class="fa fa-check-circle-o mr-1"></i> {{ __('frontstaticword.SubmitExam') }}
              </button>
            </div>
          @endif
        </div>
      </div>
    @endif
  </div>
</div>