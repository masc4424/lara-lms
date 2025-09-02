loadSelect2();

$(document).on('click', '.form-open', function() {
  var title = $(this).data('title'),
      ajaxFormUrl = $(this).data('action');
      console.log(ajaxFormUrl);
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
        //$('.modal[data-id="commonModal"] form').attr('id','stfFrm');
        $('.modal[data-id="commonModal"] form').attr('action',data.action);
        $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled',false);
        $('.modal[data-id="commonModal"] .modal-body').html(data.html);
        $('.modal[data-id="commonModal"]').modal('show');
        loadModalSelect2();
        loadDatePicker();
      }

    },
    error: function(XMLHttpRequest, textStatus, errorThrown) {
      toastr.error("Something went wrong! Please try again");
    }
  });   
});

$(document).on('submit', '.modal[data-id="commonModal"] form', function(e){
  e.preventDefault(); // stop normal submit
  var form = $(this);

  $.ajax({
    url: form.attr('action'),
    type: 'POST',
    data: form.serialize(),
    success: function(response){
      $('.modal[data-id="commonModal"]').modal('hide');

      if(response.status === 'true' || response.status === true){
        Swal.fire({
          title: response.success,
          icon: 'success',
          customClass: { confirmButton: 'btn btn-primary' },
          buttonsStyling: false
        }).then(function() {
          window.location.href = response.redirect_url;
        });
      } else {
        toastr.error(response.message || "Something went wrong!");
      }
    },
    error: function(){
      toastr.error("Something went wrong! Please try again");
    }
  });
});

// $.validator.setDefaults({
//   submitHandler: function(form){
//     var data = $(form).serialize();
//     $.ajax({
//       url: $(form).attr('action'),
//       data: data,
//       type: 'POST',
//       success: function(response) {
//         $('.modal[data-id="commonModal"]').modal('hide');
//         if(response.error) {
//           toastr.error(response.error);
//         } else {
//           //loadDT(dt_ajax_table, config);
//           Swal.fire({
//             title: response.success,
//             text:  response.success_details,
//             icon: 'success',
//             customClass: {
//               confirmButton: 'btn btn-primary'
//             },
//             buttonsStyling: false
//           }).then(function() {
//             if(response.success)
//             {
//               window.location = response.redirect_url;
//             }
            
//           });
//         }
         
//       },
//       error: function(XMLHttpRequest, textStatus, errorThrown) {
//         toastr.error("Something went wrong! Please try again");
//       }
//     });
//   }
// });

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
})