@extends(view_admin.'/layouts.master')
@section('body')
@section('title', __('adminstaticword.create').' '.__('adminstaticword.Client'))

<link rel="stylesheet" href="{{ url('admin/css/jquery.datetimepicker.css') }}">

<style type="text/css">
  #msform {
      position: relative;
      margin-top: 20px;
  }

  #msform fieldset .form-card {
      background: white;
      border: 0 none;
      border-radius: 0px;
      box-shadow: 0 2px 2px 2px rgba(0, 0, 0, 0.2);
      padding: 20px 40px 30px 40px;
      box-sizing: border-box;
      width: 94%;
      margin: 0 3% 20px 3%;

      /*stacking fieldsets above each other*/
      position: relative;
  }

  #msform fieldset {
      background: white;
      border: 0 none;
      border-radius: 0.5rem;
      box-sizing: border-box;
      width: 100%;
      margin: 0;
      padding-bottom: 20px;

      /*stacking fieldsets above each other*/
      position: relative;
  }

  #msform fieldset label, #msform fieldset .box-header, #msform fieldset select,
  span.selection{
    text-align: left; display: block;
  }

  /*Hide all except first fieldset*/
  #msform fieldset:not(:first-of-type) {
      display: none;
  }

  #msform fieldset .form-card {
      text-align: left;
      color: #9E9E9E;
  }


  /*Blue Buttons*/
  #msform .action-button {
      width: 100px;
      background: #506FE4;
      font-weight: bold;
      color: white;
      border: 0 none;
      border-radius: 0px;
      cursor: pointer;
      padding: 10px 5px;
      margin: 10px 5px;
  }

  #msform .action-button:hover, #msform .action-button:focus {
      box-shadow: 0 0 0 2px white, 0 0 0 3px #506FE4;
  }

  /*Previous Buttons*/
  #msform .action-button-previous {
      width: 100px;
      background: #616161;
      font-weight: bold;
      color: white;
      border: 0 none;
      border-radius: 0px;
      cursor: pointer;
      padding: 10px 5px;
      margin: 10px 5px;
  }

  #msform .action-button-previous:hover, #msform .action-button-previous:focus {
      box-shadow: 0 0 0 2px white, 0 0 0 3px #616161;
  }

  /*Dropdown List Exp Date*/
  select.list-dt {
      border: none;
      outline: 0;
      border-bottom: 1px solid #ccc;
      padding: 2px 5px 3px 5px;
      margin: 2px;
  }

  select.list-dt:focus {
      border-bottom: 2px solid skyblue;
  }

  /*The background card*/
  .card {
      z-index: 0;
      border: none;
      border-radius: 0.5rem;
      position: relative;
  }

  /*FieldSet headings*/
  .fs-title {
      font-size: 25px;
      color: #2C3E50;
      margin-bottom: 10px;
      font-weight: bold;
      text-align: left;
  }

  /*progressbar*/
  #progressbar {
      margin-bottom: 30px;
      overflow: hidden;
      color: lightgrey;
  }

  #progressbar .active {
      color: #000000;
  }

  #progressbar li {
      list-style-type: none;
      font-size: 12px;
      width: 25%;
      float: left;
      position: relative; text-align: center;
  }

  /*Icons in the ProgressBar*/
  #progressbar #account:before {
      font-family: FontAwesome;
      content: "\f023";
  }

  #progressbar #personal:before {
      font-family: FontAwesome;
      content: "\f007";
  }

  #progressbar #payment:before {
      font-family: FontAwesome;
      content: "\f09d";
  }

  #progressbar #confirm:before {
      font-family: FontAwesome;
      content: "\f00c";
  }

  /*ProgressBar before any progress*/
  #progressbar li:before {
      width: 50px;
      height: 50px;
      line-height: 45px;
      display: block;
      font-size: 18px;
      color: #ffffff;
      background: lightgray;
      border-radius: 50%;
      margin: 0 auto 10px auto;
      padding: 2px;position: relative;
      z-index: 9;
  }

  /*ProgressBar connectors*/
  #progressbar li:after {
      content: '';
      width: 100%;
      height: 2px;
      background: lightgray;
      position: absolute;
      left: 0;
      top: 25px;
      /*z-index: -1;*/
  }

  /*Color number of the step and the connector before it*/
  #progressbar li.active:before, #progressbar li.active:after {
      background: #506FE4;
  }

  /*Imaged Radio Buttons*/
  .radio-group {
      position: relative;
      margin-bottom: 25px;
  }

  .radio {
      display:inline-block;
      width: 204;
      height: 104;
      border-radius: 0;
      background: lightblue;
      box-shadow: 0 2px 2px 2px rgba(0, 0, 0, 0.2);
      box-sizing: border-box;
      cursor:pointer;
      margin: 8px 2px; 
  }

  .radio:hover {
      box-shadow: 2px 2px 2px 2px rgba(0, 0, 0, 0.3);
  }

  .radio.selected {
      box-shadow: 1px 1px 2px 2px rgba(0, 0, 0, 0.1);
  }

  /*Fit image in bootstrap div*/
  .fit-image{
      width: 100%;
      object-fit: cover;
  }

  .justify-content-center{
    display: flex;
      justify-content: center;
  }
  

