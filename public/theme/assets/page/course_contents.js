  'use strict';
    loadDateTimePicker();
var globalCourseId, globalTemplateId=0, globalStructId=0;
var globalImageFilesOrder = '';
$(function () {
  loadSelect2();
  loadDateTimePicker();
  // globalCourseId = $('#courseStructure0').data('course-id');
  // var templateId = $('#courseStructure0').data('template-id');
  // var structId = $('#courseStructure0').data('struct-id');
  // initDataList(globalCourseId, templateId, structId).then(
  //   function(resHtml) {
  //     $('#courseStructure'+structId).html(resHtml);
  //   }
  // );
  globalCourseId = $('#courseId').val();

  // Update CKEditor instances before form validation
  $.validator.addMethod('ckrequired', function (value, element) {
    for (var instanceName in CKEDITOR.instances) {
      CKEDITOR.instances[instanceName].updateElement();
    }
    return value.trim().length > 0;
  }, 'Please enter content');

  // validation
  $.validator.setDefaults({
    submitHandler: function(form, event){
      event.preventDefault();
      for(var instanceName in CKEDITOR.instances) {
        CKEDITOR.instances[ instanceName ].updateElement();
      }
      var formData = new FormData(document.getElementById("validation-form"));

      // ✅ DEBUG
      console.log('globalImageFilesOrder (local var):', globalImageFilesOrder);
      console.log('window.globalImageFilesOrder:', window.globalImageFilesOrder);

      // ✅ Use window.globalImageFilesOrder — NOT local variable
      var imageOrder = window.globalImageFilesOrder || globalImageFilesOrder || '';
      if (imageOrder) {
          formData.delete('image_files_order');
          formData.append('image_files_order', imageOrder);
      }
      console.log('imageOrder appended:', imageOrder);
      $.ajax({
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: $(form).attr('action'),
        data: formData,
        processData: false,
        contentType: false,
        type: 'POST',
        beforeSend:function() {
          $(form).find('button[type="submit"]').html('<span class="spinner-grow me-1" role="status" aria-hidden="true"></span> Submitting...')
        },
        success: function(response) {
          console.log(response);
          $('.modal[data-id="commonModal"]').modal('hide');
          if(response.errors) {
            Swal.fire({
              title: 'Warning',
              html:  ajaxError(response.errors),
              icon: 'warning',
              customClass: {
                confirmButton: 'btn btn-primary'
              },
              buttonsStyling: false
            });
          } else {

            if(response.bulk_upload)
            {
              Swal.fire({
                title: response.success,
                text:  response.success_details,
                icon: 'success',
                customClass: {
                  confirmButton: 'btn btn-primary'
                },
                buttonsStyling: false
              }).then(function() {
                if(response.bulk_upload)
                {
                  window.location = response.redirect;
                }              
              });
            } 
            else 
            {
              initDataList(globalCourseId, globalTemplateId, globalStructId).then(
                function(resHtml) {
                  if(globalStructId) {
                    $('#course_structure'+globalStructId).html(resHtml);
                  } else {
                    $('#structure_hierarchy').html(resHtml);
                  }
                  shortablecontent();
                }
              );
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
          } 
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
        },
        complete: function() {
          $(form).find('button[type="submit"]').html('Submit');
        }
      });
    }
  });
  $('#validation-form').validate({
    ignore: [],  
    rules: {
      title: {
        required: true,
      },
      media_title: {
        required: true,
      },
      media_content: {
        ckrequired: true,
      },
      media_path: {
        required: true,
      },
      media_content_url: {
        required: true,
        url: true,
      },
      publish_date: {
        required: true,
      },
      end_date: {
        required: true,
      }
    },
    messages: {
      title: {
        required: "Please enter title",
      },
      media_title: {
        required: "Please enter title",
      },
      media_content: {
        ckrequired: "Please enter content",
      },
      media_path: {
        required: "Please upload a file",
      },
      media_content_url: {
        required: "Please enter an url",
        url: "Please enter a validate url"
      },
      publish_date: {
        required: "Please enter publish date",
      },
      end_date: {
        required: "Please enter end date",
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
    }
  });

  var searchContentWrapper = $('.input-group'),
    searchContent = $('.search-content'),
    contentBackdrop = $('.content-backdrop');

  if (searchContent.length) {
    // Filter config
    var filterConfig = function (data) {
      return function findMatches(q, cb) {
        let matches;
        matches = [];
        data.filter(function (i) {
          if (i.name.toLowerCase().startsWith(q.toLowerCase())) {
            matches.push(i);
          } else if (
            !i.name.toLowerCase().startsWith(q.toLowerCase()) &&
            i.name.toLowerCase().includes(q.toLowerCase())
          ) {
            matches.push(i);
            matches.sort(function (a, b) {
              return b.name < a.name ? 1 : -1;
            });
          } else {
            return [];
          }
        });
        cb(matches);
      };
    };

    // Search API AJAX call
    var searchData = $.ajax({
      url: '/search-content/' + globalCourseId, //? Use your own search api instead
      dataType: 'json',
      async: false
    }).responseJSON;
    // Init typeahead on searchContent
    searchContent.each(function () {
      var $this = $(this);
      searchContent
        .typeahead(
          {
            hint: false,
            classNames: {
              menu: 'tt-menu navbar-search-suggestion',
              cursor: 'active',
              suggestion: 'suggestion d-flex justify-content-between px-3 py-2 w-100'
            }
          },
          // ? Add/Update blocks as per need
          // Pages
          {
            name: 'content',
            display: 'name',
            limit: 5,
            source: filterConfig(searchData.content),
            templates: {
              header: '<h6 class="suggestions-header text-primary mb-0 mx-3 mt-3 pb-2">Course Content</h6>',
              suggestion: function ({ url, icon, name }) {
                return (
                  '<a href="' +
                  url +
                  '">' +
                  '<div>' +
                  '<i class="ti ' +
                  icon +
                  ' me-2"></i>' +
                  '<span class="align-middle">' +
                  name +
                  '</span>' +
                  '</div>' +
                  '</a>'
                );
              },
              notFound:
                '<div class="not-found px-3 py-2">' +
                '<h6 class="suggestions-header text-primary mb-2">Course Content</h6>' +
                '<p class="py-2 mb-0"><i class="ti ti-alert-circle ti-xs me-2"></i> No Results Found</p>' +
                '</div>'
            }
          }
        )
        //On typeahead result render.
        .bind('typeahead:render', function () {
          // Show content backdrop,
          //contentBackdrop.addClass('show').removeClass('fade');
        })
        // On typeahead select
        .bind('typeahead:select', function (ev, suggestion) {
          // Open selected page
          if (suggestion.url) {
            window.location = suggestion.url;
          }
        })
        // On typeahead close
        .bind('typeahead:close', function () {
          // Clear search
          searchContent.val('');
          $this.typeahead('val', '');
          // Hide search input wrapper
          searchContentWrapper.addClass('d-none');
          // Fade content backdrop
          //contentBackdrop.addClass('fade').removeClass('show');
        });

      // On searchContent keyup, Fade content backdrop if search input is blank
      searchContent.on('keyup', function () {
        if (searchContent.val() == '') {
          //contentBackdrop.addClass('fade').removeClass('show');
        }
      });
    });

    // Init PerfectScrollbar in search result
    var psSearch;
    $('.navbar-search-suggestion').each(function () {
      psSearch = new PerfectScrollbar($(this)[0], {
        wheelPropagation: false,
        suppressScrollX: true
      });
    });

    searchContent.on('keyup', function () {
      psSearch.update();
    });
  }

  $('.copy_move_multiple_content').on('click', function() {
    var copy_content_url = $(this).data('action');
    var content_id = [];
    $("input[name='multi_content_id[]']:checked").each(function ()
    {
      content_id.push(parseInt($(this).val()));
    });
    if(content_id.length>0) {
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type:"post",
        url: copy_content_url,
        data:{content_id:content_id},
        dataType : "json",
        beforeSend:function(){ 
        },
        success:function(data){
          if(data.errors) {
            toastr.error(data.errors);
          } else {
            window.location.href=data.redirect_url;
          }
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
        }
      });
    } else {
      toastr.error("Please choose atleast one content");
    }
  });
  $('#move_multiple_content').on('click', function() {
    alert('move');
  })
  function renderImagePreviews(filesArray) {
      var container = document.getElementById('imgPrevBox');
      if (!container) return;

      document.querySelectorAll('.new-img-preview').forEach(function(el) { el.remove(); });

      var wrapper = document.createElement('div');
      wrapper.className = 'col-12 mt-2 new-img-preview';

      var label = document.createElement('label');
      label.className = 'form-label d-block mb-2';
      label.innerText = 'Selected Images — Drag cards to reorder:';
      wrapper.appendChild(label);

      var row = document.createElement('div');
      row.id = 'imageSortableRow';
      row.className = 'd-flex flex-wrap gap-2';
      wrapper.appendChild(row);

      container.appendChild(wrapper);

      filesArray.forEach(function(file, index) {
          var col = document.createElement('div');
          col.className = 'text-center image-sort-item';
          col.style.width = '120px';
          col.style.cursor = 'grab';
          col.dataset.filename = file.name;

          var card = document.createElement('div');
          card.className = 'card h-100 shadow-sm';

          var img = document.createElement('img');
          img.className = 'card-img-top';
          img.style.height = '90px';
          img.style.objectFit = 'cover';

          var body = document.createElement('div');
          body.className = 'card-body p-1 text-center';

          var nameLine = document.createElement('small');
          nameLine.className = 'text-muted d-block text-truncate';
          nameLine.style.maxWidth = '110px';
          nameLine.title = file.name;
          nameLine.innerText = file.name;

          var sizeLine = document.createElement('small');
          sizeLine.className = 'text-muted d-block';
          sizeLine.innerText = (file.size / (1024 * 1024)).toFixed(1) + ' MB';

          var orderBadge = document.createElement('span');
          orderBadge.className = 'badge bg-label-primary d-block mt-1 order-badge';
          orderBadge.innerText = 'Order: ' + (index + 1);

          body.appendChild(nameLine);
          body.appendChild(sizeLine);
          body.appendChild(orderBadge);
          card.appendChild(img);
          card.appendChild(body);
          col.appendChild(card);
          row.appendChild(col);

          var reader = new FileReader();
          reader.onload = function(e) { img.src = e.target.result; };
          reader.readAsDataURL(file);
      });

      // Init Sortable for drag reorder
      if (typeof Sortable !== 'undefined') {
          Sortable.create(row, {
              animation: 150,
              onEnd: function() {
                  updateImageOrder();
              }
          });
      }

      updateImageOrder();
  }

  function updateImageOrder() {
      var items = document.querySelectorAll('#imageSortableRow .image-sort-item');
      var orderNames = [];
      items.forEach(function(item, index) {
          orderNames.push(item.dataset.filename);
          var badge = item.querySelector('.order-badge');
          if (badge) badge.innerText = 'Order: ' + (index + 1);
      });

      var orderVal = orderNames.join('||');
      window.globalImageFilesOrder = orderVal;
      globalImageFilesOrder = orderVal;

      var orderInput = document.getElementById('imageFilesOrder');
      if (orderInput) orderInput.value = orderVal;

      console.log('order updated:', orderVal);
  }

  // Image file change handler
  $(document).on('change', '#imageFiles', function() {
      var files = this.files;
      if (!files || files.length === 0) return;

      window.globalImageFiles = Array.from(files);

      var initialOrder = Array.from(files).map(function(f) { return f.name; }).join('||');
      window.globalImageFilesOrder = initialOrder;
      globalImageFilesOrder = initialOrder;
      console.log('image order set on change:', globalImageFilesOrder);

      renderImagePreviews(window.globalImageFiles);

      // ✅ Scroll modal body down to show previews
      setTimeout(function() {
          var modalBody = document.querySelector('.modal[data-id="commonModal"] .modal-body');
          if (modalBody) modalBody.scrollTop = modalBody.scrollHeight;
          console.log('imgPrevBox:', document.getElementById('imgPrevBox'));
          console.log('imageSortableRow:', document.getElementById('imageSortableRow'));
      }, 200);
  });
  

  $(document).on('change', '#question_type_id', function() {
    //var role=$(this).val();
    $("#exporttemplate").addClass('disablehref');
    $("#exporttemplate").removeClass('btn-outline-success'); //admin bug 967
    $("#exporttemplate").addClass('btn-outline-secondary');
   
    var question_type_id=$(this).find(":selected").val();
    var ajaxurl=$("#exporttemplate").data('ajax-url');
    if(question_type_id)
    {    
      $.ajax({
        url: ajaxurl,
        data: {
          question_type_id : question_type_id,
         
          slug:'question'
        },
        type: 'get',
        success: function(response) {
          $("#exporttemplate").removeClass('disablehref');
          $("#exporttemplate").removeClass('btn-outline-secondary');
          $("#exporttemplate").addClass('btn-outline-success');
          $("#exporttemplate").attr('href', response);
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
        }
      });
    }
  });

  shortablecontent();
});

