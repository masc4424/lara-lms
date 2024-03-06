<form id="academic_group_update" method="post" action="{{ route('academic_structure.group.update') }}" data-parsley-validate class="form-label-left">
  {{ csrf_field() }}
  <input type="hidden" name="id" value="{{$row->academic_group_id}}">
  <div class="row">
    <div class="col-md-12">
      <div class="form-group">
        <label for="">{{ __('adminstaticword.name') }}:<sup class="redstar">*</sup></label>
        <input type="text" name="name" class="form-control clear_txt" value="{{$row->name}}" required>
        <span class="help-block">{{$errors->first('name')}}</span>
      </div>
    </div>
  </div>
  <div class="row">
    <div class="col-md-12">
      <label>{{ __('adminstaticword.Description') }}</label>
      <textarea name="description" id="details" class="form-control clear_txt" rowspan="2">{{$row->description}}</textarea>
      <span class="help-block">{{$errors->first('description')}}</span>
    </div>
  </div>
  <div class="row">
    <div class="col-md-3">
      <div class="form-group">
        <label for="exampleInputDetails">{{ __('adminstaticword.Status') }}:</label>
        <li class="tg-list-item mgn-0">  
          <input class="tgl tgl-skewed" id="cb3" type="checkbox" name="is_active" value="y" @if($row->is_active == 'y') checked @endif/>
          <label class="tgl-btn" data-tg-off="Deactive" data-tg-on="Active" for="cb3"></label>
        </li>
      </div>
    </div>
  </div>
  <div class="box-footer pd-0">
    <button type="submit" name="submit" value="submit" class="btn mt-5 btn-primary">{{ __('adminstaticword.Update') }}</button>
  </div>
</form>