<input type="hidden" name="header_code" value="{{$header_code}}">
<div class="row">
  <div class="col mb-3">
    <div class="form-group">
      <label for="name" class="form-label">{{ __('adminstaticword.Name') }} <span class="text-danger"></span></label>
      <input type="text" id="name" name="name" class="form-control" placeholder="Enter the name" value="{{isset($row) ? $row->name : ''}}">
    </div>

    @if($header_code == "question_type")

    <div class="card m-2">
				<div class="card-body px-2 py-2">
					<div class="d-flex align-items-md-center justify-content-md-between justify-content-start flex-md-row flex-column">
						<label class="form-label" for="question_navigation">{{ __('adminstaticword.word_numeric') }} <span class="text-danger">*</span></label>
						<div class="btn-group" role="group" aria-label="Basic radio toggle button group">
							<input type="radio" class="btn-check" name="is_numeric_or_single_word" id="is_numeric_or_single_word1" value="y" <?=isset($row) && $row->is_numeric_or_single_word == "y" ? 'checked' : "" ?>>
              <label class="btn btn-outline-primary btn-sm waves-effect" for="is_numeric_or_single_word1">Yes</label>
              
              <input type="radio" class="btn-check" name="is_numeric_or_single_word" id="is_numeric_or_single_word2" value="n"  <?=isset($row) && $row->is_numeric_or_single_word == "n" ? 'checked' : "" ?>>
              <label class="btn btn-outline-primary btn-sm waves-effect" for="is_numeric_or_single_word2">No</label>
						</div>
					</div>
				</div>
			</div>

    @endif

  </div>
</div>