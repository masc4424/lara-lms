'use strict';

//Datatable
$(function () {
  
    // $('a.list-details').on('click', function(event) {
    //     event.preventDefault();
        
    //     var faqid = $(this).data('faqid'),
    //     ajaxFormUrl = $(this).data('url'),
    //     search_list = $('#search_list').val();


        
        
    // });

    var searchContentWrapper = $('.input-group1'),
        searchContent = $('#faq_search_list'),
        ajaxUrl = $('#faq_search_list').data('url');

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
      url: ajaxUrl, //? Use your own search api instead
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
              menu: 'navbar-search-suggestion py-1 mt-2',
              cursor: 'active',
              suggestion: 'accrodion-wrapper-an suggestion d-flex justify-content-between px-0 pb-1 w-100'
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
              header: '',
              suggestion: function ({ url, name }) {
                return (
                  '<a href="' +
                  url +
                  '">' +
                  // '<div>' +
                  // '<span class="align-middle">' +
                  // name +
                  // '</span>' +
                  // '</div>' +

                  '<div class="card w-100 mx-2 mb-2"><div class="accordion-header align-items-center d-flex justify-content-between m-2"><div class="d-flex">' +
                  name +
                  '</div><div class="d-flex"><i class="ti ti-chevron-right me-1"></i></div></div></div>' +

                  '</a>'
                );
              },
              notFound:
                '<div class="not-found px-3 py-2 text-center">' +
               // '<h6 class="suggestions-header text-primary mb-2">Course Content</h6>' +
               // '<p class="py-2 mb-0"><i class="ti ti-alert-circle ti-xs me-2"></i> No Results Found</p>' +
                '<img class=" mb-2" src="../../images/default/faq_search.png">' +
                '<h6 class="suggestions-header text-center mb-2">No questions found.</h6>' +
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

          $('.question-tab').show();
          // Fade content backdrop
          //contentBackdrop.addClass('fade').removeClass('show');
        });

      // On searchContent keyup, Fade content backdrop if search input is blank
      searchContent.on('keyup', function () {
        if (searchContent.val() == '') {
            $('.question-tab').show();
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
        $('.question-tab').hide();
      psSearch.update();
    });
  }


  
    
});

$('.accrodion-wrapper-an').on('click', function(event) {alert("12345");
      //  $('.question-tab').hide();
});