

'use strict';

(function () {
  $(document).on('change', 'select.filter_data', function() {
    var data = {};

    var identifier = $(this).data('identifier');
    if (typeof identifier === "undefined" || identifier === null || identifier === "") {
      identifier = 'id';
    }
    var identifierValue = identifier=='class' ? '.' : '#';

    var nextElement = $('select'+identifierValue+$(this).data('next-id')),
        nextElementId = $(this).attr('data-next-value'),
        ajaxUrl = $(this).data('next-url');

    var successNextElement = $('select'+identifierValue+$(this).data('success-next-id')),
        successNextElementId = $(this).data('success-next-value'),
        successAjaxUrl = $(this).data('success-next-url');

    if($(this).attr('data-id')) {
      data[$(this).attr('data-id')] = $(this).val();
    } else {
      data[$(this).attr('id')] = $(this).val();
    }

    if(nextElement.length>0 && $(this).val()) 
    {
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: ajaxUrl,
        dataType: "json",
        data: data,
        success:function(responseNextData){
          var isFirst = true;
          var html = "<option value=''>Select</option>";
          $.each(responseNextData, function(id, value) {
            html+= "<option value='"+id+"'"
            if(nextElementId && (id==nextElementId || (nextElementId=='first' && isFirst==true))) {
              html+= " selected"
            }
            html+= ">"+value+"</option>"
            isFirst = false;
          })
          nextElement.html(html);
          if(nextElementId) {
            nextElement.change();
          }
          if(successNextElement.length>0) 
          {
            $.ajax({
              headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              },
              url: successAjaxUrl,
              dataType: "json",
              data: data,
              success:function(responseSuccessNextData){
                var isFirst = true;
                var html = "<option value=''>Select</option>";
                $.each(responseSuccessNextData, function(id, value) {
                  html+= "<option value='"+id+"'"
                  if(successNextElementId && (id==successNextElementId || (successNextElementId=='first' && isFirst==true))) {
                    html+= " selected"
                  }
                  html+= ">"+value+"</option>"
                  isFirst = false;
                })
                successNextElement.html(html);
                if(successNextElementId) {
                  successNextElement.change();
                }
                
              }
            });
          }
          else
          {
            successNextElement.empty();
            successNextElement.val('').change();
          } 
        }
      });
    }
    else
    {
      nextElement.empty();
      nextElement.val('').change();
    }
  })

  $(document).on('change', 'select.filter_multi', function() {
    if($(this).parents('.filter-wrapper').length>0) { // IF two Advanced Filter in one page
      var filter_multi = $(this).parents('.filter-wrapper').find('.filter_multi');
    } else {
      var filter_multi = $('.filter_multi');
    }

    var identifier = $(this).data('identifier');
    if (typeof identifier === "undefined" || identifier === null || identifier === "") {
      identifier = 'id';
    }
    var identifierValue = identifier=='class' ? '.' : '#';

    var nextElement = $('select'+identifierValue+$(this).data('next-id')),
        nextElementId = $(this).data('next-value'),
        ajaxUrl = $(this).data('next-url');

    var successNextElement = $('select'+identifierValue+$(this).data('success-next-id')),
        successNextElementId = $(this).data('success-next-value'),
        successAjaxUrl = $(this).data('success-next-url');

    if(nextElement.length>0 && $(this).val()) 
    {
      var data = {};
      filter_multi.each(function() {
        if($(this).attr('data-id')) {
          data[$(this).attr('data-id')] = $(this).val();
        } else {
          data[$(this).attr('id')] = $(this).val();
        }
      })
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: ajaxUrl,
        dataType: "json",
        data: data,
        success:function(responseNextData){
          var isFirst = true;
          var html = "<option value=''>Select</option>";
          $.each(responseNextData, function(id, value) {
            html+= "<option value='"+id+"'"
            if(typeof nextElementId === 'string' && nextElementId.includes(',')) {
                // nextElementId is a comma-separated string
                const ids = nextElementId.split(',');
                if (ids.includes(id.toString())) {
                  html+= " selected"
                }
            } else {
                // nextElementId is a single value
                if (nextElementId == id || (nextElementId == 'first' && isFirst == true)) {
                  html+= " selected"
                }
            }
            html+= ">"+value+"</option>"
            isFirst = false;
          })
          nextElement.html(html);
          if(nextElementId) {
            nextElement.change();
          }
          if(successNextElement.length>0) 
          {
            var data = {};
            filter_multi.each(function() {
              if($(this).attr('data-id')) {
                data[$(this).attr('data-id')] = $(this).val();
              } else {
                data[$(this).attr('id')] = $(this).val();
              }
            })
            $.ajax({
              headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
              },
              url: successAjaxUrl,
              dataType: "json",
              data: data,
              success:function(data){
                var isFirst2 = true;
                var html = "<option value=''>Select</option>";
                $.each(data, function(id, value) {
                  html+= "<option value='"+id+"'"
                  if(successNextElementId && (id==successNextElementId || (successNextElementId=='first' && isFirst2==true))) {
                    html+= " selected"
                  }
                  html+= ">"+value+"</option>"
                  isFirst2 = false;
                })
                successNextElement.html(html);
                if(successNextElementId) {
                  successNextElement.change();
                }
              }
            });
          }
          else
          {
            successNextElement.empty();
          }
        }
      });
    }
    else
    {
      nextElement.empty();
    }
  })

})();


