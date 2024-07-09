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
    <div class="card mt-2">
        <!-- <h5 class="card-header">FormValidation</h5> -->
        <div class="card-body">


            <div class="row gy-4 gy-md-0">
              <div class="col-lg-12">
                <div class="input-group input-group-merge mb-3">

                  <input type="text" class="form-control" id="basic-icon-default-fullname" placeholder="What" aria-label="Search" aria-describedby="basic-icon-default-fullname2">

                  <span class="input-group-text cursor-pointer" id="password2"><i class="ti ti-x ti-sm"></i></span>


                </div>
              </div>
            </div>

          <div class="">

            <div class="tab-content px-0">
              <div class="tab-pane fade show active">               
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
            </div>
          </div>

        </div>
    </div>
  </div>
</div>

@endsection

