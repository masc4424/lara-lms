'use strict';

//Datatable
$(function () {

  $(document).on('click','#add_new_section',function(){


    var ajaxFormUrl = $(this).data('action');

    var i = parseInt($('#i').val()) + 1;
    
    $("#add_new_section").prop("disabled",true);
    var urlLike = ajaxFormUrl;
    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"GET",
      url: urlLike,
      data: {i:i},
      dataType : "json",
      success:function(data){
       // $('.newpo_wrapper').append(response);

        if(data.error) {
            toastr.error(data.error);
          } else {
            $('.newpo_wrapper').append(data.html);
            $("#add_new_section").prop("disabled",false);
            $('#i').val(i);
          }
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        console.log(XMLHttpRequest);
      }
    });
  });



  


      $(document).on('click', '.btn_rem_del', function(event){
      event.preventDefault();
      var card = $(this).closest('.card');
      Swal.fire({
        title: 'Are you sure you want to delete ?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes',
        cancelButtonText: 'No',
        customClass: {
          confirmButton: 'btn btn-primary me-3',
          cancelButton: 'btn btn-label-secondary'
        },
        buttonsStyling: false
      }).then(function (result) {
        if (result.value) {
            card.remove();
           // Update the counter
            var counter = 1;  // Starting counter value
            $('.counter-de').each(function() {
                $(this).text(counter++);
            });

            $('#i').val(counter-1);
        }
      });    
     });

    $(document).on('click', '.btn_rem_from_table', function(event) {
    event.preventDefault();
    var co_id = $(this).data('co_id'),
        action = $(this).data('action'),
        card = $(this).closest('.card');
    Swal.fire({
      title: 'Are you sure you want to delete ?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonText: 'Yes',
      cancelButtonText: 'No',
      customClass: {
        confirmButton: 'btn btn-primary me-3',
        cancelButton: 'btn btn-label-secondary'
      },
      buttonsStyling: false
    }).then(function (result) {
      if (result.value) {
        $.ajax({
          headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
          url: action,
          dataType : "json",
          data: {id:co_id,header_code:''},
          type: 'POST',
          success: function(response) {
            if(response.error) {
              toastr.error(response.error);
            } else {
              card.remove();
              // Update the counter
              var counter = 1;  // Starting counter value
              $('.counter-de').each(function() {
                  $(this).text(counter++);
              });

              $('#i').val(counter-1);

              Swal.fire({
                title: response.success,
                text:  response.success_details,
                icon: 'success',
                customClass: {
                  confirmButton: 'btn btn-primary'
                },
                buttonsStyling: false
              }); 
            }
          },
          error: function(XMLHttpRequest, textStatus, errorThrown) {
            toastr.error("Something went wrong! Please try again");
          }
        });
      }
    });    
  });



  $('#validation-form').validate({
    rules: {
      description: {
        required: true,
      }
    },
    messages: {
      question: {
        required: "Please enter description",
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
    },
    submitHandler: function(form){
      var data = $(form).serialize();


//       $("input[name='status[]']").each(function() {
//     var value = $(this).prop('checked') ? 'y' : 'n';
//     //console.log($(this).attr('name') + '=' + value); // This will show the name and value being appended
//     data += '&' + $(this).attr('name') + '=' + value;
// });



      $.ajax({
        url: $(form).attr('action'),
        data: data,
        type: 'POST',
        success: function(response){
          if(response.error){
            toastr.error(response.error);
          }
          else
          {
            Swal.fire({
              title: response.success,
              text: response.success_details,
              icon: 'success',
              customClass: {
                confirmButton: 'btn btn-primary'
              },
              buttonsstyling: false
            }).then(function(){
              if(response.success)
              {
                window.location.href = response.sourse_from_url;
              }
            });
          }
        },
        error: function(XMLHttpRequest, textStatus, errorThrown){
          toastr.error("Something went wrong! Please try again");
        }

      });
      
    }
  });

  // $.validator.setDefaults({
  //   submitHandler: function(form){
  //     //var data = $(form).serialize();
  //     console.log('Form Submitted!');
      
  //   }
  // });

  $(document).on('click','#edit_po_section',function(){
    var selectedValue = $(this).data('degree_type_id');
    var ajaxFormUrl = $(this).data('action');

    var i = parseInt($('#i').val()) + 1;
    $('#i').val(i);
    $("#rem_qua").prop("disabled",false);
    var urlLike = ajaxFormUrl;
    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"GET",
      url: urlLike,
      data: {i:i},
      success:function(response){
        $('.newpo_wrapper').append(response);
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        console.log(XMLHttpRequest);
      }
    });
  });

});