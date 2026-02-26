<div class="unit-item border p-3 rounded mb-3">
  <div class="row">
    <div class="col-md-12 d-flex justify-content-end mt-2">
      <button type="button" class="btn btn-label-secondary btn-sm rounded-circle remove-unit d-flex align-items-center justify-content-center" style="width: 30px; height: 30px;">
        <i class="ti ti-x"></i>
      </button>
    </div>
    <div class="form-group col-md-12 mb-3">
      <label for="unit_title" class="form-label">Title <span class="text-danger">*</span></label>
      <input type="text" name="unit_title[]" class="form-control" placeholder="Enter unit title">
    </div>
    <div class="form-group col-md-8 mb-3">
      <label for="learning_outcome" class="form-label">Learning Outcome <span class="text-danger">*</span></label>
      <textarea rows="1" name="unit_learning_outcome[]" class="form-control" placeholder="Enter learning outcome"></textarea>
    </div>
    <div class="form-group col-md-4">
      <label class="form-label">Unit Blooms Taxonomy  @if($is_blooms_required === 'y') <span class="text-danger">*</span> @endif</label>
      <select name="unit_blooms_taxonomy_level_id[{{ $index }}][]" class="form-select select2 unit-bloom-taxonomy" multiple data-placeholder="No Data Selected"  @if($is_blooms_required === 'y') required @endif>
        @foreach($blooms_taxonomy_levels as $bloom)
          <option value="{{ $bloom->blooms_taxonomy_level_id }}">{{ $bloom->name }}</option>
        @endforeach
      </select>
    </div>
     <div class="form-group">
          <label for="description">Unit Description</label>
          <textarea name="description[]" 
            class="form-control unit-description" 
            id="description_{{ $index }}"  rows="4">
          </textarea>
      </div>
  </div>
</div>