$(document).on('click', '.form-open', function() {
  var title = $(this).data('title'),
      type = $(this).data('type'),
      parent_course_structure_id = $(this).data('parent-structure'),
      course_template_id = $(this).data('template-id'),
      course_structure_id = $(this).data('course-structure'),
      section_id = $('#section_id').val(),
      ajaxFormUrl = $(this).data('action');
      globalTemplateId = $(this).data('parent-template-id');
      globalStructId = $(this).data('parent-structure');
  $.ajax({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type:"get",
    url: ajaxFormUrl,
    data: {type:type,parent_template:globalTemplateId},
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
        console.log(data);
        // Set id attribute to the form
        var formHtml = data.html;
        $('.modal[data-id="commonModal"] form').attr('action',data.action)
        $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled',false);
        $('.modal[data-id="commonModal"] .modal-body').html('<div id="validate-form">' + formHtml + '</div>');
        $('.modal[data-id="commonModal"]').modal('show');
        if(data.type=='all') {
          $('.modal[data-id="commonModal"] .modal-footer').addClass('d-none');
        }
        else { 
          $('.modal[data-id="commonModal"] .modal-footer').removeClass('d-none');
        }
        $('input[name="course_structure_id"]').val(course_structure_id);
        $('input[name="parent_course_structure_id"]').val(parent_course_structure_id);
        $('input[name="course_template_id"]').val(course_template_id);
        $('input[name="section_id"]').val(section_id);
        if($('#detail').length>0) initCkeditor('detail')
        loadPlayer();
        loadModalSelect2();
        loadDateTimePicker();
      }
    },
    error: function(XMLHttpRequest, textStatus, errorThrown) {
      toastr.error("Something went wrong! Please try again");
    }
  });   
})

