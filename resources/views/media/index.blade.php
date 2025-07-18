<!DOCTYPE html>

<?php
$language = Session::get('changed_language'); //or 'english' //set the system language
$rtl = array('ar','he','ur', 'arc', 'az', 'dv', 'ku', 'fa'); //make a list of rtl languages
?>

<html class="no-js" lang="en" @if (in_array($language,$rtl)) dir="rtl" @endif>
<head>
<meta name="csrf-token" content="{{csrf_token()}}">
<link href="{{url('admin/css/media/bootstrap.min.css')}}" rel="stylesheet" id="bootstrap-css">
<link rel="stylesheet" href="{{url('admin/bower_components/font-awesome/css/font-awesome.min.css')}}">
<link rel="stylesheet" href="{{url('admin/css/media/cropper.css')}}">
<link rel="stylesheet" href="{{url('admin/css/media/style.css?v=1.0')}}">
</head>
<body>

<!-- Content -->
<div class="container">
  <div class="row">
    <div class="col-md-9">
      <!-- <h3>Demo:</h3> -->
      <div class="img-container">
        <img id="image" src="{{url('admin/bower_components/ckeditor/samples/img/default.jpg')}}" alt="Picture">
        <div class="frame loader">
            <div class="center">
              <div class="dot-1"></div>
              <div class="dot-2"></div>
              <div class="dot-3"></div>
            </div>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <!-- <h3>Preview:</h3> -->
      <div class="docs-preview clearfix">
        <div class="img-preview preview-lg"></div>
      </div>

      <!-- <h3>Data:</h3> -->
      <div class="docs-data">
        <div class="input-group input-group-sm">
          <span class="input-group-prepend">
            <label class="input-group-text" for="dataWidth">Width</label>
          </span>
          <input type="text" class="form-control" id="dataWidth" placeholder="width">
          <span class="input-group-append">
            <span class="input-group-text">px</span>
          </span>
        </div>
        <div class="input-group input-group-sm">
          <span class="input-group-prepend">
            <label class="input-group-text" for="dataHeight">Height</label>
          </span>
          <input type="text" class="form-control" id="dataHeight" placeholder="height">
          <span class="input-group-append">
            <span class="input-group-text">px</span>
          </span>
        </div>
        <div class="input-group input-group-sm">
          <span class="input-group-prepend">
            <label class="input-group-text" for="dataRotate">Rotate</label>
          </span>
          <input type="text" class="form-control" id="dataRotate" placeholder="rotate">
          <span class="input-group-append">
            <span class="input-group-text">deg</span>
          </span>
        </div>
      </div>
      <div class="docs-buttons">
        <!-- <h3>Toolbar:</h3> -->
        <div class="btn-group">
          <button type="button" class="btn btn-primary" data-method="reset" title="Reset">
            <span class="docs-tooltip" data-toggle="tooltip" data-animation="false" title="Reset">
              <span class="fa fa-refresh"></span>
            </span>
          </button>
          <button type="button" class="btn btn-primary" data-method="setDragMode" data-option="crop" title="Crop">
            <span class="docs-tooltip" data-toggle="tooltip" data-animation="false" title="Crop">
              <span class="fa fa-crop"></span>
            </span>
          </button>
          <button type="button" class="btn btn-primary" data-method="zoom" data-option="0.1" title="Zoom In">
            <span class="docs-tooltip" data-toggle="tooltip" data-animation="false" title="Zoom In">
              <span class="fa fa-search-plus"></span>
            </span>
          </button>
          <button type="button" class="btn btn-primary" data-method="zoom" data-option="-0.1" title="Zoom Out">
            <span class="docs-tooltip" data-toggle="tooltip" data-animation="false" title="Zoom Out">
              <span class="fa fa-search-minus"></span>
            </span>
          </button>
          <button type="button" class="btn btn-primary" data-method="rotate" data-option="-45" title="Rotate Left">
            <span class="docs-tooltip" data-toggle="tooltip" data-animation="false" title="Rotate Left">
              <span class="fa fa-rotate-left"></span>
            </span>
          </button>
          <button type="button" class="btn btn-primary" data-method="rotate" data-option="45" title="Rotate Right">
            <span class="docs-tooltip" data-toggle="tooltip" data-animation="false" title="Rotate Right">
              <span class="fa fa-rotate-right"></span>
            </span>
          </button>
        </div>

        <!-- <div class="btn-group">
          <button type="button" class="btn btn-primary" data-method="crop" title="Crop">
            <span class="docs-tooltip" data-toggle="tooltip" data-animation="false" title="$().cropper("crop")">
              <span class="fa fa-check"></span>
            </span>
          </button>
        </div> -->

        <!-- Show the cropped image in modal -->
        
      </div><!-- /.docs-buttons -->
    </div>
  </div>
  <div class="row">
    <div class="col-md-9">
      <div class="docs-buttons pull-right">
        <div class="btn-group">
          <label class="btn btn-primary btn-upload" for="inputImage" title="Upload image file">
            <input type="file" class="sr-only" id="inputImage" name="file" accept=".jpg,.jpeg,.png,.gif,.bmp,.tiff">
            <span class="docs-tooltip" data-toggle="tooltip" data-animation="false" title="Import image with Blob URLs">
              <span class="fa fa-upload"></span> Browse & Upload
            </span>
          </label>

          <button type="button" class="btn btn-success" data-method="getCroppedCanvas" data-option="{ "maxWidth": 4096, "maxHeight": 4096 }">
            <span class="docs-tooltip" data-toggle="tooltip" data-animation="false" title="$().cropper("getCroppedCanvas", { maxWidth: 4096, maxHeight: 4096 })">
              <span class="fa fa-floppy-o"></span> Save
            </span>
          </button>
        </div>
        <div class="modal fade docs-cropped" id="getCroppedCanvasModal" aria-hidden="true" aria-labelledby="getCroppedCanvasTitle" role="dialog" tabindex="-1">
          <div class="modal-dialog">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="getCroppedCanvasTitle">Cropped</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span>
                </button>
              </div>
              <div class="modal-body"></div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <a class="btn btn-primary" id="download" href="javascript:void(0);" download="cropped.jpg">Download</a>
              </div>
            </div>
          </div>
        </div><!-- /.modal -->
      </div>
    </div>
  </div>
</div>
<!-- Alert -->
<script src="{{url('admin/js/media/bootstrap.min.js')}}"></script>
<script src="{{url('admin/js/media/jquery.min.js')}}"></script>
<script src="{{url('admin/js/media/bootstrap.bundle.min.js')}}"></script>
<script src="{{url('admin/js/media/cropper.js')}}"></script>
<script src="{{url('admin/js/media/cropper.min.js')}}"></script>
<script src="{{url('admin/js/media/common.js')}}"></script>
<script>
var ckeditorUploadUrl = "{{route('ckeditor.upload')}}"; 
var CKEditor = '{{$CKEditor}}';
var CKEditorFuncNum = '{{$CKEditorFuncNum}}';
$(function(){
  $('.img-container img').attr('src',"{{url('admin/bower_components/ckeditor/samples/img/default.jpg')}}");
  $(".img-container img").one("load", function() {
    imageCrop();
  });
});
</script>
</body>
</html>