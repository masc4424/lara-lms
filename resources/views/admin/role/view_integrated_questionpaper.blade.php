
  <div class="modal-header">
    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>


  </div>
  <div class="box box-primary">
    <div class="panel panel-sum">
      <div class="modal-body">
        @foreach($question_array as $key=>$value)
  
          <h3>{{$key+1}}.<b> {!! strip_tags($value->question_txt) !!}  </b></h3>



        @endforeach



            
       
           
          
    
      </div>
    </div>
  </div>