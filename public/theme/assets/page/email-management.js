'use strict';

//Datatable
$(function () {
  if($("#editor1").length>0) initCkeditor('editor1');

  $('input[name="user_type"]').change(function() {
    var user_type_value = $(this).val();
    if(user_type_value == 'all_users')
    {
      $("#all_user_container").css({ display: "block" });
      $("#specific_user_container").css({ display: "none" });
    }
    else
    {
      $("#all_user_container").css({ display: "none" });
      $("#specific_user_container").css({ display: "block" });
    }
  });
});

function repeater_fun_account()
{
        var formRepeater_account = $('#repeater_account');
        // Initialize repeater
        formRepeater_account.repeater({
            show: function () {
                $(this).slideDown();
            },
            hide: function (deleteElement) {
                if (confirm('Are you sure you want to delete this element?')) {
                    $(this).slideUp(deleteElement);
                }
            }
        });

}
function repeater_fun_course()
{
  var formRepeater_course = $('#repeater_course');
  // Form Repeater
  formRepeater_course.repeater({
            show: function () {
                $(this).slideDown();
            },
            hide: function (deleteElement) {
                if (confirm('Are you sure you want to delete this element?')) {
                    $(this).slideUp(deleteElement);
                }
            }
        });
}