<div class="col-md">
  <a href="{{route('teacher.course.copo',$id)}}" class="btn bg-label-primary rounded-pill mt-3">Mapping</a>
  <a href="{{route('teacher.course.active_course_copo_add',$id)}}" class="btn bg-label-primary rounded-pill mt-3">COs</a>
</div>
  <div class="col-md">
    @php $i = 1; @endphp
    @foreach($result1 as $key=>$value)
    <form method="post" action="{{route('teacher.course.co_po_edit',[$id,$university_program_id])}}" enctype="multipart/form-data">
    {{ csrf_field() }}  
      <div class="accordion stick-top mt-3" id="accordionStyle{{$key}}">      
        <div class="accordion-item card active ">
          <div class="accordion-header d-flex">
            <button type="button" class="accordion-button" data-bs-toggle="collapse" data-bs-target="#accordionStyle-inner-{{$key}}" @if($i == 1) aria-expanded="true" @else aria-expanded="false" @endif>{{$value['program'][0]}}</button>  
          </div>

          <div id="accordionStyle-inner-{{$key}}" class="accordion-collapse collapse accordion-inner-show  show " data-bs-parent="#accordionStyle{{$key}}" style="">
            <div class="accordion-body overflow-x-scroll">
            <div class="table-wrappe">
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
                    <td>
                      <div class="d-flex justify-content-center">
                        <div class="copo-dd">

                          <select id="" name="co_po[{{$key}}][{{$co}}][{{$co_po}}]" class="form-select select2" data-allow-clear="true" data-placeholder="Select">
                            <option value="">Select</option>
                            <option value="1" @if($result[$key]['co_po'][$co][$co_po] == 1) selected @else @endif>1</option>
                            <option value="2" @if($result[$key]['co_po'][$co][$co_po] == 2) selected @else @endif>2</option>
                            <option value="3" @if($result[$key]['co_po'][$co][$co_po] == 3) selected @else @endif>3</option>
                          </select>
                        </div>
                      </div>
                     
                    </td>
                    @endforeach
                  
                  </tr>
                  @endforeach
     
                {{--<tr class="bg-label-primary">
                      <td width="10%" class="text-center">Average</td>
                      <td width="10%" class="text-center">-</td>
                    </tr>!--}}
                  
                </tbody>
              </table>
            </div>
              <div class="col-12"> 
                <button class="btn btn-primary mt-2 mb-3 waves-effect waves-light float-end" type="submit">
                  {{ __('adminstaticword.Update') }}
                </button>

                <a href="{{route('teacher.course.copo',$id)}}" class="btn btn-label-secondary cancel-subscription mt-2 mb-3 m-2 waves-effect float-end"> Cancel</a>
              </div>

            </div>
          </div>
        </div>
      </div>
    </form>
    @php $i++ @endphp
    @endforeach
  </div>
@section('scripts')
@endsection