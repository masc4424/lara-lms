 
 @if ($gd_scheme == 0)
<div class="card d-flex align-items-center justify-content-center mb-2 mt-2">
    
    <h5 class="text-center mb-2 mt-4">
        Gradebook will be visible once the marking scheme is applied to this course by admin.
    </h5>
    <div class="text-center mb-2 mt-2">      
        <img class="w-75" src="{{ asset('images/default/no_slot.png') }}" alt="">
    </div>
    
    <!-- <p class="text-center mb-4 mt-2">
      <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light"><i class="ti ti-plus me-1"></i>Gradebook</a>
    </p> -->
</div> 
@else 
<div class="row g-2 mb-2">
    <div class="col-12">

        <div class="d-flex justify-content-between">
            <!-- Section Dropdown -->
                <div id = "sectionDropdown" class="col-md-3 mt-3 mb-3">
                 @if(permissionCheck(['under_development','All Permission']))

                    <label for="selectedSection">Section<span class="text-danger mt-1">*</span></label>
                    <select id="selectedSection" name="selectedSection" class="form-select select2" >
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
                                    <input type="checkbox" class="switch-input" id="gd_is_percentage" data-url="{{route('teacher.gradebook.index', $id)}}" {{ isset($percent) && $percent == "yes" ? 'checked' : '' }}>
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
                                    data-action="{{ route('teacher.grading-certificate.gradebook.scheme-details-info', ['header_id' => $msh_details->gc_marking_scheme_header_id, 'course_id' => $id]) }}">
                                    <i class="ti ti-scale"></i> Schemes<i class="ti ti-chevron-right cursor-pointer"></i>
                                </a> 
                            @endif
                                
                        </div>
                    </div>
                </div>
        </div>

        <h5>Student List</h5>
        <!-- DataTable Card -->

        

        <div id="dataTableCard" class="card mt-3">

            <div class="d-flex justify-content-between">
                <div>
                    <h5></h5>
                </div>
                @if(permissionCheck(['gradebook_edit','All Permission']))             
                    <div>
                        <a href="{{route('teacher.gradebook.edit', ['cid' => $id, 'msh_id' => $msh_details->gc_marking_scheme_header_id])}}" class="btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>
                    </div> 
                @endif
                
            </div>


            <div class="card-datatable table-responsive">
                <table id="studentTable" class="datatables-basic table">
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


                            @else
                            <td>
                                @if($value->nevigate_type == "tot")
                                {{ $value->igd_get_score != null ? number_format($value->igd_get_score,1) : "-" }}

                                @elseif($value->nevigate_type == "gre")
                                {{ $value->igd_get_score != null ? $value->igd_get_score : "Not Applied" }}
                                
                                @else

                                    @if($value->nevigate_type == 'c')
                                        @if(isset($percent) && $percent == 'yes')
                                            {{ $value->igd_get_score != null ? number_format(($value->igd_get_score*100)/$value->weightage, 1) .'%' : "--/".$value->weightage }}
                                        @else
                                            {!! $value->igd_get_score != null ? '<div style="font-size: 18px; display: inline-block;"><strong>'.number_format($value->igd_get_score,1).'</strong></div><span>/'.number_format($value->weightage,1).'</span>' : "-" !!}
                                        @endif
                                    @else
                                        @if(isset($percent) && $percent == 'yes')
                                            {{ $value->igd_get_score != null ? number_format(($value->igd_get_score*100)/$value->total_marks, 1) .'%' : "--/".number_format($value->total_marks,1) }}
                                        @else
                                            {!! $value->igd_get_score != null ? '<div style="font-size: 18px; display: inline-block;"><strong>'.number_format($value->igd_get_score,1).'</strong></div><span>/'.number_format($value->total_marks,1).'</span>' : "-/".number_format($value->total_marks,1) !!}
                                        @endif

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
        </div>
    </div>
</div>
@endif
<script>
  var url = "{{route('teacher.gradebook.index', $id)}}";
  var columns = {!! json_encode($header_indexes) !!};
  var title = '';
</script>