@extends(view_admin.'/layouts.master')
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
  .twitter-typeahead {
    width: 100%;
}
.navbar-search-suggestion {
    width: 100% !important;
}

.card-for-question a
{
  color: #6f6b7d !important;
}
.input-group:focus-within .form-control, .input-group:focus-within .input-group-text {
    border-color: #6f6b7d29 !important;
}
.input-group-merge input {
    border-right: 1px !important;
}

.navbar-search-suggestion {
    width: 100% !important;
    height: 100% !important;
    top: 0 !important;
    position: relative !important;
}
.input-group:focus-within {
    box-shadow: 0 0.125rem 0.25rem rgb(165 163 174 / 0%) !important;
}

</style>

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-2 mb-4">
      <h5 class="card-header">Support</h5>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">

      <div class="card mt-2">
        <!-- <h5 class="card-header">FormValidation</h5> -->
        <div class="card-body">
          <div class="col-12">
            <p>You can mail your issue or directly call us and expect a solution very soon.</p>
          </div>


          <div class="row gy-4 gy-md-0">
            <div class="col-md-3 col-4 border-end w-20">
              <a href="#" class="btn btn-primary mt-0 waves-effect waves-light float-lg-start" type="submit">
              <span class="ti-email"></span> Send an email 
              </a>
            </div>
            <div class="col-4 col-md-5 mt-2 mx-4"> Call us at <strong>+91 9330013578</strong></div>
          </div>



          

        </div>
      </div>


  </div>
</div>

<div class="row">
  <div class="col-12 mt-4">
    <p>Find your question here -</p>
  </div>
</div>


