<section class="content">
 
  <div class="row">
    <div class="col-md-12">
      <a   href="{{route('question-master.paper_formate.create')}}" class="btn btn-info btn-sm">+ {{ __('adminstaticword.Add') }}</a>
      <br>
      <br>
      <div class="table-responsive">
        <table id="example1" class="table table-bordered table-striped">
          <thead>
            <tr>
              <th>#</th>
              <th>{{ __('adminstaticword.name') }}</th>
         
              <th>{{ __('adminstaticword.Status') }}</th>
              <th>{{ __('adminstaticword.Action') }}</th>
              <th>{{ __('adminstaticword.Delete') }}</th>
            </tr>
          </thead>

          <tbody>
              @foreach($paper_structure as $key=>$value)
              <tr>
                
                <td>{{$key+1}}</td>
                <td>{{$value->name}}</td>
                <td>
                  @if($value->status=='on')
                    {{ __('adminstaticword.Active') }}
                  @else
                    {{ __('adminstaticword.Deactive') }}
                  @endif
                  
                </td>
                <td>
                    <a class="btn btn-success btn-sm" href="{{route('question-master.paper_formate.edit',$value->paper_structure_id)}}" title="edit">
                      <i class="glyphicon glyphicon-pencil"></i></a>

                      <a class="btn btn-warning btn-sm" href="{{route('question-master.paper_formate.group',$value->paper_structure_id)}}" title="section Setting" >
                      <i class="fa fa-wrench"></i></a>
                </td>             

                <td>
                  <form  method="post" action="{{route('question-master.paper_formate.delete',$value->paper_structure_id)}}" data-parsley-validate class="form-horizontal form-label-left">
                      {{ csrf_field() }}
                      {{ method_field('DELETE') }}
                      <button  type="submit" name="submit" value="submit"  class="btn btn-danger" title="delete"><i class="fa fa-fw fa-trash-o"></i></button>
                  </form>
                </td>

              </tr>
              @endforeach
     
                  
          </tbody>
        </table>
      </div>
    </div>
  </div>

   

</section>

<script src="http://code.jquery.com/jquery-1.11.0.min.js"></script>



