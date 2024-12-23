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
        <a href="{{ route('teacher.course.projects', $row->id) }}" class="waves-effect waves-light text-muted"><i class="fa-solid fa-arrow-left"></i></a> 
        <span class="ms-2">New Project</span>
      </h5>
    </div>
  </div>
</div>

<h6 class="fw-lighter">BASIC SETTINGS</h6>

<!-- Basic Settings -->
<div class="card mb-4">
  <div class="card-body">
    <div class="row">
      <div class="col-md-6">
        <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
        <input type="text" name="title" id="title" class="form-control" placeholder="Group Project III" value="">
        <label for="title" class="form-label">Total Marks <span class="text-danger">*</span></label>
        <input type="text" name="title" id="title" class="form-control" placeholder="100" value="">
        <label for="brief" class="form-label">Brief <span class="text-danger">*</span></label>
        <textarea name="brief" id="brief" class="form-control" placeholder="Start typing here..."></textarea>
      </div>
      <div class="col-md-6 mb-3">
        <div class="border border-dashed p-5 rounded text-center">
          <i class="bg-label-secondary btn fs-4 ti ti-upload"></i>
          <p class="mb-5">Drop files here or click to upload</p>
        </div>
      </div>
    </div>
  </div>
</div>


<div class="d-flex justify-content-between">
  <h6 class="fw-lighter">SELECT STUDENT GROUPS</h6>
  <div class="d-flex justify-content-between gap-1">
    <a href="{{route('teacher.course.projects.student_group_create',$row->id)}}" class="btn btn-label-primary btn-sm me-1"><i class="ti ti-plus"></i> Student Group</a>
    <button type="button" class="btn btn-primary btn-sm"><i class="ti ti-plus"></i> Section</button>
  </div>
