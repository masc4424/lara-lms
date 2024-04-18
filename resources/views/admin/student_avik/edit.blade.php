@extends('admin.layouts.master')
@section('body')
@section('title', __('adminstaticword.Edit').' '.__('adminstaticword.Student'))

@php
use Carbon\Carbon;
@endphp

<section class="content-header">
  <h1>
  {{ __('adminstaticword.Edit') }} {{ __('adminstaticword.Student') }}
  </h1>
  <ol class="breadcrumb">
    <li><a href="{{Route('admin.index')}}"><i class="fa fa-home"></i>{{ __('adminstaticword.Home') }}</a></li>
    <li><a href="{{Route('student.index')}}">{{ __('adminstaticword.Student') }}</a></li>
    <li class="active">{{ __('adminstaticword.Edit') }}</li>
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
           <form action="{{ route('student.update',$user->id) }}" method="POST" enctype="multipart/form-data">
            {{ csrf_field() }}
            {{ method_field('PUT') }}

            <div class="row">
              <div class="col-md-4 col-4">
                 <label for="fname">
                {{ __('adminstaticword.FirstName') }}:<sup class="redstar">*</sup>
                </label>
                <input value="{{ $user->fname }}" autofocus required name="fname" type="text" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.FirstName') }}"/>
              </div>

              <div class="col-md-4 col-4">
                <label for="middle_name">
                  {{ __('adminstaticword.MiddleName') }}:
                </label>
                <input value="{{ $user->mname }}"  name="middle_name" type="text" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.MiddleName') }}"/>
              </div>

              <div class="col-md-4 col-4">
                <label for="lname">
                  {{ __('adminstaticword.LastName') }}:<sup class="redstar">*</sup>
                </label>
                <input value="{{ $user->lname }}" required name="lname" type="text" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.LastName') }}"/>
              </div>
            </div>
            <br>

            <div class="row">

              <div class="col-md-4 col-4">
                <label for="roll_no">
                  {{ __('adminstaticword.rollNo') }}:<sup class="redstar">*</sup>
                </label>
                <input value="{{ $program_students ? $program_students->roll_no : ''}}" required name="roll_no" type="text" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.rollNo') }}"/>
              </div>


              <div class="col-md-4 col-4">
                 <label for="dob">{{ __('adminstaticword.DOB') }}: <sup class="redstar">*</sup></label>
                  <input value="{{ Carbon::createFromFormat('Y-m-d', $user->dob)->format('d-m-Y') }}" required type="text" name="dob" id="dob" class="form-control">
              </div>

            
              <div class="col-md-4 col-4">
                 <label for="email">{{ __('adminstaticword.Email') }}: <sup class="redstar">*</sup></label>
                  <input value="{{ $user->email }}" required type="email" name="email" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Email') }}" class="form-control">
              </div>

             
            </div>
            <br>


            <div class="row">

              <div class="col-md-4 col-4">
                <label for="mobile">{{ __('adminstaticword.Mobile') }}: <sup class="redstar">*</sup></label>
                <input value="{{ $user->mobile }}" required type="text" name="mobile" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Mobile') }}" class="form-control">
              </div>
              
              <div class="col-md-4 col-4">
                <label for="gender">{{ __('adminstaticword.Gender') }}:</label>
                <select class="form-control js-example-basic-single" name="gender">
                  
                  <option value=""> 
                   {{ __('adminstaticword.SelectanOption') }}
                  </option>
                  @foreach(GENDER as $key=>$value)
                  <option value="{{$key}}" {{$key == $user->gender ? 'selected' : ''}}>{{$value}}</option>
                  @endforeach

                </select>
              </div>


              <input type="hidden" name="hidden_program_id" value="{{$program_students->program_id}}">

              <div class="col-md-4">
                <label for="program_id">{{ __('adminstaticword.Choose') }} {{ __('adminstaticword.Semester') }}: </label>
                <select id="program_id" class="form-control js-example-basic-single" name="program_id">
                  @foreach ($programs as $program)
                    <option value="{{ $program->program_id }}" {{ $program->program_id==$program_students->program_id ? 'selected' : ''}}>{{ $program->name }}</option>
                  @endforeach
                </select>
              </div>

             
            </div>
            <br>





            <div class="row">


              <input type="hidden" name="hidden_batch_id" value="{{$batch_students}}">

              <div class="col-md-4">
                <label for="program_id">{{ __('adminstaticword.Choose') }} {{ __('adminstaticword.Batch') }}: </label>
                <select id="batch_id" class="form-control js-example-basic-single" name="batch_id" required>
                  @foreach ($batch as $batchs)
                    <option value="{{ $batchs->id }}" {{ $program->batch_id==$batch_students ? 'selected' : ''}}>{{ $batchs->title }}</option>
                  @endforeach
                </select>
              </div>


              <div class="col-md-4"> 
                <label for="role">{{ __('adminstaticword.SelectRole') }}: </label>
                
                 <select class="form-control js-example-basic-single" name="role[]" multiple="multiple" size="5" row="5" >

                  <option value="" disabled> 
                   {{ __('adminstaticword.SelectanOption') }}
                  </option>  
                  @foreach($role as $key=>$value)
                    <option value="{{$value->id}}" {{$value->role_id ? 'selected' : ''}} >{{$value->name}}</option>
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
                          <textarea name="address" id="address" rows="2"  class="form-control laddress addr" placeholder="{{ __('adminstaticword.Enter') }} address"> {{ $user->address }}</textarea>
                        </div>
                      </div>
                    </div>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group">
                        <label for="city_id">{{ __('adminstaticword.Country') }}:</label>
                          <select id="country_id" class="form-control js-example-basic-single" name="country_id">
                            <option value="none" selected disabled hidden> 
                                {{ __('adminstaticword.SelectanOption') }}
                              </option>
                            @foreach ($countries as $coun)
                              <option value="{{ $coun->country_id }}" {{ $user->country_id == $coun->country_id ? 'selected' : ''}}>{{ $coun->nicename }}
                              </option>
                            @endforeach
                          </select>
                        </div>
                      </div>
                    
                      <div class="col-md-6">
                        <div class="form-group">
                          <label for="city_id">{{ __('adminstaticword.State') }}:</label>
                          <select id="upload_id" class="form-control js-example-basic-single" name="state_id">
                            <option value="none" selected disabled hidden> 
                              {{ __('adminstaticword.SelectanOption') }}
                            </option>
                            @foreach ($states as $s)
                              <option value="{{ $s->state_id}}" {{ $user->state_id==$s->state_id ? 'selected' : '' }}>{{ $s->name}}</option>
                            @endforeach
                          </select>
                        </div>
                      </div>

                      <div class="col-md-6">
                        <label for="city_id">{{ __('adminstaticword.City') }}:</label>
                        <select id="grand" class="form-control js-example-basic-single" name="city_id">
                          <option value="none" selected disabled hidden> 
                            {{ __('adminstaticword.SelectanOption') }}
                          </option>
                          @foreach ($cities as $c)
                            <option value="{{ $c->id }}" {{ $user->city_id == $c->id ? 'selected' : ''}}>{{ $c->name }}
                            </option>
                          @endforeach
                        </select>
                      </div>
                      <div class="col-md-6"> 
                        <label for="pin_code">{{ __('adminstaticword.Pincode') }}:</label>
                        <input value="{{ $user->pin_code }}" placeholder="{{ __('adminstaticword.Enter') }} pincode" type="text" name="pin_code" id="pin_code" class="form-control addr" value="{{old('pin_code')}}">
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
                          <textarea name="raddress" id="raddress" rows="2"  class="form-control addr"  >{{ $user->raddress }}</textarea>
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
                              <option value="{{ $coun->country_id }}" {{ $user->rcountry_id == $coun->country_id ? 'selected' : ''}}>{{ $coun->nicename }}
                              </option>
                            @endforeach
                          </select>
                        </div>
                      </div>

                      <div class="col-md-6">
                        <div class="form-group">
                          <label for="rstate_id">{{ __('adminstaticword.State') }}: </label>
                          <select id="rupload_id" class="form-control js-example-basic-single addr" name="rstate_id">
                            @foreach ($states as $s)
                              <option value="{{ $s->state_id}}" {{ $user->rstate_id==$s->state_id ? 'selected' : '' }}>{{ $s->name}}</option>
                            @endforeach
                          </select>
                        </div>
                      </div>

                      <div class="col-md-6">
                        <label for="rcity_id">{{ __('adminstaticword.City') }}: </label>
                        <select id="rgrand" class="form-control js-example-basic-single addr" name="rcity_id">
                          @foreach ($cities as $c)
                            <option value="{{ $c->id }}" {{ $user->rcity_id == $c->id ? 'selected' : ''}}>{{ $c->name }}
                            </option>
                          @endforeach
                        </select>
                      </div>

                      <div class="col-md-6"> 
                        <label for="rpin_code">{{ __('adminstaticword.Pincode') }}:</label>
                        <input value="{{ $user->rpin_code }}" type="text" name="rpin_code" id="rpin_code" class="form-control addr">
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
                    <input class="tgl tgl-ios" id="status" type="checkbox" name="status" value="1"  {{ $user->status == '1' ? 'checked' : '' }}>
                    <label class="tgl-btn" for="status"></label>
                  </div>
                </div>
              </div>
              <div class="col-md-3">
                <div class="form-group">
                  <div class="checkbox-wrapper-34 d-inline-flex">
                    <label class="mr-5">{{ __('adminstaticword.Verified') }}</label>
                    <input class="tgl tgl-ios" id="verified" type="checkbox" name="verified" value="1" {{ $user->verified == 1 ? 'checked' : '' }}>
                    <label class="tgl-btn" for="verified"></label>
                  </div>
                </div>
              </div>
            </div>                

            <div class="row">
              <div class="col-md-12">
                <label for="exampleInputDetails">{{ __('adminstaticword.AboutStudent') }}:</label>
                <textarea id="detail" name="detail" rows="3"  class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Detail') }}"> {{ $user->detail }}</textarea>
              </div>
            </div>
            <br>

            <div class="box-footer pl-0">
              <button type="submit" class="btn btn-md btn-primary">
                {{ __('adminstaticword.Update') }}
              </button>
            </div>
            </form>
            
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

  $('#verified').on('change',function(){

    if($('#verified').is(':checked') == true){
      $('#verified_val').val(1);
    }
    else
    {
      $('#verified_val').val(0);
    }

  });

  $('#status').on('change',function(){

    if($('#status').is(':checked') == true){
      $('#status_val').val(1);
    }
    else
    {
      $('#status_val').val(0);
    }

  })


  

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
