<div class="box-header with-border">
  <h3 class="box-title">{{ __('adminstaticword.QuestionCategories') }}</h3>
</div>
<div class="box-body">
  <div class="table-responsive">
    <table id="question_categories_table" class="table table-bordered table-striped">
      <thead>
        <tr>
          <th>#</th>
          <th>{{ __('adminstaticword.name') }}</th>
          
          <th>{{ __('adminstaticword.Description') }}</th>
          <th>{{ __('adminstaticword.Status') }}</th>
          <th class="text-center">{{ __('adminstaticword.Action') }}</th>
        </tr>
      </thead>

      <tbody>
        <?php $i=0;?>
        @foreach($question_ccategories_data as $sub)
          <tr>
            <?php $i++;?>
            <td><?php echo $i;?></td>
            <td>{{$sub->name}}</td>
            
            <td>{{ strip_tags($sub->description) }}</td> 
            <td>
              @if($sub->status=='on')
              <span class="label label-success">{{ __('adminstaticword.Active') }}</span>
              @else
              <span class="label label-danger">{{ __('adminstaticword.Deactive') }}</span>
              @endif
              
            </td>
            <td class="action-column">
                <a class="btn btn-primary" href="{{route('question_categories.edit',$sub->question_categories_id )}}"><i class="glyphicon glyphicon-pencil"></i></a>
                <form method="post" action="{{route('question_categories.delete',$sub->question_categories_id )}}
                    "data-parsley-validate class="form-horizontal form-label-left">
                  {{ csrf_field() }}
                  {{ method_field('DELETE') }}
                  <button  type="submit"  class="btn btn-danger"><i class="fa fa-trash-o"></i></button>
              </form>
            </td>              



          </tr>
                  
        @endforeach
                  
              
      </tbody>
    </table>
  </div>
</div>

<!--Model start-->
<div class="modal fade" id="question_categories_create" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <a href="{{route('master_setup.index')}}">
        <button type="button" class="close"  aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </a>
        <h4 class="modal-title" id="myModalLabel">{{ __('adminstaticword.Add') }} {{ __('adminstaticword.QuestionCategories') }}</h4>

       

        <div class="alert-danger print-error-msg" style="display:none">

          <ul></ul>

        </div>
      </div>

     


      <div class="box box-primary">
        <div class="panel panel-sum">
          <div class="modal-body">
            <form id="question_categories_from" method="post" action="{{ route('question_categories.create') }}" data-parsley-validate class="form-horizontal form-label-left">
              {{ csrf_field() }}
   
              <div class="row">
                <div class="col-md-6">
                  <label for="">{{ __('adminstaticword.name') }}:<sup class="redstar">*</sup></label>
                  <input type="text" name="name" class="form-control clear_txt"  value="" >
                  <span class="help-block">{{$errors->first('name')}}</span>
                </div>

                <div class="col-md-6">
                  <label for="exampleInputDetails">{{ __('adminstaticword.Detail') }}:</label>
                  <textarea rows="1" name="detail" class="form-control clear_txt" placeholder="Enter Your Detail" value=""></textarea>
                  <span class="help-block">{{$errors->first('detail')}}</span>
                </div>

               
              </div>
              <br>

            

              <div class="box-footer pl-0">
                <button type="submit" name="submit" value="submit" class="btn btn-primary btn-question-action">{{ __('adminstaticword.Submit') }}</button>
              </div>
             
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!--Model close -->

<script src="http://code.jquery.com/jquery-1.11.0.min.js"></script>

<script type="text/javascript">
    
  $('#equestion_categories_from').on('submit',function(e){
    e.preventDefault();
   
    var urlLike = "{{route('question_categories.create')}}";

    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"POST",
      url: urlLike,
      data: $(this).serialize(),
      success:function(data){ 

        if($.isEmptyObject(data.error)){
            $('.print-error-msg').hide();

            Swal.fire({title: 'Success!',text: "Subject added successfully.",icon: 'success',confirmButtonText: 'Ok'});

            
            $('.clear_txt').val('');
          }else{

            $('.alert-seccess').hide();
            printErrorMsg(data.error);

          }
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        console.log(XMLHttpRequest);
      }
    });
  });


  function printErrorMsg (msg) {
        console.log(msg);

        $(".print-error-msg").find("ul").html('');

        $(".print-error-msg").css('display','block');

        $.each( msg, function( key, value ) {

            $(".print-error-msg").find("ul").append('<li>'+value+'</li>');

        });

    }

</script>


