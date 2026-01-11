{{-- <div class="row">
    <div class="col-md col-xs-12" id="exam_schedule_start_time">
        <div class="form-group mb-2">
            <label class="form-label" for="publish_date">Publish Date<span class="text-danger">*</span></label>
            <div class="input-group datetimepicker datetimepicker-disable-past has-end-datetimepicker" id="dateTimePickerStart" data-enddatetimepicker="#dateTimePickerEnd">
                <input type="text" 
                       id="start_date" 
                       name="publish_date" 
                       class="form-control" 
                       placeholder="DD-MM-YYYY HH:MM" 
                       autocomplete="off" 
                       data-input
                       value="{{ isset($existingSchedule) && $existingSchedule->start_time ? \Carbon\Carbon::parse($existingSchedule->start_time)->format('d-m-Y H:i') : '' }}">
                <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
            </div>
        </div>
    </div>

    <div class="col-md col-xs-12" id="exam_schedule_end_time">
        <div class="form-group mb-2">
            <label class="form-label" for="name">End Date<span class="text-danger">*</span></label>
            <div class="input-group datetimepicker datetimepicker-disable-past" id="dateTimePickerEnd" data-enddatepicker=".end-datepicker">
                <input type="text" 
                       id="end_date" 
                       name="end_date" 
                       class="form-control" 
                       placeholder="DD-MM-YYYY HH:MM" 
                       autocomplete="off" 
                       data-input
                       value="{{ isset($existingSchedule) && $existingSchedule->end_time ? \Carbon\Carbon::parse($existingSchedule->end_time)->format('d-m-Y H:i') : '' }}">
                <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
            </div>
        </div>
    </div>							
</div> --}}


<div class="row">
    <div class="col-md col-xs-12" id="exam_schedule_start_time">
        <div class="form-group mb-2">
            <label class="form-label" for="publish_date">Publish Date<span class="text-danger">*</span></label>
            <div class="input-group datetimepicker datetimepicker-disable-past has-end-datetimepicker" id="dateTimePickerStart" data-enddatetimepicker="#dateTimePickerEnd">
                <input type="text" 
                       id="start_date" 
                       name="publish_date" 
                       class="form-control" 
                       placeholder="DD-MM-YYYY HH:MM" 
                       autocomplete="off" 
                       data-input
                       value="{{ isset($existingSchedule) && $existingSchedule->start_time ? \Carbon\Carbon::parse($existingSchedule->start_time)->format('d-m-Y H:i') : '' }}">
                <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
            </div>
        </div>
    </div>

    @if(isset($isDueDateEnabled) && $isDueDateEnabled)
        {{-- Show Due Date field when due date is enabled --}}
        <div class="col-md col-xs-12" id="exam_schedule_due_date">
            <div class="form-group mb-2">
                <label class="form-label" for="due_date">Due Date<span class="text-danger">*</span></label>
                <div class="input-group datetimepicker datetimepicker-disable-past" id="dateTimePickerDue" data-duedatepicker=".due-datepicker">
                    <input type="text" 
                           id="due_date" 
                           name="due_date" 
                           class="form-control" 
                           placeholder="DD-MM-YYYY HH:MM" 
                           autocomplete="off" 
                           data-input
                           value="{{ isset($existingSchedule) && $existingSchedule->due_date ? \Carbon\Carbon::parse($existingSchedule->due_date)->format('d-m-Y H:i') : '' }}">
                    <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
                </div>
            </div>
        </div>
    @else
        {{-- Show End Date field when due date is disabled (normal flow) --}}
        <div class="col-md col-xs-12" id="exam_schedule_end_time">
            <div class="form-group mb-2">
                <label class="form-label" for="end_date">End Date<span class="text-danger">*</span></label>
                <div class="input-group datetimepicker datetimepicker-disable-past" id="dateTimePickerEnd" data-enddatepicker=".end-datepicker">
                    <input type="text" 
                           id="end_date" 
                           name="end_date" 
                           class="form-control" 
                           placeholder="DD-MM-YYYY HH:MM" 
                           autocomplete="off" 
                           data-input
                           value="{{ isset($existingSchedule) && $existingSchedule->end_time ? \Carbon\Carbon::parse($existingSchedule->end_time)->format('d-m-Y H:i') : '' }}">
                    <span class="input-group-text cursor-pointer" data-toggle><i class="ti ti-calendar ti-sm"></i></span>
                </div>
            </div>
        </div>
    @endif
</div>