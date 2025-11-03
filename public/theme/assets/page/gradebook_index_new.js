'use strict';

window.onload = (function () {

  var dt_ajax_table3 = '.datatables-ajax-3';
  var dt_ajax_table4 = '.datatables-ajax-4';

  if (dt_ajax_table3.length) {
    var config3 = {
        url: ajaxUrl,
        language: {
          searchPlaceholder: "Search "+page.toLowerCase()+" here",
        },
        columns: [
          {data: 'course_student_grade_id', name: 'course_student_grade_id', width: '5%'},
          {data: 'full_name', name: 'full_name', width: '20%'},
          {data: 'email', name: 'email', width: '20%'},
          {data: 'actual_get_score', name: 'actual_get_score', width: '20%'},
          {data: 'credit_score', name: 'credit_score', width: '20%'},
          {data: 'name', name: 'name', width: '20%'},
        ],
        columnDefs  : [
          {
            // For Checkboxes
            targets: 0,
            searchable: false,
            orderable: false,
            render: function (data, type, full, meta) {
              return '<input type="checkbox" class="dt-checkboxes form-check-input" name="gc_marking_scheme_mst_course_id[]" value="'+full.course_student_grade_id+'" data-tab="#navs-justified-home1">';
            },
            checkboxes: {
              selectRow: false,
              selectAllRender: '<input type="checkbox" class="form-check-input" data-tab="#navs-justified-home1">'
            }
          },
          { 
            targets: 2, 
            orderable:  false,
          }
        ],
        order: [],
        select: {
          style: 'multi',
          selector: 'td:first-child .dt-checkboxes'
        },
    };

    var config4 = {
        url: ajaxUrl2,
        language: {
          searchPlaceholder: "Search "+page.toLowerCase()+" here",
        },
        columns: [
          {data: 'course_student_grade_id', name: 'course_student_grade_id', width: '5%'},
          {data: 'full_name', name: 'full_name', width: '20%'},
          {data: 'email', name: 'email', width: '20%'},
          {data: 'actual_get_score', name: 'actual_get_score', width: '20%'},
          {data: 'credit_score', name: 'credit_score', width: '20%'},
          {data: 'name', name: 'name', width: '20%'},
        ],
        columnDefs  : [
          {
            // For Checkboxes
            targets: 0,
            searchable: false,
            orderable: false,
            render: function (data, type, full, meta) {
              return '<input type="checkbox" class="dt-checkboxes form-check-input" name="course_student_grade_id[]" value="'+full.course_student_grade_id+'" data-tab="#navs-justified-profile1">';
            },
            checkboxes: {
              selectRow: false,
              selectAllRender: '<input type="checkbox" class="form-check-input" data-tab="#navs-justified-profile1">'
            }
          },
          { 
            targets: 2, 
            orderable:  false,
          }
        ],
        order: [],
        select: {
          style: 'multi',
          selector: 'td:first-child .dt-checkboxes'
        },
    };


    /*if(tab_name == 'provisional')
    {
      loadDT(dt_ajax_table3, config3);
    }
    else
    {
      loadDT(dt_ajax_table4, config4);
    }
      */

  }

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



  $(document).on('click', '#get_students', function() {
    var $button = $(this);
    $button.prop('disabled', false);
    if($('#course_id').val()){

    var activeTab = $('button[data-bs-toggle="tab"].active');
    if (activeTab.length > 0) {
      var table = activeTab.data('table');
    }
    //console.log(table);
    if(table == 3) {
       config3.data = {
        university_program_id : $('#university_program_id').val(),
        term_id : $('#term_id').val(),
        course_id : $('#course_id').val(),
        datatable:true,
        assigned:true
      };
      loadDT(dt_ajax_table3, config3);
    } else if(table == 4){
       config4.data = {
        university_program_id : $('#university_program_id').val(),
        term_id : $('#term_id').val(),
        course_id : $('#course_id').val(),
        datatable:true,
        assigned:true
      };
      loadDT(dt_ajax_table4, config4);
    }
  }

   
  
  });


  $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
    var table = $(e.target).data("table")
    if(table == 3) {
       config3.data = {
        university_program_id : $('#university_program_id').val(),
        term_id : $('#term_id').val(),
        course_id : $('#course_id').val(),
        datatable:true,
        assigned:true
      };
      loadDT(dt_ajax_table3, config3);
    } else if(table == 4){
       config4.data = {
        university_program_id : $('#university_program_id').val(),
        term_id : $('#term_id').val(),
        course_id : $('#course_id').val(),
        datatable:true,
        assigned:true
      };
      loadDT(dt_ajax_table4, config4);
    }

    

  });


});