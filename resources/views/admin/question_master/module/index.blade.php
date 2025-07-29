<section class="content">
 
<div class="row">
  <div class="col-md-12">
    <div class="form-group input-group">
      <input class="form-control master_search" type="text" data-id="#module" placeholder="Search Module">
      <span class="input-group-btn">
        <button type="button" class="btn btn-primary module_search_btn"><i class="fa fa-search"></i></button>
      </span>
    </div>
    <div class="table-responsive">
      <table id="module_table" class="table table-bordered table-striped">
        <thead>
          <tr>
            <th>#</th>
            <th>{{ __('adminstaticword.name') }}</th>
            <th>{{ __('adminstaticword.description') }}</th>
            <th>{{ __('adminstaticword.Status') }}</th>
            <th class="text-center">{{ __('adminstaticword.Action') }}</th>
          </tr>
        </thead>

        <tbody>
            
                
        </tbody>
      </table>
    </div>
  </div>
</div>

<!--Model start-->
<div class="modal fade" id="module_modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <a href="">
        <button type="button" class="close"  aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </a>
        <h4 class="modal-title" id="myModalLabel">{{ __('adminstaticword.Add') }} {{ __('adminstaticword.module') }}</h4>

        <div class="alert-danger print-error-msg" style="display:none">

          <ul></ul>
          
        </div>

      </div>

       <div class="box box-primary">
          <div class="panel panel-sum">
            <div class="modal-body">
              <form id="module_create" method="post" action="" data-parsley-validate class="form-horizontal form-label-left">
                {{ csrf_field() }}


                <div class="row">
                  <div class="col-md-6">
                    <label for="">{{ __('adminstaticword.name') }}:<sup class="redstar">*</sup></label>
                    <input type="text" name="name" class="form-control clear_txt" autocomplete="off" required>
                  </div>

                  <div class="col-md-6">
                    <label for="exampleInputDetails">{{ __('adminstaticword.Detail') }}:</label>
                    <textarea rows="1" name="detail" class="form-control" placeholder="Enter Your Detail"></textarea>
                  </div>


                </div>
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

<script src="http://code.jquery.com/jquery-1.11.0.min.js"></script>

<script type="text/javascript">
    
  $('#module_create').on('submit',function(e){
    e.preventDefault();
   
    var urlLike = "";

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

            Swal.fire({title: 'Success!',text: "Module added successfully.",icon: 'success',confirmButtonText: 'Ok'});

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

        $(".print-error-msg").find("ul").html('');

        $(".print-error-msg").css('display','block');

        $.each( msg, function( key, value ) {

            $(".print-error-msg").find("ul").append('<li>'+value+'</li>');

        });

    }

</script>


