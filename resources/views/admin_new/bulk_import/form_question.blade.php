@extends(view_admin.'/layouts.master')
@section('parent_url', $route_list)
@section('parent_title', $parent_title)
@section('title', $title)
@section('body')

@if ($errors->any())
<div class="alert alert-danger">
    <strong>Whoops!</strong> There were some problems with your input.<br><br>
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="row">
  <div class="col-12">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mt-2 mb-4">
      <h5 class="card-header">{{$title}}</h5>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">
    <form id="validation-form" class="g-3" method="post" enctype="multipart/form-data">
      {{ csrf_field() }}
      <div class="card">
        @if(isset($row))
        <div class="card-body pb-0">
          <div class="col-12">
            <h6>Basic Information</h6>
            <hr class="mt-0" />
          </div>
          
        </div>
        @endif
        <!-- <h5 class="card-header">FormValidation</h5> -->
        <div class="card-body">
          @if(!isset($row))
          <div class="col-12">
            <h6>Basic Information</h6>
            <hr class="mt-0" />
          </div>
          @endif


          <div class="row">
            <div class="col-md-12">
              <label for="select2Basic" class="mt-2 mb-4 form-label">Question Type</label>
              <select name="c10" id="c10" class="form-select select2" data-allow-clear="true" required>
                <option value="none" selected disabled hidden> 
                Select a type of question
                </option>
                @foreach($question_type_option as $key=>$value)
                <option value="{{$value->id}}" @if($row->c10 == $value->name ) selected @endif>{{$value->name}}</option>
                @endforeach
              </select>
            </div>
          </div> 
          
          
          <div class="row">
            <div class="col-md-12">
              <label for="select2Basic" class="mt-2 mb-4 form-label">Question</label>
                        
              <textarea id="c1" name="c1" rows="2" class="form-control text-editor clear_txt" placeholder="" required>{!! $row->c1 !!}</textarea>
            </div>
          </div>


          <div class="row">
            <div class="col-md-12">
              <label for="select2Basic" class="mt-2 mb-4 form-label">Answer Option</label>
              <div class="term-repeater">
                <div data-repeater-list="group-a">
                  <div data-repeater-item>

                      <div class="row">

                        <div class="table-responsive text-nowrap">
                          <table id="dynamic_table" class="table">
                              <thead class="table-light">
                                <tr>
                                  <th>Sr No.</th>
                                  <th>{{__('adminstaticword.option')}}</th>
                                  <th>{{__('adminstaticword.is_correct')}}</th>
                                
                                </tr>
                              </thead>
                              <tbody class="table-border-bottom-0">

                
                                <tr>
                                  <td>1</td>
                                  <td>
                                    <textarea name="option[]" id="editor3" class="form-control text-editor clear_txt height-34" placeholder="Enter option 1" required/>{{$row->c2}}</textarea>
                                  </td>
                                  <td> <input class="form-check-input" type="radio" name="is_correct" id="inlineRadio1" value="1" @if($row->c6 =='Option1') checked @endif /></td>
                                </tr>
                                <tr>
                                  <td>2</td>
                                  <td>
                                    <textarea name="option[]" id="editor4" class="form-control text-editor clear_txt height-34" placeholder="Enter option 2" required/>{{$row->c3}}</textarea>
                                  </td>
                                  <td> <input class="form-check-input" type="radio" name="is_correct" id="inlineRadio1" value="2" @if($row->c6 =='Option2') checked @endif /></td>
                                </tr>

                                <tr>
                                  <td>3</td>
                                  <td>
                                    <textarea name="option[]" id="editor5" class="form-control text-editor clear_txt height-34" placeholder="Enter option 3" required/>{{$row->c4}}</textarea>
                                  </td>
                                  <td> <input class="form-check-input" type="radio" name="is_correct" id="inlineRadio1" value="3" @if($row->c6 =='Option3') checked @endif /></td>
                                </tr>

                                <tr>
                                  <td>4</td>
                                  <td>
                                    <textarea name="option[]" id="editor6" class="form-control text-editor clear_txt height-34" placeholder="Enter option 4" required/>{{$row->c5}}</textarea>
                                  </td>
                                  <td> <input class="form-check-input" type="radio" name="is_correct" id="inlineRadio1" value="4" @if($row->c6 =='Option4') checked @endif /></td>
                                </tr>
                
                              </tbody>
                          </table>
                        </div>

                      

                      </div>

                    <hr />
                  </div>
                </div>
              </div>
            </div>
          </div>

          {{--<div class="row">
            <div class="col-md-12">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Program') }} {{ __('adminstaticword.Name') }} <span class="text-danger">*</span></label>
                <input type="text" id="c1" class="form-control only-text" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Program') }} {{ __('adminstaticword.Name') }}" name="c1" maxlength="32" @if(!empty($row->c1)) value="{{$row->c1}}" @else value="{{old('c1')}}" @endif />
              </div>
            </div>
            <div class="col-md-12">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Description') }} </label>
                

                <textarea rows="3" class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Description') }}" id="c2" name="c2">{{isset($row) ? $row->c2 : ''}}</textarea>

              </div>
            </div>           
          </div>--}}            
        </div>
      </div>
   

      <div class="col-12">
        <button class="btn btn-primary mt-3 waves-effect waves-light float-end" type="submit">
          @if(!empty($row)) Save Changes @else Save @endif
        </button>
        <a href="{{ $route_list }}" class="btn btn-label-secondary cancel-subscription me-2 mt-3 waves-effect float-end">Cancel</a>
      </div>
    </form>
  </div>
</div>

@endsection

@section('scripts')
<script>
  loadSelect2();
  initCkeditor('c1');

  $(document).on("click", ".text-editor", function() {
  var editorID = $(this).attr('id');
  initCkeditor(editorID);
  //CKEDITOR.instances[editorID].destroy();
});
</script>
@endsection