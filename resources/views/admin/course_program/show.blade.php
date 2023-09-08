<form id="program_update" method="post" data-parsley-validate class="form-label-left">
  <input type="hidden" name="id" value="{{$row->program_id}}">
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
    <div class="col-md-6">
      <div class="form-group">
        <label for="">{{ __('adminstaticword.Description') }}:</label>
        <textarea id="description_edit" name="description" rows="3"  class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Description') }}" >{{$row->description}}</textarea>
        <span class="help-block">{{$errors->first('description')}}</span>
      </div>
    </div>
    <div class="col-md-6">
      <label for="">{{ __('adminstaticword.Assign') }} {{ __('adminstaticword.Courses') }}:</label>
      <div class="panel panel-default">
        <div class="assign-courses">
          @foreach($courses as $course)
          @php $is_mandatory = ($course->is_mandatory) ? $course->is_mandatory : 'y'; @endphp
          <div class="checkbox">
            <label class="pull-left">
              <input type="checkbox" name="course_id[]" value="{{$course->id}}" @if ($course->program_course_id) checked @endif> {{$course->title}}
            </label>
            <div class="btn-group pull-right btn-toggle @if (!$course->program_course_id) hide @endif" data-id="#isMandatoryEdit{{$course->id}}"> 
              <button type="button" class="btn btn-xs @if ($is_mandatory=='y') btn-primary active @else btn-default @endif" data-value="y">Mandatory</button>
              <button type="button" class="btn btn-xs @if ($is_mandatory=='n') btn-primary active @else btn-default @endif" data-value="n">Optional</button>
              <input type="hidden" id="isMandatoryEdit{{$course->id}}" name="is_mandatory[]" value="{{$is_mandatory}}" />
            </div>
          </div>
          <div class="clearfix"></div>
          @endforeach
        </div>
      </div>
    </div>
  </div>
  <div class="row">
    <div class="col-md-3">
      <div class="form-group">
        <div class="checkbox-wrapper-34 active-inactive d-inline-flex">
          <label class="mr-5">{{ __('adminstaticword.Status') }}</label>
          <input class="tgl tgl-ios" id="status2" type="checkbox" name="is_active" value="y"  @if($row->is_active == 'y') checked @endif>
          <label class="tgl-btn" for="status2"></label>
        </div>
      </div>
    </div>
  </div>
  <div class="box-footer pl-0">
    <button type="submit" name="submit" value="submit" class="btn mt-5 btn-primary">{{ __('adminstaticword.Update') }}</button>
  </div>
</form>