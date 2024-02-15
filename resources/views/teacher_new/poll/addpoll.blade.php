@extends(view_teacher.'/layouts.master')
@section('title', $title)
@section('parent_url', route('teacher.course.index'))
@section('parent_title', __('adminstaticword.Course'))
@section('body')

@if(Session::has('success'))
<div class="alert alert-success alert-dismissible d-flex align-items-baseline" role="alert">
  <span class="alert-icon alert-icon-lg text-success me-2">
    <i class="ti ti-check ti-sm"></i>
  </span>
  <div class="d-flex flex-column ps-1">
    <h5 class="alert-heading mb-2">{{Session::get('success')}}</h5>
    @if(Session::has('success_details'))
    <p class="mb-0 text-black-50">
      {{Session::get('success_details')}}
    </p>
    @php Session::forget('success_details'); @endphp
    @endif
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
@php Session::forget('success'); @endphp
@endif

<div class="row">
  <div class="col-10 pr-3">
    <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start flex-md-row flex-column gap-4 mb-3">
      <h5 class="card-header">Add a Poll</h5>
    </div>
  </div>
  <div class="col-2">
    <a class="btn btn-outline-primary badge bg-label-primary float-end" href="#">
                        <i class="ti ti-sunglasses me-1"></i>
                        Preview
                      </a>
  </div>
</div>

<div class="col-md-12">

<form id="validation-form" class="row g-1" method="post">
  {{ csrf_field() }}
  <div class="card mb-3">
    <div class="card-header pt-1">
      <ul class="nav nav-tabs card-header-tabs" role="tablist">
        <li class="nav-item" role="presentation">          
          <a href="javascript:void(0)" class="nav-link active" role="tab">
          Create
          </a>
        </li>
        <li class="nav-item" role="presentation">
          <a href="{{route('teacherpoll.pollsettings')}}" class="nav-link" role="tab">
          Settings
          </a>
        </li>
      </ul>
    </div>
    <div class="card-body card-action">

      <div class="card-header align-items-center px-0 py-1">
        <h5 class="card-action-title mb-0">Question</h5>
        <div class="card-action-element">
          <button class="btn btn-primary pb-lg-2 pt-lg-2 mt-2 mb-2" type="button" data-bs-toggle="modal" name="btn_add" id="add_qua">
            <i class="ti ti-plus"></i>
            Add Question
          </button>
        {{--  <button type="button" name="btn_rem" id="rem_qua" class="btn btn-outline-danger badge bg-label-danger  mt-2 pb-lg-2 pt-lg-2" data-repeater-create=""><i class="ti ti-x ti-xs"></i>Remove Question</button> !--}}
        </div>
      </div>


      <input type="text" class="iq" id="iq" name="iq" value="1" hidden>
      
      <div id="dynamic_question">
        <div class="dynamic_question_wrapper" id="1">
          <div class="card mb-4 p-2 h-100 shadow-none border">
            <div class="card-body">
              <div class="col-md-12">
                
                <div class="form-group mb-3">
                  <label class="form-label" for="name">Question <span class="text-danger">*</span></label>
                  <input type="text" name="question[]" value="" class="form-control" placeholder="Enter Question" required>
                </div>

                  
                  <div class="card-header align-items-center px-0">
                    <h5 class="card-action-title mb-0">Options</h5>

                    <input type="text" class="jo" id="jo" name="jo" value="1-2" hidden>

                    <div class="card-action-element">
                      <button class="btn btn-outline-success badge bg-label-success btn_add_option" type="button" name="btn_add_option" id="btn_add_option">
                        <i class="ti ti-plus me-1"></i>
                        Add Options
                      </button>
                  {{--    <button type="button" name="btn_remove_option" id="btn_remove_option" class="btn btn-outline-danger badge bg-label-danger mt-3 btn_remove_option"><i class="ti ti-x ti-xs"></i>Remove Options</button> !--}}
                    </div>
                  </div>
                  <div id="dynamic_options" class="dynamic_options">
                    <div class="dynamic_options_wrapper" id="optionwrap-1-1">                      
                      <div class="form-group mt-2">
                        <label class="form-label" for="name">Options <span class="option-sl">1</span> <span class="text-danger">*</span></label>
                        <input type="text" name="options[]" value="" class="form-control" placeholder="Enter Options" required>
                      </div>
                    </div>

                    <div class="dynamic_options_wrapper" id="optionwrap-1-2">                      
                      <div class="form-group mt-2">
                        <label class="form-label" for="name">Options <span class="option-sl">2</span> <span class="text-danger">*</span></label>
                        <input type="text" name="options[]" value="" class="form-control" placeholder="Enter Options" required>
                      </div>
                    </div>

                  </div>
              </div>
              <div class="mb-0 mt-4">
                <label class="switch switch-primary">
                  <input type="checkbox" class="switch-input" name="allow_multiple_answers[]">
                  <span class="switch-toggle-slider">
                    <span class="switch-on"></span>
                    <span class="switch-off"></span>
                  </span>
                  <span class="switch-label">Allow multiple answers</span>
                </label>
              </div>

            </div>
          </div>
        </div>
      </div>
      
    </div>
  </div>
  <div class="col-12">
      <button class="btn btn-primary mt-3 waves-effect waves-light float-end" data-bs-toggle="modal" data-bs-target="#pricingModal">
        Save
      </button>
      <button class="btn btn-label-secondary cancel-subscription me-2 mt-3 waves-effect float-end">Cancel</button>
    </div>
