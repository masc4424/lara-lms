@if(permissionCheck(['under_development','All Permission']))
  <div class="card mt-3">
    <div class="card-body">
      <div class="row">
        <div class="col-md-10">
          <h4 class="mb-2">Course Completion</h4>
          <p class="mt-xxl-n2 text-muted">This represents how much of the courses content have you completed.</p>
        </div>
        <div class="col-md-2">
          <svg xmlns="http://www.w3.org/2000/svg" width="128" height="119" viewBox="0 0 128 119" fill="none">
            <!-- Circle Path -->
            <path d="M121.193 63.7331C121.193 53.7257 118.559 43.8946 113.555 35.2279C108.551 26.5612 101.354 19.3643 92.6876 14.3606C84.0209 9.3569 74.1898 6.72266 64.1823 6.72266C54.1749 6.72266 44.3438 9.3569 35.6771 14.3606C27.0104 19.3643 19.8135 26.5612 14.8098 35.2279C9.80611 43.8946 7.17187 53.7257 7.17188 63.7331C7.17188 73.7406 9.80612 83.5717 14.8098 92.2384C19.8135 100.905 27.0104 108.102 35.6771 113.106" 
              stroke="url(#paint0_linear_6497_76147)" 
              stroke-width="12.766" 
              stroke-dasharray="4.79 4.79"/>
            
            <!-- Gradient Definition -->
            <defs>
              <linearGradient id="paint0_linear_6497_76147" x1="7.17187" y1="133.318" x2="143.305" y2="59.9142" gradientUnits="userSpaceOnUse">
                <stop stop-color="#7468F0" stop-opacity="0"/>
                <stop offset="1" stop-color="#7468F0"/>
              </linearGradient>
            </defs>
            <!-- Text Group -->
            <g id="SvgjsG1134" class="apexcharts-datalabels-group" transform="translate(0, 0) scale(1)" style="opacity: 1;">
              <!-- Label Text -->
              <text id="SvgjsText1135" 
                font-family="Public Sans" 
                x="64" y="50" 
                text-anchor="middle" 
                dominant-baseline="auto" 
                font-size="8px" 
                font-weight="400" 
                fill="#a5a3ae" 
                class="apexcharts-text apexcharts-datalabel-label" 
                style="font-family: 'Public Sans';">Completed Task</text>
                
              <!-- Value Text -->
              <text id="SvgjsText1136" 
                font-family="Public Sans" 
                x="64" y="75" 
                text-anchor="middle" 
                dominant-baseline="auto" 
                font-size="20.213px" 
                font-weight="500" 
                fill="#5d596c" 
                class="apexcharts-text apexcharts-datalabel-value" 
                style="font-family: 'Public Sans';">85%</text>
            </g>
          </svg>

          <div class="resize-triggers">
            <div class="expand-trigger">
              <div style="width: 325px; height: 307px;"></div>
            </div>
            <div class="contract-trigger"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endif

<div class="accordion mt-3" id="accordionExample">
  <div class="card accordion-item">
    <h6 class="accordion-header" id="headingTwo">
      <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#accordionOne" aria-expanded="true" aria-controls="accordionTwo">
        <span id="accordionHeaderText">Grade Summary</span>
      </button>
    </h6>
    <div id="accordionOne" class="accordion-collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
      <div class="accordion-body">
        <div class="card-datatable table-responsive">
          <table class="datatables-ajax table">
            <thead>
              <tr>
                <th>Assessment type</th>
                <th>
                  @if($marking_scheme_value == 'with_percentage_value')
                    Weightage (%)
                  @else
                    Weightage (Marks)
                  @endif
                </th>
                <th>Total Weightage Marks</th>
                {{-- <th>total marks</th> --}}
                {{-- <th>Weighted marks</th> --}}
              </tr>
            </thead>
            <tbody>
              @php $tot_wdg = 0; @endphp
              @if(isset($grade_summary) && !empty($grade_summary))
            
              @foreach ($grade_summary as $key => $val)
                <?php $tot_wdg =  $val['qwdm']+$tot_wdg; ?>
                <tr>
                  <td>{{$key}}</td>
                  <td>{{$val['qw']}}</td>
                  <td>{{$val['qtm'] ?? 'N/A'}}</td>
                  {{-- <td style="width:12px">{{ number_format($val['qaat'], 0)}}</td> --}}
                  {{-- <td>{{ number_format($val['qwdm'], 2) }}</td> --}}
                </tr>

                
              @endforeach
              
              @endif
              <tr>
                <td class="fw-bold">Total</td>
                <td></td>
                <td></td>
                {{-- <td style="width:12px"></td> --}}
                {{-- <td><b>{{ number_format($tot_wdg, 2) }}</b> (Grade {{ isset($grade) && $grade != null ? $grade : 'N/A'}})</td> --}}
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
@if(permissionCheck(['under_development','All Permission']))
  <div class="accordion mt-3" id="accordionExample">
    <div class="card accordion-item">
      <h6 class="accordion-header" id="headingTwo">
        <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#accordionTwo" aria-expanded="true" aria-controls="accordionTwo">
          <span id="accordionHeaderText">Scores</span>
        </button>
      </h6>
      <div id="accordionTwo" class="accordion-collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
        <div class="accordion-body">
          <ul class="list-unstyled">

            @if(isset($grade_student_data) && !empty($grade_student_data))
            @php $i = 1; @endphp
            @foreach($grade_student_data as $val)
            <li class="mb-3 d-flex align-items-center">
              
              @if($val->nevigate_type == 'q' || $val->nevigate_type == 'a' || $val->nevigate_type == 'e' || $val->nevigate_type == 'c')
              <span class="me-2">{{$i}}.</span>
              <div>
                <span>{{$val->mc_hader_name}}</span>
                <span class="badge bg-label-primary text-white me-1">{{$val->igd_get_score != 0 ? $val->igd_get_score : 0}}/{{$val->weightage}}</span>

                @if($val->nevigate_type == 'q' || $val->nevigate_type == 'a' || $val->nevigate_type == 'e')
                <a href="#" class="text-primary text-decoration-none">View Soln. ↗</a> {{-- $val->examination_id --}}
                @endif

              </div>
              @endif

              
            </li>
            @php $i++; @endphp
            @endforeach
            @endif

          </ul>
        </div>
      </div>
    </div>
  </div>
@endif