<div class="demo-inline-spacing">
  <span class="btn btn-label-primary waves-effect bg-glow badge rounded-pill mt-2">Details</span>
  <a class="waves-effect mt-0 nav-link" href="{{route('student.course.outcomes',$id)}}"><span >CO-PO (Course & Program Mapping)</span></a>
</div>
<div class="col-md">
  <!-- <small class="text-light fw-medium">Accordion With Border</small> -->
  @php $i = 1; @endphp
  @foreach($result as $key=>$value)  
  <div class="accordion stick-top mt-2" id="accordionStyle{{$key}}">      
    <div class="accordion-item card active ">
      <div class="accordion-header d-flex">
        <button type="button" class="accordion-button @if($i == 1)  @else collapsed @endif" data-bs-toggle="collapse" data-bs-target="#accordionStyle-inner-{{$key}}" @if($i == 1) aria-expanded="true" @else aria-expanded="false" @endif>{{$value->co_name}}</button>  
      </div>

      <div id="accordionStyle-inner-{{$key}}" class="accordion-collapse collapse accordion-inner-show @if($i == 1) show @else  @endif" data-bs-parent="#accordionStyle{{$key}}" style="">
        <div class="accordion-body">

          {{$value->description}}

        </div>
      </div>
    </div>
  </div>
  @php $i++ @endphp
  @endforeach
</div>
@section('scripts')
@endsection