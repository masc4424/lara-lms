
  <div class="modal-header">
    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>

    
  </div>
  <div class="box box-primary">
    <div class="panel panel-sum">
      <div class="modal-body">
        <table>
          <thead>
            <tr>
              <td>Sl.</td>
              <td>Contain</td>
              <td>Action</td>
            </tr>
          </thead>
          @foreach($pragraph_cotain as $key=>$info)
          <tr>
            <td>{{$key+1}}</td>
            <td>{!! $info->contain !!}</td>
            <td><input type="redio" name="this_contain" class="this_contain" mata-data="{{$info->paragraph_contain_id}}"></td>
          </tr>
          @endforeach
          <tbody>
            
          </tbody>
        </table>

        

          
    
      </div>
    </div>
  </div>