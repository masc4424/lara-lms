
  <div class="modal-header">
    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>

  
  </div>
  <div class="box box-primary">
    <div class="panel panel-sum">
      <div class="modal-body">
        @foreach($question_array as $key=>$value)
          <h3><b>{!! $value->question_txt !!} </b></h3>
          
        

          <hr>
        @endforeach

          
    
      </div>
    </div>
  </div>