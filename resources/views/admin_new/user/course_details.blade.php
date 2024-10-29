@extends(view_admin.'/layouts.master')
@section('parent_url', $route_list)
@section('parent_title', $parent_title)
@section('title', $title)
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

<style type="text/css">
.text-truncate
{
  vertical-align: top;
}
.remov_buttom_line {
    border-bottom: 1px;
}
</style>

@if(Session::has('success'))
<div class="alert alert-success alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-success me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">{{Session::get('success')}}</h5>
    @if(Session::has('success_details'))
    <p class="mb-0 text-black-50">
      {{Session::get('success_details')}}
    </p>
    @php Session::forget('success_details'); @endphp
    @endif
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('success'); @endphp
@endif

<div class="row">
  <!-- User-detail Sidebar -->
  <div class="col-xl-4 col-lg-5 col-md-5 order-1 order-md-0">
    {!! $profile_leftbar !!}
  </div>
  <!--/ User Sidebar -->

  <!-- User Content -->
  <div class="col-xl-8 col-lg-7 col-md-7 order-0 order-md-1">
    <div class="row">
      <div class="col-12">
        <ul class="nav nav-pills" role="tablist">
          <li class="nav-item" role="presentation">
            <a class="nav-link" 
              href="{{$route_profile}}" 
              aria-selected="true">
              <i class="tf-icons ti ti-users ti-xs me-1"></i>
              {{ __('adminstaticword.Account') }}
            </a>
          </li>
          @if ($is_student)
          <li class="nav-item me-2" role="presentation">
            <a class="nav-link" 
              href="{{$program_details}}" 
              aria-selected="true" 
              tabindex="-1">
              <i class="tf-icons ti ti-circle ti-xs me-1"></i>
              {{ __('adminstaticword.Program') }} {{ __('adminstaticword.Detail') }}
            </a>
          </li>
          @endif
          @if($course_details)
          <li class="nav-item me-2" role="presentation">
            <a class="nav-link active" 
              href="javascript:void(0);" 
              aria-selected="true" 
              tabindex="-1">
              <i class="tf-icons ti ti-book ti-xs me-1"></i>
              {{ __('adminstaticword.Course') }} {{ __('adminstaticword.Detail') }}
            </a>
          </li>
          @endif
          <li class="nav-item" role="presentation">
            <a class="nav-link" 
              href="{{$route_security}}" 
              aria-selected="true" 
              tabindex="-1">
              <i class="tf-icons ti ti-lock ti-xs me-1"></i>
              {{ __('adminstaticword.Security') }}
            </a>
          </li>
        </ul>
      </div>
    </div>
    <div class="row">
      <div class="col-12">
        <form id="validation-form" class="g-3" method="post" enctype="multipart/form-data">
          {{ csrf_field() }}
          <div class="card mt-3">
            <div class="card-body">


                  <div class="accordion mt-3" id="accordionExample">
                    <div class="card accordion-item active">
                      <h2 class="accordion-header" id="headingOne">
                        <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#accordionOne" aria-expanded="true" aria-controls="accordionOne">
                          Accordion Item 1
                        </button>
                      </h2>

                      <div id="accordionOne" class="accordion-collapse collapse show" data-bs-parent="#accordionExample" style="">
                        <div class="accordion-body">
                          Lemon drops chocolate cake gummies carrot cake chupa chups muffin topping. Sesame snaps icing
                          marzipan gummi bears macaroon dragée danish caramels powder. Bear claw dragée pastry topping
                          soufflé. Wafer gummi bears marshmallow pastry pie.
                        </div>
                      </div>
                    </div>
                    <div class="card accordion-item">
                      <h2 class="accordion-header" id="headingTwo">
                        <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordionTwo" aria-expanded="false" aria-controls="accordionTwo">
                          Accordion Item 2
                        </button>
                      </h2>
                      <div id="accordionTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          Dessert ice cream donut oat cake jelly-o pie sugar plum cheesecake. Bear claw dragée oat cake
                          dragée ice cream halvah tootsie roll. Danish cake oat cake pie macaroon tart donut gummies.
                          Jelly beans candy canes carrot cake. Fruitcake chocolate chupa chups.
                        </div>
                      </div>
                    </div>
                    <div class="card accordion-item">
                      <h2 class="accordion-header" id="headingThree">
                        <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordionThree" aria-expanded="false" aria-controls="accordionThree">
                          Accordion Item 3
                        </button>
                      </h2>
                      <div id="accordionThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                        <div class="accordion-body">
                          Oat cake toffee chocolate bar jujubes. Marshmallow brownie lemon drops cheesecake. Bonbon
                          gingerbread marshmallow sweet jelly beans muffin. Sweet roll bear claw candy canes oat cake
                          dragée caramels. Ice cream wafer danish cookie caramels muffin.
                        </div>
                      </div>
                    </div>
                  </div>



              <div class="col-12">
                <div class="d-flex align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
                  <h6 class="mt-2 mb-4">{{ __('adminstaticword.Course') }} {{ __('adminstaticword.Details') }}</h6>

                  <a href="{{route('student.assign_student_courses',$id)}}" class="btn btn-primary waves-effect waves-light" data-title="{{ __('adminstaticword.Add') }}  {{ __('adminstaticword.Courses') }}">
                    <i class="ti ti-plus me-1"></i>{{ __('adminstaticword.Add') }}  {{ __('adminstaticword.Courses') }} 
                  </a>
                </div>
                <hr class="mt-2" />
              </div>
              <div class="row">
                <div class="col-12 mb-4  table-responsive">


                    <table class="table newtab">
                        <thead>
                            <tr>
                                <th class="text-truncate">{{ __('adminstaticword.Terms') }}</th>
                                <th class="text-truncate">{{ __('adminstaticword.Programs') }}</th>
                                <th class="text-truncate">{{ __('adminstaticword.Courses') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                          
                            @foreach ($data as $key=>$row)

                                @foreach($row as $key1=>$value1)

                                  

                                    @foreach($value1 as $key2=>$value2)
                                    


                                    <tr class="examsem_2">
                                    
                                        <td class="text-truncate" rowspan="">{{$key}}
                                            
                                        </td>
                            
                                        <td class="text-truncate prog_class">{{$key1}}</td>
                                        
                                        <td class="text-truncate">{{$value2}}</td>
                                    </tr>
                                    @endforeach


                              @endforeach
                            @endforeach
                        </tbody>
                    </table>

                </div>
              </div>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
  <!--/ User Content -->
</div>
@endsection

@section('scripts')
<script>
var page = "{{ $title }}",
    ajaxUrl = "{{ $route_list }}",
    isStudent = "{{ $is_student }}",
    requiredRole = "{{ $required_role }}";
</script>

<script src='{{asset(theme."assets/page/user.js?v=".time())}}'></script>

@endsection