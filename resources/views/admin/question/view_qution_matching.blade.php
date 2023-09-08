
  <div class="modal-header">
    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>

  </div>
  <div class="box box-primary">
    <div class="panel panel-sum">
      <div class="modal-body">
        @foreach($question_array as $key=>$value)


        @php
          //dd($value);
        @endphp





      
          <h3><b>{!! $value['qution_option']->question_txt !!} </b></h3>


          @php
          //dd($value);

          //$option = 'option_1';
          $option_number = 0;
          $option = 'option_';
          @endphp




          <br>
          <div class="table-responsive">
          <table id="matching_option" class="table table-bordered table-striped">
          <thead>
          <tr>
          <th>#</th>
          <th>{{ __('adminstaticword.LeftColumnValue')}}</th>
          <th>#</th>
          <th>{{ __('adminstaticword.RightColumnValue')}}</th>
          

          </thead>
          <tbody>

            @foreach($value['matching_option'] as $match_key=>$match_value)

            <tr>
              <td>{!! $match_value->sequence_number !!}</td>
              <td style="padding: 20px;">{!! $match_value->left_option !!}</td>
              <td>{!! NUMTOALPHACAP[$match_value->sequence_number] !!}</td>
              <td style="padding: 20px;">{!! $match_value->right_option !!}</td>

            </tr>
            @endforeach


          </tbody>
          </table>

          </div>
          <br>

         <hr>

        @endforeach
        

      


          
    
      </div>
    </div>
  </div>