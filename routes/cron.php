<?php

Route::prefix('cron')->group(function (){
  Route::any('/notification/user/set-remainder-mail/{client_id}','CronController@set_remainder_notification')->name('cron.set_remainder_notification');
  Route::any('/notification/user/remainder-mail/{client_id}','CronController@send_remainder_notification')->name('cron.remainder_notification');
  Route::any('/set_whatsapp_msg_for_absent_students/{client_id}','CronController@set_whatsapp_msg_for_absent_students')->name('cron.set_whatsapp_msg_for_absent_students');
  Route::any('/whatsapp/{client_id}','CronController@sendWhatsappAlert')->name('cron.whatsappAlert');
});