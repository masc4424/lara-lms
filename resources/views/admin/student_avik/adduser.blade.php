@extends('admin.layouts.master')
@section('body')
@section('title', __('adminstaticword.Add').' '.__('adminstaticword.Student'))

<section class="content-header">
  <h1>
  {{ __('adminstaticword.Add') }} {{ __('adminstaticword.Student') }}
  </h1>
  <ol class="breadcrumb">
    <li><a href="{{Route('admin.index')}}"><i class="fa fa-home"></i>{{ __('adminstaticword.Home') }}</a></li>
    <li><a href="{{Route('student.index')}}">{{ __('adminstaticword.Students') }}</a></li>
    <li class="active">{{ __('adminstaticword.Add') }}</li>
  </ol>
</section>



 
<section class="content">
@include('admin.message')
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
          <h3 class="box-title">Basic Information</h3>
        </div>
        <div class="panel-body">
         <form action="{{ route('student.store') }}" method="POST" enctype="multipart/form-data">
            {{ csrf_field() }}

            <div class="row">
              <div class="col-md-4 col-4">
                 <label for="fname">
                {{ __('adminstaticword.FirstName') }}:<sup class="redstar">*</sup>
                </label>
                <input value="{{ old('fname') }}" autofocus required name="fname" type="text" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.FirstName') }}"/>
              </div>

              <div class="col-md-4 col-4">
                <label for="middle_name">
                  {{ __('adminstaticword.MiddleName') }}:
                </label>
                <input value="{{ old('middle_name')}}"  name="middle_name" type="text" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.MiddleName') }}"/>
              </div>

              <div class="col-md-4 col-4">
                <label for="lname">
                  {{ __('adminstaticword.LastName') }}:<sup class="redstar">*</sup>
                </label>
                <input value="{{ old('lname')}}" required name="lname" type="text" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.LastName') }}"/>
              </div>
            </div>
            <br>

            <div class="row">

              <div class="col-md-4 col-4">
                <label for="roll_no">
                  {{ __('adminstaticword.rollNo') }}:<sup class="redstar">*</sup>
                </label>
                <input value="{{ old('roll_no')}}" required name="roll_no" type="text" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.rollNo') }}"/>
              </div>



              <div class="col-md-4 col-4">
                 <label for="dob">{{ __('adminstaticword.DOB') }}: <sup class="redstar">*</sup></label>
                  <input value="{{ old('dob')}}" required type="text" name="dob" id="dob" class="form-control">
              </div>
           
              <div class="col-md-4 col-4">
                 <label for="email">{{ __('adminstaticword.Email') }}: <sup class="redstar">*</sup></label>
                  <input value="{{ old('email')}}" required type="email" name="email" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Email') }}" class="form-control">
              </div>
              
            </div>
            <br>


            

            

            <div class="row">

              <div class="col-md-4 col-4">
                <label for="mobile">{{ __('adminstaticword.Mobile') }}: <sup class="redstar">*</sup></label>
                <input value="{{ old('mobile')}}" required type="text" name="mobile" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Mobile') }}" class="form-control">
              </div>
             
           



              <div class="col-md-4">
                <label for="city_id">{{ __('adminstaticword.Choose') }} {{ __('adminstaticword.Semester') }}:  <sup class="redstar">*</sup></label>
                <select id="program_id" class="form-control js-example-basic-single" name="program_id" required>
                  
                  <option value=""> 
                   {{ __('adminstaticword.SelectanOption') }}
                  </option>

                  @foreach($programs as $key=>$program)
                  <option value="{{$program->program_id}}"
                    @if(old('program_id')) 

                    {{in_array($program->program_id,old('program_id')) ? 'selected' : ''}}

                    @endif


                    >{{ $program->name }}</option>
                  @endforeach
                </select>
              </div>

              <div class="col-md-4">
                <label for="city_id">{{ __('adminstaticword.Choose') }} {{ __('adminstaticword.Batch') }}:  <sup class="redstar">*</sup></label>
                <select id="batch_id" class="form-control js-example-basic-single" name="batch_id" required>
                 
                  <option value=""> 
                   {{ __('adminstaticword.SelectanOption') }}
                  </option>

                  @foreach($batch as $key=>$batch_value)


             
                  <option value="{{$batch_value->id}}"
                    @if(old('batch_id')) 

                    {{in_array($batch_value->id,old('batch_id')) ? 'selected' : ''}}

                    @endif


                    >{{$batch_value->title}}</option>
                  @endforeach
                </select>
              </div>

            </div>

            <br>

            <div class="row">


              <div class="col-md-4 col-4">
                <label for="gender">{{ __('adminstaticword.Gender') }}:</label>
                <select class="form-control js-example-basic-single" name="gender">
                  
                  <option value=""> 
                   {{ __('adminstaticword.SelectanOption') }}
                  </option>
                  @foreach(GENDER as $key=>$value)
                  <option value="{{$key}}" {{$key == old('gender') ? 'selected' : ''}}>{{$value}}</option>
                  @endforeach

                </select>
              </div>



              <div class="col-md-4"> 
                <label for="role">{{ __('adminstaticword.SelectRole') }}:</label>
                
                <select class="form-control js-example-basic-single" name="role[]" multiple="multiple" size="5" row="5" >
                  

                  <option value="" disabled> 
                   {{ __('adminstaticword.SelectanOption') }}
                  </option>
                  @foreach($role as $key=>$value)
                  <option value="{{$value->id}}"
                    @if(old('role')) 

                    {{in_array($value->id,old('role')) ? 'selected' : ''}}

                    @endif


                    >{{$value->name}}</option>
                  @endforeach

                </select>
              </div>
              

            </div>
            <hr>
            <div class="row">
              <div class="col-md-6" id="dynamic_course_mapping">
                <label for="exampleInputDetails">Local Address</label>
                <div class="box box-custom">
                  <div class="box-body">
                    <div class="row">
                      <div class="col-md-12">
                        <div class="form-group">
                          <label for="exampleInputDetails">{{ __('adminstaticword.Address') }}:</label>
                          <textarea name="address" id="address" rows="2"  class="form-control laddress addr" placeholder="{{ __('adminstaticword.Enter') }} address"> {{old('address')}}</textarea>
                        </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group">
                          <label for="city_id">{{ __('adminstaticword.Country') }}: </label>
                          <select id="country_id" class="form-control js-example-basic-single lcountry addr" name="country_id">
                            <option value="none" selected disabled hidden> 
                              {{ __('adminstaticword.SelectanOption') }} 
                            </option>
                            @foreach ($countries as $coun)
                              <option value="{{ $coun->country_id }}" {{$coun->country_id == old('country_id') ? 'selected' : ''}}>{{ $coun->nicename }}</option>
                            @endforeach
                          </select>
                        </div>
                      </div>
                    
                      <div class="col-md-6">
                        <div class="form-group">
                          <label for="state_id">{{ __('adminstaticword.State') }}: </label>
                          <select id="upload_id" class="form-control js-example-basic-single addr" name="state_id">
                            @if(old('state_id'))

                              <option value="none" selected disabled hidden> 
                                {{ __('adminstaticword.SelectanOption') }}
                              </option>
                              @foreach ($states as $s)
                                <option   value="{{ $s->id}}" {{$s->id == old('state_id') ? 'selected' : ''}}>{{ $s->name}}</option>
                              @endforeach

                            @endif
                          </select>
                        </div>
                      </div>

                      <div class="col-md-6">
                        <label for="city_id">{{ __('adminstaticword.City') }}: </label>
                        <select id="grand" class="form-control js-example-basic-single addr" name="city_id">

                          @if(old('city_id'))

                            <option value="none" selected disabled hidden> 
                              {{ __('adminstaticword.SelectanOption') }}
                            </option>
                            @foreach ($cities as $c)
                              <option  value="{{ $c->id }}" {{$c->id == old('city_id') ? 'selected' : ''}}>{{ $c->name }}
                              </option>
                            @endforeach

                          @endif
                          
                        </select>
                      </div>
                      <div class="col-md-6"> 
                        <label for="pin_code">{{ __('adminstaticword.Pincode') }}:</label>
                        <input value="{{ old('pin_code')}}" placeholder="{{ __('adminstaticword.Enter') }} pincode" type="text" name="pin_code" id="pin_code" class="form-control addr" value="{{old('pin_code')}}">
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              
              <div class="col-md-6" id="dynamic_course_mapping">
                <label for="exampleInputDetails">Residential Address</label>
                <div class="checkbox pull-right" style="margin-top:0px;margin-bottom:0px">
                  <label>
                    <input type="checkbox" name="same_address" id="same_address" value="1"> Same As Local Address
                  </label>
                </div>
                <div class="box box-custom">
                  <div class="box-body">
                    <div class="row">
                      <div class="col-md-12">
                        <div class="form-group">
                          <label for="exampleInputDetails">{{ __('adminstaticword.Address') }}:</label>
                          <textarea name="raddress" id="raddress" rows="2"  class="form-control addr"  placeholder="{{ __('adminstaticword.Enter') }} address" >{{old('raddress')}}</textarea>
                        </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group">
                          <label for="rcountry_id">{{ __('adminstaticword.Country') }}: </label>
                          <select id="rcountry_id" class="form-control js-example-basic-single addr" name="rcountry_id"  >
                            <option value="none" selected disabled hidden> 
                              {{ __('adminstaticword.SelectanOption') }} 
                            </option>
                            @foreach ($countries as $coun)
                              <option value="{{ $coun->country_id }}" {{$coun->country_id == old('rcountry_id') ? 'selected' : ''}}>{{ $coun->nicename }}</option>
                            @endforeach
                          </select>
                        </div>
                      </div>

                      <div class="col-md-6">
                        <div class="form-group">
                          <label for="rstate_id">{{ __('adminstaticword.State') }}: </label>
                          <select id="rupload_id" class="form-control js-example-basic-single addr" name="rstate_id">

                            @if(old('rstate_id'))

                              <option value="none" selected disabled hidden> 
                                {{ __('adminstaticword.SelectanOption') }}
                              </option>
                              @foreach ($states as $s)
                                <option   value="{{ $s->id}}" {{$s->id == old('rstate_id') ? 'selected' : ''}}>{{ $s->name}}</option>
                              @endforeach

                            @endif

                          
                          </select>
                        </div>
                      </div>

                      <div class="col-md-6">
                          <label for="rcity_id">{{ __('adminstaticword.City') }}: </label>
                          <select id="rgrand" class="form-control js-example-basic-single addr" name="rcity_id">

                            @if(old('rcity_id'))

                              <option value="none" selected disabled hidden> 
                                {{ __('adminstaticword.SelectanOption') }}
                              </option>
                              @foreach ($cities as $c)
                                <option value="{{ $c->id }}" {{$c->id == old('rcity_id') ? 'selected' : ''}}>{{ $c->name }}
                                </option>
                              @endforeach

                            @endif
                            
                          </select>
                      </div>

                      <div class="col-md-6"> 
                          <label for="rpin_code">{{ __('adminstaticword.Pincode') }}:</label>
                          <input value="{{ old('rpin_code')}}" type="text" name="rpin_code" id="rpin_code" class="form-control addr" value="{{old('rpin_code')}}">
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-3">
                <div class="form-group">
                  <div class="checkbox-wrapper-34 active-inactive d-inline-flex">
                    <label class="mr-5">{{ __('adminstaticword.Status') }}</label>
                    <input class="tgl tgl-ios" id="status" type="checkbox" name="status" value="1" {{old('status') == 0 ? '' : 'checked' }}>
                    <label class="tgl-btn" for="status"></label>
                  </div>
                </div>
              </div>
              <div class="col-md-3">
                <div class="form-group">
                  <div class="checkbox-wrapper-34 d-inline-flex">
                    <label class="mr-5">{{ __('adminstaticword.Verified') }}</label>
                    <input class="tgl tgl-ios" id="verified" type="checkbox" name="verified" value="1" {{old('verified') == 0 ? '' : 'checked' }}>
                    <label class="tgl-btn" for="verified"></label>
                  </div>
                </div>
              </div>
            </div>
        

            <div class="row">
              <div class="col-md-12">
                <label for="exampleInputDetails">{{ __('adminstaticword.AboutStudent') }}</label>
                <textarea id="detail" name="detail" rows="3"  class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Detail') }}"> {{old('detail')}}</textarea>
              </div>
            </div>
            <br>

            <div class="box-footer pl-0">
              <button type="submit" class="btn btn-md btn-primary">
                {{ __('adminstaticword.Submit') }}
              </button>
            </form>
             
            </div>
            <br>

          
        </div>
        <!-- /.panel body -->
      </div>
      <!-- /.box -->
    </div>
    <!-- /.col -->
  </div>
  <!-- /.row -->
