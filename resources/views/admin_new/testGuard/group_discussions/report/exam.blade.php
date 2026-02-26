@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
	<a href="javascript:void(0);">{{__('adminstaticword.Examinations')}}</a>
</li>
@endsection

@section('title', 'IBPS PO - Instit...')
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

<div class="row">
  <div class="col-12">

  </div>
</div>


<div class="col-md mt-3">
  <div class="accordion stick-top mt-xxl-n3" id="accordionStyle">      
    <div class="accordion-item card active p-3">
      <div class="d-flex align-items-sm-start align-items-center justify-content-start flex-md-row flex-column gap-4 mb-3">
        <a href="" class="show-listView"><i class="fas fa-arrow-left"></i></a>
        <div class="w-100">
          <div class="d-flex align-items-center justify-content-between">
            <h5 class="mb-1">Abhay Kapoor, Abhay Kapoor, Abhay Kapoor, Abhay Kapoor</h5>
            <button class="btn btn-label-success btn-sm waves-effect waves-light">Completed</button>
          </div>
          <div class="d-flex align-items-center gap-1 mb-lg-n4">
            <p>Slot 1 (12/03/2025, 1:00PM - 1:45)</p>
            <i class="text-light ti ti-point-filled ti-sm mb-3"></i>
            <p>16 Students</p>
          </div>
        </div>
      </div>
      <div class="border mb-3 mt-3 rounded-3">      
        <div class="accordion-header d-flex align-items-center justify-content-between px-3 py-1">
            <div class="d-flex align-items-center gap-1">
              <p>Aman Verma</p>
              <i class="text-light ti ti-point-filled ti-sm mb-3"></i>
              <p>10 Points</p>
              <i class="text-light ti ti-point-filled ti-sm mb-3"></i>
              <p>(4+4+2+4+1.5)</p>
            </div>
            <button type="button" class="accordion-button w-px-14" data-bs-toggle="collapse" data-bs-target="#accordionStyle-inner-" aria-expanded="true" aria-expanded="false">
            </button>  
          </div>

          <div id="accordionStyle-inner-" class="accordion-collapse collapse accordion-inner-show" data-bs-parent="#accordionStyle" style="">
            <div class="accordion-body">
              <p>POINTS DISTRIBUTION</p>
              <div class="row">
                <div class="col-md-4">
                  <div class="card">
                      <div class="card-body">
                        <div class="d-flex align-items-center gap-1 mb-3">
                          <p>Idea</p>
                          <i class="text-light ti ti-point-filled ti-sm mb-3"></i>
                          <p>5 Points</p>
                          <p class="ms-auto">Scored</p>
                          <button class="btn btn-label-primary btn-sm waves-effect waves-light mt-xxl-n3">4</button>
                        </div>
                          <p>DESCRIPTION</p>
                          <p class="card-text">Lemon drops chocolate cake gummies carrot cake chupa chups muffin topping. Sesame snaps icing marzipan gummi bears macaroon dragée danish caramels powder.</p>
                      </div>
                  </div>
                </div>

                <div class="col-md-4">
                  <div class="card">
                      <div class="card-body">
                        <div class="d-flex align-items-center gap-1 mb-3">
                          <p>Topic Expertise</p>
                          <i class="text-light ti ti-point-filled ti-sm mb-3"></i>
                          <p>5 Points</p>
                          <p class="ms-auto">Scored</p>
                          <button class="btn btn-label-primary btn-sm waves-effect waves-light mt-xxl-n3">4</button>
                        </div>
                          <p>DESCRIPTION</p>
                          <p class="card-text">Lemon drops chocolate cake gummies carrot cake chupa chups muffin topping. Sesame snaps icing marzipan gummi bears macaroon dragée danish caramels powder.</p>
                      </div>
                  </div>
                </div>

                <div class="col-md-4">
                  <div class="card">
                      <div class="card-body">
                        <div class="d-flex align-items-center gap-1 mb-3">
                          <p>Topic Expertise</p>
                          <i class="text-light ti ti-point-filled ti-sm mb-3"></i>
                          <p>3 Points</p>
                          <p class="ms-auto">Scored</p>
                          <button class="btn btn-label-primary btn-sm waves-effect waves-light mt-xxl-n3">2</button>
                        </div>
                          <p>DESCRIPTION</p>
                          <p class="card-text">Lemon drops chocolate cake gummies carrot cake chupa chups muffin topping. Sesame snaps icing marzipan gummi bears macaroon dragée danish caramels powder.</p>
                      </div>
                  </div>
                </div>

                <div class="col-md-4 mt-3">
                  <div class="card">
                      <div class="card-body">
                        <div class="d-flex align-items-center gap-1 mb-3">
                          <p>Delivery</p>
                          <i class="text-light ti ti-point-filled ti-sm mb-3"></i>
                          <p>2 Points</p>
                          <p class="ms-auto">Scored</p>
                          <button class="btn btn-label-primary btn-sm waves-effect waves-light mt-xxl-n3">1.5</button>
                        </div>
                          <p>DESCRIPTION</p>
                          <p class="card-text">Lemon drops chocolate cake gummies carrot cake chupa chups muffin topping. Sesame snaps icing marzipan gummi bears macaroon dragée danish caramels powder.</p>
                      </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection

