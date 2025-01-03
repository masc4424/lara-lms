@extends(view_teacher.'/layouts.master')

@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">Course</a>
</li>
<li class="breadcrumb-item">
  <a href="javascript:void(0);" class="text-black">{{__('adminstaticword.Projects')}}</a>
</li>
@endsection

@section('title', __('adminstaticword.New'))
<style>
  .accordion-button::before {
      flex-shrink: 0;
      width: var(--bs-accordion-btn-icon-width);
      height: var(--bs-accordion-btn-icon-width);
      content: "";
      margin-right:5px;
      background-image: var(--bs-accordion-btn-icon);
      background-repeat: no-repeat;
      background-size: var(--bs-accordion-btn-icon-width);
      transition: var(--bs-accordion-btn-icon-transition);
  }
  .accordion-button:not(.collapsed)::before {
      background-image: var(--bs-accordion-btn-active-icon);
      transform: var(--bs-accordion-btn-icon-transform);
  }
  .accordion-button::after {
    display:none
  }
  .accordion.accordion-without-arrow .accordion-button::before {
    background-image: none !important;
    width: 0px;
  }
  </style>
@section('body')
@if(Session::has('success'))
<div class="alert alert-success alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-success me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">{{ Session::get('success') }}</h5>
    @if(Session::has('success_details'))
    <p class="mb-0 text-black-50">{{ Session::get('success_details') }}</p>
    @php Session::forget('success_details'); @endphp
    @endif
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('success'); @endphp
@endif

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
  <div class="col-md-12">
    <div class="d-flex justify-content-between align-items-center mb-3">

      <h5 class="card-header d-flex">
        <a href="{{ route('teacher.course.projects', $row->id) }}" class="waves-effect waves-light text-muted"><i class="fa-solid fa-arrow-left m-1"></i></a> 
        <span class="ms-2">Student Groups</span>
      </h5>
      

      <div class="d-flex justify-content-between">
        <a href="{{route('teacher.course.projects.student_group_create',$row->id)}}" class="btn btn-primary btn-sm"><i class="ti ti-plus"></i> Group</a>
      </div>
    </div>
  </div>
</div>


