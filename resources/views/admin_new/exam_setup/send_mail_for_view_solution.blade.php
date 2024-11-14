@extends(view_admin.'/layouts.master')
@section('parent_url', route('exam_setup'))
@section('parent_title', __('adminstaticword.Examination').' '. __('adminstaticword.Center'))
@section('title',$per_info->name)
@section('body')




@if ($errors->any())
<div class="alert alert-danger">
    <strong>Whoops!</strong> There were some problems with your input.<br><br>
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
@if(session('success_details'))
    <div class="alert alert-success">
        {{ session('success_details') }}
    </div>
@endif
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-body">

        <form id="exam_configuration_form" method="post" action="{{route('exam_setup.send_mail_for_view_solution',$per_info->examination_id)}}">

                {{csrf_field()}}

                <input type="hidden" name="is_submit" value="delete">
                <div class="d-flex justify-content-end mb-2">
                  <button name="submit" value="submit" class="btn waves-effect btn-secondary" disabled> {{ __('adminstaticword.Send') }} {{ __('adminstaticword.Email') }}</button>                      
                </div>
                <div class="card-datatable table-responsive border">
                  <table class="datatables-ajax-1 table">
                    <thead>
                      <tr>
                        <th></th>
                        <th>{{ __('adminstaticword.Name') }}</th>
                        <th>{{ __('adminstaticword.EmailId') }} </th>
                        <th>{{ __('adminstaticword.Mobile') }}</th>
                        <th>{{ __('adminstaticword.Email') }} {{ __('adminstaticword.Sent') }}</th>
                       
                      </tr>
                    </thead>
                  </table>
                </div>
        </form>

      </div>
    </div>
  </div>
</div>

 
@endsection

@section('scripts')
<script>
var page = "{{__('adminstaticword.Student')}}",
    //ajaxUrl = "{{route('courseprogram.index')}}",
    ajaxUrl = "{!! $dt_ajax_url !!}",
    is_new = "{!! $is_new !!}"
    ajaxUpdateStatusUrl = "";
    
</script>
<script src='{{asset(theme."assets/page/send_mail_for_view_solution.js")}}'></script>
@endsection  



  

