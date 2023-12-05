
  <div class="modal-header">
    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>

    
  </div>
  <div class="box box-primary">
    <div class="panel panel-sum">
      <div class="modal-body">
        @foreach($question_array as $key=>$value)
          <h3><b>{{$key+1}}.{!! $value->question_txt !!} </b></h3>
          @php
         

          //$option = 'option_1';
          $option_number = 0;
          $option = 'option_';
          @endphp
         
          @for($i=1;$i <= $value->maxoption/2;$i++)
            <div class="row">
              @php
              $option_number = $option_number + 1;
              $option = 'option_'.$option_number;
              $courrect = 'courrect_'.$option_number;
              @endphp
              @if($value->$option)
              <div class="col-md-6">
              
                @if($value->$courrect == 'on')<i class="fa fa-check fa-lg" aria-hidden="true" style="color:green"></i>@endif
                <label for=""> {!! $value->$option !!}</label>
                
              </div>
              @endif

              @php
              $option_number = $option_number + 1;
              $option = 'option_'.$option_number;
              $courrect = 'courrect_'.$option_number;
              @endphp

              @if($value->$option)
              <div class="col-md-6">
                
                @if($value->$courrect == 'on')<i class="fa fa-check fa-lg" aria-hidden="true" style="color:green"></i>@endif<label for="">{!! $value->$option !!}</label>
                
              </div>
              @endif
            </div>
            <br>
          @endfor

          @if($value->maxoption%2)


            @php
            $option_number = $option_number + 1;
            $option = 'option_'.$option_number;
            $courrect = 'courrect_'.$option_number;
            @endphp

            @if($value->$option)
            <div class="row">
              <div class="col-md-6">
               
                @if($value->$courrect == 'on')<i class="fa fa-check fa-lg" aria-hidden="true" style="color:green"></i>@endif<label for="">{!! $value->$option !!}</label>
                
              </div>
            </div>
            <br>
            @endif


          @endif
          <hr>


        @endforeach

          
    
      </div>
    </div>
  </div>