@php
use App\common\Utils;
@endphp

<div style="margin-bottom:5px">
  <span style="width:40px;color:#000;"><strong>{{$question->off_line_question_sl}}</strong></span>
  <span class="question-text" style="font-size:16px; font-family: 'Times New Roman', serif;color:#000;font-weight:bold">{!! $question->question_txt !!}</span>
</div>

<div style="margin-bottom:5px">
  @switch($question->question_type_id)
    @case(1)
      @for($i=1;$i<=$question->maxoption;$i++)
        @php $option_id = 'option_id_'.$i; $option_value = 'option_'.$i; $ans = 'ans'.$i @endphp
        @if($question->$option_id)
        <p style="font-size:16px; font-family: 'Times New Roman', serif;color:#000;">
          {{NUMTOALPHACAP[$i]}}) {!! Utils::lastRemovePTag(str_replace(["<ol>","</ol>","<ul>","</ul>","<li>","</li>"],["","","","","",""],$question->$option_value)) !!}
        </p>
        @endif
      @endfor
    @break
    @case(2)
      @for($i=1;$i<=$question->maxoption;$i++)
        @php $option_id = 'option_id_'.$i; $option_value = 'option_'.$i; $ans = 'ans'.$i @endphp
        @if($question->$option_id)
        <p style="font-size:16px; font-family: 'Times New Roman', serif;color:#000;">
          {{NUMTOALPHACAP[$i]}}) {!! Utils::lastRemovePTag(str_replace(["<ol>","</ol>","<ul>","</ul>","<li>","</li>"],["","","","","",""],$question->$option_value)) !!}
        </p>
        @endif
      @endfor
    @break
    @case(5)
      @if($question->question_type_label_id != 124)
        @for($i=1;$i<=$question->maxoption;$i++)
          @php $option_id = 'option_id_'.$i; $option_value = 'option_'.$i; $ans = 'ans'.$i @endphp
          @if($question->$option_id)
            @if($question->$option_value != '<p>.</p>')
            <p style="font-size:16px; font-family: 'Times New Roman', serif;color:#000;">
              @if($question->question_type_label_id == 217)
                {{NUMTOALPHACAP[$i]}})
              @endif
              {!! strip_tags($question->$option_value,'<img>') !!}
              </p>
            @endif
          @endif
        @endfor
      @endif
    @break
    @case(7)
    <p style="font-size:16px; font-family: 'Times New Roman', serif;color:#000;">
      {{NUMTOALPHACAP[1]}}) True &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; {{NUMTOALPHACAP[2]}}) False
    </p>
    @break
  @endswitch
</div>