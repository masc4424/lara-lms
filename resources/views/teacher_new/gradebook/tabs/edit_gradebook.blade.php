
<div class="row g-2 mb-2">
    <div class="col-12">

        <div class="d-flex justify-content-between">
            <!-- Section Dropdown -->
                <div id = "sectionDropdown" class="col-md-3 mt-3 mb-3">
                    <label for="selectedSection">Section<span class="text-danger mt-1">*</span></label>
                    <select id="selectedSection" name="selectedSection" class="form-select select2">
                        <option value="">Select Section</option>
                        @foreach($sections as $key=>$value)
                        <option value="{{$value->section_id}}">{{$value->name}}</option>
                        @endforeach
                    </select>
                </div>
                <div class="card col-md-4 pl-1" style="height: 39px; margin-top: 36px; width: 350px;">
                    <div class="d-flex mt-2">
                        <div class="d-flex justify-content-between gap-2">
                            <label class="switch switch-primary switch-sm me-0">
                                <input type="checkbox" class="switch-input" id="gd_is_percentage" data-url="{{route('teacher.gradebook.edit', ['cid' => $id, 'msh_id' => $msh_id])}}" {{ isset($percent) && $percent == "yes" ? 'checked' : '' }} >
                                <span class="switch-toggle-slider">
                                    <span class="switch-on"></span>
                                    <span class="switch-off"></span>
                                </span>
                                <span class="switch-label"></span>
                            </label>
                            <p class="m-0 me-2">Show Percentage</p> |
                            
                            @php
                                $uniqueSchemes = [];
                            @endphp
                            @foreach($scheme as $scheme)
                                @if(!in_array($scheme->gc_marking_scheme_header_id, $uniqueSchemes))
                                    @php
                                        $uniqueSchemes[] = $scheme->gc_marking_scheme_header_id;
                                    @endphp
                                    <a aria-controls="offcanvasEnd" 
                                        class="side_modal_open text-primary"  
                                        data-action="{{ route('teacher.grading-certificate.gradebook.scheme-details-info', ['header_id' => $scheme->gc_marking_scheme_header_id, 'course_id' => $id]) }}">
                                        <i class="ti ti-scale"></i> Schemes<i class="ti ti-chevron-right cursor-pointer"></i>
                                    </a>
                                @endif
                            @endforeach



                            {{--<a href="javascript:void(0);" data-action="{{route('ajax.getCourseSchemes', ['cid' => $id, 'msh_id' => $msh_id])}}" class="text-primary side_modal_open"><i class="ti ti-scale"></i> Schemes
                            <i class="ti ti-chevron-right"></i></i></a>--}}


                        </div>
                        
                    </div>
                </div>

                <div class="offcanvas offcanvas-end w-50" tabindex="-1" id="offcanvasEnd" aria-labelledby="offcanvasEndLabel" aria-modal="true" role="dialog">
                    <div class="offcanvas-header">
                        <h5 id="offcanvasEndLabel" class="offcanvas-title">Schemes</h5>
                        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                    </div>
                    <p class="m-4 mb-0 mt-xxl-n4 text-muted">Media & Communications 2024-2025</p>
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
                                Marking Scheme
                              </button>
                            </h2>
                            <div
                              id="accordionTwo1"
                              class="accordion-collapse collapse"
                              aria-labelledby="headingTwo1"
                              data-bs-parent="#accordionExample1">
                              <div class="accordion-body">
                                <div class="row justify-content-center1">
                                    <h6>Title Here</h6>
                                    <p class="text-muted"><i class="ti ti-ti ti-clipboard-list"></i>EXAM  <i class="ti ti-ti ti-clock"></i>QUIZZES  <i class="ti ti-ti ti-writing"></i>ASSIGNMENTS</p>
                                    <div class="card-datatable table-responsive" data-ajax-url="">
                                        <table class="datatables-ajax border table display nowrap">
                                            <thead>
                                                <tr>
                                                <th class="w-60">Type</th>
                                                <th>Weightage</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>
                                                        Mid-Term Examiantion
                                                    </td>
                                                    <td >
                                                        30%
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                    Quizzes
                                                    </td>
                                                    <td >
                                                    15%
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        Assignments
                                                    </td>
                                                    <td >
                                                        40%
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <b>Total</b>
                                                    </td>
                                                    <td class="text-success">
                                                        85%
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <p class="text-muted"><i class="ti ti-ti ti-settings"></i>CUSTOM</p>
                                    <div class="card-datatable table-responsive" data-ajax-url="">
                                        <table class="datatables-ajax border table display nowrap">
                                            <thead>
                                                <tr>
                                                <th class="w-60">Type</th>
                                                <th>Weightage</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>
                                                        Viva
                                                    </td>
                                                    <td >
                                                        5%
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                    Lab Practicals
                                                    </td>
                                                    <td >
                                                    10%
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <b>Total</b>
                                                    </td>
                                                    <td class="text-success">
                                                        15%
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
                                Grading Scheme
                              </button>
                            </h2>
                            <div
                              id="accordionTwo2"
                              class="accordion-collapse collapse"
                              aria-labelledby="headingTwo2"
                              data-bs-parent="#accordionExample2">
                              <div class="accordion-body">
                                <div class="row justify-content-center1">
                                  <h6>10 point</h6>
                                  <div class="card-datatable table-responsive" data-ajax-url="">
                                    <table class="datatables-ajax border table display nowrap">
                                      <thead>
                                        <tr>
                                          <th>Grade</th>
                                          <th>Scale</th>
                                          <th>Point</th>
                                          <th>Description</th>
                                        </tr>
                                      </thead>
                                      <tbody>
                                        <tr>
                                            <td>O</td>
                                            <td>95-100</td>
                                            <td>10</td>
                                            <td>Outstanding</td>
                                        </tr>
                                        <tr>
                                            <td>A+</td>
                                            <td>85-94</td>
                                            <td>9</td>
                                            <td>Excellent</td>
                                        </tr>
                                        <tr>
                                            <td>A</td>
                                            <td>75-84</td>
                                            <td>8</td>
                                            <td>Very Good</td>
                                        </tr>
                                        <tr>
                                            <td>B+</td>
                                            <td>65-74</td>
                                            <td>7</td>
                                            <td>Good</td>
                                        </tr>
                                        <tr>
                                            <td>B</td>
                                            <td>55-64</td>
                                            <td>6</td>
                                            <td>Above Average</td>
                                        </tr>
                                        <tr>
                                            <td>C</td>
                                            <td>45-54</td>
                                            <td>5</td>
                                            <td>Average</td>
                                        </tr>
                                        <tr>
                                            <td>P</td>
                                            <td>35-44</td>
                                            <td>4</td>
                                            <td>Pass</td>
                                        </tr>
                                        <tr>
                                            <td>F</td>
                                            <td>&lt;35</td>
                                            <td>3-0</td>
                                            <td>Fail</td>
                                        </tr>
                                        <tr>
                                            <td>Ab</td>
                                            <td>Ab</td>
                                            <td>Absent</td>
                                            <td>Absent</td>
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

        <div class="d-flex justify-content-between">
            <div>
                <h5 class="mt-2">Students</h5>
            </div>
            <div>
                <label class="switch switch-primary switch-sm me-0 mt-2"></label>                
            </div>
            <div>

                <div class="btn-group">
                      <button type="button" class="btn btn-label-primary"><i class="ti ti-file-export me-sm-1"></i> 
                        <span class="d-none d-sm-inline-block">Export</span></button>
                      <button
                        type="button"
                        class="btn btn-label-primary dropdown-toggle dropdown-toggle-split"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">
                      </button>
                      <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="javascript:void(0);"><span><i class="ti ti-printer me-1"></i>Print</span></a></li>
                        <li><a class="dropdown-item" href="javascript:void(0);"><span><i class="ti ti-file-text me-1"></i>Csv</span></a></li>
                        <li><a class="dropdown-item" href="javascript:void(0);"><span><i class="ti ti-file-spreadsheet me-1"></i>Excel</span></a></li>
                        <li>
                          <hr class="dropdown-divider" />
                        </li>
                        <li><a class="dropdown-item" href="javascript:void(0);"><span><i class="ti ti-file-spreadsheet me-1"></i>Excel</span></a></li>
                      </ul>
                    </div>


            </div>
        </div>

        
