'use strict';

window.onload = (function () {
  var dt_ajax_table = '.datatables-ajax';
  // Ajax Sourced Server-side
  if ($(dt_ajax_table).length>0) {
    var page = $('.card-datatable').data('page'),
        ajaxUrl = $('.card-datatable').data('ajax-url');
    var config = {
      url: ajaxUrl,
      language: {
        searchPlaceholder: "Search "+page.toLowerCase()+" here",
      },
      lengthChange:false,
      searching:false,
      info:false,
      paging:false,
      ordering:false,
      columns: [
        {data: 'name', name: 'name', width: '15%'},
        {data: 'marks_to', name: 'marks_to', width: '16%'},
        {data: 'credit', name: 'credit', width: '18%'},
        {data: 'description', name: 'description', width: '20%'},
        {data: 'action', name: 'action', width: '20%', orderable: false, searchable: false, className: "text-center"}
      ],
      columnDefs  : [
        { 
          targets: 1, 
          render: function (data, type, full, meta) {
            if(full.result_formate_marks_divition_id>0) {
              if(full.marks_from == '0.00') {
                return '< ' + parseFloat(Number(full.marks_to)+1)
              } else {
                return parseFloat(full.marks_from)+' - '+parseFloat(full.marks_to);
              }
            } else  {
              return data;
            }
          }
        },
        { 
          targets: 2, 
          render: function (data, type, full, meta) {
            if(full.result_formate_marks_divition_id>0) {
              if(full.marks_from == '0.00' && parseFloat(data) > 0) {
                return parseFloat(data)+' - 0'
              } else {
                return parseFloat(data);
              }
            } else  {
              return data;
            }
          }
        },
        { 
          targets: 4, 
          render: function (data, type, full, meta) {
            if(full.result_formate_marks_divition_id>0) {
              return data;
            } else  {
              return '';
            }
          },
        }
      ],
      order: [],
    };
    loadDT(dt_ajax_table, config);
  }

  loadSelect2();


  // on key up from input field
  $('input.dt-input').on('keyup', function () {
    filterColumn($(this).attr('data-column'), $(this).val());
  });

  // Filter form control to default size
  // ? setTimeout used for multilingual table initialization
  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 200);

  // Get Form
  $(document).on('click', '.form-open', function() {
    var title = $(this).data('title');
    var ajaxFormUrl = $(this).data('action');
    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"get",
      url: ajaxFormUrl,
      dataType : "json",
      beforeSend:function(){ 
        $('.modal[data-id="commonModal"] .modal-title').html(title);
        $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled',true);
        $('.modal[data-id="commonModal"] .modal-body').html(modal_ajax_loader);
        $('.modal[data-id="commonModal"]').modal('show');
      },
      success:function(data){
        if(data.error) {
          toastr.error(data.error);
          $('.modal[data-id="commonModal"]').modal('hide');
        } else {
          $('.modal[data-id="commonModal"] form').attr('action',data.action)
          $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled',false);
          $('.modal[data-id="commonModal"] .modal-body').html(data.html);
          $('.modal[data-id="commonModal"]').modal('show');
        }
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
  });

  $(document).on('click', '.edit-btn', function() {
    $(this).addClass('d-none');
    $("#validation-form").find('[disabled="disabled"]').prop("disabled", false);
    $(".edit-mode").removeClass('d-none');
    $(".title").html('Edit '+page);
  });

  $(document).on('click', '#saveScheme', function() {
    var action = $(this).val();
    $('#action').val(action);
    document.getElementById('slider-form').submit();
  });

  $(document).on('click', '#deleteScheme', function() {
    var action = $(this).val();
    Swal.fire({
      title: 'Are you sure ? You have to re-apply grading scheme to view the updated gradebook.',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Yes',
      cancelButtonText: 'No',
      customClass: {
        confirmButton: 'btn btn-primary me-3',
        cancelButton: 'btn btn-label-secondary'
      },
      buttonsStyling: false
    }).then(function (result) {
      if (result.value) {
        $('#action').val(action);
        document.getElementById('slider-form').submit();
      }
    });
  });

  // validation
  $.validator.setDefaults({
    submitHandler: function (form) {
      return true;
    }
  });
  $('#validation-form').validate({
    rules: {
      name: {
        required: true,
      },
      result_formate_header_id: {
        required: true
      }
    },
    messages: {
      name: {
        required: "Please enter name",
      },
      result_formate_header_id: {
        required: "Please choose one grading scheme"
      }
    },
    errorElement: 'span',
    errorPlacement: function (error, element) {
      error.addClass('invalid-feedback');
      element.closest('.form-group').append(error);
    },
    highlight: function (element, errorClass, validClass) {
      $(element).addClass('is-invalid');
    },
    unhighlight: function (element, errorClass, validClass) {
      $(element).removeClass('is-invalid');
    }
  });

  // Select all input elements with the class 'slider-input'
  const inputs = Array.from(document.querySelectorAll('.slider-input'));

  // Select all Orginal Label elements with the class 'slider-label'
  const OrginalLabels = Array.from(document.querySelectorAll('.slider-label-original'));

  // Select all Label elements with the class 'slider-label'
  const labels = Array.from(document.querySelectorAll('.slider-label'));

  // Extract values from the inputs and convert them to numbers
  const startValues = inputs.map(input => Number(input.value));

  // Create the connect array dynamically
  const connect = Array(startValues.length + 1).fill(true);

  let index;

  const sliderPrimary = document.getElementById('slider-primary'),
        label = document.querySelectorAll('.slider-label'),
        sliderOptions = {
          start: startValues, // Initial positions of handles
          connect: connect, // Sections between handles
          behaviour: 'tap-drag',
          step: 5,
          tooltips: true,
          range: {
            min: 0,
            max: 100
          },
          format: {
            to: function (value) {
                return value.toFixed(0); // Round to integer
            },
            from: function (value) {
                return Number(value);
            }
          },
          pips: {
            mode: 'steps',
            stepped: true,
            density: 5
          },
          direction: isRtl ? 'rtl' : 'ltr'
      };
  // Define label positions (corresponding to the slider's range values)
  var labelPositions = [];
  if (sliderPrimary) {
    noUiSlider.create(sliderPrimary, sliderOptions);
    sliderPrimary.noUiSlider.on('update', function (values, handle) {
      inputs[handle].value = values[handle];
      for(index=0; index<labels.length; index++)
      {
        if(index==0) {
          labels[index].textContent = `${OrginalLabels[0].textContent} (${0} - ${Math.round(values[index])-1})`;
          labelPositions[index] = Math.round(Math.round(values[index])/2);
          document.getElementById('input_mt'+index).value = Math.round(values[index])-1;
        }
        else if(index == labels.length-1) {
          labels[index].textContent = `${OrginalLabels[index].textContent} (${Math.round(values[index-1])} - ${100})`;
          labelPositions[index] = Math.round((Math.round(values[index-1]) + 100)/2)-3;
        }
        else {
          labels[index].textContent = `${OrginalLabels[index].textContent} (${Math.round(values[index-1])} - ${Math.round(values[index])-1})`;
          labelPositions[index] = Math.round((Math.round(values[index-1]) + Math.round(values[index]))/2);
          document.getElementById('input_mt'+index).value = Math.round(values[index])-1;
        }
      }
      positionLabels();
    });
  }
  
  // Position labels above the slider dynamically
  function positionLabels() 
  {
    const sliderRect = sliderPrimary.getBoundingClientRect();
    const handleWidth = sliderPrimary.querySelector('.noUi-handle').offsetWidth;
    label.forEach((lbl, index) => {
        var position = ((labelPositions[index] - sliderPrimary.noUiSlider.options.range.min) /
        (sliderPrimary.noUiSlider.options.range.max -
          sliderPrimary.noUiSlider.options.range.min)) * 100;
          lbl.style.position = 'absolute';
          lbl.style.left = `calc(${position}% - ${handleWidth / 2}px)`;
          lbl.style.transform = 'translateX(-50%)';
    });
  }
});