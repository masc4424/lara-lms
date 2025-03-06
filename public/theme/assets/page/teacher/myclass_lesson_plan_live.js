// Side Modal //
'use strict';

$(function () {
  $(document).on('click', '.my_class_first_modal', function() {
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
        $('.modal[data-id="myclassfirstmodal"] .modal-title').html(title);
        $('.modal[data-id="myclassfirstmodal"] .modal-footer button[type="submit"]').prop('disabled',true);
        $('.modal[data-id="myclassfirstmodal"] .modal-body').html(modal_ajax_loader);
        $('.modal[data-id="myclassfirstmodal"]').modal('show');
      },
      success:function(data){
        if(data.error) {
          toastr.error(data.error);
          $('.modal[data-id="myclassfirstmodal"]').modal('hide');
        } else {
          $('.modal[data-id="myclassfirstmodal"] form').attr('action',data.action)
          $('.modal[data-id="myclassfirstmodal"] .modal-footer button[type="submit"]').prop('disabled',false);
          $('.modal[data-id="myclassfirstmodal"] .modal-body').html(data.html);
          $('.modal[data-id="myclassfirstmodal"]').modal('show');
          loadModalSelect2();
        }

      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
  })
  $(document).on('click', '.response_first_modal', function() {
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
        $('.modal[data-id="responsefirstmodal"] .modal-title').html(title);
        $('.modal[data-id="responsefirstmodal"] .modal-footer button[type="submit"]').prop('disabled',true);
        $('.modal[data-id="responsefirstmodal"] .modal-body').html(modal_ajax_loader);
        $('.modal[data-id="responsefirstmodal"]').modal('show');
      },
      success:function(data){
        if(data.error) {
          toastr.error(data.error);
          $('.modal[data-id="responsefirstmodal"]').modal('hide');
        } else {
          $('.modal[data-id="responsefirstmodal"] form').attr('action',data.action)
          $('.modal[data-id="responsefirstmodal"] .modal-footer button[type="submit"]').prop('disabled',false);
          $('.modal[data-id="responsefirstmodal"] .modal-body').html(data.html);
          $('.modal[data-id="responsefirstmodal"]').modal('show');
          loadModalSelect2();
        }

      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
  })
  $(document).on('click', '.incompletemodal', function() {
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
        $('.modal[data-id="incompletemodal"] .modal-title').html(title);
        $('.modal[data-id="incompletemodal"] .modal-footer button[type="submit"]').prop('disabled',true);
        $('.modal[data-id="incompletemodal"] .modal-body').html(modal_ajax_loader);
        $('.modal[data-id="incompletemodal"]').modal('show');
      },
      success:function(data){
        if(data.error) {
          toastr.error(data.error);
          $('.modal[data-id="incompletemodal"]').modal('hide');
        } else {
          $('.modal[data-id="incompletemodal"] form').attr('action',data.action)
          $('.modal[data-id="incompletemodal"] .modal-footer button[type="submit"]').prop('disabled',false);
          $('.modal[data-id="incompletemodal"] .modal-body').html(data.html);
          $('.modal[data-id="incompletemodal"]').modal('show');
          loadModalSelect2();
        }

      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
  })

});