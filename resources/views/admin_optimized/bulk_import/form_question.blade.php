@extends(view_admin.'/layouts.master')
@section('breadcrumbs')
<li class="breadcrumb-item">
  <a href="{{ route('bulkimport.index') }}">Bulk Action</a> 
</li>
<li class="breadcrumb-item">
  <a href="{{ route('bulkimport.showimportdata',[$breadcrumbs->module_name,$breadcrumbs->bulk_import_header_id]) }}">{{$parent_title}}</a>
</li>
@endsection
@section('title', 'Edit Question')
@section('body')

@php
  if(isset($qt_id) && ($qt_id != ""))
  {
    $c10_field = $qt_id;
  }
  else
  {
    $c10_field = $row->c10;
  }
@endphp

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
      <h5 class="card-header">{!!$title!!}</h5>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12">
        <div class="card">
          <form id="validation-form-q-type" class="g-3" method="post" enctype="multipart/form-data">
          {{ csrf_field() }}
            <div class="card-body pb-0">
              <div class="row">
                <div class="col-12">
                  <h6>{{ __('adminstaticword.BasicInformation') }}</h6>
                  <hr class="mt-0" />
                </div>
              </div>

           

              <div class="row">
                <div class="col-md-12">
                  <label for="select2Basic" class="mt-2 mb-4 form-label">{{ __('adminstaticword.question_type') }}</label>
                  <select name="question_type" id="question_type" class="form-select select2" data-allow-clear="true" required>
                    <option value="none" selected disabled hidden> 
                    Select a type of question
                    </option>
                    @foreach($question_type_option as $key=>$value)
                    <option value="{{$value->name}}" 
                      @if(isset($c10_field) && ($c10_field == trim($value->name))) 
                      selected
                      @else
                      @endif>{{$value->name}}</option>
                    @endforeach
                  </select>
                </div>
              </div>
            </div>
          </form>
        </div>

    <form id="validation-form" class="g-3" method="post" enctype="multipart/form-data">
      {{ csrf_field() }}

      <input class="form-control" type="hidden" name="question_type_id"  value="{!! $row->question_type_id !!}" />


      <div class="card">        
        <!-- <h5 class="card-header">FormValidation</h5> -->
        <div class="card-body">
          @if(!isset($row))
          <div class="col-12">
            <h6>{{ __('adminstaticword.BasicInformation') }}</h6>
            <hr class="mt-0" />
          </div>
          @endif


           

          <input type="hidden" name="c10" value="@if(isset($qt_id)){{$qt_id}}@else{{$row->c10}}@endif">
          
          
          <div class="row">
            <div class="col-md-12">
              <label for="select2Basic" class="mt-2 mb-4 form-label">{{ __('adminstaticword.Question') }}</label>
                        
              <textarea id="c1" name="c1" rows="2" class="form-control text-editor clear_txt" placeholder="" required>{!! $row->c1 !!}</textarea>
            </div>
          </div>

      

          <div class="row">
            <div class="col-md-12">
              <label for="select2Basic" class="mt-2 mb-4 form-label">{{ __('adminstaticword.Answer') }} {{ __('adminstaticword.option') }}</label>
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
                                @for ($i = 1; $i <= 4; $i++)
                                @php 
                                  $j ='c'.$i+1; 

                                  $isTrueOpt1 = $isTrueOpt2 = $isTrueOpt3 = $isTrueOpt4 = 0;
                                  $isTrueOpt = 0;


                                  


                                  if($c10_field == 'MCQ (Multiple Choice Questions)'){
                                    if($row->c6 =='Option '.$i){
                                      $isTrueOpt = 1;
                                    }
                                  }elseif($c10_field == 'MSQ (Multiple Select Questions)'){
                                    if($row->c6 =='Option '.$i || $row->c7 =='Option '.$i || $row->c8 =='Option '.$i || $row->c9 =='Option '.$i){
                                      $isTrueOpt = 1;
                                    }  
                                    
                                  }
                                
                                @endphp
                                  <tr>
                                    <td>{{$i}}</td>
                                    <td>
                                      <textarea name="option[]" id="editor{{$i}}" class="form-control text-editor clear_txt height-34" placeholder="Enter option 1" required>{!! $row->$j !!}</textarea>
                                    </td>
                                    <td> 
                                      @if($c10_field == 'MSQ (Multiple Select Questions)')
                                        <input class="form-check-input" type="checkbox" name="is_correct[]" id="inlineRadio{{$i}}" value="Option {{$i}}" @if($isTrueOpt == 1) checked @endif />
                                      @else
                                      <input class="form-check-input" type="radio" name="is_correct" id="inlineRadio{{$i}}" value="Option {{$i}}" @if($isTrueOpt == 1) checked @endif />
                                      @endif
                                    </td>
                                  </tr>
                                @endfor                                                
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


         
          <div class="row">
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="marks">Marks  <span class="text-danger">*</span></label>
                <input type="text" value="{!! $row->c11 !!}" id="marks" name="marks" class="form-control" required>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-4">
              <div class="form-group mb-3">
                <label class="form-label" for="marks">Erp ID</label>
                <input type="text" value="{!! $row->c12 !!}" id="c12" name="c12" class="form-control" required>
              </div>
            </div>
          </div>


          {{--<div class="row">
            <div class="col-md-12">
              <div class="form-group mb-3">
                <label class="form-label" for="formValidationName">{{ __('adminstaticword.Semester') }} {{ __('adminstaticword.Name') }} <span class="text-danger">*</span></label>
                <input type="text" id="c1" class="form-control only-text" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Semester') }} {{ __('adminstaticword.Name') }}" name="c1" maxlength="32" @if(!empty($row->c1)) value="{{$row->c1}}" @else value="{{old('c1')}}" @endif />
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
        <button class="btn btn-primary mt-3 waves-effect waves-light float-end button_submit" type="submit">
          @if(!empty($row)) Save Changes @else Save @endif
        </button>
        <a href="{{ $route_list }}" class="btn btn-label-primary waves-effect me-2 mt-3 float-end">{{ __('adminstaticword.cancel') }}</a>
      </div>
    </form>
  </div>
</div>

@endsection

@section('scripts')
<script>
  loadSelect2();
  initCkeditor('c1');
  
  initCkeditor('editor1');
  initCkeditor('editor2');
  initCkeditor('editor3');
  initCkeditor('editor4');

  $(document).on("click", ".text-editor", function() {
  var editorID = $(this).attr('id');
  initCkeditor(editorID);
  //CKEDITOR.instances[editorID].destroy();
});
</script>
<script type="text/javascript">
$(document).on('change','#question_type', function () {
  var question_type = $(this).val();
  var id = '{{$id}}';
  var url = "{{ route('bulkimport.bulkEdit_question', ['id_placeholder', 'type_placeholder']) }}";
    url = url.replace('id_placeholder', id).replace('type_placeholder', question_type);
  $('.button_submit').prop('disabled', true);
  window.location.href = url;
});
</script>
@endsection