<div class="row g-2 mb-2"> 
  <div class="accordion mt-2" id="accordionExample">
    <div class="card accordion-item d-flex justify-content-between">
      <h2 class="accordion-header" id="headingTwo">
          <button
            type="button"
            class="accordion-button collapsed"
            data-bs-toggle="collapse"
            data-bs-target="#accordionTwo"
            aria-expanded="true"
            aria-controls="accordionTwo">
            Section A &bull; 8 Groups of 6 students
            <div class="ms-auto d-flex align-items-center">
              <i class="ti ti-pencil me-2"></i>
              <i class="ti ti-trash"></i>
            </div>
          </button>
      </h2>
      <div
        id="accordionTwo"
        class="accordion-collapse collapse"
        aria-labelledby="headingTwo"
        data-bs-parent="#accordionExample">
        <div class="accordion-body">
            
            <div class="accordion mt-2" id="accordionExample1">
              <div class="card accordion-item">
                <h2 class="accordion-header" id="headingTwo1">
                  <button
                    type="button"
                    class="accordion-button collapsed"
                    data-bs-toggle="collapse"
                    data-bs-target="#accordionTwo1"
                    aria-expanded="true"
                    aria-controls="accordionTwo">
                    Group 1
                  </button>
                </h2>
                <div
                  id="accordionTwo1"
                  class="accordion-collapse collapse"
                  aria-labelledby="headingTwo1"
                  data-bs-parent="#accordionExample1">
                  <div class="accordion-body">
                    <div class="row justify-content-center1">
                      <div class="card-datatable table-responsive" data-ajax-url="">
                        <table class="datatables-ajax border table display nowrap">
                          <thead>
                            <tr>
                              <th class="w-60">Student Name</th>
                              <th>Email</th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Theresa Webb" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Theresa Webb</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">theresa.webb@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Leslie Alexander" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Leslie Alexander</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">
                                leslie.alexander@organization.com
                              </td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Eleanor Pena" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Eleanor Pena</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">eleanor.pena@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Marvin McKinney" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Marvin McKinney</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">marvin.mckinney@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Floyd Miles" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Floyd Miles</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">
                                floyd.miled@organization.com
                              </td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Kristin Watson" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Kristin Watson</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">kristin.watson@organization.com</td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="accordion mt-2" id="accordionExample2">
              <div class="card accordion-item">
                <h2 class="accordion-header" id="headingTwo2">
                  <button
                    type="button"
                    class="accordion-button collapsed"
                    data-bs-toggle="collapse"
                    data-bs-target="#accordionTwo2"
                    aria-expanded="true"
                    aria-controls="accordionTwo">
                    Group 2
                  </button>
                </h2>
                <div
                  id="accordionTwo2"
                  class="accordion-collapse collapse"
                  aria-labelledby="headingTwo2"
                  data-bs-parent="#accordionExample2">
                  <div class="accordion-body">
                    <div class="row justify-content-center1">
                      <div class="card-datatable table-responsive" data-ajax-url="">
                        <table class="datatables-ajax border table display nowrap">
                          <thead>
                            <tr>
                              <th class="w-60">Student Name</th>
                              <th>Email</th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Theresa Webb" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Theresa Webb</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">theresa.webb@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Leslie Alexander" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Leslie Alexander</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">
                                leslie.alexander@organization.com
                              </td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Eleanor Pena" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Eleanor Pena</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">eleanor.pena@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Marvin McKinney" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Marvin McKinney</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">marvin.mckinney@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Floyd Miles" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Floyd Miles</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">
                                floyd.miled@organization.com
                              </td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Kristin Watson" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Kristin Watson</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">kristin.watson@organization.com</td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="accordion mt-2" id="accordionExample3">
              <div class="card accordion-item">
                <h2 class="accordion-header" id="headingTwo3">
                  <button
                    type="button"
                    class="accordion-button collapsed"
                    data-bs-toggle="collapse"
                    data-bs-target="#accordionTwo3"
                    aria-expanded="true"
                    aria-controls="accordionTwo">
                    Group 3
                  </button>
                </h2>
                <div
                  id="accordionTwo3"
                  class="accordion-collapse collapse"
                  aria-labelledby="headingTwo1"
                  data-bs-parent="#accordionExample3">
                  <div class="accordion-body">
                    <div class="row justify-content-center1">
                      <div class="card-datatable table-responsive" data-ajax-url="">
                        <table class="datatables-ajax border table display nowrap">
                          <thead>
                            <tr>
                              <th class="w-60">Student Name</th>
                              <th>Email</th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Theresa Webb" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Theresa Webb</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">theresa.webb@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Leslie Alexander" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Leslie Alexander</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">
                                leslie.alexander@organization.com
                              </td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Eleanor Pena" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Eleanor Pena</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">eleanor.pena@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Marvin McKinney" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Marvin McKinney</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">marvin.mckinney@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Floyd Miles" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Floyd Miles</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">
                                floyd.miled@organization.com
                              </td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Kristin Watson" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Kristin Watson</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">kristin.watson@organization.com</td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="accordion mt-2" id="accordionExample4">
              <div class="card accordion-item">
                <h2 class="accordion-header" id="headingTwo4">
                  <button
                    type="button"
                    class="accordion-button collapsed"
                    data-bs-toggle="collapse"
                    data-bs-target="#accordionTwo4"
                    aria-expanded="true"
                    aria-controls="accordionTwo">
                    Group 4
                  </button>
                </h2>
                <div
                  id="accordionTwo4"
                  class="accordion-collapse collapse"
                  aria-labelledby="headingTwo4"
                  data-bs-parent="#accordionExample4">
                  <div class="accordion-body">
                    <div class="row justify-content-center1">
                      <div class="card-datatable table-responsive" data-ajax-url="">
                        <table class="datatables-ajax border table display nowrap">
                          <thead>
                            <tr>
                              <th class="w-60">Student Name</th>
                              <th>Email</th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Theresa Webb" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Theresa Webb</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">theresa.webb@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Leslie Alexander" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Leslie Alexander</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">
                                leslie.alexander@organization.com
                              </td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Eleanor Pena" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Eleanor Pena</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">eleanor.pena@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Marvin McKinney" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Marvin McKinney</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">marvin.mckinney@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Floyd Miles" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Floyd Miles</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">
                                floyd.miled@organization.com
                              </td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Kristin Watson" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Kristin Watson</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">kristin.watson@organization.com</td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="accordion mt-2" id="accordionExample5">
              <div class="card accordion-item">
                <h2 class="accordion-header" id="headingTwo5">
                  <button
                    type="button"
                    class="accordion-button collapsed"
                    data-bs-toggle="collapse"
                    data-bs-target="#accordionTwo5"
                    aria-expanded="true"
                    aria-controls="accordionTwo">
                    Group 5
                  </button>
                </h2>
                <div
                  id="accordionTwo5"
                  class="accordion-collapse collapse"
                  aria-labelledby="headingTwo5"
                  data-bs-parent="#accordionExample5">
                  <div class="accordion-body">
                    <div class="row justify-content-center1">
                      <div class="card-datatable table-responsive" data-ajax-url="">
                        <table class="datatables-ajax border table display nowrap">
                          <thead>
                            <tr>
                              <th class="w-60">Student Name</th>
                              <th>Email</th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Theresa Webb" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Theresa Webb</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">theresa.webb@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Leslie Alexander" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Leslie Alexander</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">
                                leslie.alexander@organization.com
                              </td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Eleanor Pena" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Eleanor Pena</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">eleanor.pena@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Marvin McKinney" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Marvin McKinney</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">marvin.mckinney@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Floyd Miles" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Floyd Miles</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">
                                floyd.miled@organization.com
                              </td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Kristin Watson" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Kristin Watson</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">kristin.watson@organization.com</td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="accordion mt-2" id="accordionExample6">
              <div class="card accordion-item">
                <h2 class="accordion-header" id="headingTwo6">
                  <button
                    type="button"
                    class="accordion-button collapsed"
                    data-bs-toggle="collapse"
                    data-bs-target="#accordionTwo6"
                    aria-expanded="true"
                    aria-controls="accordionTwo">
                    Group 6
                  </button>
                </h2>
                <div
                  id="accordionTwo6"
                  class="accordion-collapse collapse"
                  aria-labelledby="headingTwo1"
                  data-bs-parent="#accordionExample6">
                  <div class="accordion-body">
                    <div class="row justify-content-center1">
                      <div class="card-datatable table-responsive" data-ajax-url="">
                        <table class="datatables-ajax border table display nowrap">
                          <thead>
                            <tr>
                              <th class="w-60">Student Name</th>
                              <th>Email</th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Theresa Webb" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Theresa Webb</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">theresa.webb@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Leslie Alexander" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Leslie Alexander</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">
                                leslie.alexander@organization.com
                              </td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Eleanor Pena" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Eleanor Pena</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">eleanor.pena@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Marvin McKinney" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Marvin McKinney</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">marvin.mckinney@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Floyd Miles" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Floyd Miles</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">
                                floyd.miled@organization.com
                              </td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Kristin Watson" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Kristin Watson</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">kristin.watson@organization.com</td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="accordion mt-2" id="accordionExample7">
              <div class="card accordion-item">
                <h2 class="accordion-header" id="headingTwo7">
                  <button
                    type="button"
                    class="accordion-button collapsed"
                    data-bs-toggle="collapse"
                    data-bs-target="#accordionTwo7"
                    aria-expanded="true"
                    aria-controls="accordionTwo">
                    Group 7
                  </button>
                </h2>
                <div
                  id="accordionTwo7"
                  class="accordion-collapse collapse"
                  aria-labelledby="headingTwo7"
                  data-bs-parent="#accordionExample7">
                  <div class="accordion-body">
                    <div class="row justify-content-center1">
                      <div class="card-datatable table-responsive" data-ajax-url="">
                        <table class="datatables-ajax border table display nowrap">
                          <thead>
                            <tr>
                              <th class="w-60">Student Name</th>
                              <th>Email</th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Theresa Webb" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Theresa Webb</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">theresa.webb@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Leslie Alexander" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Leslie Alexander</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">
                                leslie.alexander@organization.com
                              </td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Eleanor Pena" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Eleanor Pena</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">eleanor.pena@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Marvin McKinney" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Marvin McKinney</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">marvin.mckinney@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Floyd Miles" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Floyd Miles</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">
                                floyd.miled@organization.com
                              </td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Kristin Watson" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Kristin Watson</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">kristin.watson@organization.com</td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="accordion mt-2" id="accordionExample8">
              <div class="card accordion-item">
                <h2 class="accordion-header" id="headingTwo8">
                  <button
                    type="button"
                    class="accordion-button collapsed"
                    data-bs-toggle="collapse"
                    data-bs-target="#accordionTwo8"
                    aria-expanded="true"
                    aria-controls="accordionTwo">
                    Group 8
                  </button>
                </h2>
                <div
                  id="accordionTwo8"
                  class="accordion-collapse collapse"
                  aria-labelledby="headingTwo8"
                  data-bs-parent="#accordionExample8">
                  <div class="accordion-body">
                    <div class="row justify-content-center1">
                      <div class="card-datatable table-responsive" data-ajax-url="">
                        <table class="datatables-ajax border table display nowrap">
                          <thead>
                            <tr>
                              <th class="w-60">Student Name</th>
                              <th>Email</th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Theresa Webb" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Theresa Webb</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">theresa.webb@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Leslie Alexander" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Leslie Alexander</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">
                                leslie.alexander@organization.com
                              </td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Eleanor Pena" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Eleanor Pena</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">eleanor.pena@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Marvin McKinney" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Marvin McKinney</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">marvin.mckinney@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Floyd Miles" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Floyd Miles</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">
                                floyd.miled@organization.com
                              </td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Kristin Watson" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Kristin Watson</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">kristin.watson@organization.com</td>
                            </tr>
                          </tbody>
                        </table>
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


