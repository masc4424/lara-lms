<form id="academic_level_update" method="post" action="{{ route('academic_structure.level.update') }}" data-parsley-validate class="form-label-left">
  {{ csrf_field() }}
  <input type="hidden" name="id" value="{{$row->academic_struct_id}}">
  <input type="hidden" name="academic_group_id" value="{{$row->academic_group_id}}" />
  <div class="row">
    <div class="col-md-6">
      <div class="form-group">
        <label for="">{{ __('adminstaticword.name') }}:<sup class="redstar">*</sup></label>
        <input type="text" name="name" class="form-control clear_txt" value="{{$row->name}}" required>
        <span class="help-block">{{$errors->first('name')}}</span>
      </div>
    </div>
    <div class="col-md-6">
      <div class="form-group">
        <label for="">{{ __('adminstaticword.code') }}:<sup class="redstar">*</sup></label>
        <input type="text" name="code" class="form-control clear_txt"  value="{{$row->code}}">
        <span class="help-block">{{$errors->first('code')}}</span>
      </div>
    </div>
  </div>
  <div class="row">
    <div class="col-md-6">
      <div class="form-group">
        <label>{{ __('adminstaticword.Select') }} {{ __('adminstaticword.Type') }} <span class="redstar">*</span></label>
        <select class="form-control js-example-basic-single" name="academic_type_id" id="academic_type_id" style="width: 100%;" required>
          @foreach($type_rows as $type_row)
          <option value="{{$type_row->academic_type_id}}" {{($row->academic_type_id == $type_row->academic_type_id) ? 'selected' : ''}}>{{$type_row->type_name}}</option>
          @endforeach
        </select>
      </div>
    </div>
    <div class="col-md-6">
      <div class="form-group">
        <label>{{ __('adminstaticword.Parent') }} {{ __('adminstaticword.Structure') }}</label>
        <input type="hidden" name="parent_academic_struct_id" id="parent_academic_struct_id" value="{{$row->parent_academic_struct_id}}">
        <select class="form-control js-example-basic-single"  style="width: 100%;" disabled>
          <option value="0">None</option>
          @foreach($rows as $key => $row2)
            @if($row2->academic_struct_id != $row->academic_struct_id)
            <option value="{{$row2->academic_struct_id}}" {{($row2->academic_struct_id == $row->parent_academic_struct_id) ? 'selected' : ''}}>{{$row2->struct_name}}</option>
            @endif
          @endforeach
        </select>
      </div>
    </div>
  </div>
  <div class="row">
    <div class="col-md-12">
      <div class="form-group">
        <label>{{ __('adminstaticword.ShortDetail') }}</label>
        <textarea name="details" id="details" class="form-control clear_txt" rowspan="2">{{$row->details}}</textarea>
        <span class="help-block">{{$errors->first('details')}}</span> 
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-md-3">
      <div class="form-group">
        <div class="checkbox-wrapper-34 active-inactive d-inline-flex">
          <label class="mr-5">{{ __('adminstaticword.Status') }}</label>
          <input class="tgl tgl-ios" id="is_active" type="checkbox" name="is_active" value="y" @if($row->is_active == 'y') checked @endif>
          <label class="tgl-btn" for="is_active"></label>
        </div>
      </div>
    </div>
  </div>

  <div class="box-footer pd-0">
    <button type="submit" name="submit" value="submit" class="btn mt-5 btn-primary">{{ __('adminstaticword.Update') }}</button>
  </div>
</form>