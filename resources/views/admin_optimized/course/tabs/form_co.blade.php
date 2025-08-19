@if(isset($course_co))
<input type="hidden" name="co_id" value="{{$course_co->co_id}}">
<input type="hidden" name="name" value="{{$course_co->name}}">
@endif
<div class="card-body">
  <div class="col-md-12">
    <div class="d-flex align-items-md-start align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <div class="wrapper-counter-status">
        <span class="badge bg-label-primary counter-de">@if(isset($course_co)) {{'CO'.$course_co->co_order}} @else CO{{$last_co_index+1}} @endif</span>
      </div>
    </div>
  </div>
  <div class="col-md-12">
    <div class="form-group mb-3">
      <label class="form-label" for="detail">Description <span class="text-danger">*</span></label>
      <textarea rows="2" class="form-control" id="description" placeholder="Start writing here..." name="description" required>{{isset($course_co) ? $course_co->description : ''}}</textarea>
    </div>
    <div class="form-group mb-3">
      <label class="form-label" for="detail">Blooms Taxonomy for this CO @if($is_blooms_required === 'y') <span class="text-danger">*</span> @endif</label>
      <select class="form-select select2" id="co_blooms_taxonomy" name="co_blooms_taxonomy[]" multiple data-placeholder="No Data Selected" @if($is_blooms_required === 'y') required @endif>
        @php $blooms_taxonomy = !empty($course_co->blooms_taxonomy) ? explode(',',$course_co->blooms_taxonomy) : []; @endphp
        @foreach($blooms_taxonomy_levels as $blooms_taxonomy_level)
        <option value="{{$blooms_taxonomy_level->blooms_taxonomy_level_id}}" @if(in_array($blooms_taxonomy_level->blooms_taxonomy_level_id,$blooms_taxonomy)) selected @endif>{{$blooms_taxonomy_level->name}}</option>
        @endforeach
      </select> 
    </div>
  </div>
</div>