</div>
<!-- Select Student Groups -->
<div class="card mb-4 mt-4">
  <div class="card-body">
    <div class="row mb-3">
      <div class="d-flex justify-content-between">
        <div class="col-md-6">
          <label for="section" class="form-label">Section <span class="text-danger">*</span></label>
          <select name="section" id="section" class="form-select">
            <option value="A">Section A</option>
            <option value="B">Section B</option>
          </select>
        </div>
        <i class="fa fa-circle-xmark fs-2 mb-1 text-lighter"></i>
      </div>
    </div>

    <div class="border card form-check mb-2 shadow-none">
      <div class="card-body">
        <input type="checkbox" name="groups[]" value="Group " class="form-check-input" id="group" checked>
        <label class="form-check-label" for="group">Group 1</label>
        <a data-bs-toggle="offcanvas" data-bs-target="#offcanvasEnd" aria-controls="offcanvasEnd">
          <img src="{{ asset('images/default/chevron-right.png') }}" 
               alt="chevron-right" 
               class="float-end h-px-30 rounded-circle w-px-30" 
               style="background: #E5E2FF;" 
               tabindex="-1">
        </a>        
      </div>
    </div>

    <div class="offcanvas offcanvas-end w-50" tabindex="-1" id="offcanvasEnd" aria-labelledby="offcanvasEndLabel" aria-modal="true" role="dialog">
      <div class="offcanvas-header">
      <h5 id="offcanvasEndLabel" class="offcanvas-title">Section A</h5>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
      </div>
      <div class="offcanvas-body mx-0 flex-grow-0">
        {{-- <div class="accordion-body"> --}}
            
          <div class="accordion" id="accordionExample1">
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
        {{-- </div> --}}
      </div>
    </div>  
    
    <div class="border card form-check mb-2 shadow-none">
      <div class="card-body">
        <input type="checkbox" name="groups[]" value="Group " class="form-check-input" id="group" checked>
        <label class="form-check-label" for="group">Group 2</label>
        <a data-bs-toggle="offcanvas" data-bs-target="#offcanvasEnd" aria-controls="offcanvasEnd">
          <img src="{{ asset('images/default/chevron-right.png') }}" alt="chevron-right" class="float-end h-px-30 rounded-circle w-px-30" style="background: #E5E2FF;">
        </a>
      </div>
    </div>

    <div class="border card form-check mb-2 shadow-none">
      <div class="card-body">
        <input type="checkbox" name="groups[]" value="Group " class="form-check-input" id="group" checked>
        <label class="form-check-label" for="group">Group 3</label>
        <a data-bs-toggle="offcanvas" data-bs-target="#offcanvasEnd" aria-controls="offcanvasEnd">
          <img src="{{ asset('images/default/chevron-right.png') }}" alt="chevron-right" class="float-end h-px-30 rounded-circle w-px-30" style="background: #E5E2FF;">
        </a>
      </div>
    </div>

    <div class="border card form-check mb-2 shadow-none">
      <div class="card-body">
        <input type="checkbox" name="groups[]" value="Group " class="form-check-input" id="group" checked>
        <label class="form-check-label" for="group">Group 4</label>
        <a data-bs-toggle="offcanvas" data-bs-target="#offcanvasEnd" aria-controls="offcanvasEnd">
          <img src="{{ asset('images/default/chevron-right.png') }}" alt="chevron-right" class="float-end h-px-30 rounded-circle w-px-30" style="background: #E5E2FF;">
        </a>
      </div>
    </div>

    <div class="border card form-check mb-2 shadow-none">
      <div class="card-body">
        <input type="checkbox" name="groups[]" value="Group " class="form-check-input" id="group" checked>
        <label class="form-check-label" for="group">Group 5</label>
        <a data-bs-toggle="offcanvas" data-bs-target="#offcanvasEnd" aria-controls="offcanvasEnd">
          <img src="{{ asset('images/default/chevron-right.png') }}" alt="chevron-right" class="float-end h-px-30 rounded-circle w-px-30" style="background: #E5E2FF;">
        </a>
      </div>
    </div>

    <div class="border card form-check mb-2 shadow-none">
      <div class="card-body">
        <input type="checkbox" name="groups[]" value="Group " class="form-check-input" id="group" checked>
        <label class="form-check-label" for="group">Group 6</label>
        <a data-bs-toggle="offcanvas" data-bs-target="#offcanvasEnd" aria-controls="offcanvasEnd">
          <img src="{{ asset('images/default/chevron-right.png') }}" alt="chevron-right" class="float-end h-px-30 rounded-circle w-px-30" style="background: #E5E2FF;">
        </a>
      </div>
    </div>

    <div class="border card form-check mb-2 shadow-none">
      <div class="card-body">
        <input type="checkbox" name="groups[]" value="Group " class="form-check-input" id="group" checked>
        <label class="form-check-label" for="group">Group 7</label>
        <a data-bs-toggle="offcanvas" data-bs-target="#offcanvasEnd" aria-controls="offcanvasEnd">
          <img src="{{ asset('images/default/chevron-right.png') }}" alt="chevron-right" class="float-end h-px-30 rounded-circle w-px-30" style="background: #E5E2FF;">
        </a>
      </div>
    </div>

    <div class="border card form-check mb-2 shadow-none">
      <div class="card-body">
        <input type="checkbox" name="groups[]" value="Group " class="form-check-input" id="group" checked>
        <label class="form-check-label" for="group">Group 8</label>
        <a data-bs-toggle="offcanvas" data-bs-target="#offcanvasEnd" aria-controls="offcanvasEnd">
          <img src="{{ asset('images/default/chevron-right.png') }}" alt="chevron-right" class="float-end h-px-30 rounded-circle w-px-30" style="background: #E5E2FF;">
        </a>
      </div>
    </div>
    
  </div>
</div>

