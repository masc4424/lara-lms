<?php


use App\FaqStudent;
use App\FaqInstructor;
use App\User;
use App\Setting;
use App\CourseClass;
use App\Course;

        Route::get('database/import', 'DatabaseController@demoimport')->name('import.view');
        Route::post('admin/import/demo', 'DatabaseController@importdatabase')->name('import.database');
        Route::post('admin/reset/demo', 'DatabaseController@resetdatabase')->name('reset.database');

        // Player Settings
        Route::get('/admin/playersetting','PlayerSettingController@get')->name('player.set');
        Route::post('/admin/playersetting/update','PlayerSettingController@update')->name('player.update');

        Route::get('admin/ads','AdsController@getAds')->name('ads');
        Route::post('admin/ads/insert','AdsController@store')->name('ad.store');

        Route::get('admin/ads/setting','AdsController@getAdsSettings')->name('ad.setting');

        Route::put('admin/ads/timer','AdsController@updateAd')->name('ad.update');

        Route::put('admin/ads/pop','AdsController@updatePopAd')->name('ad.pop.update');

        Route::delete('admin/ads/delete/{id}','AdsController@delete')->name('ad.delete');

        Route::get('admin/ads/create','AdsController@create')->name('ad.create');

        Route::get('admin/ads/edit/{id}','AdsController@showEdit')->name('ad.edit');

        Route::put('admin/ads/edit/{id}','AdsController@updateADSOLO')->name('ad.update.solo');

        Route::put('admin/ads/video/{id}','AdsController@updateVideoAD')->name('ad.update.video');

        Route::post('admin/ads/bulk_delete', 'AdsController@bulk_delete');

       





        Route::resource('order', 'OrderController');

        Route::resource('blog', 'BlogController');

        Route::resource('usermessage', 'ContactUsController');




        Route::resource("admin/country","CountryController");
        Route::resource("admin/state","StateController");
        Route::resource("admin/city","CityController");

        Route::resource('page','PageController');
        Route::resource('/testimonial','TestimonialController');
        Route::resource('slider','SliderController');
        Route::resource('trusted','TrustedController');




       
        Route::post('reposition/class', 'CourseclassController@sort')->name('class-sort');
        Route::get('reposition/slider', 'SliderController@reposition')->name('slider_reposition');
        Route::post('reposition/chapter', 'CoursechapterController@sort')->name('chapter-sort');


        
        Route::resource('assignment', 'AssignmentController');
        Route::resource('appointment', 'AppointmentController');

        Route::get('view/order/admin/{id}', 'OrderController@vieworder')->name('view.order');
        Route::get('all/assignment', 'AssignmentController@view')->name('assignment.view');
        Route::get('view/assignment/{id}', 'AssignmentController@assignment')->name('list.assignment');
        Route::get('show/quizreport/{id}', 'QuizTopicController@showreport')->name('show.quizreport');

         

        

        Route::post('mailsetting/update','SettingController@updateMailSetting')->name('update.mail.set');
        Route::get('settings','SettingController@genreal')->name('gen.set');
        Route::post('setting/store','SettingController@store')->name('setting.store');
        Route::post('setting/seo','SettingController@updateSeo')->name('seo.set');
        Route::post('setting/addcss','SettingController@storeCSS')->name('css.store');
        Route::post('setting/addjs','SettingController@storeJS')->name('js.store');
        Route::post('setting/sociallogin/fb','SettingController@slfb')->name('sl.fb');
        Route::post('setting/sociallogin/gl','SettingController@slgl')->name('sl.gl');
        Route::post('setting/sociallogin/git','SettingController@slgit')->name('sl.git');
        Route::post('setting/sociallogin/amazon','SettingController@slamazon')->name('sl.amazon');
        Route::post('setting/sociallogin/linkedin','SettingController@sllinkedin')->name('sl.linkedin');
        Route::post('setting/sociallogin/twitter','SettingController@sltwitter')->name('sl.twitter');

        Route::get('/admin/api','ApiController@setApiView')->name('api.setApiView');
        Route::post('admin/api','ApiController@changeEnvKeys')->name('api.update');
        Route::put('/review/update/{id}','ReviewratingController@update')
        ->name('review.update');

        Route::resource('facts', 'SliderfactsController');
        Route::get('coursetext', 'CoursetextController@show');
        Route::put('coursetext/update', 'CoursetextController@update');
        Route::get('getstarted', 'GetstartedController@show');
        Route::put('getstarted/update', 'GetstartedController@update');

        Route::resource('reports','ReportReviewController');
        Route::get('aboutpage', 'AboutController@show')->name('about.page');
        Route::put('aboutupdate', 'AboutController@update');
        Route::get('comingsoon', 'ComingSoonController@show')->name('comingsoon.page');
        Route::put('comingsoonupdate', 'ComingSoonController@update');
        Route::get('careers', 'CareersController@show')->name('careers.page');
        Route::put('careers/update', 'CareersController@update');
        Route::resource('faq','FaqController');
        Route::resource('faqinstructor','FaqInstructorController');
        Route::resource('carts', 'CartController');

        Route::get('currency', 'CurrencyController@show');
        Route::put('currency/update', 'CurrencyController@update');

        Route::get('widget', 'WidgetController@edit')->name('widget.setting');
        Route::put('widget/update', 'WidgetController@update');
        Route::post('admin/class/{id}/addsubtitle','SubtitleController@post')->name('add.subtitle');
        Route::post('admin/class/{id}/delete/subtitle','SubtitleController@delete')->name('del.subtitle');

        Route::get('frontslider', 'CategorySliderController@show')->name('category.slider');
        Route::put('frontslider/update', 'CategorySliderController@update');

        Route::resource('coupon','CouponController');
        
        

        Route::resource('admin/report/view','CourseReportController');

        Route::get('banktransfer', 'BankTransferController@show')->name('bank.transfer');
        Route::put('banktransfer/update', 'BankTransferController@update');

        Route::get('admin/lang/create', 'LanguageController@create')->name('show.create');

        Route::get('admin/lang/edit/{id}', 'LanguageController@edit')->name('show.edit');

        Route::put('admin/lang/update/{id}', 'LanguageController@update')->name('languages.update');

        Route::delete('admin/lang/delete/{id}', 'LanguageController@destroy')->name('languages.destroy');

        Route::post('admin/lang/store', 'LanguageController@store')->name('show.store');

        Route::get('admin/lang', 'LanguageController@showlang')->name('show.lang');

        Route::get('admin/frontstatic/{local}', 'LanguageController@frontstaticword')->name('frontstatic.lang');

        Route::post('/admin/update/{lang}/frontTranslations/content','LanguageController@frontupdate')->name('static.trans.update');

        Route::get('admin/adminstatic/{local}', 'LanguageController@adminstaticword')->name('adminstatic.lang');

        Route::post('/admin/update/{lang}/adminTranslations/content','LanguageController@adminupdate')->name('admin.static.update');

        Route::get('admin/flashmsg/{local}', 'LanguageController@flashmsgword')->name('flashmsg.lang');

        Route::get('admin/lang/email/{local}', 'LanguageController@emailstaticword')->name('email.static');

        Route::post('admin/lang/email/update/{local}', 'LanguageController@emailupdate')->name('email.update');

        Route::get('/switch-lang/{locale}', 'LanguageController@switchLanguage')->name('switch.lang');

        Route::post('/flashmsg/update/{lang}/flashmsgTranslations/content','LanguageController@flashupdate')->name('flashmsg.update');

        Route::get('admin/pwa', 'PwaSettingController@index')->name('show.pwa');

        Route::post('/admin/pwa/update/manifest','PwaSettingController@updatemanifest')->name('manifest.update');

        Route::post('/admin/pwa/update/sw','PwaSettingController@updatesw')->name('sw.update');

        Route::post('/admin/pwa/update/icons','PwaSettingController@updateicons')->name('icons.update');

        Route::post('/admin/manualcity','CityController@addcity')->name('city.manual');

        Route::post('/admin/manualstate','StateController@addstate')->name('state.manual');

        Route::resource('user/question/report','QuestionReportController');

        // adsense routes
        Route::get('/admin/adsensesetting/','AdsenseController@index')->name('adsense');
        Route::put('/admin/adsensesetting','AdsenseController@update')->name('adsense.update');

        Route::get('admin/ipblock', 'IPBlockController@view')->name('ipblock.view');
        Route::post('admin/ipblock/update', 'IPBlockController@update')->name('ipblock.update');

        // sitemap routes
        Route::post('sitemap', 'SiteMapController@sitemap');
        Route::get('show/sitemap', 'SiteMapController@index')->name('show.sitemap');
        Route::post('download/sitemap', 'SiteMapController@download')->name('download.sitemap');

        // whatsapp button routes
        Route::get('whatsapp/settings', 'WhatsappButtonController@show')->name('whatsapp.button');
        Route::post('whatsapp/update', 'WhatsappButtonController@update')->name('whatsapp.update');

        Route::get('recordings/meeting','BigBlueController@getrecordings')->name('download.meeting');
        

       

        Route::get('admin/coloroption', 'ColorOptionController@index')->name('coloroption.view');
        Route::post('admin/coloroption/update', 'ColorOptionController@update')->name('coloroption.update');
        Route::get('admin/coloroption/reset', 'ColorOptionController@reset')->name('coloroption.reset');

        Route::get('database/backup', 'DatabaseController@index')->name('database.backup');
        Route::post('database/genrate', 'DatabaseController@genrate')->name('database.genrate');
        Route::post('database/delete', 'DatabaseController@deletebackup')->name('database.delete');

        Route::get('database/download/{filename}', 'DatabaseController@download')->name('database.download');
        Route::post('database/dump', 'DatabaseController@update')->name('database.dump');

        Route::resource('advertisement','AdvertisementController');

        Route::resource('manualpayment','ManualPaymentController');

        Route::get('order/enroll/{user_id}', 'OrderController@enrollUser')->name('order.enrolluserview');


        Route::resource('attandance','AttandanceController');
        Route::get('view/users/{id}', 'AttandanceController@enrolled')->name('enrolled.users');
        Route::get('user/attandance/{id}/{course}', 'AttandanceController@attandance')->name('user.attandance');

        Route::get('/admin/push-notifications','OneSignalNotificationController@index')->name('onesignal.settings');
        Route::post('/admin/onesignal/keys','OneSignalNotificationController@updateKeys')->name('onesignal.update');
        Route::post('/admin/push-notifications','OneSignalNotificationController@push')->name('admin.push.notif');


      


        Route::get('quick/update', 'ReplaceFilesController@index')->name('quick.update');
        Route::post('replace', 'ReplaceFilesController@replace')->name('replace');

        Route::get('twilio/settings','TwilioController@index')->name('twilio.settings');
        Route::post('twilio/update','TwilioController@update')->name('twilio.update');


        Route::get('activity/users','UserActivityController@index')->name('activity.index');
        Route::post('activity/delete/{id}','UserActivityController@delete')->name('activity.delete');

        Route::get('remove/public','SupportController@index')->name('remove.public');
        Route::post('add/content','SupportController@addcontent')->name('add.content');
        Route::post('create/file','SupportController@createfile')->name('create.file');

        Route::resource('subscription/plan','InstructorPlanController');
        Route::resource('orders/subscription', 'SubscribedOrdersController');

        

        Route::resource('directory','SeoDirectoryController');
        Route::get('/directory/show/{id}/{city}', 'SeoDirectoryController@view')->name('directory.view');


        // ====== jisti meeting start ==========
        Route::get('jitsi-dashboard', 'JitsiController@jitsidashboard')->name('jitsi.dashboard');
        Route::get('jitsi-create', 'JitsiController@jitsicreate')->name('jitsi.create');
        Route::post('jitsi-meeting-save', 'JitsiController@savejitsimeeting')->name('jitsi.meeting.save');
        Route::delete('delete-meeting/{id}', 'JitsiController@deletemeeting')->name('deletemeeting.jitsi');
        // ====== jisti meeting end =============


        // ======== googlemeet start =============================
        Route::prefix('googlemeet')->group(function (){

            Route::get('dashboard','GoogleMeetController@dashboard')->name('googlemeet.index');
            Route::get('create/meeting','GoogleMeetController@create')->name('googlemeet.meeting.create');
            Route::post('store/new/meeting','GoogleMeetController@store')->name('googlemeet.store');
            Route::delete('delete/meeting/{id}','GoogleMeetController@delete')->name('googlemeet.delete');
            Route::get('edit/meeting/{meetingid}','GoogleMeetController@edit')->name('googlemeet.edit');
            Route::post('update/meeting/{meetingid}','GoogleMeetController@updatemeeting')->name('googlemeet.update');
            Route::post('googlement-token/update','GoogleMeetController@googleupdatefile')->name('googlemeet.updatefile');
        });

        Route::get('setting','GoogleMeetController@googlemeetsetting')->name('googlemeet.setting');
        Route::get('setting','GoogleMeetController@googlemeetsetting')->name('googlemeet.setting');
        Route::get('oauth', ['as' => 'oauthCallback', 'uses' => 'GoogleMeetController@oauth']);

        Route::get('googlemeet/allmeeting', 'GoogleMeetController@allgooglemeeting')->name('googlemeet.allgooglemeeting');
        // ======== googlemeet end ===============================

        Route::get('/admin/addon', 'AddonController@addon')->name('admin.addon');
        Route::get('/admin/add/addon', 'AddonController@addaddon')->name('add.addon');
        Route::post('/admin/install/addon', 'AddonController@installaddon')->name('install.addon');
        Route::post('/admin/addon/status/{module}', 'AddonController@status')->name('status.addon');
        Route::post('/admin/addon/delete/{module}', 'AddonController@delete')->name('addon.delete');

   

    
        Route::get('teacher/dashboard', 'TeacherController@index')->name('teacher.dashboard');
        Route::get('teacher/getExamAjax', 'TeacherController@getExamAjax')->name('teacher.getExamAjax');

        Route::post('teacher/search-papers','TeacherController@search_papers')->name('teacher.searchpapers');

        Route::get('teacher/assessment/{id}','TeacherController@assessment')->name('teacher.assessment');

        Route::any('teacher/assessment-store/{id}','TeacherController@assessmentStore')->name('teacher.assessment-store');

        Route::get('teacher/reports-analytics', 'TeacherController@reports_analytics')->name('teacher.reportsandanalytics');


        // Involment routes
        Route::get('/admin/request/involve/','RequestInvolveController@index')->name('allrequestinvolve');
        Route::post('/admin/involve/create/{id}','InvolvementController@store')->name('involve.store');
        Route::get('/involve/request', 'InvolvementController@index')->name('involve.request.index');
        Route::post('/involve/request/edit/{id}', 'InvolvementController@update')->name('involve.request.edit');
        Route::delete('/involve/request/destroy/{id}', 'InvolvementController@destroy')->name('involve.request.destroy');
        Route::get('/involve/request/allinvolvements', 'InvolvementController@show')->name('involve.request');

        Route::get('payout/download/{id}', 'CompletedPayoutController@pdfdownload')->name('payout.download');

        Route::get('rejected/courses', 'CourseReviewController@rejected')->name('courses.reject');
        Route::get('rejected/view/{id}', 'CourseReviewController@rejectedview')->name('courses.view');

        // Route::prefix('settings')->group(function (){
        //     Route::get('/', 'ClientSettingsValueController@index')->name('settings.index');
        // });