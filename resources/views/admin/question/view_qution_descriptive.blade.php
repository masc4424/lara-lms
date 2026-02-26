
        @foreach($question_array as $key=>$value)
          <h3><b>{!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $value->question_txt )!!} </b></h3>
          
        

          <hr>
        @endforeach

          
    