@extends(view_admin.'/layouts.master_admit_card')
@section('title', __('adminstaticword.Individual').' '.__('adminstaticword.Print'))
@section('body')

<div class="layout-demo-placeholder-new mt-4" id="print_div">

<div class="card mt-4">
  <div class=" row light-style">
    <div class="col-md-3  col-xs-3 col-sm-3  text-center">
      <div class="card-body p-0 pt-4">
        <div class="user-profile-header mt-4 mb-4">
          <div class="flex-shrink-0 mt-4 mx-sm-0 mx-auto ">
            <img src="{{ asset('images/batch/1684844563no-user-image.jpg') }}" class="rounded-circle w-px-100" alt="Bulb in hand" data-app-light-img="{{ asset('images/batch/1684844563no-user-image.jpg') }}" data-app-dark-img="{{ asset('images/batch/1684844563no-user-image.jpg') }}">
          </div>
        </div>
                    
      </div>
    </div>
    <div class="col-md-6 col-xs-6 col-sm-6">
      <div class="app-academy-md-5 card-body d-flex  flex-column ">
       <div class="flex-grow-1 mt-3 mt-sm-1">
          <div class="">
            <div class="user-profile-info">
              <h4 class="text-center">{{$client_details->name}}</h4>

              <h5 class="text-center">{{ $schedule->schedule_title }}</h5>

              <h3 class="text-center">ADMIT CARD</h3>
              
            </div>
            
          </div>
        </div>
        
      </div>
    </div>
    <div class="col-md-3 col-xs-3 col-sm-3"></div>
  </div>

  <div class=" row">
    <div class="col-md-8 col-xs-8 col-sm-8">
      <table class="table ms-4">
              <tbody>
              <tr>
                <td><b>ENROLLMENT NO : {{ $schedule->registration_no }}</b></td>
                {{-- <td><b>Program: </b>{{ $schedule->university_program_name }}</td> --}}
                <td></td>
              </tr>
              <tr>
                <td><b>Student Name: </b>{{ $schedule->full_name }}</td>
                <td><b>Sex: </b>{{ $schedule->gender_name }}</td>
              </tr>
              <tr>
                <td><b>Father Name: </b>{{ $schedule->fathers_name }}</td>
                <td><b>DOB: </b>{{date('d-M-Y',strtotime($schedule->student_dob))}}</td>
              </tr>
              <tr>
                <td colspan="2" style="    height: 125px;"><b>Address: </b>{{ $schedule->address }}</td>
              </tr>
              </tbody>
            </table>
    </div>
    <div class="col-md-4 col-xs-4 col-sm-4">
      <div class="flex-shrink-0 mt-n2 mx-sm-0 mx-auto ms-sm-4">




          
    {{--  <img src="{{ $schedule->student_img }}" class="d-block h-auto ms-0 ms-sm-4 rounded user-profile-img" alt="{{ $schedule->full_name }}" data-app-light-img="{{ $schedule->student_img }}" data-app-dark-img="{{ $schedule->student_img }}" style="width:150px;"> !--}}

      @if(!empty($schedule->student_img) && App\Helpers\ImageHelper::file_exists_check('profile_img/'.$schedule->student_img))
          <img src="{{App\Helpers\ImageHelper::file_get_path('profile_img/'.$schedule->student_img)}}" alt="user-avatar" class="d-block w-px-150 h-px-150 rounded" id="uploadedAvatar">
        @else
          {!! default_user_profile_image($schedule->full_name,'w-px-150 h-px-150','uploadedAvatar') !!}
        @endif


                        {{-- <img src="{{ asset('images/logo/Login_screen_background_image_1.png') }}" class="d-block h-auto ms-0 ms-sm-4 rounded user-profile-img" alt="Bulb in hand" data-app-light-img="{{ asset('images/logo/Login_screen_background_image_1.png') }}" data-app-dark-img="{{ asset('images/logo/Login_screen_background_image_1.png') }}" style="width:150px;"> !--}}
                      </div></div>
      

  </div>
</div>
               
</div>
<div class="layout-demo-info">
 <button class="btn btn-primary mt-3 waves-effect waves-light float-right" id="print_button">
  Print Admit Card
</button>
</div>

@endsection
