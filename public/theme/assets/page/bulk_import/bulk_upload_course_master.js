$(document).on('change', 'select#master-academic_group_id', function() {
    $("#exporttemplate").addClass('disablehref');
    var levelSelector = $('select#master-academic_struct_id');
    var id =$(this).val();
    if(id) 
    {
      var ajaxUrl = APP_ROUTES.accountLevel.replace("id", id);
      $.ajax({
        headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        url: ajaxUrl,
        dataType: "json",
        success:function(data){
          var html = "<option value=''>Select a level</option>";
          $.each(data, function(index, itemData) {
            html+= "<option value='"+itemData.academic_struct_id+"'>"+itemData.struct_name+"</option>"
          })
          levelSelector.html(html);
        }
      });
      $("#exporttemplate").removeClass('disablehref');
      generate_url();
    }
    else
    {
      $("#exporttemplate").addClass('disablehref');
      levelSelector.empty();
    }
  })
$(document).on('change', 'select#master-academic_struct_id', function() {
    generate_url()
});

function generate_url() {
    var academic_group_id=$("select#master-academic_group_id").find(":selected").val();
    var academic_struct_id=$("select#master-academic_struct_id").find(":selected").val();

    var ajaxurl=$("#exporttemplate").data('ajax-url');

    $.ajax({
         url: ajaxurl,
         data: {
           academic_group_id : academic_group_id,
           academic_struct_id : academic_struct_id,
           slug:'course_master',
           role:'course_master'
         },
         type: 'get',
         success: function(response) {
           $("#exporttemplate").removeClass('disablehref');
           $("#exporttemplate").attr('href',response);
         },
         error: function(XMLHttpRequest, textStatus, errorThrown) {
           toastr.error("Something went wrong! Please try again");
         }
       });
}