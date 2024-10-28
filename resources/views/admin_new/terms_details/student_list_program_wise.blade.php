@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{route('terms_details.index')}}">{{__('adminstaticword.Terms')}} {{ __("adminstaticword.details") }}</a>
</li>
<li class="breadcrumb-item">
  <a href="#">{{$program_name->name}}</a>
</li>
@endsection
@section('title', __('adminstaticword.student') . ' ' . __('adminstaticword.list') )
@section('body')

@if(Session::has('success'))
<div class="alert alert-success alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-success me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">Success</h5>
    <p class="mb-0 text-black-50">
      {{Session::get('success')}}
    </p>
    
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('success'); @endphp
@endif


@if(Session::has('error'))
<div class="alert alert-danger alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-danger me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">Error</h5>    
    <p class="mb-0 text-black-50">
      {{Session::get('error')}}
    </p>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('error'); @endphp
@endif

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">{{$program_name->name}}</h5>      
    </div>
  </div>
</div>

<div class="row g-2 mb-2">
  <div class="accordion mt-3" id="accordionExample">
    <div class="card accordion-item active">
      <h2 class="accordion-header" id="headingOne">
        <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#accordionOne" aria-expanded="true" aria-controls="accordionOne">
          Semester I
        </button>
      </h2>

      <div id="accordionOne" class="accordion-collapse collapse show" data-bs-parent="#accordionExample">
        <div class="accordion-body px-0">
          <div class="card-datatable table-responsive">
            <table class="datatables-basic table">
              <thead>
                <tr>
                  <!-- <th></th> -->
                  <th>{{ __('adminstaticword.Student') }} {{ __('adminstaticword.name') }}</th>
                  <th>Student Resignation No.</th>
                  <th>Student Mail</th>
                  <th>Semester</th>
                  <th>Course 1</th>
                  <th>Course 2</th>
                  <th>Course 3</th>
                  <th>Course 4</th>
                </tr>
              </thead>
              <tbody>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
    <div class="card accordion-item">
      <h2 class="accordion-header" id="headingTwo">
        <button type="button" class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#accordionTwo" aria-expanded="false" aria-controls="accordionTwo">
          Semester II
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
          Semester III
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
</div>

<div class="card">
  
</div>
@endsection
@section('scripts')
<script>
  var title = "{{__('adminstaticword.student'). ' ' . __('adminstaticword.list') }}";
  var columns = [0];
</script>
<script src='{{asset(theme."assets/page/reports.js?v=".time())}}'></script>
@endsection