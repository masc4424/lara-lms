<input type="hidden" name="course_structure_id" value="">
<input type="hidden" name="course_template_id" value="">
<input type="hidden" name="course_id" value="{{$id}}">
<input type="hidden" name="parent_course_structure_id" value="">
<input type="hidden" name="section_id" value="">
<ul class="list-unstyled mb-4 mt-3">
  <li class="d-flex align-items-center mb-3">
    <i class="ti ti-file-description text-heading"></i><span class="fw-medium mx-2 text-heading">{{ __('adminstaticword.Title') }}:</span> <span>{{isset($row) ? $row->title : ''}}</span>
  </li>
  <li class="d-flex align-items-center mb-3">
    <i class="ti ti-crown text-heading"></i><span class="fw-medium mx-2 text-heading">CO Mapped:</span>
    @foreach($co_lists as $co) 
      @if(in_array($co->co_id,$co_mapped))
      <span class="badge rounded-pill bg-label-primary me-1">CO{{$co->co_order}}</span>
      @endif
    @endforeach
  </li>
  <li class="d-flex align-items-center mb-3">
    <i class="ti ti-clock text-heading"></i><span class="fw-medium mx-2 text-heading">Estimated Time:</span> <span>{{(isset($row) && $row->estimated_hour) ? formatNumber($row->estimated_hour).' hour(s)' : 'N/A'}}</span>
  </li>
</ul>