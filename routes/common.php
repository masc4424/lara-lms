<?php


use App\FaqStudent;
use App\FaqInstructor;
use App\User;
use App\Setting;
use App\CourseClass;
use App\Course;


   
    Route::view('/ipblock','ipblock')->name('ip.block');

    Route::view('/accessdenied','accessdenied')->name('inactive');
    Route::get('/offline','GuestController@offlineview');

    //Installer Routes
    Route::get('/install/proceed/Eula','InstallerController@eula')->name('installer');
    Route::post('/install/proceed/Eula','InstallerController@storeeula')->name('store.eula');
    Route::get('/install/proceed/servercheck','InstallerController@serverCheck')->name('servercheck');
    Route::post('/install/proceed/servercheck','InstallerController@storeserver')->name('store.server');
    Route::get('verifylicense','InstallerController@verifylicense')->name('verifylicense');
    Route::get('install/proceed/verifyapp','InstallerController@verify')->name('verifyApp');
    Route::post('verifycode','InitializeController@verify');
    Route::get('/install/proceed/step1','InstallerController@index')->name('installApp');
    Route::post('store/step1','InstallerController@step1')->name('store.step1');
    Route::get('get/step2','InstallerController@getstep2')->name('get.step2');
    Route::post('store/step2','InstallerController@step2')->name('store.step2');
    Route::get('get/step3','InstallerController@getstep3')->name('get.step3');
    Route::post('store/step3','InstallerController@storeStep3')->name('store.step3');
    Route::get('get/step4','InstallerController@getstep4')->name('get.step4');
    Route::post('store/step4','InstallerController@storeStep4')->name('store.step4');
    Route::get('get/step5','InstallerController@getstep5')->name('get.step5');
    Route::post('store/step5','InstallerController@storeStep5')->name('store.step5');
    Route::get('bigblue/api/callback','BigBlueController@logout');
    Route::any('/scorm/preview/{encrypted}','ScormPreviewController@preview')->name('scorm.preview');
    Route::post('/course/save-scorm-progress', 'ScormPreviewController@saveScormProgress')->name('course.save-scorm-progress');
    Route::post('/course/get-scorm-progress', 'ScormPreviewController@getScormProgress')->name('course.get-scorm-progress'); 

    Route::middleware(['IsInstalled' ,'switch_languages'])->group(function () {

        // Auth Routes
        Route::get('auth/{provider}', 'Auth\AuthController@redirectToProvider');
        Route::get('auth/{provider}/callback', 'Auth\AuthController@handleProviderCallback');


        Route::middleware(['is_verified'])->group(function () {

            Route::get('/', 'Auth\LoginController@authenticated');


        });

        Auth::routes(['verify' => true]);

        Route::get('email/verify', 'Auth\VerificationController@show')->name('verification.notice');
        Route::get('email/verify/{id}/{hash}', 'Auth\VerificationController@verify')->name('verification.verify');
        Route::get('email/resend', 'Auth\VerificationController@resend')->name('verification.resend');
     

       

        
        Route::middleware(['is_verified', '2fa'])->group(function () {

            Route::resource('requestinstructor', 'InstructorRequestController');
            Route::get('instructor/{id}/{name}', 'InstructorSettingController@instructorprofile')->name('instructor.profile');

            Route::post('rating/show/{id}','ReviewratingController@rating')->name('course.rating');
            Route::post('reports/insert/{id}','ReportReviewController@store')->name('report.review');
            Route::get('/course/{id}/{slug}','CourseController@CourseDetailPage')->name('user.course.show');
            Route::get('all/blog','BlogController@blogpage')->name('blog.all');
            Route::get('about/show','AboutController@aboutpage')->name('about.show');
            
            Route::get('show/careers','CareersController@careerpage')->name('careers.show');
            Route::get('detail/blog/{id}','BlogController@blogdetailpage')->name('blog.detail');
            Route::get('gotomycourse', 'CourseController@mycoursepage')->name('mycourse.show');

            Route::get('show/help', function(){
            $data = FaqStudent::first();
            $item = FaqInstructor::first();
            return view('front.help.faq',compact('data', 'item')); 
            })->name('help.show');

            Route::get('pages/{slug}','PageController@showpage')->name('page.show');

            Route::post('show/wishlist/{id}','WishlistController@wishlist');
            Route::post('remove/wishlist/{id}','WishlistController@removewishlist');

            Route::get('enroll/show/{id}', 'EnrollmentController@enroll')->name('show.enroll');

            Route::get('/coursecontent/{id}/{slug}', 'CourseController@CourseContentPage')->name('course.content');

            Route::post('addquestion/{id}','QuestionanswerController@question');
            Route::post('addanswer/{id}','AnswerController@answer');

            Route::get('all/wishlist', 'WishlistController@wishlistpage')->name('wishlist.show');
            Route::post('delete/wishlist/{id}', 'WishlistController@deletewishlist');

            Route::post('addtocart', 'CartController@addtocart')->name('addtocart');
            Route::post('removefromcart/{id}','CartController@removefromcart')
              ->name('remove.item.cart');
            Route::get('all/cart', 'CartController@cartpage')->name('cart.show');
            Route::post('gotocheckout', 'CheckoutController@checkoutpage');
            
            Route::get('notifications/{id}', 'NotificationController@markAsRead')
            ->name('markAsRead');
            Route::get('delete/notifications', 'NotificationController@delete')
            ->name('deleteNotification');

            Route::get('/view', 'DownloadController@getDownload');
            Route::get('/download/{id}', 'DownloadController@getDownload')->name('downloadPdf')->middleware('auth');

            
            

            Route::post('apply/instructor', 'InstructorRequestController@instructor')
            ->name('apply.instructor');

            Route::get('search', 'SearchController@index')->name('search');

            Route::get('/user/movie/time/{endtime}/{movie_id}/{user_id}','TimeHistoryController@movie_time');

            Route::get('all/purchase', 'OrderController@purchasehistory')->name('purchase.show');
            Route::get('invoice/show/{id}', 'OrderController@invoice')->name('invoice.show');
            
            Route::get('profile/show/{id}', 'UserProfileController@userprofilepage')->name('profile.show');
            Route::put('/edit/{id}','UserProfileController@userprofile')->name('user.profile');

            Route::post('course/reports/{id}','CourseReportController@store')->name('course.report');

            Route::get('watch/course/{id}', 'WatchController@watch')->name('watchcourse');
            Route::get('watch/courseclass/{id}', 'WatchController@watchclass')->name('watchcourseclass');
            Route::get('audio/courseclass/{id}', 'WatchController@audioclass')->name('audiocourseclass');

            Route::get('language-switch/{local}', 'LanguageSwitchController@languageSwitch')->name('languageSwitch');

            Route::get("country/dropdown","CountryController@upload_info");
            Route::get("country/gcity","CountryController@gcity");

            Route::view('terms_condition', 'terms_condition');
            Route::view('privacy_policy', 'privacy_policy');

            Route::get('detail/faq/{id}','HelpController@faqstudentpage')->name('faq.detail');
            Route::get('faqinstructor/detail/{id}','HelpController@faqinstructorpage')->name('faqinstructor.detail');

            Route::view('user_contact', 'front.contact');
            Route::post('contact/user', 'ContactUsController@usermessage')
            ->name('contact.user');

            Route::get('tabcontent/{id}','TabController@show');

            Route::post('paywithpaypal', 'PaypalController@payWithpaypal')->name('payWithpaypal');
            Route::get('getpaymentstatus', 'PaypalController@getPaymentStatus')->name('status');

            Route::get('event', 'InstaMojoController@index');
            Route::post('pay', 'InstaMojoController@pay');
            Route::get('pay-success', 'InstaMojoController@success');

            Route::get('stripe', 'StripePaymentController@stripe');
            Route::post('paytostripe', 'StripePaymentController@payStripe')->name('stripe.pay');

            

            Route::get('razorpay', 'RazorpayController@pay')->name('pay');
            Route::post('dopayment', 'RazorpayController@dopayment')->name('dopayment');

            Route::post('/paywithpaystack', 'PayStackController@redirectToGateway')->name('paywithpaystack');
            Route::get('callback', 'PayStackController@handleGatewayCallback')->name('paystack.callback'); 

            Route::post('/paywithpayment', 'PaytmController@order')->name('paywithpayment');
            Route::post('payment/status', 'PaytmController@paymentCallback');

            Route::post('process/banktransfer', 'BankTransferController@banktransfer');

            Route::post('apply/coupon', 'ApplyCouponController@applycoupon');

            Route::post('removecoupon/{id}','ApplyCouponController@remove')
              ->name('remove.coupon');
            
            Route::get('watchcourse/in/frame/{url}/{course_id}', 'WatchController@view')->name('watchinframe');

            Route::get('start_quiz/{id}', 'QuizStartController@quizstart')->name('start_quiz');
            Route::post('/start_quiz/store/{id}','QuizStartController@store')->name('start.quiz.store');
            Route::get('finish/{id}','QuizStartController@show')->name('start.quiz.show');

            Route::get('invoice/download/{id}', 'OrderController@pdfdownload')->name('invoice.download');

            Route::get('watch/lightbox/{id}', 'WatchController@lightbox')->name('lightbox');

            Route::post('question/reports/{id}','QuestionReportController@store')->name('question.report');

            Route::get('cirtificate/{id}', 'CertificateController@show')->name('cirtificate.show');

            Route::get('cirtificate/download/{id}', 'CertificateController@pdfdownload')->name('cirtificate.download');

            Route::get('answersheet/{id}', 'QuizTopicController@delete')->name('answersheet');
            Route::get('tryagain/{id}', 'QuizStartController@tryagain')->name('tryagain');

            Route::get('admin/instructor/settings', 'InstructorSettingController@view')->name('instructor.settings');
            Route::post('admin/instructor/update', 'InstructorSettingController@update')->name('instructor.update');
            Route::get('add/settings', 'InstructorSettingController@instructor')->name('instructor.pay');
            Route::post('instructor/payout/{id}', 'InstructorSettingController@settings')->name('instructor.payout');
            Route::get('pending/payout', 'PayoutController@pending')->name('pending.payout');
            Route::get('admin/instructor', 'AdminPayoutController@index')->name('admin.instructor');
            Route::get('admin/pending/{id}', 'AdminPayoutController@pending')->name('admin.pending');
            Route::get('admin/paid/{id}', 'AdminPayoutController@paid')->name('admin.paid');
            Route::post('admin/payout/bulk_payout/{id}', 'AdminPayoutController@bulk_payout');

            Route::post('admin/paypal/{id}', 'PaymentController@paypal')->name('admin.paypal');
            Route::post('admin/banktransfer/{id}', 'PaymentController@banktransfer')->name('admin.banktransfer');
            Route::post('admin/paytm/{id}', 'PaymentController@paytm')->name('admin.paytm');

            Route::get('admin/completed/payout', 'CompletedPayoutController@show')->name('admin.completed');
            Route::get('payout/completed/view/{id}', 'CompletedPayoutController@view')->name('completed.view');

            Route::get('admin/meeting/show', 'MeetingController@index')->name('meeting.show');
            Route::delete('destroy/meeting/{id}','MeetingController@destroy')->name('zoom.destroy');

            Route::post('course/checked/{id}', 'CourseProgressController@checked');

            Route::post('bundle/cart/{id}', 'BundleCourseController@addtocart')->name('bundlecart');
            Route::get('bundle/detail/{id}', 'BundleCourseController@detailpage')->name('bundle.detail');
            Route::get('bundle/enroll/{id}', 'BundleCourseController@enroll')->name('bundle.enroll');

            Route::get('bbl/detail/{id}', 'BigBlueController@detailpage')->name('bbl.detail');

            Route::get('join/meeting/{meetingid}','BigBlueController@joinview')->name('bbluserjoin');
            Route::post('api/join/meeting','BigBlueController@apiJoin')->name('bbl.api.join');

            Route::post('course/assignment/{id}', 'AssignmentController@submit')->name('assignment.submit');
            Route::post('assignment/delete/{id}', 'AssignmentController@delete');

            Route::post('course/appointment/{id}', 'AppointmentController@request')->name('appointment.request');
            Route::post('appointment/delete/{id}', 'AppointmentController@delete');

            Route::get('/activestatus', 'WatchCourseController@active');

            Route::get('active/courses', 'WatchCourseController@watchlist')->name('active.courses');
            Route::post('active/delete/{id}', 'WatchCourseController@delete')->name('active.delete');

            // payment routes
            Route::post('paywithpayu', 'PayUController@pay')->name('paywithpayu');
            Route::get('payu/payment/success', 'PayUController@success')->name('payu.success');

            Route::post('pay/via/cashfree', 'CashFreeController@pay')->name('cashfree.pay');
            Route::post('payviacashfree/success', 'CashFreeController@success');

            Route::post('payvia/moli/payment', 'MoliController@pay')->name('moli.pay');
            Route::get('/payviamoli/success', 'MoliController@success')->name('moli.pay.success');

            Route::post('payvia/skrill/payment', 'SkrillController@pay')->name('skrill.pay');
            Route::get('payvia/skrill/success', 'SkrillController@success');

            Route::post('payvia/rave/payment', 'RaveController@pay')->name('rave.pay');
            Route::get('/payvia/rave/success', 'RaveController@success')->name('rave.callback');

            Route::post('pay/via/omise', 'OmiseController@pay')->name('pay.via.omise');

            Route::post('payment/notify', 'PayHereController@notifyUrl' )->name('payhere.notifyUrl');
            Route::get ('payment/cancelUrl', 'PayHereController@cancelUrl')->name('payhere.cancelUrl');
            Route::get( 'payment/returnUrl', 'PayHereController@returnUrl' )->name('payhere.returnUrl');


            Route::get('zoom/dashboard', 'ZoomController@dashboard')->name('zoom.dashboard');

            Route::get('zoom/detail/{id}', 'ZoomController@detailpage')->name('zoom.detail');

            Route::get('refund/proceed/{id}', 'OrderController@refundview')->name('refund.proceed');
            Route::post('refund/request/{id}', 'OrderController@refundrequest')->name('refund.request');

            Route::resource('bankdetail','UserBankController');

            Route::post('iyzico/izy/payment', 'IyzController@pay')->name('izy.pay');
            Route::post('return/izy/success', 'IyzController@callback')->name('izy.callback');

            Route::get('confirmation', 'OrderController@confirmation' )->name('confirmation');

            Route::get('browse/', 'CategoriesController@categorypage')->name('category.page');
            Route::get('browse/subcategory/', 'CategoriesController@subcategorypage')->name('subcategory.page');
            Route::get('browse/childcategory/', 'CategoriesController@childcategorypage')->name('childcategory.page');

            Route::post('cancelsubscription', 'StripePaymentController@cancelSubscription')->name('stripe.cancelsubscription');

            Route::get('batch/detail/{id}', 'BatchController@detailpage')->name('batch.detail');
            Route::post('batch/cart/{id}', 'BatchController@batchcart')->name('batchcart');

            Route::post('/payvia/sslcommerze', 'SslCommerzPaymentController@index')->name('payvia.sslcommerze');
            Route::post('payvia/sslcommerze/success', 'SslCommerzPaymentController@success');
            Route::post('payvia/sslcommerze/fail', 'SslCommerzPaymentController@fail');
            Route::post('payvias/sslcommerze/cancel', 'SslCommerzPaymentController@cancel');
            Route::post('/payvia/sslcommerze/ipn', 'SslCommerzPaymentController@ipn');

            Route::post('review/helpful/{id}', 'ReviewHelpfulController@store')->name('helpful');

            Route::get('/watchcourse/{user}/{code}/{id}','WatchApiController@watch_course');
            Route::get('/watchclass/{user}/{code}/{id}','WatchApiController@watch_class');

            Route::post('manualpay/pay', 'ManualPaymentController@checkout')->name('manualpay.checkout');

            Route::post('payment/success', 'AamarPayController@paymentSuccess')->name('payment.success');
            Route::post('payment/failed', 'AamarPayController@paymentFailed')->name('payment.failed');
            Route::get('payment/cancel', 'AamarPayController@paymentCancel')->name('payment.cancel');

            Route::post('/checkout', 'BraintreeController@payment')->name('payment.braintree');

            Route::get('sub_start_quiz/{id}', 'QuizStartController@subquizstart')->name('sub_start_quiz');
            Route::post('/sub_start_quiz/store/{id}','QuizStartController@sub_store')->name('sub.start.quiz.store');
            Route::get('sub_finish/{id}','QuizStartController@sub_show')->name('sub.start.quiz.show');

            Route::get('sub_tryagain/{id}', 'QuizStartController@subtryagain')->name('sub.tryagain');


            Route::get('plan/instructor/subscription', 'InstructorPlanController@planpage')->name('plan.page');
            Route::post('plan/checkout', 'InstructorPlanController@checkout')->name('plan.checkout');
            Route::post('subscribewithpaypal', 'PlanSubscribeController@paypal')->name('subscribewithpaypal');
            Route::get('callback/subscribewithpaypal', 'PlanSubscribeController@paypalcallback')->name('callbackpaypal');

            Route::post('plan/subscribe/paytm', 'PlanSubscribeController@paytm')->name('plansubscribepaytm');
            Route::get('/subscribeinstructor/status', 'PlanSubscribeController@paymentsubscribe');


            // ====== jisti meeting start ==========
            Route::get('meetup-conferencing/{meetup}','JitsiController@joinMeetup')->name('jitsi.meet');
            Route::get('jitsi/detail/{id}', 'JitsiController@jitsidetailpage')->name('jitsipage.detail');
            // ====== jisti meeting end =============

            // ==== google meet route start ===================
            Route::get('googlemeet/detail/{id}', 'GoogleMeetController@googlemeetdetailpage')->name('googlemeetdetailpage.detail');
            // ==== google meet route end =====================

            Route::group(['prefix'=>'2fa'], function(){
                Route::get('/','TwoFactorAuthController@show2faForm')->name('2fa.show');
                Route::post('/generateSecret','TwoFactorAuthController@generate2faSecret')->name('generate2faSecret');
                Route::post('/enable2fa','TwoFactorAuthController@enable2fa')->name('enable2fa');
                Route::post('/disable2fa','TwoFactorAuthController@disable2fa')->name('disable2fa');

            });


            Route::post('payvia/payflexi/payment', 'PayFlexiController@redirectToGateway')->name('payflexi.pay');
            Route::get('/payvia/payflexi/callback', 'PayFlexiController@callback')->name('payflexi.callback');
            Route::post('payvia/payflexi/webhook', 'PayFlexiController@webhook')->name('payflexi.webhook');
            



            
        });

    });


    

    /*Teacher Student View*/

   

        Route::group(['namespace' => 'Student_View', 'prefix' => 'teacher_student_view'], function()
        {

            Route::prefix('course')->group(function (){

            Route::any('/','CourseController@index')->name('teacher_student_view.course.index');
            Route::prefix('contents')->group(function (){
                Route::any('/{id}/{section_id?}','CourseContentController@content')->name('teacher_student_view.course.content')->where('id', '[0-9]+');
                Route::any('view/{id}/{content_session_id}','CourseContentController@view_content')->name('teacher_student_view.course.view_content');
            });

            Route::prefix('pages')->group(function (){
                Route::any('/{id}','CourseController@page')->name('teacher_student_view.course.page')->where('id', '[0-9]+');
                Route::any('/viewpage/{id}/{course_id}','CourseController@viewpage')->name('teacher_student_view.pages.viewpage');
            });

            Route::prefix('announcement')->group(function (){
                Route::any('/{id}','CourseAnnouncementController@index')->name('teacher_student_view.course.announcement')->where('id', '[0-9]+');
                Route::any('/view/{id}','CourseAnnouncementController@view')->name('teacher_student_view.announcement.view');
                Route::any('/download-file/{id}','CourseAnnouncementController@download_file')->name('teacher_student_view.announcement.download');
            });
          });


        });


        /*Question Paper*/
        Route::prefix('question_paper')->group(function (){

            Route::get('/','QuestionPaperController@index')->name('question_paper');
            Route::any('/create','QuestionPaperController@create')->name('question_paper.create');
            Route::any('/edit/{id}','QuestionPaperController@edit')->name('question_paper.edit');
            Route::any('/delete/{id}','QuestionPaperController@delete')->name('question_paper.delete');

            Route::any('/integrated-question/{id}','QuestionPaperController@integratedQuestion')->name('question_paper.integrated-question');

            Route::any('/integratedQuestionGetAjax/{id}','QuestionPaperController@integratedQuestionGetAjax')->name('question_paper.integratedQuestionGetAjax');

            Route::any('/remove-integrated-question/{id}','QuestionPaperController@removeIntegratedQuestion')->name('question_paper.remove-integrated-question');

            Route::any('/integrated-formate/{id}','QuestionPaperController@integratedFormate')->name('question_paper.integrated-formate');

            Route::any('/removeQuestionPaperQuestion/{id}','QuestionPaperController@removeQuestionPaperQuestion')->name('question_paper.removeQuestionPaperQuestion');

            Route::any('/generate-question-paper/{id}','QuestionPaperController@generateQuestionPaper')->name('question_paper.generate-question-paper');
        });


        
        Route::get('/feature-launch-soon', 'ErrorStateController@featurelaunchsoon')->name('errors.featurelaunchsoon');
        Route::get('/lms-maintanance', 'ErrorStateController@lmsmaintanance')->name('errors.lmsmaintanance');
        Route::get('/internet-connection-error', 'ErrorStateController@internetconnectionerror')->name('errors.internetconnectionerror');
        Route::get('/session-timeout', 'ErrorStateController@sessiontimeout')->name('errors.sessiontimeout');
        Route::get('/login-limit-reached', 'ErrorStateController@loginlimitreached')->name('errors.loginlimitreached');
        Route::get('/internal-server-error', 'ErrorStateController@internalservererror')->name('errors.internalservererror');
        Route::get('/404-error', 'ErrorStateController@error404')->name('errors.404error');


        //Updater Routes
        Route::get('/ota/update', 'OtaUpdateController@getotaview')->name('ota.update');
        Route::post('/ota/proccess', 'OtaUpdateController@update')->name('update.proccess');
        Route::get('update/process', 'OtaUpdateController@updateprocess')->name('update.process');
        Route::post('/change-domain','AdminController@changedomain');

        Route::get('show/comingsoon','ComingSoonController@comingsoonpage')
        ->name('comingsoon.show');

        Route::get('getsecretkey', 'GenerateApiController@getkey')->name('get.api.key')->middleware('is_admin');
        Route::post('createkey', 'GenerateApiController@createKey')->middleware('is_admin')->name('apikey.create');

        Route::post('/verify-2fa','TwoFactorAuthController@verify')->middleware('auth');

        /* Global Search */
        Route::any('/search-global','AjaxController@global_search')->name('ajax.global_search');

        /*Ajax Controller*/
        Route::any('/getQuestionTemplate', 'AjaxController@getQuestionTemplate')->name('ajax.getQuestionTemplate');

        Route::any('/getQuestionEditTemplate/{id}', 'AjaxController@getQuestionEditTemplate')->name('ajax.getQuestionEditTemplate');

        Route::any('/getQuestionRowTemplate', 'AjaxController@getQuestionRowTemplate')->name('ajax.getQuestionRowTemplate');

        Route::any('/getMatchingQuestionRowTemplateAnswerOption', 'AjaxController@getMatchingQuestionRowTemplateAnswerOption')->name('ajax.getMatchingQuestionRowTemplateAnswerOption');

        Route::any('/getMatchingOptionRowTemplate', 'AjaxController@getMatchingOptionRowTemplate')->name('ajax.getMatchingOptionRowTemplate');

        Route::any('/todayAddQuestion', 'AjaxController@todayAddQuestion')->name('ajax.todayAddQuestion');
        Route::any('/get-Question/{id}', 'AjaxController@getQuestion')->name('ajax.getQuestion');

        Route::any('/get-Question-for-evaluation/{id}', 'AjaxController@getQuestionforevaluation')->name('ajax.getQuestionforevaluation');


        Route::any('/viewQuestion/{id}', 'AjaxController@viewQuestion')->name('ajax.viewQuestion');

        Route::any('/passageView', 'AjaxController@passageView')->name('ajax.passageView');

        Route::any('/pragraphContain', 'AjaxController@pragraphContain')->name('ajax.pragraphContain');

        Route::any('/viewIntegratedQuestionPaper', 'AjaxController@viewIntegratedQuestionPaper')->name('ajax.viewIntegratedQuestionPaper');

        Route::any('/getDefficultyRow', 'AjaxController@getDefficultyRow')->name('ajax.getDefficultyRow');

        Route::any('/imgConvertWord', 'AjaxController@imgConvertWord')->name('ajax.imgConvertWord');

        Route::any('/imgConvertWord_forAIS', 'AjaxController@imgConvertWord_forAIS')->name('ajax.imgConvertWord_forAIS');

        Route::any('/getDefaultQuestionPaperFormate', 'AjaxController@getDefaultQuestionPaperFormate')->name('ajax.getDefaultQuestionPaperFormate');


        Route::any('/getHierarchTagging', 'AjaxController@getHierarchTagging')->name('ajax.getHierarchTagging');
        Route::any('/getCourseTagging', 'AjaxController@getCourseTagging')->name('ajax.getCourseTagging');

        Route::any('/getCoWithDesc', 'AjaxController@getCoWithDesc')->name('ajax.getCoWithDesc');

        Route::any('/getCourseQuestionType', 'AjaxController@getCourseQuestionType')->name('ajax.getCourseQuestionType');

        Route::any('/getCourseStructChildOpt', 'AjaxController@getCourseStructChildOpt')->name('ajax.getCourseStructChildOpt');

        Route::any('/getGroupStructure', 'AjaxController@getGroupStructure')->name('ajax.getGroupStructure');

        Route::any('/getCourseSubject', 'AjaxController@getCourseSubject')->name('ajax.getCourseSubject');
        Route::any('/getCourseSubjectEdit', 'AjaxController@getCourseSubjectEdit')->name('ajax.getCourseSubjectEdit');

        Route::any('/viewExamTemplate', 'AjaxController@viewExamTemplate')->name('ajax.viewExamTemplate');

        Route::any('/ckeditor-upload', 'AjaxController@ckeditor_upload')->name('ckeditor.upload');
        Route::any('/image-uploader', 'AjaxController@image_uploader')->name('ckeditor.image_uploader');

        Route::any('/program_term_course', 'AjaxController@programTearmCourse')->name('ajax.program_term_course');
        Route::any('/program_term_mst_course', 'AjaxController@programTermMstCourse')->name('ajax.program_term_mst_course');


        Route::any('/courseSection', 'AjaxController@courseSection')->name('ajax.courseSection');
        Route::get('/courseSectionFormatted','AjaxController@courseSectionFormatted')->name('ajax.courseSectionFormatted');

        Route::get('/get-course-by-program-term','AjaxController@getCourseByProgramTerm')->name('ajax.course_by_programterm');
        Route::get('/get-course-by-univ-program-term','AjaxController@getCourseByUnivProgram')->name('ajax.course_by_univ_programterm');

        Route::get('/get-new-assign-course-by-program-term','AjaxController@getNewAssignCourseByProgramTerm')->name('ajax.new_assign_course_by_programterm');


        Route::get('/get-course-by-program-term-user','AjaxController@getCourseByProgramTermUser')->name('ajax.course_by_programterm_user');


        Route::get('/get-course-by-program-term-exam-schedule','AjaxController@getCourseByProgramTermExamSchedule')->name('ajax.course_by_programterm_exam_schedule');

        Route::get('/get-erp-course-by-program-term','AjaxController@getErpCourseListByTermProgram')->name('ajax.getErpCourseListByTermProgram');
        Route::get('/get-exam-by-course','AjaxController@getExamByCourse')->name('ajax.exam_by_course');

        Route::get('/get-exam-program-term-course-user','AjaxController@getExamByProgramTermCourseUser')->name('ajax.get_exam_program_term_course_user');

        Route::get('/get-course-by-term','AjaxController@getCourseByTerm')->name('teacher.course_by_term');
        Route::get('/get-section-by-course','AjaxController@getSectionByCourse')->name('teacher.section_by_course');
        Route::get('/get-section-by-course-acadmicstructure','AjaxController@getSectionByCourseAndAcademicStructure')->name('teacher.section_by_course_acadmicstructure');
        Route::get('/get-all-section-by-course','AjaxController@getAllSectionByCourse')->name('teacher.all_section_by_course');

        Route::get('/sectionTeacher','AjaxController@sectionTeacher')->name('ajax.sectionTeacher');
        Route::get('/sectionTeacherFormatted','AjaxController@sectionTeacherFormatted')->name('ajax.sectionTeacherFormatted');
        Route::any('/search-content/{id}','AjaxController@content_search')->name('ajax.content_search')->where('id', '[0-9]+');
        Route::any('/search-content-teacher-student/{id}', 'AjaxController@content_search_teacher_student')->name('ajax.content_search_teacher_student')->where('id', '[0-9]+');


        Route::get('/get_teacher_bysection','AjaxController@get_teacher_bysection')->name('ajax.get_teacher_bysection');
        Route::get('/get_teacher_bysections','AjaxController@get_teacher_bysections')->name('ajax.get_teacher_bysections');
        Route::get('/get_group_bysections','AjaxController@get_group_bysections')->name('ajax.get_group_bysections');
        Route::get('/getErpTeacherBySections','AjaxController@getErpTeacherBySections')->name('ajax.getErpTeacherBySections');


        Route::get('/get-courselist-by-term','AjaxController@getCourseListByTerm')->name('ajax.getCourseListByTerm');
        Route::get('/getSectionListByCourse','AjaxController@getSectionListByCourse')->name('ajax.getSectionListByCourse');
        Route::get('/getSectionByAcademicStructureId','AjaxController@getSectionByAcademicStructureId')->name('ajax.getSectionByAcademicStructureId');
        Route::get('/getErpSectionListByCourse','AjaxController@getErpSectionListByCourse')->name('ajax.getErpSectionListByCourse');

        Route::get('/getProgramListByTerm','AjaxController@getProgramListByTerm')->name('ajax.getProgramListByTerm');
        Route::get('/getRoutineProgramListByTerm','AjaxController@getRoutineProgramListByTerm')->name('ajax.getRoutineProgramListByTerm');
        Route::get('/getErpProgramListByTerm','AjaxController@getErpProgramListByTerm')->name('ajax.getErpProgramListByTerm');
        Route::get('/getAcademicStructureByProgram','AjaxController@getAcademicStructureByProgram')->name('ajax.getAcademicStructureByProgram');
        Route::get('/examScheduleDetailsByexamSchedule','AjaxController@examScheduleDetailsByexamSchedule')->name('ajax.examScheduleDetailsByexamSchedule');
        Route::get('/examScheduleVenueByexamScheduleDetails','AjaxController@examScheduleVenueByexamScheduleDetails')->name('ajax.examScheduleVenueByexamScheduleDetails');
        Route::get('/getVenueByUniversityProgram','AjaxController@getVenueByUniversityProgram')->name('ajax.getVenueByUniversityProgram');
        Route::get('/get-courses-by-schedule', 'AjaxController@getCoursesBySchedule')->name('ajax.getCoursesBySchedule');
        Route::get('/get-courses-by-exam-schedule', 'AjaxController@getCoursesByExamSchedule')->name('ajax.getCoursesByExamSchedule');
        Route::get('/get-courses-by-program-semester', 'AjaxController@getCourseByUnivProgramAndProgram')->name('ajax.getCourseByUnivProgramAndProgram');
        Route::get('/get-academic-struct-by-type', 'AjaxController@getAcademicStructByType')->name('ajax.getAcademicStructByType');
        Route::get('/get-states-from-country', 'AjaxController@getStatesFromCountry')->name('ajax.getStatesFromCountry');
        Route::get('/get-institutes-from-city','AjaxController@getInstitutesFromCity')->name('ajax.getInstitutesFromCity');
        

        Route::get('/get-term-details', 'AjaxController@getTermDetails')->name('ajax.getTermDetails');

        Route::get('/getsc_detailsBySchedule', 'AjaxController@getsc_detailsBySchedule')->name('ajax.getsc_detailsBySchedule');
        Route::get('/getsc_detailsByScheduleWithoutSlot', 'AjaxController@getsc_detailsByScheduleWithoutSlot')->name('ajax.getsc_detailsByScheduleWithoutSlot');


        Route::any('/get-course-by-program','AjaxController@getCourseByProgram')->name('ajax.getCourseByProgram');
        Route::any('/get-sectionList-by-course','AjaxController@getSectionsListByCourse')->name('ajax.getSectionsListByCourse');
        Route::any('/get-courses-by-program','AjaxController@getCoursesByProgram')->name('ajax.getCoursesByProgram');
        Route::any('/get-teacher-by-course','AjaxController@getTeacherByCourse')->name('ajax.getTeacherByCourse');
        Route::any('/get-teacher-by-courseId','AjaxController@getTeacherByCourseId')->name('ajax.getTeacherByCourseId');
        Route::any('/get-mst-courses-by-program','AjaxController@getMstCourseByProgram')->name('ajax.getMstCourseByProgram');

        Route::any('/getUniversityProgramByTerm','AjaxController@getUniversityProgramByTerm')->name('ajax.getUniversityProgramByTerm');
        Route::any('/getUniversityProgramByTermOrDepartment','AjaxController@getUniversityProgramByTermOrDepartment')->name('ajax.getUniversityProgramByTermOrDepartment');
        Route::any('/getUniversityProgramByTermOrDepartmentTruncate','AjaxController@getUniversityProgramByTermOrDepartmentTruncate')->name('ajax.getUniversityProgramByTermOrDepartmentTruncate');
        Route::any('/getUserByRole','AjaxController@getUserByRole')->name('ajax.getUserByRole');


        Route::any('/getStudentBySection','AjaxController@getStudentBySection')->name('ajax.getStudentBySection');        

        Route::get('/get-section-by-course_for_search_student','AjaxController@getSectionByCourse_for_search_student')->name('ajax.section_by_course_for_search_student');

        Route::get('/get-semester-by-uprogram-and-term','AjaxController@getSemesterByUprogramAndTerm')->name('ajax.get-semester-by-uprogram-and-term');

        Route::get('/getSemesterTypeSemListByProgram','AjaxController@getSemesterTypeSemListByProgram')->name('ajax.getSemesterTypeSemListByProgram');

        Route::get('/getFirstLoginAlert','AjaxController@getFirstLoginAlert')->name('ajax.getFirstLoginAlert');

        Route::any('/getCourseByTermOrUniversityProgram','AjaxController@getCourseByTermOrUniversityProgram')->name('ajax.getCourseByTermOrUniversityProgram');


        // Route::any('/get-course-by-academic_group_id','AjaxController@getCourseByAcademicGroupId')->name('ajax.getCourseByAcademicGroupId');

        Route::any('/getMarkingSchemeByAjax','AjaxController@getMarkingSchemeByAjax')->name('ajax.getMarkingSchemeByAjax');
        
        Route::any('/getMarkingSchemeRubrics/{msc_id}','AjaxController@getMarkingSchemeRubrics')->name('ajax.getMarkingSchemeRubrics');

        Route::any('/course-schemes/{cid}/{msh_id}','AjaxController@getCourseSchemes')->name('ajax.getCourseSchemes');


        Route::any('/checkGrammar/{assign_exam_student_id}','AjaxController@checkGrammar')->name('ajax.checkGrammar');

        Route::any('/getTermCategoryByProgram','AjaxController@getTermCategoryByProgram')->name('ajax.getTermCategoryByProgram');
        Route::any('/getScheduleByTerm','AjaxController@getScheduleByTerm')->name('ajax.getScheduleByTerm');
        Route::any('/getReviewScheduleByTerm','AjaxController@getReviewScheduleByTerm')->name('ajax.getReviewScheduleByTerm');
        Route::any('/getUniversityProgramBySchedule','AjaxController@getUniversityProgramBySchedule')->name('ajax.getUniversityProgramBySchedule');
        Route::any('/getUniversityProgramByReviewSchedule','AjaxController@getUniversityProgramByReviewSchedule')->name('ajax.getUniversityProgramByReviewSchedule');
        Route::any('/getUnivProgrambyExamSchedule','AjaxController@getUnivProgrambyExamSchedule')->name('ajax.getUnivProgrambyExamSchedule');

        Route::any('/getUniversityProgramBySemester','AjaxController@getUniversityProgramBySemester')->name('ajax.getUniversityProgramBySemester');
        Route::any('/getUniversityProgramByDepartment','AjaxController@getUniversityProgramByDepartment')->name('ajax.getUniversityProgramByDepartment');

        Route::any('/getTermCategoryByProgram_for_assigned_student','AjaxController@getTermCategoryByProgram_for_assigned_student')->name('ajax.getTermCategoryByProgram_for_assigned_student');

        Route::any('/getTeachersByDepartment','AjaxController@getTeachersByDepartment')->name('ajax.getTeachersByDepartment');

        Route::any('/getErpTermCategoryByProgram','AjaxController@getErpTermCategoryByProgram')->name('ajax.getErpTermCategoryByProgram');

        Route::any('/getErpSectionBySemTermCategory','AjaxController@getErpSectionBySemTermCategory')->name('ajax.getErpSectionBySemTermCategory');

    

        Route::any('/getScheduleExamByTerm','AjaxController@getScheduleExamByTerm')->name('ajax.getScheduleExamByTerm');
        Route::any('/getUniversityProgramByExamSchedule','AjaxController@getUniversityProgramByExamSchedule')->name('ajax.getUniversityProgramByExamSchedule');
        Route::any('/getScheduleExamSemesterByUniversityProgram','AjaxController@getScheduleExamSemesterByUniversityProgram')->name('ajax.getScheduleExamSemesterByUniversityProgram');

        Route::get('/get-exam-modules', 'AjaxController@getExamModulesByExamType')->name('ajax.getExamModulesByExamType');





   