$(document).on('click', '.form-view', function() {
  var title = $(this).data('title'),
      type = $(this).data('type'),
      parent_course_structure_id = $(this).data('parent-structure'),
      course_template_id = $(this).data('template-id'),
      course_structure_id = $(this).data('course-structure'),
      section_id = $('#section_id').val(),
      ajaxFormUrl = $(this).data('action');
      globalTemplateId = $(this).data('parent-template-id');
      globalStructId = $(this).data('parent-structure');
  $.ajax({
    headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    },
    type:"get",
    url: ajaxFormUrl,
    data: {type:type,parent_template:globalTemplateId},
    dataType : "json",
    beforeSend:function(){ 
      $('.modal[data-id="reqresModal"] .modal-title').html(title);
      $('.modal[data-id="reqresModal"] .modal-footer button[type="submit"]').prop('disabled',true);
      $('.modal[data-id="reqresModal"] .modal-body').html(modal_ajax_loader);
      $('.modal[data-id="reqresModal"]').modal('show');
    },
    success:function(data){
      if(data.error) {
        toastr.error(data.error);
        $('.modal[data-id="reqresModal"]').modal('hide');
      } else {
        console.log(data);
        // Set id attribute to the form
        var formHtml = data.html;
        var $form = $(formHtml).attr('id', 'validate-form');
        $('.modal[data-id="reqresModal"] form').attr('action',data.action)
        $('.modal[data-id="reqresModal"] .modal-footer button[type="submit"]').prop('disabled',false);
        $('.modal[data-id="reqresModal"] .modal-body').html($form);
        $('.modal[data-id="reqresModal"]').modal('show');
        if(data.type=='all') {
          $('.modal[data-id="reqresModal"] .modal-footer').addClass('d-none');
        }
        else { 
          $('.modal[data-id="reqresModal"] .modal-footer').removeClass('d-none');
        }
        $('input[name="course_structure_id"]').val(course_structure_id);
        $('input[name="parent_course_structure_id"]').val(parent_course_structure_id);
        $('input[name="course_template_id"]').val(course_template_id);
        $('input[name="section_id"]').val(section_id);
        if($('#detail').length>0) initCkeditor('detail')
        loadPlayer();
        loadModalSelect2();
      }
    },
    error: function(XMLHttpRequest, textStatus, errorThrown) {
      toastr.error("Something went wrong! Please try again");
    }
  });   
})

