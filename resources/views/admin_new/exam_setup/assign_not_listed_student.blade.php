<div class="row">
    <div class="col mb-3">
        <label for="account" class="form-label">{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Student') }}</label>
        <ul class="list-group">
            <li class="list-group-item d-flex justify-content-between flex-column">
                <div class="row">
                    <div class="col-md-12 mb-2">
                        <label for="student_select" class="form-label">{{ __('adminstaticword.Student') }} <span class="text-danger">*</span></label>
                        <div class="form-group">
                            <select id="student_id" name="student_id[]" class="form-select select2" multiple data-allow-clear="true" data-placeholder="Select students">
                                <option value="">Select students</option>
                                @if(isset($students) && !empty($students))
                                    @foreach($students as $student)
                                        <option value="{{ $student['value'] }}">{{ $student['text'] }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                    </div>
                </div>
            </li>
        </ul>
    </div>
    
    <!-- Hidden field to pass examination_id -->
    <input type="hidden" name="examination_id" value="{{ $examination_id }}">
</div>