Route::middleware(['is_active', 'auth'])->group(function () {
    Route::any('/pre-processing-exam/{slug}/{id}/{custom_param?}', 'OnlineExaminationController@pre_processing_exam')->name('myexams.preprocessing');
    Route::get('/exam-instruction', 'OnlineExaminationController@instruction')->name('myexams.instruction');
    Route::post('/processing-exam', 'OnlineExaminationController@processing_exam')->name('myexams.processing');
    Route::any('/start-exam', 'OnlineExaminationController@start_exam')->name('myexams.start');
    Route::any('/save-assign-exam-activity', 'OnlineExaminationController@save_assign_exam_activity')->name('myexams.save_assign_exam_activity');
    Route::any('/init_student_exam_all_student/{id}', 'OnlineExaminationController@init_student_exam_all_student')->name('myexams.init_student_exam_all_student');
    Route::any('/resume-exam/{slug}/{id}/{custom_param?}', 'OnlineExaminationController@resume_exam')->name('myexams.resume_exam');
    Route::any('/reattempt-exam/{slug}/{id}/{custom_param?}', 'OnlineExaminationController@reattempt_exam')->name('myexams.reattempt_exam');
    Route::post('/save-answer', 'OnlineExaminationController@save_answer')->name('myexams.saveanswer');
    Route::post('/save-assignment', 'OnlineExaminationController@save_assignment')->name('myexams.saveassignment');
    Route::post('/pause-exam', 'OnlineExaminationController@pause_exam')->name('myexams.pauseexam');
    Route::post('/mark-review', 'OnlineExaminationController@mark_review')->name('myexams.markreview');
    Route::post('/upload-answer-file', 'OnlineExaminationController@save_answer_file')->name('myexams.upload_answer_file');
    Route::post('/remove-answer-file', 'OnlineExaminationController@remove_answer_file')->name('myexams.remove_answer_file');
    Route::get('/get-proctoring-feedback','OnlineExaminationController@proctoring_feedback')->name('myexams.proctoring_feedback');
    Route::get('/end-exam', 'OnlineExaminationController@end_exam')->name('myexams.end');
    Route::post('/instrction-timer-save', 'OnlineExaminationController@instructionTimerSave')->name('myexams.instructionTimerSave');


    Route::any('/evaluation-marking/{id}','ExaminationMarkingController@evaluation_marking')->name('examination.evaluation_marking');
    Route::any('/save-evaluation','ExaminationMarkingController@save_evaluation')->name('examination.save_evaluation');
    Route::any('/upload-evaluation-annotation','ExaminationMarkingController@upload_annotation')->name('examination.upload_annotation');

    
    


    Route::any('/exam-pdf-generate/{id}','ExamPdfController@create_pdf')->name('examination.create_pdf');
});


Route::prefix('cron')->group(function (){
    Route::any('/onBoardStudentEmail','CronController@onBoardStudentEmail');
});

Route::any('/createUserSecretKey','AjaxController@createUserSecretKey')->name('createUserSecretKey');
Route::any('/getSectionByTermCategory','AjaxController@getSectionByTermCategory')->name('ajax.getSectionByTermCategory');
Route::any('/getSectionBySemTermCategory','AjaxController@getSectionBySemTermCategory')->name('ajax.getSectionBySemTermCategory');

Route::any('/certificates/view/{token}',     'CertificatePublicController@view')->name('certificate.view');
Route::any('/certificates/download/{token}', 'CertificatePublicController@download')->name('certificate.download');