<!--Model start-->
<div class="modal fade" id="myModalJ" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <a href="{{route('question-master.subject.index')}}">
        <button type="button" class="close"  aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </a>
        <h4 class="modal-title" id="myModalLabel">{{ __('adminstaticword.Add') }} {{ __('adminstaticword.Section') }} {{ __('adminstaticword.Question') }}</h4>

       

        <div class="alert-danger print-error-msg" style="display:none">

          <ul></ul>

        </div>
      </div>

     


      <div class="box box-primary">
        <div class="panel panel-sum">
          <div class="modal-body">
            <form id="subject_create" method="post" action="{{ route('question-master.subject.create') }}" data-parsley-validate class="form-horizontal form-label-left">
              {{ csrf_field() }}
   
              <div class="row">
                <div class="col-md-6">
                  <label for="">{{ __('adminstaticword.name') }}:<sup class="redstar">*</sup></label>
                  <input type="text" name="name" class="form-control clear_txt"  value="" >
                  <span class="help-block">{{$errors->first('name')}}</span>
                </div>

                <div class="col-md-6">
                  <label for="">{{ __('adminstaticword.code') }}:</label>
                  <input type="text" name="code" class="form-control clear_txt" value=""  >
                </div>
              </div>
              <br>

              <div class="row">
                <div class="col-md-12">
                  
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