<div class="card mb-4 mt-4">
  <div class="card-body">
    <div class="row mb-3">
      <div class="d-flex justify-content-between">
        <div class="col-md-6">
          <label for="section" class="form-label">Section <span class="text-danger">*</span></label>
          <select name="section" id="section" class="form-select">
            <option value="B">Section B</option>
            <option value="A">Section A</option>
          </select>
        </div>
        <i class="fa fa-circle-xmark fs-2 mb-1 text-lighter"></i>
      </div>
    </div>

    <div class="border card form-check mb-2 shadow-none">
      <div class="card-body">
        <input type="checkbox" name="groups[]" value="Group " class="form-check-input" id="group" checked>
        <label class="form-check-label" for="group">Group 1</label>
        <a data-bs-toggle="offcanvas" data-bs-target="#offcanvasEndB" aria-controls="offcanvasEndB">
          <img src="{{ asset('images/default/chevron-right.png') }}" alt="chevron-right" class="float-end h-px-30 rounded-circle w-px-30" style="background: #E5E2FF;">
        </a>
      </div>
    </div>

    <div class="offcanvas offcanvas-end w-50" tabindex="-1" id="offcanvasEndB" aria-labelledby="offcanvasEndBLabel" aria-modal="true" role="dialog">
      <div class="offcanvas-header">
      <h5 id="offcanvasEndLabel" class="offcanvas-title">Section B</h5>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
      </div>
      <div class="offcanvas-body mx-0 flex-grow-0">            
        <div class="accordion" id="accordionExample1">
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

      </div>
    </div>  

    <div class="border card form-check mb-2 shadow-none">
      <div class="card-body">
        <input type="checkbox" name="groups[]" value="Group " class="form-check-input" id="group" checked>
        <label class="form-check-label" for="group">Group 2</label>
        <a data-bs-toggle="offcanvas" data-bs-target="#offcanvasEndB" aria-controls="offcanvasEndB">
          <img src="{{ asset('images/default/chevron-right.png') }}" alt="chevron-right" class="float-end h-px-30 rounded-circle w-px-30" style="background: #E5E2FF;">
        </a>
      </div>
    </div>

    <div class="border card form-check mb-2 shadow-none">
      <div class="card-body">
        <input type="checkbox" name="groups[]" value="Group " class="form-check-input" id="group" checked>
        <label class="form-check-label" for="group">Group 3</label>
        <a data-bs-toggle="offcanvas" data-bs-target="#offcanvasEndB" aria-controls="offcanvasEndB">
          <img src="{{ asset('images/default/chevron-right.png') }}" alt="chevron-right" class="float-end h-px-30 rounded-circle w-px-30" style="background: #E5E2FF;">
        </a>
      </div>
    </div>

    <div class="border card form-check mb-2 shadow-none">
      <div class="card-body">
        <input type="checkbox" name="groups[]" value="Group " class="form-check-input" id="group" checked>
        <label class="form-check-label" for="group">Group 4</label>
        <a data-bs-toggle="offcanvas" data-bs-target="#offcanvasEndB" aria-controls="offcanvasEndB">
          <img src="{{ asset('images/default/chevron-right.png') }}" alt="chevron-right" class="float-end h-px-30 rounded-circle w-px-30" style="background: #E5E2FF;">
        </a>
      </div>
    </div>    
  </div>
</div>

<h6 class="fw-lighter">PUBLISH CRITERIA</h6>

<!-- Publish Criteria -->
<div class="card mb-4">
  <div class="card-body">
    <div class="row">
      <div class="col-md-6 mb-3">
        <label for="publish_date" class="form-label">Publish Date and Time <span class="text-danger">*</span></label>
        <div class="input-group has-end-datetimepicker datetimepicker" id="datepickerStart" data-enddatepicker=".end-datepicker">
          <input type="text" id="start_date" name="publish_date" class="form-control" placeholder="19/12/2025  9:00AM" autocomplete="off" data-input>
          <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
        </div>
      </div>
      <div class="col-md-6 mb-3">
        <label for="expire_date" class="form-label">Expire Date and Time <span class="text-danger">*</span></label>
        <div class="input-group has-end-datetimepicker datetimepicker" id="datepickerStart" data-enddatepicker=".end-datepicker">
          <input type="text" id="start_date" name="publish_date" class="form-control" placeholder="29/12/2025  9:00AM" autocomplete="off" data-input>
          <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="d-flex justify-content-end">
  <button type="reset" class="btn btn-label-danger me-2">Cancel</button>
  <a href="{{route('teacher.course.projects',$row->id)}}" type="submit" class="btn btn-primary">Save</a>
</div>
@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/teacher/course_project.js?v=".time())}}'></script>
@endsection
