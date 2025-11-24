'use strict';
loadSelect2();
//Datatable
window.onload = (function () {
  loadDateTimePickerDisablePreviousDay();
  loadDateTimePicker();
  loadDatePicker();

  var dt_ajax_table = '.datatables-ajax';

    if ($(dt_ajax_table).length > 0) {

      var page = $('.card-datatable').data('page'),
          ajaxUrl = $('.card-datatable').data('ajax-url');

      var config = {
          ajax: ajaxUrl,
          language: {
              searchPlaceholder: "Search classes here",
          },
          columns: [
              { data: 'class_name', name: 'class_name', width: '20%' },
              { data: 'status', name: 'status', width: '8%' },
              { data: 'class_type', name: 'class_type', width: '8%' },
              { data: 'program', name: 'program', width: '20%' },
              { data: 'schedule', name: 'schedule', width: '15%' },
              { data: 'time', name: 'time', width: '30%' },
              { data: 'action', name: 'action', width: '20%', orderable: false, searchable: false, className: "text-center" }
          ],
          columnDefs: [
              // {
              //     targets: 0,
              //     searchable: false,
              //     orderable: false,
              //     render: function (data, type, full, meta) {
              //         return '<input type="checkbox" class="dt-checkboxes form-check-input" name="id[]" data-tab="#navs-justified-profile" value="' + data + '">';
              //     },
              //     checkboxes: {
              //         selectRow: false,
              //         selectAllRender: '<input type="checkbox" class="form-check-input" data-tab="#navs-justified-profile">'
              //     }
              // }

              // {
              //   targets: 1,
              //   render: function(data, type, row, meta) {
              //     let btnClass = '';
              
              //     if (data === 'Started') {
              //         btnClass = 'btn-label-danger';
              //     } else if (data === 'Upcoming') {
              //         btnClass = 'btn-label-warning';
              //     } else if (data === 'About to start') {
              //       btnClass = 'btn-label-danger';
              //     }
              
              //     return `<button class="btn btn-sm ${btnClass}">${data}</button>`;
              //   }
              // }
          ],
          
          // order: [[5, 'asc']],
          ordering: false,
          // select: {
          //     style: 'multi',
          //     selector: 'td:first-child .dt-checkboxes'
          // }
      };

      loadDT(dt_ajax_table, config);
    }

    // Get Form
  $(document).on('click', '.form-open', function() {
    var title = $(this).data('title'),
        ajaxFormUrl = $(this).data('action');
    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"get",
      url: ajaxFormUrl,
      dataType : "json",
      beforeSend:function(){ 
        $('.modal[data-id="commonModal"] .modal-title').html(title);
        // $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled',true);
        $('.modal[data-id="commonModal"] .modal-footer button').hide();
        $('.modal[data-id="commonModal"] .modal-footer button.okay-button').show();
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
        }

      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
  });

  $(document).on('click','#filter', function(){
    var course_code = $('#course_code').val();
    var course_name = $('#course_name').val();
    var university_program_id = $('#university_program_id').val();
    var program_id = $('#program_id').val();
    var course_id = $('#course_id').val();

    config.data = {
      course_code: course_code,
      course_name: course_name,
      university_program_id: university_program_id,
      program_id: program_id,
      course_id: course_id,
      datatable:true
    };
    loadDT(dt_ajax_table, config);

  });

  $('#program_id').on('change',function(){

    $('#course_id').empty();
    $('#course_id').append('<option value="">Select Course</option>');

    var program_id = $('#program_id').val();
    var university_program_id = $('#university_program_id').val();
    var urlLike = $('#program_id').data('action');
    if(program_id)
    {

      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type:"GET",

        url: urlLike,
        data: {program_id : program_id,university_program_id:university_program_id},
        success:function(data){   
       
          $.each(data, function(id, returdata) {
            $('#course_id').append('<option value="'+returdata['course_id']+'">'+returdata['course_name']+'</option>');
          });
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          console.log(XMLHttpRequest);
        }
      });

    }

  });
  
  $('#university_program_id').on('change',function(){

    $('#program_id').empty();
    $('#program_id').append('<option value="">Select Semester</option>');

    var university_program_id = $('#university_program_id').val();
    var urlLike = $('#university_program_id').data('action');
    if(university_program_id)
    {
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type:"POST",
        dataType : "json",
        url: urlLike,
        data: {university_program_id : university_program_id},
        success:function(data){   
       
          $.each(data, function(id, returndata) {
            $('#program_id').append('<option value="'+ returndata['program_id'] +'">'+ returndata['title'] +'</option>');
          });
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          console.log(XMLHttpRequest);
        }
      });

    }

  });

  $('#course_id').on('change',function(){

    $('#teacher').empty();
    $('#teacher').append('<option value="">Select Teacher</option>');

    var course_id = $('#course_id').val();
    var urlLike = $('#course_id').data('action');
    if(course_id)
    {
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type:"POST",
        dataType : "json",
        url: urlLike,
        data: {course_id : course_id},
        success:function(data){   
       
          $.each(data, function(id, returndata) {
            $('#teacher').append('<option value="'+ returndata['teacher'] +'">'+ returndata['title'] +'</option>');
          });
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          console.log(XMLHttpRequest);
        }
      });

    }

  });

  // function fetchEvents(info, successCallback) {
  //   var teacher = $('#teacher').val();
  //   var course_id = $('#course_id').val();
  //   $.ajax({
  //     headers: {
  //       'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
  //     },
  //     url: APP_URL+'/student/routine/fetch-events',
  //     type:"get",
  //     data:{teacher:teacher,course:course_id},
  //     dataType : "json",
  //     success: function (result) {
  //       var calendars = selectedCalendars();
  //       calendars.includes("holiday")?$(".fc-day-holiday").addClass("fc-holiday"):$(".fc-day-holiday").removeClass("fc-holiday");
        
  //       var selectedEvents = result.events.filter(function (event) {
  //         return calendars.includes(event.extendedProps.calendar.toLowerCase());
  //       });
  //       successCallback(selectedEvents);

  //     },
  //     error: function (error) {
  //       console.log(error);
  //     }
  //   });

  // }


  $(document).on('click', '#search', function() {
    config.data = {
      //term_id: $('#term_id_1').val(),
      course_id : $('#course_id').val(),
      teacher_id : $('#teacher').val(),
      start_on : $('#start_on').val(),

      end_at : $('#end_at').val(),
      type : $('#type').val(),      
      datatable:true
    };
    loadDT(dt_ajax_table, config);
  });

  $(document).on('click', '#joinZoom', function() {
    let routineId = $(this).data('routine_id');

    $.ajax({
        url: getMeetingDetails,
        type: "GET",
        data: { routine_id: routineId },
        success: function(response) {
            console.log("Meeting details stored in session");
            window.open(zoomPage, "_blank");
            setTimeout(function() {
              $.ajax({
                  url: clearZoomSession,
                  type: "GET",
                  success: function() {
                      console.log("Zoom session cleared");
                  }
              });
          }, 2 * 60 * 1000);
        },
        error: function(error) {
            console.log("Error:", error.responseJSON);
        }
    });
  });
});