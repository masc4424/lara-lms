
<div class="row">
<input type="hidden" name="sc_id" value="{{isset($sc_id) ? $sc_id : ''}}">
<input type="hidden" name="rpa_ra_type" value="{{isset($rpa_ra_type) ? $rpa_ra_type : ''}}">
<input type="hidden" name="rapa_schedule_name" id="rapa_schedule_name">
<div class="col-md-12 mb-3">
    <div class="form-group">
     <div class="col-md-12" data-select2-id="26">
        <label for="type">Type</label>
        <select id="rapa_exam_type_id" name="rapa_exam_type_id" class="form-select select2 filter_multi select2-hidden-accessible" data-allow-clear="true" tabindex="-1" aria-hidden="true" data-select2-id="type" required>
          <option value="" >Select Exam Type</option>
          @if($exam_type)
            @foreach ($exam_type as $key => $value)
              <option value="{{$value->rapa_exam_type_id}}" >{{$value->name}}</option>            
            @endforeach
          @endif
        </select>            
      </div>
    </div>
  </div>
</div>