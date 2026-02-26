<div class="row g-2 mb-2">
    <div class="col-12">

        <div class="d-flex justify-content-between">
            <!-- Section Dropdown -->
                  <div id = "sectionDropdown" class="col-md-3 mt-3 mb-3">
                  @if(permissionCheck(['under_development','All Permission']))

                    <label for="selectedSection">Section<span class="text-danger mt-1">*</span></label>
                    <select id="selectedSection" name="selectedSection" class="form-select select2">
                        <option value="">Select Section</option>
                        @foreach($sections as $key=>$value)
                        <option value="{{$value->section_id}}" {{ isset($section_id) && $section_id ==  $value->section_id ? 'selected' : '' }}>{{$value->name}}</option>
                        @endforeach
                    </select>
                    @endif

                  </div>
                <div class="card col-md-4 pl-1" style="height: 39px; margin-top: 36px; width: 350px;">
                    <div class="d-flex mt-2">
                        <div class="d-flex justify-content-between gap-2">
                          @if(permissionCheck(['gradebook_show_percentage','All Permission']))             
                            <label class="switch switch-primary switch-sm me-0">
                                <input type="checkbox" class="switch-input" id="gd_is_percentage" data-url="{{route('teacher.gradebook.edit', ['cid' => $id, 'msh_id' => $msh_id])}}" {{ isset($percent) && $percent == "yes" ? 'checked' : '' }} >
                                <span class="switch-toggle-slider">
                                    <span class="switch-on"></span>
                                    <span class="switch-off"></span>
                                </span>
                                <span class="switch-label"></span>
                            </label>
                            <p class="m-0 me-2">Show Percentage</p> 
                          @endif
                          |
                          @if(permissionCheck(['gradebook_scheme','All Permission']))             
                            <a aria-controls="offcanvasEnd" 
                                class="side_modal_open text-primary"  
                                data-action="{{ route('teacher.grading-certificate.gradebook.scheme-details-info', ['header_id' => $msh_id, 'course_id' => $id]) }}">
                                <i class="ti ti-scale"></i> Schemes<i class="ti ti-chevron-right cursor-pointer"></i>
                            </a>
                          @endif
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
           {{-- 
            <div>
              @if(permissionCheck(['gradebook_export','All Permission']))             
                <div class="btn-group">
                  <button type="button" class="btn btn-label-primary"><i class="ti ti-file-export me-sm-1"></i> 
                    <span class="d-none d-sm-inline-block">Export</span>
                  </button>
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
              @endif
            </div> --}}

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
                  <input type="checkbox" class="switch-input" id="apply_grades_automatically" name="apply_grades_automatically" {{ $msh_details->grading_process == "i" ? 'disabled ' . ' checked' : '' }}>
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
                              <div class="input-group w-px-150">
                                  <!-- <input type="text" name="custom_score[{{$value->user_id}}][{{$value->tran_gc_marking_scheme_id}}][]" class="form-control" value="{{$value->igd_get_score}}" placeholder="0" disabled/> -->
                                  <!-- <span class="input-group-text">/{{$value->weightage}}</span>-->
                                  @if(isset($percent) && $percent == 'yes')                               
                                      {{ $value->igd_get_score != null ? number_format(($value->igd_get_score*100)/$value->weightage, 1) .'%' : "--/".number_format($value->weightage, 1) }}
                                  @else
                                      {!! $value->igd_get_score != null ? '<strong>'. number_format($value->igd_get_score, 1).'</strong>/'. number_format($value->weightage, 1) : "--/".number_format($value->weightage, 1) !!}
                                  @endif


                              </div>
                            </td>

                            @elseif($value->nevigate_type == 'gre')

                            <td>
                              <select id="select2Basic" name="grade[{{$value->user_id}}][{{$value->gc_marking_scheme_header_id}}][]" class="select2 form-select gradeclass" style="width: 118px;" {{ $msh_details->grading_process == "i" ? 'disabled' : '' }}> 
                                @if(isset($get_course_grade) && !empty($get_course_grade)) 
                                  <option value="">Apply</option>          
                                  @foreach($get_course_grade as $cg)
                                      <option value="{{$cg->name}}" {{ $cg->name ==  $value->igd_get_score ? "selected" : '' }}>{{$cg->name}}</option>
                                  @endforeach
                                @endif
                              </select>
                            </td>

                            @else



                            <td>
                              
                              @if($value->nevigate_type == "tot")
                              {{ $value->igd_get_score != null ? number_format($value->igd_get_score, 1) : "-" }}

                              @elseif($value->nevigate_type == "gre")
                              {{ $value->igd_get_score != null ? $value->igd_get_score : "-" }}
                            
                              @else

                                  @if(isset($percent) && $percent == 'yes')
                                    {{ $value->igd_get_score != null ? number_format(($value->igd_get_score*100)/$value->total_marks, 1) .'%' : "--/".$value->total_marks }}
                                  @else
                                    {!! $value->igd_get_score != null ? '<strong>'.number_format($value->igd_get_score, 1).'</strong>/'.round($value->total_marks) : "--/".round($value->total_marks) !!}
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

            </div>
          </form>

        </div>
    </div>
</div>
<script>
  var url = "{{route('teacher.gradebook.edit', ['cid' => $id, 'msh_id' => $msh_id])}}";
</script>



