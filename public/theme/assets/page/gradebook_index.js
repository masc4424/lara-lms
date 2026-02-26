'use strict';

$(function () {
  if(term_id != ''){
    $('#term_id').change();
  }
  // Filter form control to default size
  // ? setTimeout used for multilingual table initialization
  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 300);

  loadSelect2();

  $.validator.setDefaults({
    submitHandler: function(form){
      var data = $(form).serialize();
      window.location.href = $(form).attr('action')+'?'+data;
    }
  });
  $('#validation-form').validate({
    rules: {
      program_id: {
        required: true,
      },
      term_id: {
        required: true,
      },
    },
    messages: {
      program_id: {
        required: "Please select a program",
      },
      term_id: {
        required: "Please select a term",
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

  if($('#program_id').val()) {
    $('#program_id').change()
  } else if($('#term_id').val()) {
    $('#term_id').change()
  }

  $('#gd_is_percentage').on('click', function(e) {
    var is_percentage = $(this).is(':checked') ? 1 : 0;
    var baseUrl = $(this).data('url');
    var urlParams = new URLSearchParams(window.location.search);
    
    urlParams.set('percent', is_percentage ? 'yes' : 'no');
    
    // Preserve existing parameters if they're in the URL
    // If not in URL, get from select elements
    if (!urlParams.has('term_id')) {
      var term_id = $('#term_id').val();
      if (term_id) urlParams.set('term_id', term_id);
    }
    
    if (!urlParams.has('university_program_id')) {
      var university_program_id = $('#university_program_id').val();
      if (university_program_id) urlParams.set('university_program_id', university_program_id);
    }
    
    if (!urlParams.has('course_id')) {
      var course_id = $('#course_id').val();
      if (course_id) urlParams.set('course_id', course_id);
    }
    
    window.location.href = baseUrl + '?' + urlParams.toString();
  });


  $(document).on('click', '.side_modal_open', function() {
    //var title = $(this).data('title'),
    var ajaxFormUrl = $(this).data('action');
    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"get",
      url: ajaxFormUrl,
      dataType : "json",
      beforeSend:function(){         
        $('.side_modal[data-id="common_sideModal"]').offcanvas('show');
      },
      success:function(data){
        if(data.error) {
          toastr.error(data.error);
          $('.side_modal[data-id="common_sideModal"]').offcanvas('hide');
        } else {
          $('.side_modal[data-id="common_sideModal"] .side_modal_body').html(data.html);
          $('.side_modal[data-id="common_sideModal"]').offcanvas('show');          
        }
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
  });


  var dt_basic_table = $('#studentTable'),
    dt_basic;

  // DataTable with buttons
  // --------------------------------------------------------------------

  if (dt_basic_table.length) {
    dt_basic = dt_basic_table.DataTable({
      order: [[1, 'desc']],
      dom: '<"card-header flex-column flex-md-row"<"head-label text-center"><"dt-action-buttons text-end pt-3 pt-md-0"B>><"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 d-flex justify-content-center justify-content-md-end"f>>t<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
      displayLength: 10,
      lengthMenu: [10, 25, 50, 75, 100, 200],
      language: {
        searchPlaceholder: "Search here",
      },
      searching: false,
      buttons: [
        {
          extend: 'collection',
          className: 'btn btn-label-primary dropdown-toggle',
          text: '<i class="ti ti-file-export me-sm-1"></i> <span class="d-none d-sm-inline-block">Export</span>',
          buttons: [
            {
              extend: 'csv',
              text: '<i class="ti ti-file-text me-1" ></i>Csv',
              className: 'dropdown-item',
              exportOptions: {
                columns: columns,
                // prevent avatar to be display
              }
            },
            {
              extend: 'excel',
              text: '<i class="ti ti-file-spreadsheet me-1"></i>Excel',
              className: 'dropdown-item',
              exportOptions: {
                columns: columns,
                // prevent avatar to be display                
              }
            },
            {
              extend: 'pdf',
              text: '<i class="ti ti-file-description me-1"></i>Pdf',
              className: 'dropdown-item',
              orientation:'landscape',
              exportOptions: {
                columns: columns,
                // prevent avatar to be display
              }
            },
          ]
        },
      ],
    });
    //$('div.head-label').html('<h5 class="card-title mb-0">'+title+'</h5>');
  };

  $(document).on('change', '.filter_multi, .filter_data', function () {
    let $this = $(this);
    let nextId = $this.data('next-id');

    if (!$this.val()) {
        while (nextId) {
            let $next = $('#' + nextId);
            $next.val(null).trigger('change');
            $next.empty().append('<option value="">Select</option>');
            nextId = $next.data('next-id');
        }
    }
  });
});