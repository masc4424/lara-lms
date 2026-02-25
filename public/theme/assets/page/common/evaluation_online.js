/**
 * Evaluation
 * Author : Avik Basak (Senior Software Engineer)
 */

evaluation = new function() {
  this.saveEvaluation = async function () {
    return new Promise(function(resolve, reject) {
      $.ajax({
        url: $('#validation-form').attr('action'),
        headers: {'X-CSRF-Token': $('meta[name="csrf-token"]').attr('content')},
        type: 'POST',
        data: $("#validation-form").serialize(),
        dataType: 'JSON',
        success: function (data) {
          resolve(data.success);
        },
        error: function(xhr) { //if error occured
          Swal.fire({title: 'Warning!',text: "Error occured.please try again",icon: 'warning',confirmButtonText: 'Ok'})
        },
      })
    })
  }
}

$(document).ready(function() {
  
});

$('.save-evaluation').on('click', function() {
  evaluation.saveEvaluation().then(
    function(value) {
      Swal.fire({title: 'Success!', text: 'You have successfully evaluated marks', className: "swal-back", icon: 'success', confirmButtonText: 'Ok', showConfirmButton: true, showCancelButton: false})
    }
  );
})