<section class="content">
 
<div class="row">
  <div class="col-md-12">
    <a data-toggle="modal" data-target="#myModalJ" href="#" class="btn btn-info btn-sm">+ {{ __('adminstaticword.Add') }}</a>
    <br>
    <br>
    <div class="table-responsive">
      <table id="example1" class="table table-bordered table-striped">
        <thead>
          <tr>
            <th>#</th>
            <th>{{ __('adminstaticword.name') }}</th>
            <th>{{ __('adminstaticword.code') }}</th>
            <th>{{ __('adminstaticword.description') }}</th>
            <th>{{ __('adminstaticword.Status') }}</th>
            <th>{{ __('adminstaticword.Edit') }}</th>
            <th>{{ __('adminstaticword.Delete') }}</th>
          </tr>
        </thead>

        <tbody>
          <?php $i=0;?>
          @foreach($subject_data as $sub)
            <tr>
              <?php $i++;?>
              <td><?php echo $i;?></td>
              <td>{{$sub->name}}</td>
              <td>{{$sub->code}}</td>
              <td>{{ strip_tags($sub->description) }}</td> 
              <td>
                @if($sub->status=='on')
                  {{ __('adminstaticword.Active') }}
                @else
                  {{ __('adminstaticword.Deactive') }}
                @endif
                
              </td>
              <td>
                  <a class="btn btn-success btn-sm" href="{{route('question-master.subject.edit',$sub->subject_id)}}">
                    <i class="glyphicon glyphicon-pencil"></i></a>
              </td>              

              <td>
                <form  method="post" action="{{route('question-master.subject.delete',$sub->subject_id)}}
                     "data-parsley-validate class="form-horizontal form-label-left">
                    {{ csrf_field() }}
                    {{ method_field('DELETE') }}
                    <button  type="submit"  class="btn btn-danger"><i class="fa fa-fw fa-trash-o"></i></button>
                </form>
              </td>

            </tr>
                   
          @endforeach
                   
                
        </tbody>
      </table>
    </div>
  </div>
</div>

<!--Model start-->
<div class="modal fade" id="myModalJ" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h4 class="modal-title" id="myModalLabel">{{ __('adminstaticword.Add') }} {{ __('adminstaticword.subject') }}</h4>
      </div>
       <div class="box box-primary">
          <div class="panel panel-sum">
            <div class="modal-body">
              <form id="demo-form2" method="post" action="{{ route('question-master.subject.create') }}" data-parsley-validate class="form-horizontal form-label-left">
                {{ csrf_field() }}
     
                <div class="row">
                  <div class="col-md-6">
                    <label for="">{{ __('adminstaticword.name') }}:<sup class="redstar">*</sup></label>
                    <input type="text" name="name" class="form-control" autocomplete="off" required>
                  </div>

                  <div class="col-md-6">
                    <label for="">{{ __('adminstaticword.code') }}:</label>
                    <input type="text" name="code" class="form-control" autocomplete="off">
                  </div>
                </div>
                <br>

                <div class="row">
                  <div class="col-md-12">
                    <label for="exampleInputDetails">{{ __('adminstaticword.Detail') }}:</label>
                    <textarea rows="1" name="detail" class="form-control" placeholder="Enter Your Detail"></textarea>
                  </div>
                </div>
                <br>  

                <div class="col-md-6">
                  <label for="exampleInputDetails">{{ __('adminstaticword.Status') }}:</label>
                  <li class="tg-list-item">              
                    <input class="tgl tgl-skewed" id="status" type="checkbox" name="status" >
                    <label class="tgl-btn" data-tg-off="Disable" data-tg-on="Enable" for="status"></label>
                  </li>
                  <input type="hidden"  name="free" value="0" for="status" id="status">
                </div>
                <br>
                <br>
                <br>
                <div class="box-footer">
                  <button type="submit" name="submit" value="submit" class="btn btn-lg col-md-3 btn-success">{{ __('adminstaticword.Submit') }}</button>
                </div>
               
              </form>
            </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!--Model close -->    

</section>


