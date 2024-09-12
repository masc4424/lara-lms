<div class="row">
  <div class="col-md-12">
    <div class="form-group mb-3">
        <label for="organization_code" class="form-label">Centre</label>
        <div class="form-group">
            <select id="organization_code" name="organization_code" class="form-select select2" data-allow-clear="true" data-placeholder="Select Entity">
                <option value="">Choose</option>
                <option value="center_1">Centre 1</option>
                <option value="center_2">Centre 2</option>
            </select>
        </div>
    </div>
  </div>
  <div class="col-md-12">
    <div class="form-group">
        <label for="vertical_code" class="form-label">Slot(s)</label>
        <select id="vertical_code" name="vertical_code" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} Vertical" required>
            <option value="">Choose</option>
            <option value="slot_1">Slot 1</option>
            <option value="slot_2">Slot 2</option>
        </select>
    </div>
  </div>
</div>