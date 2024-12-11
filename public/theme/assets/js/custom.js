

'use strict';
(function () {
  $(document).on('change', 'select.filter_data', function() {
    var data = {};
    console.log($(this).data('next-value'));
    var nextElement = $('select#'+$(this).data('next-id')),
        nextElementId = $(this).attr('data-next-value'),
        ajaxUrl = $(this).data('next-url');
        if($(this).attr('data-id')) {
          data[$(this).attr('data-id')] = $(this).val();
        } else {
          data[$(this).attr('id')] = $(this).val();
        }
    if(nextElement.length>0 && $(this).val()) 
    {
      var Placeholder1 = nextElement.data('placeholder');
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: ajaxUrl,
        dataType: "json",
        data: data,
        beforeSend:function() {
          nextElement.data('placeholder', 'Loading...').select2({
            placeholder: 'Loading...'
          });
          
        },
        success:function(data){
          var html = "<option value=''>Select</option>";
          $.each(data, function(id, value) {
            html+= "<option value='"+id+"'"
            if(nextElementId && id==nextElementId) {
              html+= " selected"
            }
            html+= ">"+value+"</option>"
          })
          nextElement.html(html);
          nextElement.change();
        },
        complete:function() {
          nextElement.data('placeholder', Placeholder1).select2({
            placeholder: Placeholder1
          });
          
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
    var nextElement = $('select#'+$(this).data('next-id')),
        nextElementId = $(this).data('next-value'),
        ajaxUrl = $(this).data('next-url');

    var successNextElement = $('select#'+$(this).data('success-next-id')),
        successNextElementId = $(this).data('success-next-value'),
        successAjaxUrl = $(this).data('success-next-url');

    if(nextElement.length>0 && $(this).val()) 
    {
      var data = {};
      var Placeholder1 = nextElement.data('placeholder');
      $('.filter_multi').each(function() {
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
        beforeSend:function() {
          nextElement.data('placeholder', 'Loading...').select2({
            placeholder: 'Loading...'
          });
        },
        success:function(data){
          var html = "<option value=''>Select</option>";
          $.each(data, function(id, value) {
            html+= "<option value='"+id+"'"
            if(nextElementId && id==nextElementId) {
              html+= " selected"
            }
            html+= ">"+value+"</option>"
          })
          nextElement.html(html);
          nextElement.change();
          if(successNextElement.length>0) 
          {
            var data = {};
            var Placeholder2 = successNextElement.data('placeholder');
            $('.filter_multi').each(function() {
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
              beforeSend:function() {
                successNextElement.data('placeholder', 'Loading...').select2({
                  placeholder: 'Loading...'
                });
              },
              success:function(data){
                var html = "<option value=''>Select</option>";
                $.each(data, function(id, value) {
                  html+= "<option value='"+id+"'"
                  if(successNextElementId && id==successNextElementId) {
                    html+= " selected"
                  }
                  html+= ">"+value+"</option>"
                })
                successNextElement.html(html);
                successNextElement.change();
              },
              complete:function() {
                successNextElement.data('placeholder', Placeholder2).select2({
                  placeholder: Placeholder2
                });
              }
            });
          }
          else
          {
            successNextElement.empty();
          }
        },
        complete:function() {
          nextElement.data('placeholder', Placeholder1).select2({
            placeholder: Placeholder1
          });
          
        }
      });
    }
    else
    {
      nextElement.empty();
    }
  })
})();


