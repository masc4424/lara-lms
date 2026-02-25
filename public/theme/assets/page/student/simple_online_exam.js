'use strict';
loadSelect2();
var examination_id = null;
var exam_type = null;
var exam_status = null;

window.onload = (function () {
  var dt_ajax_table = '.datatables-ajax',
      page = $('.card-datatable').data('page'),
      ajaxUrl = $('.card-datatable').data('ajax-url');
  
  if (dt_ajax_table.length) {
    var config = {
      url: ajaxUrl,
      language: {
        searchPlaceholder: "Search "+page.toLowerCase()+" here",
      },
      columns: [
        {data: 'examination_id', width: '5%'},
        {data: 'exam_name', name: 'exam_name', width: '20%'},
        {data: 'exam_scheduled_status', name: 'exam_scheduled_status'},
        {data: 'exam_type', name: 'exam_type'},
        {data: 'schedule', name: 'schedule', width: '20%'},
        {data: 'duration', name: 'duration', width: '20%'},
        {data: 'total_marks', name: 'total_marks', width: '20%'},
        
        {data: 'action', name: 'action', width: '25%', orderable: false, searchable: false, className: "text-center"}
      ],
      columnDefs  : [
        {
          targets: 0,
          searchable: false,
          orderable: false,
          visible:false,
          render: function (data, type, full, meta) {
            return '<input type="checkbox" class="dt-checkboxes form-check-input" name="user_id[]" value="'+full.id+'">';
          },
          checkboxes: {
            selectRow: true,
            selectAllRender: '<input type="checkbox" class="form-check-input">'
          }
        },
        {
          targets: 1, // index of the exam_name column in the columns array (zero-based index)
          render: function(data, type, full, meta) {
            // Adjust the length of characters to truncate to
            var truncatedString = data.length > 50 ? data.substr(0, 50) + '...' : data;
            return '<span title="' + data + '">' + truncatedString + '</span>';
          }
        },
        {
          targets: 2,
          render: function (data, type, full, meta) {
            var $status_number = full['exam_scheduled_status'];
            var $status = {
              'completed': { title: 'Completed', class: ' bg-label-success pt-2 pb-2' },
              'upcoming': { title: 'Upcoming', class: ' bg-label-primary pt-2 pb-2' },
              'expired': { title: 'Expired', class: ' bg-label-danger pt-2 pb-2' },
              'yet_to_start': { title: 'Yet to start', class: ' bg-label-warning pt-2 pb-2' },
              'resume_exam': { title: 'Resumed Exam', class: ' bg-label-warning pt-2 pb-2' },
            };
            if (typeof $status[$status_number] === 'undefined') {
              return data;
            }
            return (
              '<span class="badge ' + $status[$status_number].class + '">' + $status[$status_number].title + '</span>'
            );
          }
        },
        { 
          targets: 4 , 
          orderable:  false,
        }
      ],
      order: [],
      select: {
        style: 'multi',
        selector: 'td:first-child .dt-checkboxes'
      }
    };
    loadDT(dt_ajax_table, config);
  }  

  //==============================================//

  // Change Status
  $(document).on('click', '.change-status', function() {
    var id = $(this).data('id'),
        status = $(this).data('inverse-status'),
        ajaxUpdateStatusUrl = $(this).data('action');
    if(id && status)
    {
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type:"post",
        url: ajaxUpdateStatusUrl,
        dataType : "json",
        data: {id:id,status:status},
        success:function(response){
          if(response.error) {
            toastr.error(response.error);
          } else { 
            toastr.success(response.success);
            loadDT(dt_ajax_table, config);
          }
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
        }
      });
    }   
  })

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


  $(document).on('click','#filter', function(){
    examination_id = $('#exam_id').find(":selected").val();
    exam_type = $('#exam_type').find(":selected").val();
    exam_status = $('#exam_status').find(":selected").val();
    // program_id = $('#program_id').find(":selected").val();
    // university_program_id = $('#university_program_id').find(":selected").val();
    // course_id = $('#course_id').find(":selected").val();

    config.data = {
      examination_id: examination_id,
      exam_type: exam_type,
      exam_status:exam_status,
      // university_program_id:university_program_id,
      // program_id:program_id,
      // course_id:course_id,
      datatable:true
    };
    loadDT(dt_ajax_table, config);

  });
  

});