</style>



<div class="card">
  <div class="card-body">
    <div class="row">
      <div class="col-md-12">
        @if ($errors->any())
        <div class="alert alert-danger">
          <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
        @endif
        <div class="box box-primary">
          <div class="box-header with-border">
            <h3 class="box-title">Client Information</h3>
          </div>
          <div class="panel-body">
            <form id="msform" action="{{ route('client.create') }}" method="POST" enctype="multipart/form-data">
              {{ csrf_field() }}

              <ul id="progressbar">
                  @php
                  if(Auth::User()->client_id ==1)
                  {
                    $with = 'width: 25%';
                  }
                  else
                  {
                    $with = 'width: 33.33%';
                  }

                  @endphp


                  <li class="active" id="account" style="{{$with}}"><strong>Client Information</strong></li>

                  @if(Auth::User()->client_id ==1)

                  <li id="personal" style="{{$with}}"><strong>Package</strong></li>
                  @endif

                  <li id="payment" style="{{$with}}"><strong>Access Credentials</strong></li>
                  <li id="confirm" style="{{$with}}"><strong>Access Permission</strong></li>
              </ul>

              <fieldset>
                <div class="row">
                  <div class="col-md-6 col-6">
                    <label for="name">
                    {{ __('adminstaticword.Name') }}:<sup class="redstar">*</sup>
                    </label>
                    <input value="{{ old('name') }}" autofocus required name="name" type="text" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Name') }}"/>
                  </div>
                  <div class="col-md-6 col-6">
                    <label for="code">
                      {{ __('adminstaticword.Code') }}:<sup class="redstar">*</sup>
                    </label>
                    <input value="{{ old('code')}}"  name="code" type="text" class="form-control" placeholder="" disabled />
                  </div>
                </div>
                <br>

                <div class="row">
                  <div class="col-md-6">
                    <label for="active_from">{{ __('adminstaticword.ActiveFrom') }}: <sup class="redstar">*</sup></label>
                      <input value="{{ old('active_from')}}" required type="active_from" name="active_from" placeholder="" class="form-control datetimepicker">
                  </div>
                  <div class="col-md-6">
                    <label for="active_to">{{ __('adminstaticword.ActiveTo') }}: <sup class="redstar">*</sup></label>
                    <input value="{{ old('active_to')}}"  type="text" name="active_to" placeholder="" class="form-control datetimepicker">
                  </div>
                </div>
                <br>

                <div class="row">
                  <div class="col-md-12">
                    <label for="exampleInputDetails">{{ __('adminstaticword.ShortDetail') }}:</label>
                    <textarea id="detail" name="detail" rows="3"  class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Detail') }}"></textarea>
                  </div>
                </div>
                <br>

                <div class="row">
                  <div class="col-md-3">
                    <div class="checkbox-wrapper-34 active-inactive d-inline-flex">
                      <label class="mr-5">{{ __('adminstaticword.Status') }}</label>
                      <input class="tgl tgl-ios" id="status" type="checkbox" name="status" value="1">
                      <label class="tgl-btn" for="status"></label>
                    </div>
                  </div>
                </div>
                <br>
                <div class="box-footer pl-0 text-center">
                  <button type="submit" class="btn btn-primary btn-question-action" name="submit" value="submit">
                    {{ __('adminstaticword.Save') }} & {{ __('adminstaticword.Next') }} <i class="fa fa-long-arrow-right" aria-hidden="true"></i>
                  </button>
                </div>
              </fieldset>

            </form>

            <br>
          </div>
          <!-- /.panel body -->
        </div>
        <!-- /.box -->
      </div>
      <!-- /.col -->
    </div>
  </div>
  <!-- /.row -->
</div>

@endsection


@section('scripts')

<script src="{{ url('admin/js/jquery.datetimepicker.full.js') }}"></script>

<script>

$(".datetimepicker").datetimepicker({
  //orientation: "left",
  //autoclose: true,
  format: 'd-m-Y H:i',
});

</script>

@endsection
