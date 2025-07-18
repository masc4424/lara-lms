@extends(view_admin.'/layouts.master')
@section('title', $title)
@section('parent_url', 'javascript:void(0);')
@section('parent_title', 'Reports & Analytics')
@section('body')
@section('stylesheets')
@endsection

<div class="row">
  <div class="col-md-12">
    <div class="card">
      <div class="card-header d-flex align-items-start card-widget-1 pb-3 pb-sm-0">
        <span class="avatar me-2">
          <span class="avatar-initial bg-label-primary rounded-pill">
            <img src="{{ asset('images/countries/india.svg') }}" style="height: 50%">
          </span>
        </span>
        <div class="mt-1">
          <b><h4>India</h4></b>
        </div>
      </div>
      <div class="card-body">
        <div class="row g-3">
          <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 mb-1">
            <div class="card">
              <div class="card-body">
                {{-- <a href="{{route('student.index')}}" class="d-flex justify-content-between align-items-start card-widget-1 pb-3 pb-sm-0"> --}}
                <div class="d-flex justify-content-between align-items-start card-widget-1 pb-3 pb-sm-0">
                  <div>
                    <h4 class="mb-2">2342</h4>
                    <p class="mb-0 fw-medium text-body">{{ __('adminstaticword.Students') }}</p>
                  </div>
                  <span class="avatar">
                    <span class="avatar-initial bg-label-primary rounded-pill">
                      <i class="ti-sm ti ti-users"></i>
                    </span>
                  </span>
                </div>
                {{-- </a> --}}
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 mb-1">
            <div class="card">
              <div class="card-body">
                {{-- <a href="{{route('adminteacher.index')}}" class="d-flex justify-content-between align-items-start card-widget-1 pb-3 pb-sm-0"> --}}
                <div class="d-flex justify-content-between align-items-start card-widget-1 pb-3 pb-sm-0">
                  <div>
                    <h4 class="mb-2">108</h4>
                    <p class="mb-0 fw-medium text-body">{{ __('adminstaticword.Teachers') }}</p>
                  </div>
                  <span class="avatar">
                    <span class="avatar-initial bg-label-primary rounded-pill">
                      <i class="fa-solid fa-chalkboard-user"></i>
                    </span>
                  </span>
                </div>
                {{-- </a> --}}
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 mb-1">
            <div class="card">
              <div class="card-body">
                {{-- <a href="{{route('user.index')}}" class="d-flex justify-content-between align-items-start card-widget-1 pb-3 pb-sm-0"> --}}
                <div class="d-flex justify-content-between align-items-start card-widget-1 pb-3 pb-sm-0">
                  <div>
                    <h4 class="mb-2">25</h4>
                    <p class="mb-0 fw-medium text-body">P.M</p>
                  </div>
                  <span class="avatar">
                    <span class="avatar-initial bg-label-primary rounded-pill">
                      <i class="ti-sm ti ti-users"></i>
                    </span>
                  </span>
                </div>
                {{-- </a> --}}
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12 mb-1">
            <div class="card">
              <div class="card-body">
                {{-- <a href="{{route('universityprogram.index')}}" class="d-flex justify-content-between align-items-start card-widget-1 pb-3 pb-sm-0"> --}}
                  <div class="d-flex justify-content-between align-items-start card-widget-1 pb-3 pb-sm-0">
                    <div>
                      <h4 class="mb-2">25</h4>
                      <p class="mb-0 fw-medium text-body">Admin</p>
                    </div>
                    <span class="avatar">
                      <span class="avatar-initial bg-label-primary rounded-pill">
                        <i class="fa-regular fa-user-gear"></i>
                      </span>
                    </span>
                  </div>
                {{-- </a> --}}
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-6 mt-3">
        <div class="card card-daterangepickr">
          <div class="card-header d-flex justify-content-between">
            <div>
              <h5 class="card-title mb-0">Karnataka</h5>
            </div>
            <div class="d-sm-flex d-none align-items-center">
              <div class="col-md-12 col-12 mb-4">
                <a href=""><i class="ti ti-download"></i>Report</a>
              </div>
            </div>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-md-6">
                <div class="d-flex justify-content-between align-items-start card-widget-1 pb-3 pb-sm-0">
                  <div>
                    <p class="mb-0 fw-medium text-body">{{ __('adminstaticword.Students') }}</p>
                    <h4 class="mb-2">2000</h4>
                  </div>
                  <span class="btn btn-icon btn-label-primary">
                    <span>
                      <i class="ti-sm ti ti-users mt-2"></i>
                    </span>
                  </span>
                </div>
              </div>
              <div class="col-md-6">
                <div class="d-flex justify-content-between align-items-start card-widget-1 pb-3 pb-sm-0">
                  <div>
                    <p class="mb-0 fw-medium text-body">Admins</p>
                    <h4 class="mb-2">4</h4>
                  </div>
                  <span class="btn btn-icon btn-label-danger">
                    <span>
                      <i class="ti-sm ti ti-users mt-2"></i>
                    </span>
                  </span>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-6">
                <div class="d-flex justify-content-between align-items-start card-widget-1 pb-3 pb-sm-0">
                  <div>
                    <p class="mb-0 fw-medium text-body">Teachers</p>
                    <h4 class="mb-2">50</h4>
                  </div>
                  <span class="btn btn-icon btn-label-info">
                    <span>
                      <i class="fa-solid fa-chalkboard-user mt-2"></i>
                    </span>
                  </span>
                </div>
              </div>
              <div class="col-md-6">
                <div class="d-flex justify-content-between align-items-start card-widget-1 pb-3 pb-sm-0">
                  <div>
                    <p class="mb-0 fw-medium text-body">P.M</p>
                    <h4 class="mb-2">1</h4>
                  </div>
                  <span class="btn btn-icon btn-label-success">
                    <span>
                      <i class="ti-sm ti ti-users mt-2"></i>
                    </span>
                  </span>
                </div>
              </div>
            </div>
          </div>
          <hr />
          <div class="d-inline m-4 mt-2">
            <a href="" 
                class="btn rounded-pill btn-primary waves-effect waves-light btn-duration me-2">
                <small>Bangalore</small>
            </a>
            <a href="" 
              class="btn rounded-pill btn-outline-primary waves-effect waves-light btn-duration me-2">
              <small>Mysuru</small>
            </a>
          </div>
        </div>
      </div>
      <div class="col-6 mt-3">
        <div class="card card-daterangepickr">
          <div class="card-header d-flex justify-content-between">
            <div>
              <h5 class="card-title mb-0">Telangana</h5>
            </div>
            <div class="d-sm-flex d-none align-items-center">
              <div class="col-md-12 col-12 mb-4">
                <a href=""><i class="ti ti-download"></i>Report</a>
              </div>
            </div>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-md-6">
                <div class="d-flex justify-content-between align-items-start card-widget-1 pb-3 pb-sm-0">
                  <div>
                    <p class="mb-0 fw-medium text-body">{{ __('adminstaticword.Students') }}</p>
                    <h4 class="mb-2">2000</h4>
                  </div>
                  <span class="btn btn-icon btn-label-primary">
                    <span>
                      <i class="ti-sm ti ti-users mt-2"></i>
                    </span>
                  </span>
                </div>
              </div>
              <div class="col-md-6">
                <div class="d-flex justify-content-between align-items-start card-widget-1 pb-3 pb-sm-0">
                  <div>
                    <p class="mb-0 fw-medium text-body">Admins</p>
                    <h4 class="mb-2">4</h4>
                  </div>
                  <span class="btn btn-icon btn-label-danger">
                    <span>
                      <i class="ti-sm ti ti-users mt-2"></i>
                    </span>
                  </span>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-6">
                <div class="d-flex justify-content-between align-items-start card-widget-1 pb-3 pb-sm-0">
                  <div>
                    <p class="mb-0 fw-medium text-body">Teachers</p>
                    <h4 class="mb-2">50</h4>
                  </div>
                  <span class="btn btn-icon btn-label-info">
                    <span>
                      <i class="fa-solid fa-chalkboard-user mt-2"></i>
                    </span>
                  </span>
                </div>
              </div>
              <div class="col-md-6">
                <div class="d-flex justify-content-between align-items-start card-widget-1 pb-3 pb-sm-0">
                  <div>
                    <p class="mb-0 fw-medium text-body">P.M</p>
                    <h4 class="mb-2">1</h4>
                  </div>
                  <span class="btn btn-icon btn-label-success">
                    <span>
                      <i class="ti-sm ti ti-users mt-2"></i>
                    </span>
                  </span>
                </div>
              </div>
            </div>
          </div>
          <hr />
          <div class="d-inline m-4 mt-2">
              <a href="" 
                class="btn rounded-pill btn-outline-primary  waves-effect waves-light btn-duration me-2">
                <small>Hyderabad</small>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="row">
      <div class="col-12 mt-3">
        <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
          <h2 class="card-header">Bangalore (17)</h5>
        </div>
      </div>
    </div>
    <div class="card mb-2">
        <div class="card-datatable table-responsive">
            <table class="dataTable table">
              <thead>
                <tr>
                  <th>Institute</th>
                  <th>Students</th>
                  <th>Teachers</th>
                  <th>PM</th>
                  <th>Admins</th>
                </tr>
              </thead>
            </table>
        </div>
      
    </div>
  </div>
</div>


@endsection

@section('scripts')
@endsection