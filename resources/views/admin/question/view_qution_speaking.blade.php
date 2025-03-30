
@foreach($question_array as $key=>$value)
  <h3><b>{!! $value->question_txt !!} </b></h3>
  <hr>
  @if($value->question_img != null)
  <audio id="audioPlayer" controls="" style="" src="{{AWS_PATH_SHOW . '/question_file/' . $value->question_img}}"></audio>
  @endif

@endforeach

          
    