'use strict';

$(function () {
  var dt_ajax_table = '.datatables-ajax',
      page = $('.card-datatable').data('page'),
      ajaxUrl = $('.card-datatable').data('ajax-url');
  
  if (dt_ajax_table.length) {
    var config = {
      url: ajaxUrl,
      language: {
        searchPlaceholder: "Search "+page.toLowerCase()+" here",
      },
      columns: [
        // {data: 'school_id', width: '5%'},
        {data: 'name', name: 'name', width: '25%'},
        {data: 'state', name: 'state_name', width: '20%'},
        {data: 'city', name: 'city_name', width: '20%'},
        {data: 'action', name: 'action', width: '25%', orderable: false, searchable: false, className: "text-center"}
      ],
      columnDefs  : [
        // {
        //   targets: 0,
        //   searchable: false,
        //   orderable: false,
        //   render: function (data, type, full, meta) {
        //     return '<input type="checkbox" class="dt-checkboxes form-check-input" name="school_id[]" value="'+full.id+'">';
        //   },
        //   checkboxes: {
        //     selectRow: true,
        //     selectAllRender: '<input type="checkbox" class="form-check-input">'
        //   }
        // },
        { 
          targets: 1 , 
          orderable:  false,
        }
      ],
      order: [],
      select: {
        style: 'multi',
        selector: 'td:first-child .dt-checkboxes'
      }
    };
    $(window).on('load', function () {
      loadDT(dt_ajax_table, config);
    }); 
  }

  $(document).on('click', '#search', function() {
  config.data = {
    name: $('#name').val(),
    status : $('#status').val(),
    datatable:true
  };
  loadDT(dt_ajax_table, config);
});

  // Change Status
  $(document).on('click', '.change-status', function() {
    var id = $(this).data('id'),
        status = $(this).data('inverse-status'),
        ajaxUpdateStatusUrl = $(this).data('action');
    if(id && status)
    {
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type:"post",
        url: ajaxUpdateStatusUrl,
        dataType : "json",
        data: {id:id,status:status},
        success:function(response){
          if(response.error) {
            toastr.error(response.error);
          } else { 
            toastr.success(response.success);
            loadDT(dt_ajax_table, config);
          }
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
        }
      });
    }   
  })

  // on key up from input field
  $('input.dt-input').on('keyup', function () {
    filterColumn($(this).attr('data-column'), $(this).val());
  });

  // Filter form control to default size
  // ? setTimeout used for multilingual table initialization
  setTimeout(() => {
    $('.dataTables_filter .form-control').removeClass('form-control-sm');
    $('.dataTables_length .form-select').removeClass('form-select-sm');
  }, 200);

  loadSelect2();
  loadPophover();
  
  // validation
  $.validator.setDefaults({
    submitHandler: function(form){
      var data = $(form).serialize();
      $.ajax({
        url: $(form).attr('action'),
        data: data,
        type: 'POST',
        success: function(response) {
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
            loadDT(dt_ajax_table, config);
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
  $('#validation-form').validate({
    rules: {
      latitude: {
        required: true,
      },
      longitude: {
        required: true,
      },
      distance: {
        required: true,
      }
    },
    messages: {
      latitude: {
        required: "Please enter latitude of the center",
      },
      longitude: {
        required: "Please enter longitude of the center",
      },
      distance: {
        required: "Set the Minimum distance, teacher must be near coordinates to mark attendance.",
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

  // Get Form
  $(document).on('click', '.form-open', function() {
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
          $('.modal[data-id="commonModal"] form').attr('action',data.action)
          $('.modal[data-id="commonModal"] .modal-footer button[type="submit"]').prop('disabled',false);
          $('.modal[data-id="commonModal"] .modal-body').html(data.html);
          $('.modal[data-id="commonModal"]').modal('show');
          loadTooltip();

          initializeCoordinateMap();
        }

      },
      error: function(XMLHttpRequest, textStatus, errorThrown) {
        toastr.error("Something went wrong! Please try again");
      }
    });   
  })

  // Map functionality - Handle coordinateMap class click
  $(document).on('click', '.coordinateMap', function(e) {
    e.preventDefault();
    
    // Show the existing coordinateMapModal
    $('#coordinateMapModal').modal('show');
    
    // Initialize map after modal is shown
    $('#coordinateMapModal').on('shown.bs.modal', function() {
      // Only initialize if not already initialized
      if (!$(this).data('map-initialized')) {
        initializeLeafletMap();
        $(this).data('map-initialized', true);
      }
    });
    
    // Reset initialization flag when modal is hidden
    $('#coordinateMapModal').on('hidden.bs.modal', function() {
      $(this).data('map-initialized', false);
    });
  });

  // Map functionality
  function initializeCoordinateMap() {
    // Check if we have the coordinate form loaded
    if ($('#latitude').length && $('#longitude').length) {
      
      // Open map modal function (keeping for backward compatibility)
      $(document).off('click', '#openMapModal').on('click', '#openMapModal', function(e) {
        e.preventDefault();
        
        // Show the existing coordinateMapModal
        $('#coordinateMapModal').modal('show');
        
        // Initialize map after modal is shown
        $('#coordinateMapModal').on('shown.bs.modal', function() {
          // Only initialize if not already initialized
          if (!$(this).data('map-initialized')) {
            initializeLeafletMap();
            $(this).data('map-initialized', true);
          }
        });
        
        // Reset initialization flag when modal is hidden
        $('#coordinateMapModal').on('hidden.bs.modal', function() {
          $(this).data('map-initialized', false);
        });
      });
    }
  }

  // Initialize Leaflet map with circle functionality
  function initializeLeafletMap() {
    // Clear any existing map
    if (window.coordinateMapInstance) {
      window.coordinateMapInstance.remove();
    }
    
    // Get existing coordinates
    var existingLat = parseFloat($('#latitude').val()) || 22.5726; // Default to Kolkata
    var existingLng = parseFloat($('#longitude').val()) || 88.3639;
    var existingDistance = parseFloat($('#distance').val()) || 0;
    
    // Initialize map
    var map = L.map('coordinateMap', {
      attributionControl: false
    }).setView([existingLat, existingLng], 13);

    window.coordinateMapInstance = map; // Store reference for cleanup
    
    // Add tile layer
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      maxZoom: 19
    }).addTo(map);
    
    var currentMarker = null;
    var currentCircle = null;
    
    // Add existing marker and circle if coordinates exist
    if ($('#latitude').val() && $('#longitude').val()) {
      currentMarker = L.marker([existingLat, existingLng], {
        draggable: true,
        title: 'Current Location'
      }).addTo(map);
      
      // Add circle if distance exists
      if (existingDistance > 0) {
        currentCircle = L.circle([existingLat, existingLng], {
          color: '#ff7800',
          fillColor: '#ffaa00',
          fillOpacity: 0.3,
          radius: existingDistance
        }).addTo(map);
      }
      
      updateCoordinateDisplay(existingLat, existingLng);
      
      // Handle marker drag
      currentMarker.on('dragend', function(e) {
        var position = e.target.getLatLng();
        updateCoordinateDisplay(position.lat, position.lng);
        updateCirclePosition(position.lat, position.lng);
      });
    }
    
    // Handle map clicks
    map.on('click', function(e) {
      if (currentMarker) {
        map.removeLayer(currentMarker);
      }
      
      currentMarker = L.marker([e.latlng.lat, e.latlng.lng], {
        draggable: true,
        title: 'Selected Location'
      }).addTo(map);
      
      updateCoordinateDisplay(e.latlng.lat, e.latlng.lng);
      updateCirclePosition(e.latlng.lat, e.latlng.lng);
      
      // Handle marker drag
      currentMarker.on('dragend', function(e) {
        var position = e.target.getLatLng();
        updateCoordinateDisplay(position.lat, position.lng);
        updateCirclePosition(position.lat, position.lng);
      });
    });
    
    // Distance input should already exist in the modal HTML
    
    // Set existing distance value in modal input
    $('#modalDistance').val($('#distance').val());
    
    // Handle distance input change
    $(document).off('input', '#modalDistance').on('input', '#modalDistance', function() {
      var distance = parseFloat($(this).val());
      var selectedLat = $('#coordinateMapModal').data('selectedLat');
      var selectedLng = $('#coordinateMapModal').data('selectedLng');
      
      if (distance > 0 && selectedLat && selectedLng) {
        updateCircle(selectedLat, selectedLng, distance);
      } else if (currentCircle) {
        map.removeLayer(currentCircle);
        currentCircle = null;
      }
    });
    
    // Update coordinate display
    function updateCoordinateDisplay(lat, lng) {
      var latFixed = lat.toFixed(6);
      var lngFixed = lng.toFixed(6);
      
      // Store coordinates temporarily in modal data
      $('#coordinateMapModal').data('selectedLat', latFixed);
      $('#coordinateMapModal').data('selectedLng', lngFixed);
    }
    
    // Update circle position when marker is moved
    function updateCirclePosition(lat, lng) {
      var distance = parseFloat($('#modalDistance').val());
      if (distance > 0) {
        updateCircle(lat, lng, distance);
      }
    }
    
    // Update or create circle
    function updateCircle(lat, lng, radius) {
      if (currentCircle) {
        map.removeLayer(currentCircle);
      }
      
      if (radius > 0) {
        currentCircle = L.circle([lat, lng], {
          color: '#ff7800',
          fillColor: '#ffaa00',
          fillOpacity: 0.3,
          radius: radius
        }).addTo(map);
        
        // Fit map to show circle
        map.fitBounds(currentCircle.getBounds());
      }
    }

    // Force map resize after a short delay
    setTimeout(function() {
      map.invalidateSize();
    }, 100);
  }

  // Use selected coordinates - Handle button click
  $(document).on('click', '#useSelectedCoordinates', function() {
    var selectedLat = $('#coordinateMapModal').data('selectedLat');
    var selectedLng = $('#coordinateMapModal').data('selectedLng');
    var selectedDistance = $('#modalDistance').val();
  
    $('#latitude').val(selectedLat);
    $('#longitude').val(selectedLng);
    
    // Update distance if provided
    if (selectedDistance) {
      $('#distance').val(selectedDistance);
    }
  });

  $(document).on('submit', '.form-delete', function(event) {
    event.preventDefault();
    var termText = $(this).data('title'),
        data = $(this).serialize(),
        action = $(this).attr('action');
    Swal.fire({
      title: 'Are you sure you want to delete '+termText+' ?',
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
              loadDT(dt_ajax_table, config);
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
});

// get courses by term
$(function () {
  $(document).on('change', '.term', function() {
    var termId = $(this).attr('id');
    var termValue = $(this).val();
    if(termValue)
    {
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type:"get",
        url: "/course-mgt/get-courses/"+termValue,
        dataType : "json",
        success:function(data){ 
          $('.course[data-ref-id="'+termId+'"]').select2({
            data: data
          });
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          console.log(XMLHttpRequest);
        }
      });
    }
    else
    {
      $('.course[data-ref-id="'+termId+'"]').empty();
    }
    
  })
});

// validation
$(function () {
  $.validator.setDefaults({
    submitHandler: function () {
      return true
    }
  });
  $('#validation-form').validate({
    rules: {
      name: {
        required: true,
      },
    },
    messages: {
      name: {
        required: "Please enter program title",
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
});