
@foreach($question_array as $key=>$value)
  <h3><b>{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $value->question_txt) !!} </b></h3>
  <hr>
  @if($value->question_img != null)
  <audio id="audioPlayer" controls="" style="" src="{{App\Helpers\ImageHelper::file_get_path('/question_file/' . $value->question_img)}}"></audio>
  @endif

@endforeach

          
    