<!-- DataTable Card -->
        <div id="dataTableCard" class="card mt-3 p-2">
            <form id="validation-form" method="post" action="{{route('teacher.gradebook.updatebook',$id)}}" enctype="multipart/form-data">
        {{ csrf_field() }} 
        <input type="hidden" name="course_id" value="{{$id}}">
        <input type="hidden" name="gc_marking_scheme_header_id" value="{{$msh_id}}">
        <div class="d-flex justify-content-between">
            <div>
                <h5></h5>
            </div>
            <div>
                <label class="switch switch-primary switch-sm me-0 mt-2">
                  <input type="checkbox" class="switch-input" name="apply_grades_automatically" {{ $msh_details->grading_process == "i" ? 'disabled ' . ' checked' : '' }}>
                  <span class="switch-toggle-slider">
                      <span class="switch-on"></span>
                      <span class="switch-off"></span>
                  </span>
                  <p class="switch-label">Apply grades automatically</p>
              </label>

              <input type="hidden" value="{{$msh_details->grading_process}}" name="grading_process">
              
                
            </div>
            <div>
                <a href="" class="btn btn-label-primary waves-effect">Cancel</a>
                <button type="submit" id="get_students" class="btn btn-primary waves-effect waves-light text-white m-1">Save</button>
            </div>
        </div>


        
            <div class="card-datatable-list table-responsive" data-page="{{__('adminstaticword.Marksheet')}}">
                <table id="studentTable" class="table border datatables-basic">
                    <thead>
                        <tr>
                            
                          @if(isset($header_data) && !empty($header_data))
                          @foreach ($header_data as $header)
                            
                          @if($msh_details->is_show_in_details == 'y')
                            <th>{{$header->hader_name != null ? $header->hader_name : $header->mc_hader_name }}
                              @if($header->nevigate_type == "c") 
                              <a href="javascript:void(0);" data-action="{{route('teacher.grading-certificate.marking-scheme.scheme-rubric-details-info', $header->tran_gc_marking_scheme_id)}}" class="text-primary side_modal_open"><i class="ti ti-info-circle text-muted"></i></a>
                              @endif 
                            </th>
                          @else
                          <th>{{ $header->mc_hader_name }}</th>
                          @endif
                          @endforeach
                          @endif

                        </tr>
                    </thead>
                    <tbody>

                      @if(isset($gd_student_list) && !empty($gd_student_list))
                        @foreach ($gd_student_list as $students)
                        <tr>
                          
                          @foreach ($students as $value)

                            @if ($value->nevigate_type == 'stu')
                            @php  
                            $studen_info = explode('|', $value->igd_get_score); 
                            
                            @endphp

                            <td class="d-flex align-items-center">
                                <img 
                                src="{{ asset('images/default/user.png') }}" 
                                alt="Theresa Webb" 
                                class="rounded-circle me-3" 
                                style="width: 20px; height: 20px; object-fit: cover;">
                                <div>
                                <div>{{$studen_info[0]}}</div>
                                <small class="text-muted">{{$studen_info[1]}}</small>
                                </div>
                            </td>

                            @elseif($value->nevigate_type == 'c')
                            <td>
                              <div class="input-group" style="width: 118px;">
                                  <input type="text" name="custom_score[{{$value->user_id}}][{{$value->tran_gc_marking_scheme_id}}][]" class="form-control" value="{{$value->igd_get_score}}" placeholder="0"/>
                                  <span class="input-group-text">/{{$value->weightage}}</span>                                  

                              </div>
                            </td>

                            @elseif($value->nevigate_type == 'gre')

                            <td>
                              <select id="select2Basic" name="grade[{{$value->user_id}}][{{$value->gc_marking_scheme_header_id}}][]" class="select2 form-select" style="width: 118px;" {{ $msh_details->grading_process == "i" ? 'disabled' : '' }}> 
                                @if(isset($get_course_grade) && !empty($get_course_grade)) 
                                  <option value="">Grade</option>          
                                  @foreach($get_course_grade as $cg)
                                      <option value="{{$cg->name}}" {{ $cg->name ==  $value->igd_get_score ? "selected" : '' }}>{{$cg->name}}</option>
                                  @endforeach
                                @endif
                              </select>
                            </td>

                            @else



                            <td>
                              
                              @if($value->nevigate_type == "tot")
                              {{ $value->igd_get_score != null ? $value->igd_get_score : "--" }}

                              @elseif($value->nevigate_type == "gre")
                              {{ $value->igd_get_score != null ? $value->igd_get_score : "--" }}
                            
                              @else

                                @if(isset($percent) && $percent == 'yes')                               

                                  {{ $value->igd_get_score != null ? ($value->igd_get_score*100)/$value->weightage .'%' : "--" }}

                                @else
                                  {{ $value->igd_get_score != null ? $value->igd_get_score.'/'.$value->weightage : "--" }}
                                @endif

                              @endif

                            </td>


                            @endif

                          @endforeach

                        </tr>
                        @endforeach
                        @endif
                      
                    </tbody>
                </table>

                
                
                {{--<div class="offcanvas offcanvas-end w-50" tabindex="-1" id="offcanvasEnd1" aria-labelledby="offcanvasEndLabel1" aria-modal="true" role="dialog">
                    <div class="offcanvas-header">
                        <h5 id="offcanvasEndLabel" class="offcanvas-title"><i class="ti ti-ti ti-settings"></i>Lab Practicals</h5>
                        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                    </div>
                    <p class="m-4 mb-0 mt-xxl-n4 text-muted">Media & Communications 2024-2025</p>
                    <div class="offcanvas-body mx-0 flex-grow-0"> 
                        <p class="text-muted">RUBRIC DESCRIPTION</p>                         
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
                                Excellent &bull; 5 Points
                              </button>
                            </h2>
                            <div
                              id="accordionTwo1"
                              class="accordion-collapse collapse"
                              aria-labelledby="headingTwo1"
                              data-bs-parent="#accordionExample1">
                              <div class="accordion-body">
                                <div class="row justify-content-center1">
                                    <p class="text-muted">DESCRIPTION</p>
                                    <p>
                                        Lemon drops chocolate cake gummies carrot cake chupa chups muffin topping. 
                                        Sesame snaps icing marzipan gummi bears macaroon dragée danish caramels powder.
                                    </p>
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
                                    Good &bull; 4 Points
                                  </button>
                                </h2>
                                <div
                                  id="accordionTwo2"
                                  class="accordion-collapse collapse"
                                  aria-labelledby="headingTwo2"
                                  data-bs-parent="#accordionExample2">
                                  <div class="accordion-body">
                                    <div class="row justify-content-center1">
                                        <p class="text-muted">DESCRIPTION</p>
                                        <p>
                                            Lemon drops chocolate cake gummies carrot cake chupa chups muffin topping. 
                                            Sesame snaps icing marzipan gummi bears macaroon dragée danish caramels powder.
                                        </p>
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
                                    Average &bull; 3 Points
                                  </button>
                                </h2>
                                <div
                                  id="accordionTwo3"
                                  class="accordion-collapse collapse"
                                  aria-labelledby="headingTwo3"
                                  data-bs-parent="#accordionExample3">
                                  <div class="accordion-body">
                                    <div class="row justify-content-center1">
                                        <p class="text-muted">DESCRIPTION</p>
                                        <p>
                                            Lemon drops chocolate cake gummies carrot cake chupa chups muffin topping. 
                                            Sesame snaps icing marzipan gummi bears macaroon dragée danish caramels powder.
                                        </p>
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
                                    Below Average &bull; 2 Points
                                  </button>
                                </h2>
                                <div
                                  id="accordionTwo4"
                                  class="accordion-collapse collapse"
                                  aria-labelledby="headingTwo1"
                                  data-bs-parent="#accordionExample4">
                                  <div class="accordion-body">
                                    <div class="row justify-content-center1">
                                        <p class="text-muted">DESCRIPTION</p>
                                        <p>
                                            Lemon drops chocolate cake gummies carrot cake chupa chups muffin topping. 
                                            Sesame snaps icing marzipan gummi bears macaroon dragée danish caramels powder.
                                        </p>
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
                                    data-bs-target="#accordionTwo1"
                                    aria-expanded="true"
                                    aria-controls="accordionTwo">
                                    Poor &bull; 1 Point
                                  </button>
                                </h2>
                                <div
                                  id="accordionTwo5"
                                  class="accordion-collapse collapse"
                                  aria-labelledby="headingTwo5"
                                  data-bs-parent="#accordionExample5">
                                  <div class="accordion-body">
                                    <div class="row justify-content-center1">
                                        <p class="text-muted">DESCRIPTION</p>
                                        <p>
                                            Lemon drops chocolate cake gummies carrot cake chupa chups muffin topping. 
                                            Sesame snaps icing marzipan gummi bears macaroon dragée danish caramels powder.
                                        </p>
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
                                    Fail &bull; 0 Points
                                  </button>
                                </h2>
                                <div
                                  id="accordionTwo1"
                                  class="accordion-collapse collapse"
                                  aria-labelledby="headingTwo6"
                                  data-bs-parent="#accordionExample6">
                                  <div class="accordion-body">
                                    <div class="row justify-content-center1">
                                        <p class="text-muted">DESCRIPTION</p>
                                        <p>
                                            Lemon drops chocolate cake gummies carrot cake chupa chups muffin topping. 
                                            Sesame snaps icing marzipan gummi bears macaroon dragée danish caramels powder.
                                        </p>
                                    </div>
                                  </div>
                                </div>
                              </div>
                        </div>
                    </div>
                </div>--}}


            </div>
        </form>

        </div>
    </div>
</div>
