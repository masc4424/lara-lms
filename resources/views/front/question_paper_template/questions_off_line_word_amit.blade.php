@php

use App\common\Utils;

@endphp


<b>{{$paper_question_sl_no}}.</b> {!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade(   $question->question_txt) !!}
		
<br>




			
		
@switch($question->question_type_id)
	@case(1)
		@for($i=1;$i<=$question->maxoption;$i++)
			@php $option_id = 'option_id_'.$i; $option_value = 'option_'.$i; $ans = 'ans'.$i @endphp
			@if($question->$option_id)
				
				<span class=" {{strpos($question->$option_value, '<table') !== false ?  'table_coustom' : 'ml-2'}} ">{{$i}}) @if(strpos($question->$option_value, "<table") !== false)  &nbsp;&nbsp;&nbsp @endif {!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( Utils::lastRemovePTag(str_replace(["<p>","</p>"],["",""], 
                      $question->$option_value ))) !!} </span>

				
				
				
			@endif
		@endfor
	@break
	
@endswitch
