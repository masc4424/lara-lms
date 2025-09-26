<?php

Route::prefix('cron')->group(function (){
  Route::any('/notification/user/remainder-mail','CronController@remainder_notification')->name('cron.remainder_notification');
  Route::any('/whatsapp','CronController@sendWhatsappAlert')->name('cron.testWhatsapp');
});