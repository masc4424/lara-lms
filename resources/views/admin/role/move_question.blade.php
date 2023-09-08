
  <div class="modal-header">
    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>

    <h4 class="modal-title" id="myModalLabel">{{ __('adminstaticword.Move') }} {{ __('adminstaticword.Question') }} {{ __('adminstaticword.To') }} {{ __('adminstaticword.Library') }}</h4>

    
  </div>
  <div class="box box-primary">
    <div class="panel panel-sum">
      <div class="modal-body">
        <form id="move_library" method="post" action="{{ route('question.move',$question_id) }}" data-parsley-validate class="form-horizontal form-label-left">
        {{ csrf_field() }}

          <input type="hidden" name="question_id" value="{{$question_id}}" id="question_id">

          <div class="box-body">
            <div class="table-responsive">
                <table id="example" class="table table-bordered table-striped table-responsive display nowrap">

                  <thead>
                    <tr>
                      <th>#</th>
                      <th>{{ __('adminstaticword.name') }}</th>
                      <th>{{ __('adminstaticword.Action') }}</th>
                    </tr>
                  </thead>

                  <tbody>
                    <?php $i=0;?>
                    @foreach($library_list as $paper_data)
              
                      <tr>
                        <?php $i++;?>
                        <td><?php echo $i;?></td>
                        <td>{!! strip_tags($paper_data->name) !!}</td>
                        <td><input type="checkbox" name="select_library[]" value="{{$paper_data->library_id}}" {{$paper_data->library_integrate_question_id ? 'checked' : ''}}></td>

                      </tr>
                             
                    @endforeach
                          
                  </tbody>
                </table>
            </div>
          </div>


          <div class="box-footer">
            <button type="submit" name="submit" value="submit" class="btn btn-lg col-md-3 btn-success">{{ __('adminstaticword.Submit') }}</button>
          </div>
        </form>
    
      </div>
    </div>
  </div>