'use strict';

$(function () {
  $(document).on('click', '.form-open', function() {
    var id = $(this).data('id'),
        title = $(this).data('title'),
        ajaxFormUrl = $(this).data('action');
    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"get",
      url: ajaxFormUrl,
      data:{id:id},
      dataType : "json",
      beforeSend:function(){ 
        $('.modal[data-id="commonModal"] .modal-title').html(title);
        $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled',true);
        $('.modal[data-id="commonModal"] .modal-body').html(modal_ajax_loader);
        $('.modal[data-id="commonModal"] .modal-footer').hide();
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
          $('.modal[data-id="commonModal"] .modal-footer').hide();
          $('.modal[data-id="commonModal"]').modal('show');
          loadDateTimePicker();
        }

      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
  });

  fetchStudentProgess(student_id,course_id);


  $('#student_id').on('change', function(){
    var student_id = $(this).val();
    var section_ids = $('#section_id').val();
    section_ids = section_ids.split(',');
    console.log(section_ids);
    section_id = section_ids[0];
    if (student_id) {
      fetchStudentProgess(student_id, course_id);
    }
  });

  

});

function fetchStudentProgess(student_id, course_id){
  $.ajax({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type:"post",
    url: std_progress_url,
    data:{student_id:student_id,course_id:course_id,section_id:section_id},
    dataType : "json",
    beforeSend:function(){ 
      // loader
    },
    success:function(data){
      if(data.error) {
        toastr.error(data.error);
      } else {
        // load data
        $('#std_progress').html(data.html);
      }

    },
    error: function(XMLHttpRequest, textStatus, errorThrown) {
      toastr.error("Something went wrong! Please try again");
    }
  }); 

  loadSelect2();
}