// Class Mode Change
$(document).on('change', 'input[name="media_path_mode"]', function(e) {
  var cm = $('input[name="media_path_mode"]:checked').val();
  (cm=='on') ? ($(".online-fields").removeClass('d-none'),$('.offline-fields').addClass('d-none'),$('#formFile').attr('disabled','disabled'),$('#media_content').removeAttr('disabled')) : ($(".online-fields").addClass('d-none'),$('.offline-fields').removeClass('d-none'),$('#media_content').attr('disabled','disabled'),$('#formFile').removeAttr('disabled'));  
})

// Change Status
$(document).on('click', '.change-status', function() {
  var btn = $(this);
  var id = $(this).data('id');
  var ex_id = $(this).data('ex-id');
  
  if(btn.hasClass('btn-label-success')) {
    var status = 'n';
  } else {
    var status = 'y';
  }
  var ajaxUpdateStatusUrl = $(this).data('action');
  if(id && status)
  {
    $.ajax({
      headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"post",
      url: ajaxUpdateStatusUrl,
      dataType : "json",
      data: {id:id,status:status,exid:ex_id},
      success:function(response){
        if(response.error) {
          toastr.error(response.error);
        } else { 
          toastr.success(response.success);
          if(status == 'y') {
            btn.attr('data-inverse-status','n');
          } else {
            btn.attr('data-inverse-status','y');
          }
          btn.toggleClass('btn-label-success btn-label-danger')
          btn.find('i').toggleClass('ti-check ti-ban')
        }
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });
  }   
})

$(document).on('submit', '.form-delete', function(event) {
  event.preventDefault();
  var termText = $(this).data('title'),
      data = $(this).serialize(),
      action = $(this).attr('action'),
      globalTemplateId = $(this).data('parent-template-id'),
      globalStructId = $(this).data('parent-structure');
  Swal.fire({
    title: 'Are you sure you want to delete '+termText+'?',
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
        url: action,
        data: data,
        type: 'POST',
        success: function(response) {
          if(response.error) {
            toastr.error(response.error);
          } else {
            initDataList(globalCourseId, globalTemplateId, globalStructId).then(
              function(resHtml) {
                if(globalStructId) {
                  $('#course_structure'+globalStructId).html(resHtml);
                } else {
                  $('#structure_hierarchy').html(resHtml);
                }
                shortablecontent();
              }
            );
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

$(document).on('click', '.radio-course-structure5', function() {
  var thisObj = $(this);
  var courseId = $(this).data('course-id');
  var templateId = $(this).data('template-id');
  var structId = $(this).data('struct-id');
  initDataList(courseId, templateId, structId).then(
    function(resHtml) {
      thisObj.find('.fa').toggleClass('fa-folder-open-o');
      $('#courseStructure'+structId).html(resHtml);
    }
  );
});

$(document).on('change', '#section_id', function() {
  initDataList(globalCourseId, globalTemplateId, '0').then(
    function(resHtml) {
      $('#structure_hierarchy').html(resHtml);
      shortablecontent();
    }
  );
})

async function initDataList(courseId, templateId, structId)
{
  var section_id = ($('#section_id').length>0 && $('#section_id').val()) ? $('#section_id').val() : '';
  var ajaxUrl = APP_URL+"/course-mgt/contents/"+courseId+"?template_id="+templateId+"&struct_id="+structId+"&section_id="+section_id;
  return new Promise(function(resolve, reject) {
    $.ajax({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type:"get",
      url: ajaxUrl,
      success:function(data){
        resolve(data.html);
      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        Swal.fire({title: 'Error!', text: errorThrown, icon: 'warning', confirmButtonText: 'Ok'})
      }
    });
  }); 
}

function shortablecontent() {
  $('.accordion').each(function(index) {
    const dynamicId = 'handle-list-' + index + '-' + Math.floor(Math.random() * 1000);
    $(this).attr('id', dynamicId);

    const handleList = $(this).get(0);
    if (handleList) {
      Sortable.create(handleList, {
        animation: 150,
        group: {
          name: dynamicId,
          pull: false,
          put: false
        },
        handle: '.drag-handle',
        onEnd: function (evt) {
          // Get necessary attributes
          var courseId = evt.item.getAttribute('data-course-id');
          var parentId = evt.item.getAttribute('data-parent-id');
          var sortingType = evt.item.getAttribute('data-sorting-type');

          // Capture the updated order
          var newOrder = [];
          if (sortingType === 'structure') {
            // If sorting type is 'structure', use data-item-id
            $(evt.from).children().each(function() {
                newOrder.push($(this).data('item-id'));
            });
        } else {
            // Else, use data-session-id
            $(evt.from).children().each(function() {
                newOrder.push($(this).data('session-id'));
            });
        }

          // Log the IDs
          console.log('Course ID:', courseId);
          console.log('Parent ID:', parentId);
          console.log('Sorting Type:', sortingType);
          console.log('New Order:', newOrder);

          // Prepare data for AJAX request
          let data = {
            course_id: courseId,
            sorting_type: sortingType, // Include sorting type
            new_order: newOrder,
          };

          // Send AJAX request to update the order
          $.ajax({
            url: '/course-mgt/contents/update-order',
            type: 'POST',
            data: JSON.stringify(data),
            contentType: 'application/json',
            headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
              if (response.success) {
                if (response.message === 'Order updated successfully.') {
                  toastr.success('Sorting successful!');
                } else {
                  toastr.error('No change in order.');
                }
              } else {
                toastr.error(response.message);
              }
            },
            error: function(xhr, status, error) {
              toastr.error('An error occurred while updating the sorting order.');
            }
          });
        }
      });
    }
  }); 
}

function validateFileSize(input) {
  const file = input.files[0];
  const maxSize = Number(maxFileUploadSize) * 1024 * 1024; // 10 MB in bytes

  if (file.size > maxSize) {
      alert("File size exceeds "+maxFileUploadSize+" MB. Please upload a smaller file.");
      input.value = ''; // Clear the input
  }
}