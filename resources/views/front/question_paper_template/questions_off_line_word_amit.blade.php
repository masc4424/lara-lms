@php

use App\common\Utils;

@endphp

<table width="100%">
	<tr>
		<td width="5%" style="vertical-align:top; text-align:left">
			<b>{{$paper_question_sl_no}}.</b>
		</td>
		<td width="95%" style="vertical-align:top; text-align:left; padding-left:10px;">
			{!!   $question->question_txt !!}
		</td>
		
	</tr>
</table>
<br>
<table width="100%">
	<tr>
		<td width="5%" style="vertical-align:top; text-align:left">
		</td>
		<td width="95%" style="vertical-align:top; text-align:left">



			
		
@switch($question->question_type_id)
	@case(1)
		@for($i=1;$i<=$question->maxoption;$i++)
			@php $option_id = 'option_id_'.$i; $option_value = 'option_'.$i; $ans = 'ans'.$i @endphp
			@if($question->$option_id)
				
				<span class="answer {{strpos($question->$option_value, '<table') !== false ?  'table_coustom' : 'ml-2'}} ">{{$i}}) @if(strpos($question->$option_value, "<table") !== false)  &nbsp;&nbsp;&nbsp @endif {!! Utils::lastRemovePTag(str_replace(["<p>","</p>"],["",""], 
                      $question->$option_value )) !!} </span>

				
				
				
			@endif
		@endfor
	@break
	
@endswitch
</td>
	</tr>
</table>