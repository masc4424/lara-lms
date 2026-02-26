<div class="demo-inline-spacing">
   
  <a class="waves-effect mt-0 nav-link" href="{{route('student.course.outcomes_details',$id)}}"><span >Details</span></a>
  <span class="btn btn-label-primary waves-effect bg-glow badge rounded-pill mt-2">CO-PO (Course & Program Mapping)</span>

</div>
<div class="col-md">
  <!-- <small class="text-light fw-medium">Accordion With Border</small> -->
  @php $i = 1; @endphp
  @foreach($result1 as $key=>$value)  
  <div class="accordion stick-top mt-2" id="accordionStyle{{$key}}">      
    <div class="accordion-item card active ">
      <div class="accordion-header d-flex">
        <button type="button" class="accordion-button @if($i == 1)  @else collapsed @endif" data-bs-toggle="collapse" data-bs-target="#accordionStyle-inner-{{$key}}" @if($i == 1) aria-expanded="true" @else aria-expanded="false" @endif>{{$value['program'][0]}}</button>  
      </div>

      <div id="accordionStyle-inner-{{$key}}" class="accordion-collapse collapse accordion-inner-show @if($i == 1) show @else  @endif" data-bs-parent="#accordionStyle{{$key}}" style="">
        <div class="accordion-body overflow-x-scroll">

          <table class="table table-bordered mb-2" border="0" cellpadding="0" cellspacing="0">
            <thead>
                <th  class="text-center"><b>CO/PO</b></th>
                @foreach($value['po'] as $key_po=>$po)
                <th  class="text-center">{{$po}} <i class="ti ti-info-circle" data-bs-toggle="tooltip" data-bs-placement="top" aria-label="" data-bs-original-title="{{$result[$key]['po_description'][$key_po]}}"></i></th>
                @endforeach
            </thead>
            <tbody>
              @foreach($value['co'] as $key_co=>$co)
              <tr>
                <td width="10%" class="text-center">{{$co}} <i class="ti ti-info-circle" data-bs-toggle="tooltip" data-bs-placement="top" aria-label="" data-bs-original-title="{{$result[$key]['co_description'][$key_co]}}"></i></td>

                @foreach($value['po'] as $key_co_po=>$co_po)
                <td class="text-center">
                  

                  @if(array_key_exists($co_po, $result[$key]['co_po'][$co]) && !empty($result[$key]['co_po'][$co][$co_po]))
                      {{$result[$key]['co_po'][$co][$co_po]}}
                  @else
                    --
                  @endif

                 
                </td>
                @endforeach
              
              </tr>
              @endforeach
 
                <tr class="bg-label-primary">
                  <td width="10%" class="text-center">Average</td>
                  @foreach($value['po'] as $key_avg=>$po_avg)
                  <td width="10%" class="text-center">
                    @if(array_key_exists($po_avg, $result[$key]['evarage']) && !empty($result[$key]['evarage']))
                      {{round($result[$key]['evarage'][$po_avg]/$result[$key]['total_row'][$po_avg],2)}}
                    @else
                      --
                    @endif
                  </td>
                  @endforeach
                </tr>
              
            </tbody>
          </table>

        </div>
      </div>
    </div>
  </div>
  @php $i++ @endphp
  @endforeach
</div>
@section('scripts')
@endsection