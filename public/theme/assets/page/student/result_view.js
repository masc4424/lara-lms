'use strict';

//Datatable
$(function () {
  const previewTemplate = `<div class="dz-preview dz-file-preview">
    <div class="dz-details">
      <div class="dz-thumbnail">
        <img data-dz-thumbnail>
        <span class="dz-nopreview">No preview</span>
        <div class="dz-success-mark"></div>
        <div class="dz-error-mark"></div>
        <div class="dz-error-message"><span data-dz-errormessage></span></div>
        <div class="progress">
          <div class="progress-bar progress-bar-primary" role="progressbar" aria-valuemin="0" aria-valuemax="100" data-dz-uploadprogress></div>
        </div>
      </div>
      <div class="dz-filename" data-dz-name></div>
      <div class="dz-size" data-dz-size></div>
    </div>
  </div>`;

  // Function to initialize dropzone
  function initializeDropzone(element) {
    return new Dropzone(element, {
      url: "/upload",
      previewTemplate: previewTemplate,
      parallelUploads: 1,
      maxFilesize: 5,
      maxFiles: 5,
      addRemoveLinks: true,
      init: function() {
        this.on("maxfilesexceeded", function(file) {
          this.removeFile(file);
          toastr.error("You can only upload 5 files.");          
        });
      }
    });
  }

  // Initialize the first dropzone
  var myDropzone = initializeDropzone("#dropzone-multi-1");

  // Add More
  $('#add_qua').click(function () {
    let i = parseInt($('#i').val()) + 1;
    $('#i').val(i);
    $("#rem_qua").prop("disabled", false);

    $.ajax({
      url: getResultViewRow,
      type: 'POST',
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      data: {
        i: i
      },
      success: function (response) {
        $('#dynamic_table tbody').append(response);
        
        // Initialize dropzone for the newly added row
        initializeDropzone("#dropzone-multi-" + i);
      },
      error: function (xhr) {
        console.error(xhr.responseText);
      }
    });
  });

  // Remove last
  $('#rem_qua').click(function () {
    let rowCount = $('#dynamic_table tbody tr').length;
    if (rowCount > 1) {
      // Get the dropzone instance and destroy it before removing the row
      let lastRowIndex = parseInt($('#i').val());
      let dropzoneElement = document.querySelector("#dropzone-multi-" + lastRowIndex);
      if (dropzoneElement && dropzoneElement.dropzone) {
        dropzoneElement.dropzone.destroy();
      }
      
      $('#dynamic_table tbody tr:last').remove();
      let i = parseInt($('#i').val()) - 1;
      $('#i').val(i);
      if (i == 1) {
        $("#rem_qua").prop("disabled", true);
      }
    }
  });
});