<div class="row g-2 mb-2"> 
  <div class="accordion mt-2" id="accordionExampleB">
    <div class="card accordion-item d-flex justify-content-between">
      <h2 class="accordion-header" id="headingTwoB">
          <button
            type="button"
            class="accordion-button collapsed"
            data-bs-toggle="collapse"
            data-bs-target="#accordionTwoB"
            aria-expanded="true"
            aria-controls="accordionTwoB">
            Section B &bull; 8 Groups of 6 students
            <div class="ms-auto d-flex align-items-center">
              <i class="ti ti-pencil me-2"></i>
              <i class="ti ti-trash"></i>
            </div>
          </button>
      </h2>
      <div
        id="accordionTwoB"
        class="accordion-collapse collapse"
        aria-labelledby="headingTwoB"
        data-bs-parent="#accordionExampleB">
        <div class="accordion-body">
            
            <div class="accordion mt-2" id="accordionExample1">
              <div class="card accordion-item">
                <h2 class="accordion-header" id="headingTwo1">
                  <button
                    type="button"
                    class="accordion-button collapsed"
                    data-bs-toggle="collapse"
                    data-bs-target="#accordionTwo1"
                    aria-expanded="true"
                    aria-controls="accordionTwo">
                    Group 1
                  </button>
                </h2>
                <div
                  id="accordionTwo1"
                  class="accordion-collapse collapse"
                  aria-labelledby="headingTwo1"
                  data-bs-parent="#accordionExample1">
                  <div class="accordion-body">
                    <div class="row justify-content-center1">
                      <div class="card-datatable table-responsive" data-ajax-url="">
                        <table class="datatables-ajax border table display nowrap">
                          <thead>
                            <tr>
                              <th class="w-60">Student Name</th>
                              <th>Email</th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Theresa Webb" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Theresa Webb</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">theresa.webb@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Leslie Alexander" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Leslie Alexander</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">
                                leslie.alexander@organization.com
                              </td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Eleanor Pena" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Eleanor Pena</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">eleanor.pena@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Marvin McKinney" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Marvin McKinney</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">marvin.mckinney@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Floyd Miles" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Floyd Miles</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">
                                floyd.miled@organization.com
                              </td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Kristin Watson" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Kristin Watson</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">kristin.watson@organization.com</td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="accordion mt-2" id="accordionExample2">
              <div class="card accordion-item">
                <h2 class="accordion-header" id="headingTwo2">
                  <button
                    type="button"
                    class="accordion-button collapsed"
                    data-bs-toggle="collapse"
                    data-bs-target="#accordionTwo2"
                    aria-expanded="true"
                    aria-controls="accordionTwo">
                    Group 2
                  </button>
                </h2>
                <div
                  id="accordionTwo2"
                  class="accordion-collapse collapse"
                  aria-labelledby="headingTwo2"
                  data-bs-parent="#accordionExample2">
                  <div class="accordion-body">
                    <div class="row justify-content-center1">
                      <div class="card-datatable table-responsive" data-ajax-url="">
                        <table class="datatables-ajax border table display nowrap">
                          <thead>
                            <tr>
                              <th class="w-60">Student Name</th>
                              <th>Email</th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Theresa Webb" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Theresa Webb</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">theresa.webb@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Leslie Alexander" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Leslie Alexander</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">
                                leslie.alexander@organization.com
                              </td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Eleanor Pena" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Eleanor Pena</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">eleanor.pena@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Marvin McKinney" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Marvin McKinney</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">marvin.mckinney@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Floyd Miles" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Floyd Miles</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">
                                floyd.miled@organization.com
                              </td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Kristin Watson" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Kristin Watson</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">kristin.watson@organization.com</td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="accordion mt-2" id="accordionExample3">
              <div class="card accordion-item">
                <h2 class="accordion-header" id="headingTwo3">
                  <button
                    type="button"
                    class="accordion-button collapsed"
                    data-bs-toggle="collapse"
                    data-bs-target="#accordionTwo3"
                    aria-expanded="true"
                    aria-controls="accordionTwo">
                    Group 3
                  </button>
                </h2>
                <div
                  id="accordionTwo3"
                  class="accordion-collapse collapse"
                  aria-labelledby="headingTwo1"
                  data-bs-parent="#accordionExample3">
                  <div class="accordion-body">
                    <div class="row justify-content-center1">
                      <div class="card-datatable table-responsive" data-ajax-url="">
                        <table class="datatables-ajax border table display nowrap">
                          <thead>
                            <tr>
                              <th class="w-60">Student Name</th>
                              <th>Email</th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Theresa Webb" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Theresa Webb</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">theresa.webb@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Leslie Alexander" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Leslie Alexander</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">
                                leslie.alexander@organization.com
                              </td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Eleanor Pena" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Eleanor Pena</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">eleanor.pena@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Marvin McKinney" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Marvin McKinney</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">marvin.mckinney@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Floyd Miles" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Floyd Miles</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">
                                floyd.miled@organization.com
                              </td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Kristin Watson" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Kristin Watson</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">kristin.watson@organization.com</td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="accordion mt-2" id="accordionExample4">
              <div class="card accordion-item">
                <h2 class="accordion-header" id="headingTwo4">
                  <button
                    type="button"
                    class="accordion-button collapsed"
                    data-bs-toggle="collapse"
                    data-bs-target="#accordionTwo4"
                    aria-expanded="true"
                    aria-controls="accordionTwo">
                    Group 4
                  </button>
                </h2>
                <div
                  id="accordionTwo4"
                  class="accordion-collapse collapse"
                  aria-labelledby="headingTwo4"
                  data-bs-parent="#accordionExample4">
                  <div class="accordion-body">
                    <div class="row justify-content-center1">
                      <div class="card-datatable table-responsive" data-ajax-url="">
                        <table class="datatables-ajax border table display nowrap">
                          <thead>
                            <tr>
                              <th class="w-60">Student Name</th>
                              <th>Email</th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Theresa Webb" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Theresa Webb</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">theresa.webb@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Leslie Alexander" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Leslie Alexander</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">
                                leslie.alexander@organization.com
                              </td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Eleanor Pena" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Eleanor Pena</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">eleanor.pena@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Marvin McKinney" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Marvin McKinney</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">marvin.mckinney@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Floyd Miles" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Floyd Miles</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">
                                floyd.miled@organization.com
                              </td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Kristin Watson" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Kristin Watson</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">kristin.watson@organization.com</td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="accordion mt-2" id="accordionExample5">
              <div class="card accordion-item">
                <h2 class="accordion-header" id="headingTwo5">
                  <button
                    type="button"
                    class="accordion-button collapsed"
                    data-bs-toggle="collapse"
                    data-bs-target="#accordionTwo5"
                    aria-expanded="true"
                    aria-controls="accordionTwo">
                    Group 5
                  </button>
                </h2>
                <div
                  id="accordionTwo5"
                  class="accordion-collapse collapse"
                  aria-labelledby="headingTwo5"
                  data-bs-parent="#accordionExample5">
                  <div class="accordion-body">
                    <div class="row justify-content-center1">
                      <div class="card-datatable table-responsive" data-ajax-url="">
                        <table class="datatables-ajax border table display nowrap">
                          <thead>
                            <tr>
                              <th class="w-60">Student Name</th>
                              <th>Email</th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Theresa Webb" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Theresa Webb</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">theresa.webb@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Leslie Alexander" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Leslie Alexander</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">
                                leslie.alexander@organization.com
                              </td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Eleanor Pena" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Eleanor Pena</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">eleanor.pena@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Marvin McKinney" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Marvin McKinney</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">marvin.mckinney@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Floyd Miles" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Floyd Miles</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">
                                floyd.miled@organization.com
                              </td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Kristin Watson" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Kristin Watson</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">kristin.watson@organization.com</td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="accordion mt-2" id="accordionExample6">
              <div class="card accordion-item">
                <h2 class="accordion-header" id="headingTwo6">
                  <button
                    type="button"
                    class="accordion-button collapsed"
                    data-bs-toggle="collapse"
                    data-bs-target="#accordionTwo6"
                    aria-expanded="true"
                    aria-controls="accordionTwo">
                    Group 6
                  </button>
                </h2>
                <div
                  id="accordionTwo6"
                  class="accordion-collapse collapse"
                  aria-labelledby="headingTwo1"
                  data-bs-parent="#accordionExample6">
                  <div class="accordion-body">
                    <div class="row justify-content-center1">
                      <div class="card-datatable table-responsive" data-ajax-url="">
                        <table class="datatables-ajax border table display nowrap">
                          <thead>
                            <tr>
                              <th class="w-60">Student Name</th>
                              <th>Email</th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Theresa Webb" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Theresa Webb</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">theresa.webb@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Leslie Alexander" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Leslie Alexander</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">
                                leslie.alexander@organization.com
                              </td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Eleanor Pena" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Eleanor Pena</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">eleanor.pena@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Marvin McKinney" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Marvin McKinney</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">marvin.mckinney@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Floyd Miles" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Floyd Miles</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">
                                floyd.miled@organization.com
                              </td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Kristin Watson" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Kristin Watson</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">kristin.watson@organization.com</td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="accordion mt-2" id="accordionExample7">
              <div class="card accordion-item">
                <h2 class="accordion-header" id="headingTwo7">
                  <button
                    type="button"
                    class="accordion-button collapsed"
                    data-bs-toggle="collapse"
                    data-bs-target="#accordionTwo7"
                    aria-expanded="true"
                    aria-controls="accordionTwo">
                    Group 7
                  </button>
                </h2>
                <div
                  id="accordionTwo7"
                  class="accordion-collapse collapse"
                  aria-labelledby="headingTwo7"
                  data-bs-parent="#accordionExample7">
                  <div class="accordion-body">
                    <div class="row justify-content-center1">
                      <div class="card-datatable table-responsive" data-ajax-url="">
                        <table class="datatables-ajax border table display nowrap">
                          <thead>
                            <tr>
                              <th class="w-60">Student Name</th>
                              <th>Email</th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Theresa Webb" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Theresa Webb</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">theresa.webb@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Leslie Alexander" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Leslie Alexander</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">
                                leslie.alexander@organization.com
                              </td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Eleanor Pena" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Eleanor Pena</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">eleanor.pena@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Marvin McKinney" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Marvin McKinney</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">marvin.mckinney@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Floyd Miles" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Floyd Miles</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">
                                floyd.miled@organization.com
                              </td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Kristin Watson" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Kristin Watson</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">kristin.watson@organization.com</td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="accordion mt-2" id="accordionExample8">
              <div class="card accordion-item">
                <h2 class="accordion-header" id="headingTwo8">
                  <button
                    type="button"
                    class="accordion-button collapsed"
                    data-bs-toggle="collapse"
                    data-bs-target="#accordionTwo8"
                    aria-expanded="true"
                    aria-controls="accordionTwo">
                    Group 8
                  </button>
                </h2>
                <div
                  id="accordionTwo8"
                  class="accordion-collapse collapse"
                  aria-labelledby="headingTwo8"
                  data-bs-parent="#accordionExample8">
                  <div class="accordion-body">
                    <div class="row justify-content-center1">
                      <div class="card-datatable table-responsive" data-ajax-url="">
                        <table class="datatables-ajax border table display nowrap">
                          <thead>
                            <tr>
                              <th class="w-60">Student Name</th>
                              <th>Email</th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Theresa Webb" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Theresa Webb</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">theresa.webb@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Leslie Alexander" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Leslie Alexander</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">
                                leslie.alexander@organization.com
                              </td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Eleanor Pena" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Eleanor Pena</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">eleanor.pena@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Marvin McKinney" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Marvin McKinney</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">marvin.mckinney@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Floyd Miles" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Floyd Miles</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">
                                floyd.miled@organization.com
                              </td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="{{ asset('images/default/user.png') }}" 
                                  alt="Kristin Watson" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Kristin Watson</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">kristin.watson@organization.com</td>
                            </tr>
                          </tbody>
                        </table>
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



