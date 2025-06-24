@php
use App\common\Utils;
@endphp

<div class="d-flex justify-content-between">
  <div class="d-flex">
    <div class="w-px-40 fw-bold">{{$question->off_line_question_sl}}</div>
    <h6 class="question-preview-text mb-0">
      {!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( $question->question_txt) !!}
    </h6>
  </div>
  <div class="d-flex">
    <div class="w-px-75 text-center"></div>
    <div class="w-px-75 text-center">{{$question->co_name}}</div>
  </div>
</div>

<div class="d-flex justify-content-between">
  <div class="d-flex w-75">
    <div class="w-px-40 fw-bold"></div>
    <div class="ms-3 w-100">
      <div class="row">
        @php 
          if($question->option_columns_no == 4) $option_columns_no = 3;
          else if($question->option_columns_no == 3) $option_columns_no = 4;
          else if($question->option_columns_no == 2) $option_columns_no = 6;
          else $option_columns_no = 12;
        @endphp
        @switch($question->question_type_id)
        @case(1)
          @for($i=1;$i<=$question->maxoption;$i++)
            @php $option_id = 'option_id_'.$i; $option_value = 'option_'.$i; $ans = 'ans'.$i @endphp
            @if($question->$option_id)
            <div class="col-md-{{$option_columns_no}} mb-3">
              {{NUMTOALPHACAP[$i]}}) {!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( Utils::lastRemovePTag(str_replace(["<ol>","</ol>","<ul>","</ul>","<li>","</li>"],["","","","","",""],$question->$option_value))) !!}
            </div>
            @endif
          @endfor
        @break
        @case(2)
          @for($i=1;$i<=$question->maxoption;$i++)
            @php $option_id = 'option_id_'.$i; $option_value = 'option_'.$i; $ans = 'ans'.$i @endphp
            @if($question->$option_id)
            <div class="col-md-{{$option_columns_no}} mb-3">
              {{NUMTOALPHACAP[$i]}}) {!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( Utils::lastRemovePTag(str_replace(["<ol>","</ol>","<ul>","</ul>","<li>","</li>"],["","","","","",""],$question->$option_value))) !!}
            </div>
            @endif
          @endfor
        @break
        @case(5)
          @if($question->question_type_label_id != 124)
            @for($i=1;$i<=$question->maxoption;$i++)
              @php $option_id = 'option_id_'.$i; $option_value = 'option_'.$i; $ans = 'ans'.$i @endphp
              @if($question->$option_id)
                @if($question->$option_value != '<p>.</p>')
                  <div class="col-md-{{$option_columns_no}} mb-3">
                  @if($question->question_type_label_id == 217)
                    {{NUMTOALPHACAP[$i]}})
                  @endif
                  {!! App\Helpers\ImageHelper::regenerateCKEditorURLsInBlade( strip_tags($question->$option_value,'<img>')) !!}
                  </div>
                @endif
              @endif
            @endfor
          @endif
        @break
        @case(7)
        <div class="col-md-{{$option_columns_no}} mb-3">
        {{NUMTOALPHACAP[1]}}) True
        </div>
        <div class="col-md-{{$option_columns_no}} mb-3">
        {{NUMTOALPHACAP[2]}}) False
        </div>
        @break
        @endswitch
      </div>
    </div>
  </div>
  <div class="d-flex w-25">
    <div class="w-px-75 text-center"></div>
    <div class="ms-4 me-3"></div>
    <div class="ms-2 w-px-30"></div>
  </div>
</div>