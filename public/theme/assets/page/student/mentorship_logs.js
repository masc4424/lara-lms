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

$(document).on('click', '.side_modal_open', function() {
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

$(document).on("click", ".rate-star", function () {
  let value = $(this).data("value");
  $("#ratingValue").val(value);

  // Reset and highlight stars
  $(".rate-star").removeClass("text-warning");
  $(".rate-star").each(function (i) {
    if (i < value) {
      $(this).addClass("text-warning");
    }
  });
});

$(document).on("click", ".tag-btn", function () {
  $(".tag-btn").removeClass("active");
  $(this).addClass("active");
  $("#reasonEsc").val($(this).data("value"));
});

$(document).on("click", ".side_modal_open", function () {
  let dirId = $(this).data("id");
  $("#mentor_diractory_id").val(dirId);
});

$('#validation-form').validate({
  rules: {
    change_mentor_reason: {
      required: true,
    },
  },
  messages: {
    change_mentor_reason: {
      required: "Please enter a reason for change",
    },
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