</section>

@endsection


@section('scripts')

<script>
(function($) {
  "use strict";

  $('#married_status').change(function() {
      
    if($(this).val() == 'Married')
    {
      $('#doaboxxx').show();
    }
    else
    {
      $('#doaboxxx').hide();
    }
  });

  $(function() {
    $( "#dob,#doa" ).datepicker({
      changeYear: true,
      yearRange: "-100:+0",
      dateFormat: 'dd-mm-yy',
    });
  });

  

  $(function() {
    var urlLike = '{{ url('country/dropdown') }}';
    $('#country_id').change(function() {
      var up = $('#upload_id').empty();
      var cat_id = $(this).val(); 
      if(cat_id){
        $.ajax({
          headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          },
          type:"GET",
          url: urlLike,
          data: {catId: cat_id},
          success:function(data){   
           
            up.append('<option value="0">Please Choose</option>');
            $.each(data, function(id, title) {
              up.append($('<option>', {value:id, text:title}));
            });
          },
          error: function(XMLHttpRequest, textStatus, errorThrown) {
            console.log(XMLHttpRequest);
          }
        });
      }
    });
  });

  $(function() {
    var urlLike = '{{ url('country/gcity') }}';
    $('#upload_id').change(function() {
      var up = $('#grand').empty();
      var cat_id = $(this).val();    
      if(cat_id){
        $.ajax({
          headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          },
          type:"GET",
          url: urlLike,
          data: {catId: cat_id},
          success:function(data){   
            console.log(data);
            up.append('<option value="0">Please Choose</option>');
            $.each(data, function(id, title) {
              up.append($('<option>', {value:id, text:title}));
            });
          },
          error: function(XMLHttpRequest, textStatus, errorThrown) {
            console.log(XMLHttpRequest);
          }
        });
      }
    });
  });