{{-- <div class="row g-2 mb-2"> 
  <div class="accordion mt-2" id="accordionExample">
    <div class="card accordion-item d-flex justify-content-between">
      <h2 class="accordion-header" id="headingTwo">
          <button
            type="button"
            class="accordion-button collapsed"
            data-bs-toggle="collapse"
            data-bs-target="#accordionTwo"
            aria-expanded="true"
            aria-controls="accordionTwo">
            Section B &bull; 8 Groups of 6 students
            <div class="ms-auto d-flex align-items-center">
              <i class="ti ti-pencil me-2"></i>
              <i class="ti ti-trash"></i>
            </div>
          </button>
      </h2>
      <div
        id="accordionTwo"
        class="accordion-collapse collapse"
        aria-labelledby="headingTwo"
        data-bs-parent="#accordionExample">
        <div class="accordion-body">            
            <div class="accordion mt-2" id="accordionExample1">
              <div class="card accordion-item">
                <h2 class="accordion-header" id="headingTwo1">
                  <button
                    type="button"
                    class="accordion-button collapsed"
                    data-bs-toggle="collapse"
                    data-bs-target="#accordionTwo1"
                    aria-expanded="true"
                    aria-controls="accordionTwo">
                    Group 1
                  </button>
                </h2>
                <div
                  id="accordionTwo1"
                  class="accordion-collapse collapse"
                  aria-labelledby="headingTwo1"
                  data-bs-parent="#accordionExample1">
                  <div class="accordion-body">
                    <div class="row justify-content-center1">
                      <div class="card-datatable table-responsive" data-ajax-url="">
                        <table class="datatables-ajax border table display nowrap">
                          <thead>
                            <tr>
                              <th class="w-60">Student Name</th>
                              <th>Email</th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="path-to-image.jpg" 
                                  alt="Theresa Webb" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Theresa Webb</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">theresa.webb@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="path-to-image.jpg" 
                                  alt="Leslie Alexander" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Leslie Alexander</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">
                                leslie.alexander@organization.com
                              </td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="path-to-image.jpg" 
                                  alt="Eleanor Pena" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Eleanor Pena</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">eleanor.pena@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="path-to-image.jpg" 
                                  alt="Marvin McKinney" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Marvin McKinney</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">marvin.mckinney@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="path-to-image.jpg" 
                                  alt="Floyd Miles" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Floyd Miles</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">
                                floyd.miled@organization.com
                              </td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="path-to-image.jpg" 
                                  alt="Kristin Watson" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Kristin Watson</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">kristin.watson@organization.com</td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="accordion mt-2" id="accordionExample2">
              <div class="card accordion-item">
                <h2 class="accordion-header" id="headingTwo2">
                  <button
                    type="button"
                    class="accordion-button collapsed"
                    data-bs-toggle="collapse"
                    data-bs-target="#accordionTwo2"
                    aria-expanded="true"
                    aria-controls="accordionTwo">
                    Group 2
                  </button>
                </h2>
                <div
                  id="accordionTwo2"
                  class="accordion-collapse collapse"
                  aria-labelledby="headingTwo2"
                  data-bs-parent="#accordionExample2">
                  <div class="accordion-body">
                    <div class="row justify-content-center1">
                      <div class="card-datatable table-responsive" data-ajax-url="">
                        <table class="datatables-ajax border table display nowrap">
                          <thead>
                            <tr>
                              <th class="w-60">Student Name</th>
                              <th>Email</th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="path-to-image.jpg" 
                                  alt="Theresa Webb" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Theresa Webb</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">theresa.webb@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="path-to-image.jpg" 
                                  alt="Leslie Alexander" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Leslie Alexander</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">
                                leslie.alexander@organization.com
                              </td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="path-to-image.jpg" 
                                  alt="Eleanor Pena" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Eleanor Pena</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">eleanor.pena@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="path-to-image.jpg" 
                                  alt="Marvin McKinney" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Marvin McKinney</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">marvin.mckinney@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="path-to-image.jpg" 
                                  alt="Floyd Miles" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Floyd Miles</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">
                                floyd.miled@organization.com
                              </td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="path-to-image.jpg" 
                                  alt="Kristin Watson" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Kristin Watson</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">kristin.watson@organization.com</td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="accordion mt-2" id="accordionExample3">
              <div class="card accordion-item">
                <h2 class="accordion-header" id="headingTwo3">
                  <button
                    type="button"
                    class="accordion-button collapsed"
                    data-bs-toggle="collapse"
                    data-bs-target="#accordionTwo3"
                    aria-expanded="true"
                    aria-controls="accordionTwo">
                    Group 3
                  </button>
                </h2>
                <div
                  id="accordionTwo3"
                  class="accordion-collapse collapse"
                  aria-labelledby="headingTwo1"
                  data-bs-parent="#accordionExample3">
                  <div class="accordion-body">
                    <div class="row justify-content-center1">
                      <div class="card-datatable table-responsive" data-ajax-url="">
                        <table class="datatables-ajax border table display nowrap">
                          <thead>
                            <tr>
                              <th class="w-60">Student Name</th>
                              <th>Email</th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="path-to-image.jpg" 
                                  alt="Theresa Webb" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Theresa Webb</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">theresa.webb@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="path-to-image.jpg" 
                                  alt="Leslie Alexander" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Leslie Alexander</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">
                                leslie.alexander@organization.com
                              </td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="path-to-image.jpg" 
                                  alt="Eleanor Pena" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Eleanor Pena</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">eleanor.pena@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="path-to-image.jpg" 
                                  alt="Marvin McKinney" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Marvin McKinney</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">marvin.mckinney@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="path-to-image.jpg" 
                                  alt="Floyd Miles" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Floyd Miles</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">
                                floyd.miled@organization.com
                              </td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="path-to-image.jpg" 
                                  alt="Kristin Watson" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Kristin Watson</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">kristin.watson@organization.com</td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="accordion mt-2" id="accordionExample4">
              <div class="card accordion-item">
                <h2 class="accordion-header" id="headingTwo4">
                  <button
                    type="button"
                    class="accordion-button collapsed"
                    data-bs-toggle="collapse"
                    data-bs-target="#accordionTwo4"
                    aria-expanded="true"
                    aria-controls="accordionTwo">
                    Group 4
                  </button>
                </h2>
                <div
                  id="accordionTwo4"
                  class="accordion-collapse collapse"
                  aria-labelledby="headingTwo4"
                  data-bs-parent="#accordionExample4">
                  <div class="accordion-body">
                    <div class="row justify-content-center1">
                      <div class="card-datatable table-responsive" data-ajax-url="">
                        <table class="datatables-ajax border table display nowrap">
                          <thead>
                            <tr>
                              <th class="w-60">Student Name</th>
                              <th>Email</th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="path-to-image.jpg" 
                                  alt="Theresa Webb" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Theresa Webb</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">theresa.webb@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="path-to-image.jpg" 
                                  alt="Leslie Alexander" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Leslie Alexander</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">
                                leslie.alexander@organization.com
                              </td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="path-to-image.jpg" 
                                  alt="Eleanor Pena" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Eleanor Pena</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">eleanor.pena@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="path-to-image.jpg" 
                                  alt="Marvin McKinney" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Marvin McKinney</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">marvin.mckinney@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="path-to-image.jpg" 
                                  alt="Floyd Miles" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Floyd Miles</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">
                                floyd.miled@organization.com
                              </td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="path-to-image.jpg" 
                                  alt="Kristin Watson" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Kristin Watson</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">kristin.watson@organization.com</td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="accordion mt-2" id="accordionExample5">
              <div class="card accordion-item">
                <h2 class="accordion-header" id="headingTwo5">
                  <button
                    type="button"
                    class="accordion-button collapsed"
                    data-bs-toggle="collapse"
                    data-bs-target="#accordionTwo5"
                    aria-expanded="true"
                    aria-controls="accordionTwo">
                    Group 5
                  </button>
                </h2>
                <div
                  id="accordionTwo5"
                  class="accordion-collapse collapse"
                  aria-labelledby="headingTwo5"
                  data-bs-parent="#accordionExample5">
                  <div class="accordion-body">
                    <div class="row justify-content-center1">
                      <div class="card-datatable table-responsive" data-ajax-url="">
                        <table class="datatables-ajax border table display nowrap">
                          <thead>
                            <tr>
                              <th class="w-60">Student Name</th>
                              <th>Email</th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="path-to-image.jpg" 
                                  alt="Theresa Webb" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Theresa Webb</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">theresa.webb@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="path-to-image.jpg" 
                                  alt="Leslie Alexander" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Leslie Alexander</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">
                                leslie.alexander@organization.com
                              </td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="path-to-image.jpg" 
                                  alt="Eleanor Pena" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Eleanor Pena</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">eleanor.pena@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="path-to-image.jpg" 
                                  alt="Marvin McKinney" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Marvin McKinney</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">marvin.mckinney@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="path-to-image.jpg" 
                                  alt="Floyd Miles" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Floyd Miles</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">
                                floyd.miled@organization.com
                              </td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="path-to-image.jpg" 
                                  alt="Kristin Watson" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Kristin Watson</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">kristin.watson@organization.com</td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="accordion mt-2" id="accordionExample6">
              <div class="card accordion-item">
                <h2 class="accordion-header" id="headingTwo6">
                  <button
                    type="button"
                    class="accordion-button collapsed"
                    data-bs-toggle="collapse"
                    data-bs-target="#accordionTwo6"
                    aria-expanded="true"
                    aria-controls="accordionTwo">
                    Group 6
                  </button>
                </h2>
                <div
                  id="accordionTwo6"
                  class="accordion-collapse collapse"
                  aria-labelledby="headingTwo1"
                  data-bs-parent="#accordionExample6">
                  <div class="accordion-body">
                    <div class="row justify-content-center1">
                      <div class="card-datatable table-responsive" data-ajax-url="">
                        <table class="datatables-ajax border table display nowrap">
                          <thead>
                            <tr>
                              <th class="w-60">Student Name</th>
                              <th>Email</th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="path-to-image.jpg" 
                                  alt="Theresa Webb" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Theresa Webb</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">theresa.webb@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="path-to-image.jpg" 
                                  alt="Leslie Alexander" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Leslie Alexander</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">
                                leslie.alexander@organization.com
                              </td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="path-to-image.jpg" 
                                  alt="Eleanor Pena" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Eleanor Pena</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">eleanor.pena@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="path-to-image.jpg" 
                                  alt="Marvin McKinney" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Marvin McKinney</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">marvin.mckinney@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="path-to-image.jpg" 
                                  alt="Floyd Miles" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Floyd Miles</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">
                                floyd.miled@organization.com
                              </td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="path-to-image.jpg" 
                                  alt="Kristin Watson" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Kristin Watson</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">kristin.watson@organization.com</td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="accordion mt-2" id="accordionExample7">
              <div class="card accordion-item">
                <h2 class="accordion-header" id="headingTwo7">
                  <button
                    type="button"
                    class="accordion-button collapsed"
                    data-bs-toggle="collapse"
                    data-bs-target="#accordionTwo7"
                    aria-expanded="true"
                    aria-controls="accordionTwo">
                    Group 7
                  </button>
                </h2>
                <div
                  id="accordionTwo7"
                  class="accordion-collapse collapse"
                  aria-labelledby="headingTwo7"
                  data-bs-parent="#accordionExample7">
                  <div class="accordion-body">
                    <div class="row justify-content-center1">
                      <div class="card-datatable table-responsive" data-ajax-url="">
                        <table class="datatables-ajax border table display nowrap">
                          <thead>
                            <tr>
                              <th class="w-60">Student Name</th>
                              <th>Email</th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="path-to-image.jpg" 
                                  alt="Theresa Webb" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Theresa Webb</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">theresa.webb@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="path-to-image.jpg" 
                                  alt="Leslie Alexander" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Leslie Alexander</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">
                                leslie.alexander@organization.com
                              </td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="path-to-image.jpg" 
                                  alt="Eleanor Pena" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Eleanor Pena</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">eleanor.pena@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="path-to-image.jpg" 
                                  alt="Marvin McKinney" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Marvin McKinney</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">marvin.mckinney@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="path-to-image.jpg" 
                                  alt="Floyd Miles" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Floyd Miles</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">
                                floyd.miled@organization.com
                              </td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="path-to-image.jpg" 
                                  alt="Kristin Watson" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Kristin Watson</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">kristin.watson@organization.com</td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="accordion mt-2" id="accordionExample8">
              <div class="card accordion-item">
                <h2 class="accordion-header" id="headingTwo8">
                  <button
                    type="button"
                    class="accordion-button collapsed"
                    data-bs-toggle="collapse"
                    data-bs-target="#accordionTwo8"
                    aria-expanded="true"
                    aria-controls="accordionTwo">
                    Group 8
                  </button>
                </h2>
                <div
                  id="accordionTwo8"
                  class="accordion-collapse collapse"
                  aria-labelledby="headingTwo8"
                  data-bs-parent="#accordionExample8">
                  <div class="accordion-body">
                    <div class="row justify-content-center1">
                      <div class="card-datatable table-responsive" data-ajax-url="">
                        <table class="datatables-ajax border table display nowrap">
                          <thead>
                            <tr>
                              <th class="w-60">Student Name</th>
                              <th>Email</th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="path-to-image.jpg" 
                                  alt="Theresa Webb" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Theresa Webb</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">theresa.webb@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="path-to-image.jpg" 
                                  alt="Leslie Alexander" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Leslie Alexander</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">
                                leslie.alexander@organization.com
                              </td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="path-to-image.jpg" 
                                  alt="Eleanor Pena" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Eleanor Pena</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">eleanor.pena@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="path-to-image.jpg" 
                                  alt="Marvin McKinney" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Marvin McKinney</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">marvin.mckinney@organization.com</td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="path-to-image.jpg" 
                                  alt="Floyd Miles" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Floyd Miles</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">
                                floyd.miled@organization.com
                              </td>
                            </tr>
                            <tr>
                              <td class="d-flex align-items-center">
                                <img 
                                  src="path-to-image.jpg" 
                                  alt="Kristin Watson" 
                                  class="rounded-circle me-3" 
                                  style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                  <div>Kristin Watson</div>
                                  <small class="text-muted">KHD7S6</small>
                                </div>
                              </td>
                              <td class="text-primary">kristin.watson@organization.com</td>
                            </tr>
                          </tbody>
                        </table>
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
</div> --}}

@endsection
@section('scripts')
<script src='{{asset(theme."assets/page/teacher/course_project.js?v=".time())}}'></script>
@endsection