</form>

</div>


@endsection

@section('scripts')
<script>
$(document).on('click','#add_qua',function(){
  var iq = parseInt($('.iq').val()) + 1;
  $('.iq').val(iq);
  $("#rem_qua").prop("disabled",false);
  var urlLike = "{{route('teacherpoll.getPollDynamicQuestion')}}";
  $.ajax({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type:"GET",
    url: urlLike,
    data: {iq:iq},
    success:function(data){   
      $('#dynamic_question').append(data);
    },
    error: function(XMLHttpRequest, textStatus, errorThrown) {
      console.log(XMLHttpRequest);
    }
  });
});


$(document).on('click','.btn_add_option',function(){

  var current_btn = $(this);

  var par_question_id = $(this).closest('div.dynamic_question_wrapper').attr('id');
  var joval = $(this).closest('div.dynamic_question_wrapper').find('.jo').val();
  var dataArray = joval.split('-');
  var lastValue = dataArray[dataArray.length - 1];
  //alert(par_question_id);
  var jo = parseInt(lastValue) + 1;
  var jo_new = par_question_id + '-' + jo;

  if(lastValue > 0)
  {
    var option_text = jo;
  }
  else
  {
    var option_text = parseInt(lastValue) + 1;
  }

  $(this).closest('div.dynamic_question_wrapper').find('.jo').val(jo_new);

  var option_sl_val = $('div.dynamic_question_wrapper#' + par_question_id + ' .dynamic_options_wrapper:last').find('.option-sl').text();

  //alert(option_sl_val)

  var urlLike = "{{route('teacherpoll.getPollDynamicOptions')}}";
  $.ajax({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type:"GET",
    async: false,
    url: urlLike,
    data: {jo:jo_new,ot:option_text,option_sl_val:option_sl_val},
    success:function(data){
      current_btn.closest('div.dynamic_question_wrapper').find('div.dynamic_options').append(data);
      //updateOptionNumbers(par_question_id);
    },
    error: function(XMLHttpRequest, textStatus, errorThrown) {
      console.log(XMLHttpRequest);
    }
  });


});

/* Remove dynamic Question */
$(document).on('click','#rem_qua',function(){
  if($('.iq').val()>1) {
    var iq = parseInt($('.iq').val()) - 1;
    $('.iq').val(iq);
   // $('#dynamic_question div').find(".dynamic_question_wrapper").last().remove();

    $('#dynamic_question .dynamic_question_wrapper:last').fadeOut('slow',function(){
      $(this).remove();
    });


    if($('.iq').val()<=1) $("#rem_qua").prop("disabled",true);
  }
});

$(document).on('click','.btn_remove_option',function(){
  var jioval = $(this).closest('div.dynamic_question_wrapper').find('.jo').val();
  var dataArray = jioval.split('-');
  var lastValue = dataArray[dataArray.length - 1];
  if(lastValue > 1)
  {

    $(this).closest('div.dynamic_question_wrapper').find('#' + jioval).fadeOut('slow',function(){      
      var return_jo = lastValue - 1;
      var final_jo = dataArray[0] + '-' + return_jo;
      $(this).closest('div.dynamic_question_wrapper').find('.jo').val(final_jo);
      $(this).remove();
    });
  }
});

$(document).on('click','.btn-question',function(){
  var currentid = $(this).closest('div.dynamic_question_wrapper').attr('id');
 // alert(currentid);
  var crclass = 'div.dynamic_question_wrapper' + '#' + currentid;
  $(crclass).fadeOut('slow',function(){ 
    $(crclass).remove();
  });
});

$(document).on('click','.btn-options',function(){
  var current_button_id = $(this).attr('id');
  //alert(current_button_id);
  var dataArray = current_button_id.split('optionsbutton-');
  var lastValue = dataArray[dataArray.length - 1];
  //alert(lastValue);
  var crclass = '#optionwrap-' + lastValue;
  $(crclass).fadeOut('slow',function(){ 
    $(crclass).remove();
    updateOptionNumbers(lastValue);
  });
});

function updateOptionNumbers(id) {
  setTimeout(function(){
    var option_id = id.split('-');
    var firstElement = option_id[0];

    //alert(firstElement);
    var dynamic_question_wrapper_id = 'div.dynamic_question_wrapper#' + firstElement + ' .dynamic_options_wrapper ';
  //alert(dynamic_question_wrapper_id);
    $(dynamic_question_wrapper_id ).each(function (index) {
                  var optionNumber = index + 1;
                  $(this).find('.option-sl').text(optionNumber);
              });
  },1000);
}
</script>

@endsection