/*residential country*/
  $(function() {
    var urlLike = '{{ url('country/dropdown') }}';
    $('#rcountry_id').change(function() {
      var up = $('#rupload_id').empty();
      var cat_id = $(this).val(); 
      if(cat_id){
        $.ajax({
          headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          },
          type:"GET",
          url: urlLike,
          data: {catId: cat_id},
          success:function(data){   
           
            up.append('<option value="0">Please Choose</option>');
            $.each(data, function(id, title) {
              up.append($('<option>', {value:id, text:title}));
            });
          },
          error: function(XMLHttpRequest, textStatus, errorThrown) {
            console.log(XMLHttpRequest);
          }
        });
      }
    });
  });

  $(function() {
    var urlLike = '{{ url('country/gcity') }}';
    $('#rupload_id').change(function() {
      var up = $('#rgrand').empty();
      var cat_id = $(this).val();    
      if(cat_id){
        $.ajax({
          headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          },
          type:"GET",
          url: urlLike,
          data: {catId: cat_id},
          success:function(data){   
            console.log(data);
            up.append('<option value="0">Please Choose</option>');
            $.each(data, function(id, title) {
              up.append($('<option>', {value:id, text:title}));
            });
          },
          error: function(XMLHttpRequest, textStatus, errorThrown) {
            console.log(XMLHttpRequest);
          }
        });
      }
    });
  });

  $('#same_address').on('click', function(){
    var $ths = $(this);
    if($ths.is(':checked')){
      $('#raddress').val($('#address').val());
      $('#rcountry_id').val($('#country_id').val()).change();

      setTimeout(function(){

        $('#rupload_id').val($('#upload_id').val()).change();

          setTimeout(function(){

            $('#rgrand').val($('#grand').val()).change();

          }, 1000);


      }, 1000);

      $('#rpin_code').val($('#pin_code').val()).change();

      
    }

});

// $('.addr').on('change', function(){
//     if($('#same_address').is(':checked') == true){
//         $('#same_address').prop('checked', false);
//     }
// });


  
})(jQuery);
</script>

@endsection
