<!DOCTYPE html>
<html lang="en">
  <head>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <link rel="stylesheet" href="{{url('admin/bower_components/bootstrap/dist/css/bootstrap.min.css')}}"> <!-- Bootstrap 3.3.7 -->
    <link rel="stylesheet" href="{{url('admin/css/jquery-ui.css')}}">
    <link rel="stylesheet" href="{{ url('admin/css/select2.min.css') }}"> <!-- Font Awesome -->
    <link rel="stylesheet" href="{{url('admin/bower_components/font-awesome/css/font-awesome.min.css')}}">
    <link rel="stylesheet" href="{{url('admin/dist/css/AdminLTE.min.css')}}">
    <link rel="stylesheet" href="{{url('css/toggle.css')}}">
    <link rel="stylesheet" href="{{url('css/component.css')}}">
    <link rel="stylesheet" href="{{ url('admin/css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/custom-style.css') }}"/>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
    <link rel="stylesheet" href="{{ url('admin/custom_adm/custom.css') }}" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
      .alert { padding: 10px; }
    </style>
  </head>
  <body>
      @include('admin.message')
      <div class="row">
        <div class="col-md-12">
          <h4>{{$course->title}} > {{$breadcrumb}}</h4>
          @if($type == 'all')
          <div class="box box-dashed">
            <div class="box-header no-border text-center">
              <label for="exampleInputDetails">Choose any type of content you want to create under <span id="structureName"></span> </label>
            </div>
            <div class="box-body text-center">
              <ul class="course-content-type d-inline-flex">
                @foreach($media_types as $media_type)
                <li>
                  <a href="{{route('coursestructure.add_content',[$media_type->code,$structure->course_structure_id])}}">
                    <div><i class="fa {{$media_type->icon}}"></i></div>
                    <label>{{$media_type->name}}</label>
                  </a>
                </li>          
                @endforeach
              </ul>
            </div>
          </div>
          @else 
          <div class="form-group">
            <form id="storeContent" action="{{route('coursestructure.store_content',$course->id)}}" method="post" enctype="multipart/form-data">
              {{ csrf_field() }}
              <input type="hidden" name="course_structure_id" value="{{$structure->course_structure_id }}"/>
              <input type="hidden" name="media_type_id" value="{{$media_types->media_type_id}}"/>
              @if(isset($course_structure_content_session->course_structure_content_session_id))
                <input type="hidden" name="course_structure_content_session_id" value="{{$course_structure_content_session->course_structure_content_session_id}}"/>
              @endif
              <div class="row">
                <div class="col-sm-12">
                  <div class="form-group">
                    <label for="exampleInputTit1e">{{ __('adminstaticword.Title') }}: <sup class="redstar">*</sup></label>
                    <input type="title" class="form-control" name="media_title" id="exampleInputTitle" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Title') }}" value="{{isset($course_structure_content_session->media_title) ? $course_structure_content_session->media_title : ''}}" required>
                  </div>
                </div>
              </div>
              @if($media_types->code == 'page')
              <div class="row">
                <div class="col-md-12">
                  <div class="form-group">
                    <label for="exampleInputTit1e">{{ __('adminstaticword.Content') }}: <sup class="redstar">*</sup></label>
                    <textarea id="detail" name="media_content" rows="3"  class="form-control" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Detail') }}" >{{isset($course_structure_content_session->media_content) ? $course_structure_content_session->media_content : ''}}</textarea>
                  </div>
                </div>
              </div>
              @elseif($media_types->code == 'document')
              <div class="row">
                <div class="col-md-6">
                  <label>{{ __('adminstaticword.Upload') }} {{ __('adminstaticword.Document') }}: <sup class="redstar">*</sup></label> - <p class="inline info">File type allowed: PDF, JPG / JPEG / PNG, TXT</p>
                  <div class="clearfix"></div>
                  <input type="file" name="media_path" id="image" class="inputfile inputfile-1" accept="image/*,.pdf,.txt" {{isset($course_structure_content_session->course_structure_content_session_id) ? '' : 'required'}} style="width: 0.1px; height: 0.1px; opacity: 0; overflow: hidden; position: absolute; z-index: -1;">
                  <label for="image"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="17" viewBox="0 0 20 17"><path d="M10 0l-5.2 4.9h3.3v5.1h3.8v-5.1h3.3l-5.2-4.9zm9.3 11.5l-3.2-2.1h-2l3.4 2.6h-3.5c-.1 0-.2.1-.2.1l-.8 2.3h-6l-.8-2.2c-.1-.1-.1-.2-.2-.2h-3.6l3.4-2.6h-2l-3.2 2.1c-.4.3-.7 1-.6 1.5l.6 3.1c.1.5.7.9 1.2.9h16.3c.6 0 1.1-.4 1.3-.9l.6-3.1c.1-.5-.2-1.2-.7-1.5z"></path></svg> <span>{{ (isset($course_structure_content_session->course_structure_content_session_id) && $course_structure_content_session->course_structure_content_session_id) ? 'Change your file..' : 'Choose a file…' }}</span></label>
                    <p>
                    @php
                    $file_name = '';
                    if(isset($course_structure_content_session->media_path) && $course_structure_content_session->media_path)
                    {
                      $media_path = basename($course_structure_content_session->media_path); // To get file name
                      $ext = pathinfo($media_path, PATHINFO_EXTENSION); // To get extension
                      $file_name = pathinfo($media_path, PATHINFO_FILENAME).'.'.$ext;
                      if(in_array($ext,['jpg','png','jpeg']))
                      {
                        $file_name = '<img src="'.AWS_PATH_SHOW.'/'.$course_structure_content_session->media_path.'" width="160" height="120">';
                      }
                    }
                    @endphp
                    {!! $file_name !!}
                  </p>
                </div>
              </div>
              @elseif($media_types->code == 'video')
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="exampleInputTit1e">{{ __('adminstaticword.Video') }} {{ __('adminstaticword.URL') }}: <sup class="redstar">*</sup></label>
                    <input type="title" class="form-control" name="media_content" id="exampleInputTitle" placeholder="{{ __('adminstaticword.Enter') }} {{ __('adminstaticword.Video') }} {{ __('adminstaticword.URL') }}" value="{{isset($course_structure_content_session->media_content) ? $course_structure_content_session->media_content : ''}}" required>
                  </div>
                </div>
              </div>
              @elseif($media_types->code == 'link')
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="exampleInputTit1e">{{ __('adminstaticword.WebURL') }} : <sup class="redstar">*</sup></label>
                    <input type="title" class="form-control" name="media_content" id="exampleInputTitle" placeholder="{{ __('adminstaticword.EnterURL') }}" value="{{isset($course_structure_content_session->media_content) ? $course_structure_content_session->media_content : ''}}" required>
                  </div>
                </div>
              </div>
              @endif
              <div class="box-footer pl-0">
                <button type="submit" class="btn mt-5 btn-primary">
                  @if(isset($course_structure_content_session->course_structure_content_session_id) && $course_structure_content_session->course_structure_content_session_id)
                  {{ __('adminstaticword.Update') }}
                  @else
                  {{ __('adminstaticword.Save') }}
                  @endif
                </button>
                @if(!isset($course_structure_content_session->course_structure_content_session_id))
                <a href="{{route('coursestructure.add_content',['all',$structure->course_structure_id])}}" class="btn mt-5 btn-default">{{ __('adminstaticword.Back') }}</a>
                @endif
              </div>
            </form>
          </div>
          @endif              
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
      <!-- jQuery 3 -->
      <script src="{{url('admin/bower_components/jquery/dist/jquery.min.js')}}"></script>
      <script src="{{ url('admin/js/select2.min.js')}}"></script>
      <!-- Bootstrap 3.3.7 -->
      <script src="{{url('admin/bower_components/bootstrap/dist/js/bootstrap.min.js')}}"></script> <!-- DataTables -->
      <script src="{{url('admin/bower_components/jquery-slimscroll/jquery.slimscroll.min.js')}}"></script> <!-- FastClick -->
      <!-- AdminLTE App -->
      <script src="{{url('admin/dist/js/adminlte.min.js')}}"></script> <!-- AdminLTE for demo purposes -->
      <script src="{{url('admin/dist/js/demo.js')}}"></script>
      <script src="{{ URL::asset('admin/bower_components/PACE/pace.min.js') }}"></script> 
      <!-- PACE -->
      <script src="{{ URL::asset('admin/bower_components/ckeditor/ckeditor.js') }}"></script>
      <script src="{{ url('js/custom-file-input.js')}}"></script>
      <script src="{{ url('admin/js/tinymce.min.js')}}"></script>
      <script src="{{ url('admin/bower_components/moment/moment.js') }}"></script>
      <script src="{{ url('js/custom-js.js')}}"></script>
      <script>
        $(function() {
          $('.js-example-basic-single').select2(
            {
              tags: true,
              tokenSeparators: [',', ' ']
            });
        });

        $(function() {
          if($('#detail').length>0) {
            initCkeditor('detail');
          }
        });
      </script>
      <script type="text/javascript">
        /* Init Ckeditor Editor */
          function initCkeditor(editor,height)
          {
            CKEDITOR.replace(editor, {
              extraPlugins: 'mathjax,justify',
              filebrowserBrowseUrl: "{{route('ckeditor.image_uploader')}}",
              filebrowserUploadMethod: 'form',
              mathJaxLib: 'https://cdnjs.cloudflare.com/ajax/libs/mathjax/2.7.4/MathJax.js?config=TeX-AMS_HTML',
              height: (typeof(height) != "undefined" && height !== null) ? height : 150,
              toolbarGroups: [
                // {
                //   "name": "document",
                //   "groups": ["mode"]
                // },
                {
                  "name": "basicstyles",
                  "groups": ["basicstyles","align"]
                },
                {
                  "name": "links",
                  "groups": ["links"]
                },
                {
                  "name": "paragraph",
                  "groups": ["list"]
                },
                {
                  "name": "insert",
                  "groups": ["insert"]
                }
              ],
              removeButtons: 'PasteFromWord',
              removeDialogTabs: 'image:Link;image:advanced',
              image_previewText:CKEDITOR.tools.repeat(' ',1),
              on :
              {
                  instanceReady : function( ev )
                  {
                      this.focus();
                  }
              }
            });
            if (CKEDITOR.env.ie && CKEDITOR.env.version == 8) {
              document.getElementById('ie8-warning').className = 'tip alert';
            }
          }
      </script>
      <script>
        window.setTimeout(function(){
          $(".alert").fadeTo(300,0).slideUp(500, function(){
            $(this).remove();
          });
        },2000);
      </script>
  </body>
  
</html>