<div class="row">
  <div class="col-12">
    <div class="card card-for-question mt-2">
        <!-- <h5 class="card-header">FormValidation</h5> -->
        <div class="card-body">

          <div class="input-group input-group-merge mb-3">
            {{--<span id="basic-icon-default-fullname2" class="input-group-text"><i class="ti ti-search ti-md me-2"></i></span>!--}}
            <input type="text" class="form-control border-end" id="faq_search_list" data-url="{{route('faq.faq_search')}}" placeholder="Search" aria-label="Search" aria-describedby="basic-icon-default-fullname2">
          </div>

          {!! $category_html !!}

          {{--
          <div class="">
            <ul class="nav nav-tabs mx-0" role="tablist">
              <li class="nav-item">
                <button
                  type="button"
                  class="nav-link active"
                  role="tab"
                  data-bs-toggle="tab"
                  data-bs-target="#navs-top-home"
                  aria-controls="navs-top-home"
                  aria-selected="true">
                  General
                </button>
              </li>
              <li class="nav-item">
                <button
                  type="button"
                  class="nav-link"
                  role="tab"
                  data-bs-toggle="tab"
                  data-bs-target="#navs-top-profile"
                  aria-controls="navs-top-profile"
                  aria-selected="false">
                  Setup
                </button>
              </li>
              <li class="nav-item">
                <button
                  type="button"
                  class="nav-link"
                  role="tab"
                  data-bs-toggle="tab"
                  data-bs-target="#navs-top-messages"
                  aria-controls="navs-top-messages"
                  aria-selected="false">
                  User detail
                </button>
              </li>
            </ul>
            <div class="tab-content px-0">
              <div class="tab-pane fade show active" id="navs-top-home" role="tabpanel">
                <table class="table">                          
                  <tbody class="table-border-bottom-0">
                    <tr class="card mb-1">
                      <td>
                        <div  class="">
                          <div class="accordion-header align-items-center d-flex justify-content-between">
                            <div class="d-flex">What is a course template ?</div>
                            <div class="d-flex"> 
                              <a href="javascript:void(0);" class="dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="ti ti-chevron-right me-1"></i></a> 
                            </div>
                          </div>
                        </div>
                      </td>
                    </tr>
                   
                    <tr class="card mb-1">
                      <td>
                        <div  class="">
                          <div class="accordion-header align-items-center d-flex justify-content-between">
                            <div class="d-flex">What is a course template ?</div>
                            <div class="d-flex"> 
                              <a href="javascript:void(0);" class="dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="ti ti-chevron-right me-1"></i></a> 
                            </div>
                          </div>
                        </div>
                      </td>
                    </tr>

                    <tr class="card mb-1">
                      <td>
                        <div  class="">
                          <div class="accordion-header align-items-center d-flex justify-content-between">
                            <div class="d-flex">What is a course template ?</div>
                            <div class="d-flex"> 
                              <a href="javascript:void(0);" class="dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="ti ti-chevron-right me-1"></i></a> 
                            </div>
                          </div>
                        </div>
                      </td>
                    </tr>

                    <tr class="card mb-1">
                      <td>
                        <div  class="">
                          <div class="accordion-header align-items-center d-flex justify-content-between">
                            <div class="d-flex">What is a course template ?</div>
                            <div class="d-flex"> 
                              <a href="javascript:void(0);" class="dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="ti ti-chevron-right me-1"></i></a> 
                            </div>
                          </div>
                        </div>
                      </td>
                    </tr>

                    <tr class="card mb-1">
                      <td>
                        <div  class="">
                          <div class="accordion-header align-items-center d-flex justify-content-between">
                            <div class="d-flex">What is a course template ?</div>
                            <div class="d-flex"> 
                              <a href="javascript:void(0);" class="dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="ti ti-chevron-right me-1"></i></a> 
                            </div>
                          </div>
                        </div>
                      </td>
                    </tr>

                    <tr class="card mb-1">
                      <td>
                        <div  class="">
                          <div class="accordion-header align-items-center d-flex justify-content-between">
                            <div class="d-flex">What is a course template ?</div>
                            <div class="d-flex"> 
                              <a href="javascript:void(0);" class="dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="ti ti-chevron-right me-1"></i></a> 
                            </div>
                          </div>
                        </div>
                      </td>
                    </tr>

                  </tbody>
                </table>
              </div>
              <div class="tab-pane fade" id="navs-top-profile" role="tabpanel">
                <table class="table">                          
                  <tbody class="table-border-bottom-0">
                    <tr class="card mb-1">
                      <td>
                        <div  class="">
                          <div class="accordion-header align-items-center d-flex justify-content-between">
                            <div class="d-flex">What is a course template ?</div>
                            <div class="d-flex"> 
                              <a href="javascript:void(0);" class="dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="ti ti-chevron-right me-1"></i></a> 
                            </div>
                          </div>
                        </div>
                      </td>
                    </tr>
                   
                    <tr class="card">
                      <td>
                        <div  class="">
                          <div class="accordion-header align-items-center d-flex justify-content-between">
                            <div class="d-flex">What is a course template ?</div>
                            <div class="d-flex"> 
                              <a href="javascript:void(0);" class="dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="ti ti-chevron-right me-1"></i></a> 
                            </div>
                          </div>
                        </div>
                      </td>
                    </tr>

                  </tbody>
                </table>
              </div>
              <div class="tab-pane fade" id="navs-top-messages" role="tabpanel">
                <table class="table">                          
                  <tbody class="table-border-bottom-0">
                    <tr class="card mb-1">
                      <td>
                        <div  class="">
                          <div class="accordion-header align-items-center d-flex justify-content-between">
                            <div class="d-flex">What is a course template ?</div>
                            <div class="d-flex"> 
                              <a href="javascript:void(0);" class="dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="ti ti-chevron-right me-1"></i></a> 
                            </div>
                          </div>
                        </div>
                      </td>
                    </tr>
                   
                    <tr class="card">
                      <td>
                        <div  class="">
                          <div class="accordion-header align-items-center d-flex justify-content-between">
                            <div class="d-flex">What is a course template ?</div>
                            <div class="d-flex"> 
                              <a href="javascript:void(0);" class="dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="ti ti-chevron-right me-1"></i></a> 
                            </div>
                          </div>
                        </div>
                      </td>
                    </tr>

                  </tbody>
                </table>
              </div>
            </div>
          </div> !--}}

        </div>
    </div>
  </div>
</div>

@endsection

@section('scripts')
<script src='{{asset(theme."assets/page/faq_list.js?v=".time())}}'></script>
@endsection