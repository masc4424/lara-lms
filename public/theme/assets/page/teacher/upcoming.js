'use strict';

//Datatable
window.onload = (function () {
  // loadDateTimePickerDisablePreviousDay();
  // loadDateTimePicker();
  loadDatePicker();
  loadSelect2();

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
              { data: 'program', name: 'program', width: '15%' },
              { data: 'schedule', name: 'schedule', width: '15%' },
              { data: 'time', name: 'time', width: '30%' },
              { data: 'action', name: 'action', width: '25%', orderable: false, searchable: false, className: "text-center" }
          ],
          columnDefs: [
              
          ],
<<<<<<< HEAD
          ordering: false,
          // order: [[5, 'asc']],
=======
          
          // order: [[5, 'asc']],
          ordering: false,
>>>>>>> 0fd4558f82df83210d603fb37c9f4fa3853d2324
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

  $(document).on('click', '#search', function() {
    config.data = {
      term_id: $('#term_id_1').val(),
      course_id : $('#course_id').val(),
      section_id : $('#section_id').val(),
      start_on : $('#start_on').val(),

      end_at : $('#end_at').val(),
      type : $('#type').val(),      
      datatable:true
    };
    loadDT(dt_ajax_table, config);
  });


  $(document).on('click', '#joinMeetingzoom', function() {
    let routineId = $(this).data('routine_id');
    var zoomJoinUrl = zoomfstJoin.replace(':routine_id', routineId);
    let $this = $(this);
    $this.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Joining...');

    $.ajax({
        url: zoomJoinUrl,
        type: "GET",
        success: function(response) {
          $this.prop('disabled', false).html('Join');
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
          console.log("Error creating Zoom meeting:", error.responseJSON);
        }
    });
  });
});