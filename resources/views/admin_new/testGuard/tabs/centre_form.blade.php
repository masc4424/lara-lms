<div class="row">
  <div class="col-md-12">
    <div class="form-group mb-3">
        <label for="academic_struct_id" class="form-label">Centre</label>
        <div class="form-group">
            <select id="academic_struct_id" name="academic_struct_id" class="form-select select2" data-allow-clear="true" data-placeholder="Select Centre" required>
                <option value="">Choose Centre</option>
                @if (isset($academic_structure) && $academic_structure->isNotEmpty())
                  @foreach ($academic_structure as $val)
                    <option value="{!! $val->academic_struct_id !!}" {{ isset($row) && $row->academic_struct_id == $val->academic_struct_id ? 'selected' : '' }}>
                      {!! $val->name !!}
                    </option>
                  @endforeach
                @endif
            </select>
        </div>
    </div>
  </div>
  <div class="col-md-12">
    <div class="form-group">
        <label for="examination_id" class="form-label">Slot(s)</label>
        <select id="examination_id" name="examination_id[]" class="form-select select2" data-allow-clear="true" data-placeholder="{{ __('adminstaticword.Select') }} Slot" required multiple>
            <option value="">Choose Slot</option>
            @if (isset($slots) && $slots->isNotEmpty())
              @foreach ($slots as $val)
                <option value="{!! $val->examination_id !!}">
                  {!! $val->name !!} ( {!! $val->start_time_formatted  !!} to {!! $val->end_at_formatted  !!})
                </option>
              @endforeach
            @endif
        </select>
    </div>
  </div>
</div>
