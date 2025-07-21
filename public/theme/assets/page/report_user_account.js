'use strict';

//Datatable
$(function () {
  var dt_ajax_table = '.datatables-ajax';

  if (dt_ajax_table.length>0) {
    var config = {
      url: ajaxUrl,
      language: {
        searchPlaceholder: "Search "+page.toLowerCase()+" here",
      },
      columns: [
        // {data: 'mst_courses_id', width: '5%'},
        {data: 'institute_name', name: 'institute_name', width: '20%'},
        {data: 'student_count', name: 'student_count', width: '20%'},
        {data: 'teacher_count', name: 'teacher_count', width: '20%'},
        {data: 'pm_count', name: 'pm_count', width: '20%'},
        {data: 'admin_count', name: 'admin_count', width: '20%'}
      ],
      columnDefs: [
        { 
          targets: 2, 
          orderable:  false
        }
      ],
      order: []
    };
    //loadDT(dt_ajax_table, config);
  }
/*
  $(document).on('click', '.city_button', function() {
    $('.data-table-block-anchor a').removeClass('btn-primary');
    $('.data-table-block-anchor a').addClass('btn-outline-primary');
    $(this).removeClass('btn-outline-primary');
    $(this).addClass('btn-primary');
    var city_id = $(this).data('city-id');
    var ajaxcityurl = $(this).data('city-url');
    var forHeaderAjaxUrl = $(this).data('for-header-url');
    if(city_id)
    {
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type:"post",
        url: ajaxcityurl,
        dataType : "json",
        data: {city_id:city_id},
        beforeSend:function(){
                      
        },
        success:function(response){
          if(response.error) {
            toastr.error(response.error);
          } else {
            loadDT(dt_ajax_table, config);

                      // $.ajax({
                      //           headers: {
                      //             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                      //           },
                      //           type: "post",
                      //           url: forHeaderAjaxUrl,
                      //           dataType: "json",
                      //           data: { city_id: city_id },
                      //           success: function (res) {
                      //            $('.card-header').html(res.html);
                      //           },
                      //           error: function () {
                      //             console.warn("Presend AJAX failed");
                      //           }
                      //       });          
          }
        },
        error: function(XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
        }
      });
    }   
  });
*/

  function loadCityData(button) {
    $('.data-table-block-anchor a').removeClass('btn-primary');
    $('.data-table-block-anchor a').addClass('btn-outline-primary');
    $(button).removeClass('btn-outline-primary');
    $(button).addClass('btn-primary');

    var city_id = $(button).data('city-id');
    var ajaxcityurl = $(button).data('city-url');
    var forHeaderAjaxUrl = $(button).data('for-header-url');

    var cityName = $(button).data('city-name');

    $('.institute-table-title').text(cityName);

    if (city_id) {
      $.ajax({
        headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        type: "post",
        url: ajaxcityurl,
        dataType: "json",
        data: { city_id: city_id },
        beforeSend: function () {
          // Optional loading spinner can go here
        },
        success: function (response) {
          if (response.error) {
            toastr.error(response.error);
          } else {
            loadDT(dt_ajax_table, config);

            /*
            $.ajax({
              headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              },
              type: "post",
              url: forHeaderAjaxUrl,
              dataType: "html",
              data: { city_id: city_id },
              success: function (data) {//alert(data);
                $('.institute-table-title').text(data);  // res.html should contain the city name/title
              },
              error: function () {
                console.warn("Failed to fetch header title.");
              }
            });
            */
          }
        },
        error: function (XMLHttpRequest, textStatus, errorThrown) {
          toastr.error("Something went wrong! Please try again");
        }
      });
    }
  }
  $(document).on('click', '.city_button', function () {
    loadCityData(this);
  });

  $(document).ready(function () {
    var firstActive = $('.first-active-button');
    if (firstActive.length) {
        loadCityData(firstActive);
    }
  });
  

});