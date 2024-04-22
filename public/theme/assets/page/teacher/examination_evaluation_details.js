'use strict';

$(function () {
  var dt_ajax_table = '.datatables-ajax';
  var slider = $('.slider');

  if($(dt_ajax_table).length>0) {
    var ajaxUrl = $(dt_ajax_table).data('ajax-url');
    var page = $(dt_ajax_table).data('page');
    var config = {
      url: ajaxUrl,
      language: {
        searchPlaceholder: "Search "+page.toLowerCase()+" here",
      },
      columns: [
        {data: 'full_name', name: 'full_name'},
        {data: 'exam_paper', name: 'exam_paper'},
        {data: 'is_marked', name: 'is_marked'},
        {data: 'action', name: 'action',orderable: false, searchable: false, className: "text-center"}
      ],
      columnDefs  : [
        {
          targets: 1,
          render: function (data, type, full, meta) {
            return (full.exam_paper+'|'+full.paper_set)
          }
        },
        {
          targets: 2,
          render: function (data, type, full, meta) {
            var $status_number = full['is_marked'];
            var $status = {
              'y': { title: 'Marked', class: ' bg-label-success' },
              'n': { title: 'Unmarked', class: ' bg-label-danger' },
            };
            if (typeof $status[$status_number] === 'undefined') {
              return data;
            }
            return (
              '<span class="badge ' + $status[$status_number].class + '">' + $status[$status_number].title + '</span>'
            );
          }
        },
        { 
          targets: 3, 
          orderable:  false,
        }
      ],
      order: []
    };
    loadDT(dt_ajax_table, config);
  }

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
  slider.slick({
    slidesToShow: 7,
    slidesToScroll: 1,
    variableWidth:true,
    speed: 400,
    prevArrow: '<button class="slider-prev slick-arrow"><i class="fa-solid fa-chevron-left"></i></button>',
    nextArrow: '<button class="slider-next slick-arrow" type="button"><i class="fa-solid fa-chevron-right"></i></button>',
    infinite:false
  });
  $('input[name="view_type"]').on('change', function() {
    if($(this).is(':checked')) {
      $('.grid-view').addClass('d-none');
      $('.list-view').removeClass('d-none');
    } else {
      $('.list-view').addClass('d-none');
      $('.grid-view').removeClass('d-none');
    }
  })
});