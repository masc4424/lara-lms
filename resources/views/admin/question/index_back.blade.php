@extends("admin/layouts.master")
@section('title','Question')
@section("body")


@section('stylesheets')

<style type="text/css">
.more-12{
  display: none;
}
.dataTables_scroll table.table-responsive tbody tr td:last-child, .dataTables_scroll table.table-responsive thead tr th:last-child{
  /*width: 170px !important;*/ display: flex;
}
table.dataTable.nowrap th, table.dataTable.nowrap td {
    /*white-space: inherit;*/
    word-break: break-all;
}
</style>



@endsection



<section class="content">
  @include('admin.message')
  <div class="row">
    <div class="col-xs-12">
      <div class="box box-primary" >
          <div class="box-header with-border">
            <h3 class="box-title">{{ __('adminstaticword.question')}} {{ __('adminstaticword.list') }}</h3>


            <a href="{{ Route('question.create') }} " class="btn btn-info btn-sm">+ {{ __('adminstaticword.add_question') }} </a>


          
        </div>
               
        <div class="box-body">
          <div class="table-responsive">
              <table id="example2" class="table table-bordered table-striped table-responsive display nowrap">

                <thead>
              <tr>
                <th>#</th>
                <th>{{ __('adminstaticword.question') }}</th>
                <th>{{ __('adminstaticword.question_type') }}</th>
              

                <th>{{ __('adminstaticword.Status') }}</th>

                <th>{{ __('adminstaticword.view') }}</th>
                <th>{{ __('adminstaticword.edit') }}</th>
                <th>{{ __('adminstaticword.delete') }}</th>
              </tr>
                </thead>

                <tbody>
                  <?php $i=0;?>
                  @foreach($all_data as $top_map)
               
                    <tr>
                <?php $i++;?>
                <td><?php echo $i;?></td>
                <td><div class="math-equation">{!! $top_map->question_txt !!}</div></td>
                <td>{{ $top_map->qutype_name }}</td> 

            

                <td>
                @if($top_map->status=='on')
                  {{ __('adminstaticword.Active') }}
                @else
                  {{ __('adminstaticword.Deactive') }}
                @endif

                </td>
                <td>
                  <a data-toggle="modal" data-target="#myModalJ" class="btn btn-success btn-sm view_qustion" href="#" model-data="{{$top_map->question_id}}">
                   <i class="fa fa-fw fa-eye"></i></a>
                </td>              

                    

                    <td>
                              <a class="btn btn-success btn-sm" href="{{ route('question.edit',$top_map->question_id) }}">
                                <i class="glyphicon glyphicon-pencil"></i></a>
                            </td>

                       <td>
                  <form  method="post" action="{{route('question.delete',$top_map->question_id)}}" data-parsley-validate class="form-horizontal form-label-left">
                  {{ csrf_field() }}
                  
                  <button  type="submit" name="submit" value="submit" class="btn btn-danger" onclick="return confirm('Delete This Question..?)" ><i class="fa fa-fw fa-trash-o"></i></button>
                  </form>
                </td> 

                    </tr>
                           
                  @endforeach
                        
                </tbody>
              </table>
          </div>
          </div>
          <!-- /.box-body -->
      </div>
    </div>
  </div>


  <!--Model start-->
  <div class="modal fade" id="myModalJ" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">



      </div>
    </div>
  </div>
  <!--Model close --> 


</section>

 
@endsection

@section('scripts')
<script async src="https://cdnjs.cloudflare.com/ajax/libs/mathjax/2.7.4/MathJax.js?config=TeX-MML-AM_CHTML"></script>

<script>

$('.view_qustion').on('click',function(){

  $('.modal-content').html('');
  var urlLike = "{{route('ajax.viewQuestion')}}";
  var question_id = $(this).attr('model-data');
  //console.log(question_id);

  $.ajax({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type:"GET",
    url: urlLike,


    data: {question_id: question_id},
    success:function(data){   
      $('.modal-content').append(data);
    },
    error: function(XMLHttpRequest, textStatus, errorThrown) {
      console.log(XMLHttpRequest);
    }
  });
});

</script>

@endsection  



  

