//Datatable
window.onload = (function () {
  loadSelect2();
  var dt_ajax_table = '.datatables-ajax';
  if ($(dt_ajax_table).length>0) {
    var page = $('.card-datatable').data('page'),
        ajaxUrl = $('.card-datatable').data('ajax-url');
    var config = {
      url: ajaxUrl,
      language: {
        searchPlaceholder: "Search "+page.toLowerCase()+" here",
      },
      columns: [
        {data: 'action', name: 'action', width: '1%', orderable: false, searchable: false, className: "text-center"},
        {data: 'schedule_title', name: 'schedule_title', width: '20%'},
        {data: 'course_name', name: 'course_name', width: '20%'},
        {data: 'course_code', name: 'course_code', width: '20%'},
        {data: 'foil_number', name: 'foil_number', width: '10%'},
        {data: 'evaluator', name: 'evaluator', width: '20%'},
        {data: 'scrutinizer', name: 'scrutinizer', width: '20%'},
        {data: 'head_examiner', name: 'head_examiner', width: '30%'},
      ],
      columnDefs: [
      ],
      order: [],
      select: {
        style: 'multi',
        selector: 'td:first-child .dt-checkboxes'
      }
    };   
    loadDT(dt_ajax_table, config);
  }

  $(document).on('click', '#search', function() {
    config.data = {
      examination_schedule_id: $('#examination_schedule_id').val(),
      mst_courses_id: $('#mst_courses_id').val(),
      course_code: $('#course_code').val(),
      evaluator: $('#evaluator').val(),
      scrutinizer: $('#scrutinizer').val(),
      head_examiner: $('#head_examiner').val(),
      user_id: $('#user_id').val(),
      datatable: true
    };
    loadDT(dt_ajax_table, config);
  });

  // on key up from input field
  $('input.dt-input').on('keyup', function () {
    filterColumn($(this).attr('data-column'), $(this).val());
  });

  // Filter form control to default size
  // ? setTimeout used for multilingual table initialization
  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 500);

  // Get Form
  $(document).on('click', '.form-open', function() {
    var title = $(this).data('title'),
        ajaxFormUrl = $(this).data('action');
        type = $(this).data('type');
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
          loadModalSelect2();
          loadDT(dt_ajax_table, config);
        }
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
  })

  $(document).on('submit', '.modal[data-id="commonModal"] form', function(e) {
    e.preventDefault();
    var form = $(this),
        url = form.attr('action'),
        formData = form.serialize();

    $.ajax({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
        type: "post",
        url: url,
        data: formData,
        dataType: "json",
        beforeSend: function() {
            form.find('button[type="submit"]').prop('disabled', true);
        },
        success: function(response) {
            if(response.status) {
                toastr.success(response.success);
                if(response.redirect_url) {
                    window.location.href = response.redirect_url;
                }
            } else {
                toastr.error(response.message || "Something went wrong");
            }
        },
        error: function(xhr) {
            if(xhr.responseJSON && xhr.responseJSON.errors) {
                $.each(xhr.responseJSON.errors, function(key, val) {
                    toastr.error(val[0]);
                });
            } else {
                toastr.error("Something went wrong! Please try again");
            }
        },
        complete: function() {
            form.find('button[type="submit"]').prop('disabled', false);
        }
    });
  });

});