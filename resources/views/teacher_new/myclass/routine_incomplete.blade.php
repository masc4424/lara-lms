@if ($lesson_plan_units_blooms->isNotEmpty())
    <div class="row">
        <div class="form-group mb-3">
            <label class="form-label d-block mb-2"><b>Select Unit(s)</b></label>
            @foreach ($lesson_plan_units_blooms as $unit_id => $blooms)
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="unit_ids[]" id="unit_{{ $unit_id }}" value="{{ $unit_id }}"
                        {{ $blooms->first()->is_complete == 'c' ? 'checked disabled' : '' }}
                    >
                    <label class="form-check-label" for="unit_{{ $unit_id }}">
                        {{ $blooms->first()->unit_name }}
                    </label>
                </div>
            @endforeach
        </div>
    </div>

@endif

<div class="row">
    <div class="form-group mb-3">
        <label for="reason" class="form-label">Reason <span class="text-danger">*</span></label>
        <textarea class="form-control" id="reason" name="reason" rows="3" placeholder="Start writing here" required></textarea>
    </div>
</div>