'use strict';
$(function () {
  loadSelect2();
	loadDateTimePicker();
	loadDateTimePickerDisablePreviousDay();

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

    var myDropzone = new Dropzone("#dropzone-multi", {
    url: "/upload",
    //autoProcessQueue: false, // Prevents automatic upload
    // Add other Dropzone configurations as needed
    previewTemplate: previewTemplate,
    parallelUploads: 1,
    maxFilesize: 5,
    maxFiles: 1,
    addRemoveLinks: true,
    init: function() {
      this.on("maxfilesexceeded", function(file) {
        this.removeFile(file);
        toastr.error("You can only upload one file.");          
      });
    }
  });
});