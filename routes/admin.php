<?php

use App\FaqStudent;
use App\FaqInstructor;
use App\User;
use App\Setting;
use App\CourseClass;
use App\Course;





Route::any('/test/{question_id?}','TermsController@test')->name('terms.test');

Route::get('microsoft-login','Auth\AuthController@microsoftSignin')->name('microsoftSignin');
Route::get('mscallback','Auth\AuthController@callback')->name('callback');
Route::any('custom_login','Auth\LoginController@custom_login')->name('custom_login');
Route::any('get-csrf-token','Auth\LoginController@getCsrfToken')->name('get-csrf-token');
Route::get('arivoo-callback','Auth\AuthController@arivooCallback')->name('arivooCallback');

Route::get('auth/google','Auth\AuthController@googleSignin')->name('googleSignin');
Route::get('googlecallback','Auth\AuthController@googleCallback')->name('googleCallback');





Route::post('custom_login', 'Auth\LoginController@custom_login')->name('custom_login');
Route::any('user_details','Auth\LoginController@user_details')->name('user_details');

//sso login routes
Route::any('/lmssso', 'SsoLoginController@lmssos')->name('lmssso');
Route::get('/callbacklms', 'SsoLoginController@callbacklms')->name('rollbacklms');

// app regestration flow api
Route::get('/development_mode', 'ClientAppController@developmentAppList')->name('developmentAppList');
Route::get('/fetch-filtered-apps', 'ClientAppController@fetchFilteredApps')->name('fetchFilteredApps');
Route::post('/register-app', 'ClientAppController@registerApp')->name('registerApp');
Route::post('/delete-app', 'ClientAppController@deleteApp')->name('deleteApp');
Route::get('/apps/edit-form', 'ClientAppController@getAppDetails')->name('apps.getEditForm');
Route::post('/app_update', 'ClientAppController@updateApp')->name('app.update');
Route::get('app/form', 'ClientAppController@getAppForm')->name('getAppForm');
Route::any('/check-api-configuration', 'ClientAppController@checkApiConfiguration')->name('oauth.checkApiConfiguration');
Route::any('/external-api-edit/{external_api_code}', 'ClientAppController@update')->name('external_api.edit');
Route::get('/load-param-row', 'ClientAppController@loadParamRow')->name('param.row');
Route::any('/external-api-delete/{external_api_code}', 'ClientAppController@delete')->name('external_api.delete');
Route::any('/external-api-log/{external_api_code}', 'ClientAppController@logs')->name('external_api.logs');
Route::any('external-api-log/request_set/{id}', 'ClientAppController@request_set')->name('external_api.request_set');
Route::any('external-api-log/response_set/{id}', 'ClientAppController@response_set')->name('external_api.response_set');
Route::post('external-api-log/delete/{id}', 'ClientAppController@logDelete')->name('external_api.log_delete');
Route::post('external-api/logs/bulk-delete', 'ClientAppController@bulkDelete')->name('external_api.bulk_delete');
Route::post('/clear-api-log', 'ClientAppController@clearApiLog')->name('external_api.clear_log');

/*Api Log and Configuration*/
Route::get('/api-import', 'ApiImportController@index')->name('development_mode.api_import');
Route::get('/api-import/view-log/{type}', 'ApiImportController@viewLog')->name('development_mode.view_log');
Route::get('/api-import/view-logdata/{type}/{id}', 'ApiImportController@viewLogdata')->name('development_mode.viewLogdata');
Route::get('/api-import/configuration/{slug?}', 'ApiImportController@configuration')->name('development_mode.configuration');
Route::any('/api-import/configuration-save', 'ApiImportController@configurationSave')->name('development_mode.configuration_save');
Route::any('/api-import/getBulkImportRow','ApiImportController@getBulkImportRow')->name('bulkimportapi.getBulkImportRow');

Route::any('/api-import/edit-student/{id}', 'ApiImportController@editStudent')->name('development_mode.editStudent');
Route::any('/api-import/edit-routine/{id}', 'ApiImportController@editRoutine')->name('development_mode.editRoutine');
Route::any('/api-import/edit-section/{id}', 'ApiImportController@editSection')->name('development_mode.editSection');
Route::any('/api-import/edit-term-category/{id}', 'ApiImportController@editTermCategory')->name('development_mode.editTermCategory');
Route::any('/api-import/edit-venue/{id}', 'ApiImportController@editVenue')->name('development_mode.editVenue');
Route::any('/api-import/edit-teacher/{id}', 'ApiImportController@editTeacher')->name('development_mode.editTeacher');
Route::any('/api-import/edit-staff/{id}', 'ApiImportController@editStaff')->name('development_mode.editStaff');
Route::any('/api-import/edit-program/{id}', 'ApiImportController@editProgram')->name('development_mode.editProgram');
Route::any('/api-import/edit-course-master/{id}', 'ApiImportController@editCourseMaster')->name('development_mode.editCourseMaster');
Route::any('/api-import/edit-editUpcs/{id}', 'ApiImportController@editUpcs')->name('development_mode.editUpcs');
Route::any('/api-import/edit-courseteacher/{id}', 'ApiImportController@editCourseSectionTeacherMapping')->name('development_mode.editCourseteacher');
Route::any('/api-import/edit-gender/{id}', 'ApiImportController@editGender')->name('development_mode.editGender');
Route::any('/api-import/edit-degree-type/{id}', 'ApiImportController@editDegreeType')->name('development_mode.editDegreeType');
Route::any('/api-import/edit-course-type/{id}', 'ApiImportController@editCourseType')->name('development_mode.editCourseType');
Route::any('/api-import/edit-course-section-teacher-mapping/{id}', 'ApiImportController@editCourseSectionTeacherMapping')->name('development_mode.editCourseSectionTeacherMapping');
Route::any('/api-import/edit-course-section-student-mapping/{id}', 'ApiImportController@editCourseSectionStudentMapping')->name('development_mode.editCourseSectionStudentMapping');
Route::any('/api-import/edit-level-of-study/{id}', 'ApiImportController@editLevelofStudy')->name('development_mode.editLevelofStudy');
Route::any('/api-import/edit-camera/{id}', 'ApiImportController@editCamera')->name('development_mode.editCamera');
Route::any('/api-import/edit-rfid/{id}', 'ApiImportController@editRfid')->name('development_mode.editRfid');
Route::any('/api-import/edit-term-type/{id}', 'ApiImportController@editTermType')->name('development_mode.editTermType');
Route::any('/api-import/edit-routine-category/{id}', 'ApiImportController@editRoutineCategory')->name('development_mode.editRoutineCategory');
Route::any('/api-import/edit-holiday-type/{id}', 'ApiImportController@editHolidayType')->name('development_mode.editHolidayType');
Route::any('/api-import/edit-examination/{id}', 'ApiImportController@editExamination')->name('development_mode.editExamination');
Route::any('/api-import/edit-question-difficulty/{id}', 'ApiImportController@editQuestionDifficulty')->name('development_mode.editQuestionDifficulty');
Route::any('/api-import/edit-course-categories/{id}', 'ApiImportController@editCourseCategories')->name('development_mode.editCourseCategories');
Route::any('/api-import/edit-holiday/{id}', 'ApiImportController@editHoliday')->name('development_mode.editHoliday');
Route::any('/api-import/edit-question-categories/{id}', 'ApiImportController@editQuestionCategories')->name('development_mode.editQuestionCategories');
Route::any('/api-import/edit-question-type/{id}', 'ApiImportController@editQuestionType')->name('development_mode.editQuestionType');
Route::any('/api-import/edit-term-nature/{id}', 'ApiImportController@editTermNature')->name('development_mode.editTermNature');
Route::any('/api-import/edit-grading-scheme/{id}', 'ApiImportController@editGradingScheme')->name('development_mode.editGradingScheme');
Route::any('/api-import/edit-partial-mark-rules/{id}', 'ApiImportController@editPartialMarkRules')->name('development_mode.editPartialMarkRules');
Route::any('/api-import/edit-po/{id}', 'ApiImportController@editPO')->name('development_mode.editPO');
Route::any('/api-import/edit-faq/{id}', 'ApiImportController@editFaq')->name('development_mode.editFaq');
Route::any('/api-import/edit-external-api/{id}', 'ApiImportController@editExternaLink')->name('development_mode.editExternaLink');
Route::any('/api-import/edit-student-academic-info-api/{id}', 'ApiImportController@editStudentAcademicInfo')->name('development_mode.editStudentAcademicInfo');

Route::any('/api-import/APIImportIndividualData/student','RestApi\StudentController@APIImportIndividualData')->name('bulkimportapi.APIImportIndividualData.student');
Route::any('/api-import/APIImportIndividualData/routine','RestApi\RoutineController@APIImportIndividualData')->name('bulkimportapi.APIImportIndividualData.routine');
Route::any('/api-import/APIImportIndividualData/section','RestApi\SectionController@APIImportIndividualData')->name('bulkimportapi.APIImportIndividualData.section');
Route::any('/api-import/APIImportIndividualData/term_category','RestApi\TermCategoryController@APIImportIndividualData')->name('bulkimportapi.APIImportIndividualData.term_category');
Route::any('/api-import/APIImportIndividualData/venue','RestApi\VenueController@APIImportIndividualData')->name('bulkimportapi.APIImportIndividualData.venue');
Route::any('/api-import/APIImportIndividualData/teacher','RestApi\UserController@APIImportIndividualDataTeacher')->name('bulkimportapi.APIImportIndividualData.teacher');
Route::any('/api-import/APIImportIndividualData/staff','RestApi\UserController@APIImportIndividualDataStaff')->name('bulkimportapi.APIImportIndividualData.staff');
Route::any('/api-import/APIImportIndividualData/program','RestApi\ProgramController@APIImportIndividualData')->name('bulkimportapi.APIImportIndividualData.program');
Route::any('/api-import/APIImportIndividualData/course','RestApi\CourseController@APIImportIndividualData')->name('bulkimportapi.APIImportIndividualData.course_master');
Route::any('/api-import/APIImportIndividualData/upcs','RestApi\ProgramCourseSemesterController@APIImportIndividualData')->name('bulkimportapi.APIImportIndividualData.upcs');
Route::any('/api-import/APIImportIndividualData/gender','RestApi\GenderController@APIImportIndividualData')->name('bulkimportapi.APIImportIndividualData.gender');
Route::any('/api-import/APIImportIndividualData/degree-type','RestApi\DegreeTypeController@APIImportIndividualData')->name('bulkimportapi.APIImportIndividualData.degree_type');
Route::any('/api-import/APIImportIndividualData/course-type','RestApi\CourseTypeController@APIImportIndividualData')->name('bulkimportapi.APIImportIndividualData.course_type');
Route::any('/api-import/APIImportIndividualData/course-section-teacher-mapping','RestApi\CourseTeacherController@APIImportIndividualData')->name('bulkimportapi.APIImportIndividualData.course_section_teacher_mapping');
Route::any('/api-import/APIImportIndividualData/course-section-student-mapping','RestApi\CourseSectionStudentController@APIImportIndividualData')->name('bulkimportapi.APIImportIndividualData.course_section_student_mapping');
Route::any('/api-import/APIImportIndividualData/level-of-study','RestApi\LevelOfStudyController@APIImportIndividualData')->name('bulkimportapi.APIImportIndividualData.level_of_study');
Route::any('/api-import/APIImportIndividualData/camera','RestApi\CameraController@APIImportIndividualData')->name('bulkimportapi.APIImportIndividualData.camera');
Route::any('/api-import/APIImportIndividualData/rfid','RestApi\RFIDController@APIImportIndividualData')->name('bulkimportapi.APIImportIndividualData.rfid');
Route::any('/api-import/APIImportIndividualData/term-type','RestApi\TermTypeController@APIImportIndividualData')->name('bulkimportapi.APIImportIndividualData.term_type');
Route::any('/api-import/APIImportIndividualData/routine-category','RestApi\RoutineCategoryController@APIImportIndividualData')->name('bulkimportapi.APIImportIndividualData.routine_category');
Route::any('/api-import/APIImportIndividualData/holiday-type','RestApi\HolidayTypeController@APIImportIndividualData')->name('bulkimportapi.APIImportIndividualData.holiday_type');
Route::any('/api-import/APIImportIndividualData/examination','RestApi\ExamTypeController@APIImportIndividualData')->name('bulkimportapi.APIImportIndividualData.examination');
Route::any('/api-import/APIImportIndividualData/question-difficulty','RestApi\QuestionDifficultyController@APIImportIndividualData')->name('bulkimportapi.APIImportIndividualData.question_difficulty');
Route::any('/api-import/APIImportIndividualData/course-categories','RestApi\CourseCategoriesController@APIImportIndividualData')->name('bulkimportapi.APIImportIndividualData.course_categories');
Route::any('/api-import/APIImportIndividualData/holiday','RestApi\HolidayController@APIImportIndividualData')->name('bulkimportapi.APIImportIndividualData.holiday');
Route::any('/api-import/APIImportIndividualData/question-categories','RestApi\QuestionCategoryController@APIImportIndividualData')->name('bulkimportapi.APIImportIndividualData.question_categories');
Route::any('/api-import/APIImportIndividualData/term-nature','RestApi\TermNatureController@APIImportIndividualData')->name('bulkimportapi.APIImportIndividualData.term_nature');
Route::any('/api-import/APIImportIndividualData/question-type','RestApi\QuestionTypeController@APIImportIndividualData')->name('bulkimportapi.APIImportIndividualData.question_type');
Route::any('/api-import/APIImportIndividualData/grading-scheme','RestApi\GradingSchemeController@APIImportIndividualData')->name('bulkimportapi.APIImportIndividualData.grading_scheme');
Route::any('/api-import/APIImportIndividualData/partial-mark-rules','RestApi\PartialMarkRulesController@APIImportIndividualData')->name('bulkimportapi.APIImportIndividualData.partial_mark_rules');
Route::any('/api-import/APIImportIndividualData/po','RestApi\POController@APIImportIndividualData')->name('bulkimportapi.APIImportIndividualData.po');
Route::any('/api-import/APIImportIndividualData/faq','RestApi\FaqController@APIImportIndividualData')->name('bulkimportapi.APIImportIndividualData.faq');
Route::any('/api-import/APIImportIndividualData/external-link','RestApi\ExternalLinkController@APIImportIndividualData')->name('bulkimportapi.APIImportIndividualData.external_link');

/*Api Log and Configuration*/

// Route::get('/api-configuration', 'ApiConfigurationController@api_configuration')->name('development_mode.api_configuration');
// Route::get('/api-configuration/configuration/{slug?}', 'ApiConfigurationController@configuration')->name('development_mode.configuration');
// Route::any('/api-configuration/configuration-save', 'ApiConfigurationController@configurationSave')->name('development_mode.configuration_save');
// Route::any('/api-configuration/view-log/{type}','ApiConfigurationController@viewLog')->name('development_mode.view_log');
// Route::any('/api-configuration/view-log/{type}/{id}','ApiConfigurationController@viewLogdata')->name('development_mode.viewLogdata');
// Route::any('/api-configuration/individual-data','ApiConfigurationController@individualData')->name('development_mode.individualData');
// Route::any('/api-configuration/edit-staff/{id}', 'ApiConfigurationController@editStaff')->name('development_mode.editStaff');
// Route::any('/api-configuration/edit-teacher/{id}', 'ApiConfigurationController@editTeacher')->name('development_mode.editTeacher');
// Route::any('/api-configuration/edit-program/{id}', 'ApiConfigurationController@editProgram')->name('development_mode.editProgram');
// Route::any('/api-configuration/edit-holiday/{id}', 'ApiConfigurationController@edit_holiday')->name('development_mode.edit_holiday');
// //Route::any('/api-configuration/edit-routine/{id}', 'ApiConfigurationController@edit_routine')->name('development_mode.editRoutine');
// Route::any('/api-configuration/edit-course-criteria/{id}', 'ApiConfigurationController@edit_course_criteria')->name('development_mode.edit_course_criteria');
// Route::any('/api-configuration/edit-schedule-student/{id}', 'ApiConfigurationController@edit_schedule_student')->name('development_mode.edit_schedule_student');
// Route::any('/api-configuration/edit-question/{id}/{qt_id?}', 'ApiConfigurationController@edit_question')->name('development_mode.edit_question');
// Route::any('/api-configuration/edit-exam-attendance_upload/{id}', 'ApiConfigurationController@edit_exam_attendance_upload')->name('development_mode.edit_exam_attendance_upload');
// Route::any('/api-configuration/edit-course-master/{id}', 'ApiConfigurationController@edit_course_master')->name('development_mode.edit_course_master');
// Route::any('/api-configuration/edit-course-student/{id}', 'ApiConfigurationController@edit_course_student')->name('development_mode.edit_course_student');
// Route::any('/api-configuration/edit-student-register/{id}', 'ApiConfigurationController@edit_student_register')->name('development_mode.edit_student_register');
// Route::any('/api-configuration/edit-active-course/{id}', 'ApiConfigurationController@edit_active_course')->name('development_mode.edit_active_course');
// Route::any('/api-configuration/edit-student_profile_image/{id}', 'ApiConfigurationController@edit_student_profile_image')->name('development_mode.edit_student_profile_image');
// Route::any('/api-configuration/showimportlogdata/{type}/{id}','ApiConfigurationController@showimportlogdata')->name('development_mode.showimportlogdata');
// Route::any('/api-configuration/APIImportIndividualData','RestApi\StudentController@APIImportIndividualData')->name('bulkimportapi.APIImportIndividualData');
// Route::any('/api-configuration/APIImportIndividualData/routine','RestApi\RoutineController@APIImportIndividualData')->name('bulkimportapi.routine.APIImportIndividualData');
// Route::any('/bulkEdit_student_profile_data/{id}', 'BulkImportContoller@bulkEdit_student_profile_data')->name('bulkimport.bulkEdit_student_profile_data');

Route::middleware(['switch_languages'])->group(function () {
    Route::prefix('dashboard')->group(function (){
        Route::get('/{city_id?}/{state_id?}/{country_id?}', 'AdminController@index')->name('admin.index');
        Route::get('/student-engagement', 'AdminController@student_engagement')->name('admin.student_engagement');
    });
});
Route::any('/test-email','Auth\ForgotPasswordController@testMail')->name('user.test_mail');
Route::get('/new-password/email', 'Auth\ForgotPasswordController@getStarted')->name('new_password.email');
Route::post('new-password/email', 'Auth\ForgotPasswordController@sendActvationLinkEmail')->name('new_password.email');
Route::get('/account-activation/{token}', 'Auth\ForgotPasswordController@showActivationForm')->name('account.activation');
Route::post('password/email', 'Auth\ForgotPasswordController@sendResetLinkEmail')->name('password.email');
Route::any('/reset_password', 'ResetPasswordController@index')->name('reset_password');
Route::any('/logout', 'ResetPasswordController@logout')->name('logout');
Route::post('ums_api','MasterSetupController@ums_api')->name('ums_api');

  
Route::middleware(['ip_block'])->group(function () {
/* Question Bank */


Route::prefix('question')->group(function (){

    Route::get('/','QuestionController@index')->name('question.index');

    Route::get('/getAjax','QuestionController@getAjax')->name('question.getAjax');

    Route::any('/create','QuestionController@create')->name('question.create');

    Route::any('/store','QuestionController@store')->name('question.store');

    Route::any('/previous_contain','QuestionController@previousContain')->name('question.previous_contain');

    Route::any('/containAjax','QuestionController@containAjax')->name('question.containAjax');

    Route::post('/contain_change-status','QuestionController@contain_change_status')->name('question.contain_change_status');

    Route::post('/contain_delete/{id}','QuestionController@contain_delete')->name('question.contain_delete');

    Route::any('/contain_update/{id}','QuestionController@contain_update')->name('question.contain_update');
     



    Route::any('/edit/{id}/{sourse_from_id?}','QuestionController@edit')->name('question.edit');

    Route::any('/move/{id}','QuestionController@move')->name('question.move');

    Route::any('/updatestore/{id}/{sourse_from_id?}','QuestionController@updatestore')->name('question.updatestore');



    Route::any('/export','QuestionController@export')->name('question.export');

    Route::any('/delete/{id}','QuestionController@delete')->name('question.delete');

    Route::post('/change-status','QuestionController@change_status')->name('question.change_status');


    Route::get('/getCourseByProgramNew_for_question','QuestionController@getCourseByProgramNew_for_question')->name('question.getCourseByProgramNew_for_question');

});







        Route::any('/question-paper/{id}/{type}/{question_set?}','StudentExaminationController@questionPaperTemplate')->name('myexams.questionPaperTemplate');




        Route::any('/question-paper_sl/{off_line_question_sl_id}','StudentExaminationController@questionPaperTemplateSlEdit')->name('myexams.questionPaperTemplateSlEdit');
        Route::any('/question-paper_label/{off_line_question_lebel_id}','StudentExaminationController@questionPaperTemplateLabelEdit')->name('myexams.questionPaperTemplateLabelEdit');


        Route::any('/question-paper_number/{examination_question_id}','StudentExaminationController@questionPaperTemplateNumberEdit')->name('myexams.questionPaperTemplateNumberEdit');



        Route::any('/export_doex','StudentExaminationController@export_doex')->name('myexams.export_doex');

        Route::any('/admin-result/{examination_id}/{type?}','StudentExaminationController@adminResult')->name('myexams.adminResult');

        Route::middleware(['IsInstalled'])->group(function () {
            Route::middleware(['is_active', 'auth'])->group(function () {
                Route::get('/clear-cache',function(){
                    \Artisan::call('cache:clear');
                    \Artisan::call('view:cache');
                    \Artisan::call('view:clear');
                    Alert::success('Cache has been cleared !')->persistent('Close')->autoclose(6000);
                    return back();
                });

                /* View as student */
                Route::any('view-as-student','UserController@viewAsStudent')->name('user.viewAsStudent');
                /*Common*/
                Route::any('switch-role-account','UserController@switchRoleAccount')->name('user.switchRoleAccount');
                Route::any('get-schedule-details-course-by-schedule/{id}','AjaxController@getScheduleDetailsCourseBySchedule')->name('schedule.getScheduleDetailsCourseBySchedule');

                /*Access Module*/
                Route::prefix('access_module')->group(function (){
                    Route::get('/','AccessModuleController@index')->name('access_module.index');
                    Route::get('/getAjax','AccessModuleController@getAjax')->name('access_module.getAjax');
                    Route::get('/view/{id}','AccessModuleController@view')->name('access_module.view');
                });


                /*Package*/
                Route::prefix('package')->group(function (){
                    Route::get('/','PackageController@index')->name('package.index');
                    Route::get('/getAjax','PackageController@getAjax')->name('package.getAjax');
                    Route::get('/add','PackageController@create')->name('package.add');
                    Route::get('/edit','PackageController@edit')->name('package.edit');
                });


                /*Client*/
                Route::prefix('client')->group(function (){
                    Route::get('/','ClientController@index')->name('client.index');
                    Route::get('/getAjax','ClientController@getAjax')->name('client.getAjax');
                    Route::any('/create','ClientController@create')->name('client.create');
                    Route::any('/edit/{id}','ClientController@edit')->name('client.edit');
                    Route::any('/delete','ClientController@delete')->name('client.delete');
                    Route::any('/package/{id}','ClientController@package')->name('client.package');
                    Route::any('/user/{id}','ClientController@user')->name('client.user');
                    Route::any('/access_permission/{id}','ClientController@accessPermission')->name('client.accessPermission');
                    Route::any('/delete/{id}','ClientController@delete')->name('client.delete');
                    Route::post('/change-status','ClientController@change_status')->name('client.change_status');
                    Route::get('/view/{id}','ClientController@view')->name('client.view');

                    Route::any('/settings_variable/{id}','ClientController@settings_variable')->name('client.settings_variable');
                });

                /*==== Setup ===*/
                Route::prefix('setup')->group(function () {


                    /*==== Semester ===*/
                    Route::prefix('semester')->group(function (){
                        Route::any('/','ProgramController@index')->name('courseprogram.index');
                        Route::any('/create','ProgramController@create')->name('courseprogram.create');
                        Route::any('/update/{id}','ProgramController@update')->name('courseprogram.update');
                        Route::any('/assign_course_list/{id}','ProgramController@assignCourseList')->name('courseprogram.assign_course_list');
                        Route::any('/assign_course/{id}','ProgramController@assignCourse')->name('courseprogram.assign_course');
                        Route::any('/assign_course_update/{term_id}/{program_id}','ProgramController@assignCourseupdate')->name('courseprogram.assign_course_update');
                        Route::post('/delete/{id}','ProgramController@delete')->name('courseprogram.delete');
                        Route::post('/change-status','ProgramController@change_status')->name('courseprogram.change_status');
                        Route::any('/assign-student/{id}','ProgramController@assignStudent')->name('courseprogram.assignStudent');
                        Route::any('/term-assign-student','ProgramController@assignStudentIntoTerm')->name('courseprogram.assignStudentIntoTerm');

                        Route::any('/promote-student/{id}','ProgramController@promoteStudent')->name('courseprogram.promoteStudent');

                        Route::any('/update_promote_student','ProgramController@updatePromoteStudent')->name('courseprogram.updatePromoteStudent');

                    });
                    
                    /*==== Venue ===*/
                    Route::prefix('venue')->group(function (){
                        Route::any('/', 'VenueController@index')->name('venue.index');
                        Route::any('/add_venue', 'VenueController@add_venue')->name('venue.add_venue');
                        Route::any('/edit_venue/{id}', 'VenueController@edit_venue')->name('venue.edit_venue');
                        Route::get('/room-type', 'VenueController@room_type')->name('venue.room_type');
                        Route::post('/delete/{venue_id}','VenueController@delete')->name('venue.delete');
                        Route::post('venue/change-default-status', 'VenueController@changeDefaultStatus')->name('venue.change_default_status');
                        Route::post('venue/change-exam-venue', 'VenueController@changeExamVenue')->name('venue.change_exam_venue');
                    });
                    /*==== Configuration Checklist ===*/
                    Route::prefix('configuration-checklist')->group(function (){
                        Route::get('/','DataInformationController@index')->name('data_information.index');
                    });
                    /*==== Master Setup ===*/
                    Route::prefix('master-setup')->group(function (){
                        Route::any('/','MasterSetupController@index')->name('master_setup.index');
                        Route::any('/group/{group_code}','MasterSetupController@group')->name('master_setup.index_group');

                        // Route::any('/course','MasterSetupController@index_course')->name('master_setup.index_course');
                        // Route::any('/routine','MasterSetupController@index_routine')->name('master_setup.index_routine');
                        // Route::any('/general','MasterSetupController@index_general')->name('master_setup.index_general');

                        Route::any('/create','MasterSetupController@create')->name('master_setup.create');
                        Route::any('/edit/{id}','MasterSetupController@update')->name('master_setup.update');
                        Route::any('/delete/{id}','MasterSetupController@delete')->name('master_setup.delete');
                        Route::any('/details/{hid}/{id}','MasterSetupController@details')->name('master_setup.details');
                        Route::post('/change-status','MasterSetupController@change_status')->name('master_setup.change_status');

                        Route::any('/create_po','MasterSetupController@create_po')->name('master_setup.create_po');
                        Route::post('/change-status','MasterSetupController@change_status')->name('master_setup.change_status');

                        Route::post('/change-status-po','MasterSetupController@change_status_po')->name('master_setup.change_status_po');

                        Route::any('/delete_po/{id}','MasterSetupController@delete_po')->name('master_setup.delete_po');
                        Route::any('/edit_po/{po_id}','MasterSetupController@edit_po')->name('master_setup.edit_po');


                        Route::any('/add_new_po/{degree_type_id?}','MasterSetupController@add_new_po')->name('master_setup.add_new_po');
                        Route::any('/getPoRow','MasterSetupController@getPoRow')->name('master_setup.getPoRow');

                        Route::any('/getPoByDegree','MasterSetupController@getPoByDegree')->name('master_setup.getPoByDegree');

                        Route::any('/delete_all_po_by_degree_type/{degree_type_id?}','MasterSetupController@delete_all_po_by_degree_type')->name('master_setup.delete_all_po_by_degree_type');

                        Route::any('/assignedCourseTypeToDegreeType/{degree_type_id}','MasterSetupController@assignedCourseTypeToDegreeType')->name('master_setup.assignedCourseTypeToDegreeType');
                        
                        Route::any('/delete_gdscheme/{id}','MasterSetupController@delete_gradingScheme')->name('master_setup.delete_gradingScheme');

                        Route::any('/upload_signature/{id}','MasterSetupController@update')->name('master_setup.upload_signature');
                    });

                    Route::prefix('client_settings')->group(function (){
                        Route::any('/', 'ClientSettingsValueController@index')->name('client_settings.index');
                    });
                    Route::prefix('global-settings')->group(function (){
                        Route::any('/', 'ClientGlobalSettingsController@create')->name('global-settings.create');
                    });
                    Route::prefix('time-table-template')->group(function (){
                        Route::any('/', 'TimeTableTemplateController@index')->name('time_table_template.index');
                        Route::any('/create', 'TimeTableTemplateController@create')->name('time_table_template.create');
                        Route::any('/edit/{id}', 'TimeTableTemplateController@edit')->name('time_table_template.edit');
                        Route::any('/update/{id}', 'TimeTableTemplateController@update')->name('time_table_template.update');    
                        Route::any('/slot-create', 'TimeTableTemplateController@slotCreate')->name('time_table_template.slot_create');
                        Route::any('/change-status','TimeTableTemplateController@change_status')->name('time_table_template.change_status');
                        Route::post('/delete/{id}','TimeTableTemplateController@delete')->name('time_table_template.delete');

                    });
                });

                /*==== Account Management ===*/
                Route::prefix('account-management')->group(function () {
                    /*==== Accounts ===*/
                    Route::prefix('accounts')->group(function (){
                        Route::get('/','AcademicStructureController@index')->name('academic_structure.group.index');
                        Route::any('/create','AcademicStructureController@create')->name('academic_structure.create');
                        Route::any('/update/{id}','AcademicStructureController@update')->name('academic_structure.update');
                        Route::post('/delete/{id}','AcademicStructureController@delete')->name('academic_structure.delete');




                        // Route::get('/id','AcademicStructureController@group_list')->name('academic_structure.group.index');

                        Route::any('/create21234','AcademicStructureController@group_create1234')->name('academic_structure.group.create');
                        Route::any('/edit1234/{id}','AcademicStructureController@group_update1234')->name('academic_structure.group.update');
                        Route::post('/delete21234/{id}','AcademicStructureController@group_delete1234')->name('academic_structure.group.delete');
                        Route::post('/change-status123','AcademicStructureController@group_change_status1234')->name('academic_structure.group.change_status');



                        Route::prefix('level')->group(function (){
                            Route::any('/{id}','AcademicStructureController@level_list')->name('academic_structure.level.index')->where('id', '[0-9]+');
                            // Route::any('/create/{id}','AcademicStructureController@level_create')->name('academic_structure.level.create');
                            // Route::any('/update/{id}','AcademicStructureController@level_update')->name('academic_structure.level.update');
                            // Route::post('/delete/{id}','AcademicStructureController@level_delete')->name('academic_structure.level.delete');
                            // Route::post('/change-status','AcademicStructureController@level_change_status')->name('academic_structure.level.change_status');
                            Route::get('/management/{id}','AcademicStructureController@management')->name('academic_structure.management');
                            Route::any('/management/bulk_operation','AcademicStructureController@managementBulkOperation')->name('academic_structure.management.bulk_operation');
                            Route::get('/getUserAjax','AcademicStructureController@getUserAjax')->name('academic_structure.getUserAjax');
                        });
                    });
                    /*==== Centers ===*/
                    Route::prefix('centre')->group(function (){
                        Route::any('/','SchoolController@index')->name('school.index');
                        Route::any('/department/{school_id}','SchoolController@DepartmentList')->name('school.DepartmentList');
                        Route::any('/update/latlong/{school_id}','SchoolController@updateLatitudeLongitudeDistance')->name('school.latlong');
                        // Route::any('/course/{program_id}','DepartmentController@courseList')->name('department.courseList');
                        // Route::any('/course/assign-new_course/{program_id}','DepartmentController@AssignNewCourse')->name('department.AssignNewCourse');
                        // Route::any('/course/assign-Course/assign-Course-program','DepartmentController@assignCourseToProgram')->name('universityprogram.assignCourseToProgram');

                    });
                    /*==== Department ===*/
                    Route::prefix('department')->group(function (){
                        Route::any('/','DepartmentController@index')->name('department.index');
                        Route::any('/program/{department_id}','UniversityProgramController@programList')->name('department.programList');
                        Route::any('/course/{program_id}','DepartmentController@courseList')->name('department.courseList');
                        Route::any('/update-course-criteria/{program_id}/{semester_id}','DepartmentController@updateCourseCriteria')->name('department.updateCourseCriteria');
                        Route::any('/course/assign-new_course/{program_id}','DepartmentController@AssignNewCourse')->name('department.AssignNewCourse');
                        Route::any('/course/assign-course/assign-course-program','DepartmentController@assignCourseToProgram')->name('universityprogram.assignCourseToProgram');
                        Route::any('/section-edit/{upc_id}','DepartmentController@updateSectionNumber')->name('department.updateSectionNumber');
                        Route::any('/section-add/{program_id}/{sem_id}','DepartmentController@addSectionNumber')->name('department.addSectionNumber');
                        Route::any('/elective-groups-add/{program_id}/{sem_id}','DepartmentController@addElectiveGroups')->name('department.addElectiveGroups');
                    });

                    
                    
                    /*==== Program ===*/
                    Route::prefix('program')->group(function (){
                        Route::any('/list','UniversityProgramController@index')->name('universityprogram.index');
                        Route::any('/create','UniversityProgramController@create')->name('universityprogram.create');
                        Route::any('/update/{id}','UniversityProgramController@update')->name('universityprogram.update');
                        Route::any('/course/{program_id}','UniversityProgramController@courseList')->name('universityprogram.courseList');
                        Route::any('/addAltCourse/{program_id}','UniversityProgramController@addAltCourse')->name('universityprogram.addAltCourse');
                        Route::any('/assign_course_list/{id}','UniversityProgramController@assignCourseList')->name('universityprogram.assign_course_list');
                        Route::any('/assign_course/{id}','UniversityProgramController@assignCourse')->name('universityprogram.assign_course');
                        Route::any('/assign_course_update/{term_id}/{program_id}','UniversityProgramController@assignCourseupdate')->name('universityprogram.assign_course_update');
                        Route::post('/delete/{id}','UniversityProgramController@delete')->name('universityprogram.delete');
                        Route::post('/change-status','UniversityProgramController@change_status')->name('universityprogram.change_status');
                        Route::any('/assign-student/{id}','UniversityProgramController@assignStudent')->name('universityprogram.assignStudent');
                        Route::any('/term-assign-student','UniversityProgramController@assignStudentIntoTerm')->name('universityprogram.assignStudentIntoTerm');
                        Route::any('/course/assign-new_course/{program_id}','DepartmentController@AssignNewCourse')->name('universityprogram.AssignNewCourse');
                        Route::any('/course/assign_course_delete/{university_program_course_id}','UniversityProgramController@AssignCourseDelete')->name('universityprogram.AssignCourseDelete');
                        Route::any('/update-elective-group/{program_id}/{semester_id}/{elective_group_id?}', 'DepartmentController@updateElectiveGroup')->name('universityprogram.elective_group_update');
                        Route::any('/print/{university_program_course_id}', 'DepartmentController@print')->name('universityprogram.print');
                        Route::any('/elective-course-move/{university_program_course_id}', 'DepartmentController@electiveCourseMove')->name('universityprogram.move');
                        Route::any('/delete-elective-group/{program_id}/{semester_id}/{group_id}', 'DepartmentController@deleteElectiveGroup')->name('universityprogram.elective_group_delete');


                        Route::prefix('program-outcomes')->group(function (){
                        Route::any('/{university_program_id}','UniversityProgramController@po')->name('program.po');
                        Route::any('/pso_create/{university_program_id}','UniversityProgramController@pso_create')->name('program.pso.pso_create');
                        Route::any('/getPSOExamAjax/{id}','UniversityProgramController@getPSOExamAjax')->name('program.pso.getPSOExamAjax');
                        Route::any('/newPOExamAjax/{id}','UniversityProgramController@newPOExamAjax')->name('program.pso.newPOExamAjax');
                        Route::any('/assignProgramOutcomes/{university_program_id}','UniversityProgramController@assignProgramOutcomes')->name('program.pso.assignProgramOutcomes');




                        });
                        Route::any('/export-criteria','UniversityProgramController@export_criteria')->name('universityprogram.export_criteria');
                        Route::any('/export','UniversityProgramController@export')->name('universityprogram.export');

                        Route::post('/change_status_program_outcomes','UniversityProgramController@change_status_program_outcomes')->name('program.change_status_program_outcomes');
                        Route::post('/delete_po_program/{id}','UniversityProgramController@delete_po_program')->name('program.delete_po_program');
                    });
                });

                /*==== Batch ===*/
                Route::prefix('batch')->group(function () {
                    /*==== Terms ===*/
                    Route::prefix('terms')->group(function (){
                        Route::any('/','TermsController@index')->name('terms.index');
                        Route::any('/create','TermsController@create')->name('terms.create');
                        Route::any('/update/{id}','TermsController@update')->name('terms.update');
                        Route::post('/delete/{id}','TermsController@delete')->name('terms.delete');
                        Route::post('/change-status','TermsController@change_status')->name('terms.change_status');
                        Route::post('/change-admission','TermsController@change_admission')->name('terms.change_admission');
                        Route::any('/create-active-course/{term_id}','TermsController@createTermActiveCourse')->name('terms.createTermActiveCourse');

                        /* Term Result Process*/
                        Route::prefix('result-process')->group(function (){
                            Route::any('/{term_id?}','TermResultProcessController@result_process_new')->name('terms.result_process');
                            Route::any('/provisitional/{preprocess_id}','TermResultProcessController@provisitional_result_process')->name('terms.result_process.provisitional_result_process');
                            Route::any('/finalize/{preprocess_id}','TermResultProcessController@finalize_result_process')->name('terms.result_process.finalize_result_process');
                            Route::any('/students/{preprocess_id}/{university_program_id}/{program_id}/{process_id?}','TermResultProcessController@result_process_student_list')->name('terms.result.result_process_student_list');





                            
                            Route::any('/provisitional-result-process/{term_id}','TermResultProcessController@provisitionalResultListAjax')->name('terms.provisitionalResultListAjax');
                            Route::any('/finalize-result-process/{term_id}','TermResultProcessController@finalizeResultListAjax')->name('terms.finalizeResultListAjax');
                            Route::any('/partially-result-process/{term_id}','TermResultProcessController@partiallyResultListAjax')->name('terms.partiallyResultListAjax');
                            Route::any('/term-wise-result-process/{term_id}','TermResultProcessController@termwiseResultListAjax')->name('terms.termwiseResultListAjax');

                            Route::any('/provisional-student-list/{university_program_id}/{program_id}','TermResultProcessController@provisional_student_list')->name('terms.result.provisional_student_list');
                            Route::any('/finalize-student-list/{university_program_id}/{program_id}','TermResultProcessController@finalize_student_list')->name('terms.result.finalize_student_list');
                            Route::any('/partially-student-list/{university_program_id}/{program_id}','TermResultProcessController@partially_student_list')->name('terms.result.partially_student_list');
                            Route::any('/term-wise-student-list/{university_program_id}/{program_id}','TermResultProcessController@term_wise_student_list')->name('terms.result.term_wise_student_list');

                            Route::any('/marksheet/{student_id}','TermResultProcessController@marksheet')->name('terms.result.marksheet');
                        });
                    });



                    Route::any('/programbytermSemester/{universityprogram_id}/{term_id}','TermsController@programbytermSemester')->name('terms.programbytermSemester');

                    Route::any('/coursewisestudents/{program_id}/{term_id}/{sem_id?}','TermsController@course_wise_students')->name('terms.course_wise_students');



                });

                
                /*User*/
                Route::any('edit-profile','UserController@edit_profile')->name('user.edit_profile');
                Route::any('my-profile','UserController@my_profile')->name('user.my_profile');

                Route::any('my_teacher_profile','UserController@my_teacher_profile')->name('user.my_teacher_profile');

                Route::any('/edit_teacher_profile/{id?}','UserController@edit_teacher_profile')->name('user.edit_teacher_profile');

                Route::any('edit_teacher_professional_experience','UserController@edit_teacher_professional_experience')->name('user.edit_teacher_professional_experience');

                Route::any('update_teacher_professional_experience','UserController@update_teacher_professional_experience')->name('user.update_teacher_professional_experience');



                Route::any('edit_teacher_academic_qualifications','UserController@edit_teacher_academic_qualifications')->name('user.edit_teacher_academic_qualifications');

                Route::any('update_teacher_academic_qualifications','UserController@update_teacher_academic_qualifications')->name('user.update_teacher_academic_qualifications');



                Route::any('edit_teacher_course_handeling','UserController@edit_teacher_course_handeling')->name('user.edit_teacher_course_handeling');

                Route::any('update_teacher_course_handeling','UserController@update_teacher_course_handeling')->name('user.update_teacher_course_handeling');



                Route::any('edit_teacher_phd_detials','UserController@edit_teacher_phd_detials')->name('user.edit_teacher_phd_detials');

                Route::any('update_teacher_phd_detials','UserController@update_teacher_phd_detials')->name('user.update_teacher_phd_detials');



                Route::any('edit_teacher_postdoc_detials','UserController@edit_teacher_postdoc_detials')->name('user.edit_teacher_postdoc_detials');

                Route::any('update_teacher_postdoc_detials','UserController@update_teacher_postdoc_detials')->name('user.update_teacher_postdoc_detials');


                Route::any('edit_teacher_publications_detials','UserController@edit_teacher_publications_detials')->name('user.edit_teacher_publications_detials');

                Route::any('update_teacher_publications_detials','UserController@update_teacher_publications_detials')->name('user.update_teacher_publications_detials');



                Route::any('edit_teacher_awards_and_recognitions_detials','UserController@edit_teacher_awards_and_recognitions_detials')->name('user.edit_teacher_awards_and_recognitions_detials');

                Route::any('update_teacher_awards_and_recognitions_detials','UserController@update_teacher_awards_and_recognitions_detials')->name('user.update_teacher_awards_and_recognitions_detials');



                Route::any('edit_teacher_administrative_responsibility_detials','UserController@edit_teacher_administrative_responsibility_detials')->name('user.edit_teacher_administrative_responsibility_detials');

                Route::any('update_teacher_administrative_responsibility_detials','UserController@update_teacher_administrative_responsibility_detials')->name('user.update_teacher_administrative_responsibility_detials');



                Route::any('edit_teacher_skills_and_certification_detials','UserController@edit_teacher_skills_and_certification_detials')->name('user.edit_teacher_skills_and_certification_detials');

                Route::any('update_teacher_skills_and_certification_detials','UserController@update_teacher_skills_and_certification_detials')->name('user.update_teacher_skills_and_certification_detials');




                Route::any('my-security','UserController@my_security')->name('user.my_security');
                Route::any('student_academic_details','UserController@student_academic_details')->name('user.student_academic_details');
                Route::any('check-unique-email/{id?}','UserController@check_unique_email')->name('user.check_unique_email');

                Route::any('user-pending-request/{user_type}','UserController@pending_request')->name('user.user-pending-request');

                Route::any('user-pending-sync-central/{user_type}','UserController@pending_sync_to_central_domain')->name('user.user-pending-sync-central');

                Route::any('bulk_reset_password_student','UserController@bulk_reset_password_student')->name('user.bulk_reset_password_student');

                Route::any('bulk_reset_verification_student','UserController@bulk_reset_verification_student')->name('user.bulk_reset_verification_student');

                Route::any('submit_bulk_reset_verification_student','UserController@submit_bulk_reset_verification_student')->name('user.submit_bulk_reset_verification_student');


                Route::post('send-user-to-central-domain','UserController@send_user_to_central_domain')->name('user.send_user_to_central_domain');

                Route::post('send-onboarding-mail','UserController@send_onboarding_mail')->name('user.send_onboarding_mail');

                Route::any('student_program_details','UserController@student_program_details')->name('user.student_program_details');

                Route::prefix('user-staff')->group(function (){
                  Route::get('/','UserController@index')->name('user.index');
                  Route::any('/create','UserController@create')->name('user.create');
                  Route::any('update/{id}','UserController@edit')->name('user.edit');
                  Route::any('profile/{id?}','UserController@profile')->name('user.profile');
                  Route::any('security/{id}','UserController@security')->name('user.security'); 
                  Route::post('delete/{id}','UserController@delete')->name('user.delete');
                  Route::post('delete-all','UserController@delete_all')->name('user.delete_all');
                  Route::post('/change-status','UserController@change_status')->name('user.change_status');
                  Route::any('/assignNewRole/{id}','UserController@assignNewRole')->name('user.assignNewRole');
                  Route::any('/assigned-role-update/{id}/{user_id?}','UserController@assignedRoleUpdate')->name('user.assignedRoleUpdate');
                  Route::any('/assignedRoleAjax/{id}','UserController@assignedRoleAjax')->name('user.assignedRoleAjax');
                  Route::post('delete-role/{id}','UserController@deleteRole')->name('user.deleteRole');
                  Route::any('/export-criteria','UserController@export_criteria')->name('user.export_criteria');
                  Route::any('/export','UserController@export')->name('user.export');
                  Route::any('/blukImportShowimportdata/{type}/{id}','UserController@showimportdata')->name('user.bulkimport.showimportdata');
                  Route::any('/bulkedit_staff/{id}', 'UserController@bulkEdit_staff')->name('user.bulkimport.bulkedit_staff');
                });

                /*Employee*/
                Route::prefix('user-employee')->group(function (){
                    Route::get('/','EmployeeController@index')->name('employee.index');
                    Route::any('/create','EmployeeController@create')->name('employee.create');
                    Route::any('update/{id}','EmployeeController@edit')->name('employee.edit');
                    Route::post('delete/{id}','EmployeeController@delete')->name('employee.delete');
                    Route::post('/change-status','EmployeeController@change_status')->name('employee.change_status');
                    Route::post('delete-all','EmployeeController@delete_all')->name('employee.delete_all');
                    Route::any('/export-criteria','EmployeeController@export_criteria')->name('employee.export_criteria');
                    Route::any('/export','EmployeeController@export')->name('employee.export');
                    Route::any('profile/{id?}','EmployeeController@profile')->name('employee.profile');
                    Route::any('security/{id}','EmployeeController@security')->name('employee.security');

                    Route::any('teacher_profile_information/{id?}','EmployeeController@teacher_profile_information')->name('employee.teacher_profile_information');

                });

                /*My CTO*/
                Route::prefix('user-cto')->group(function (){
                    Route::get('/','MyCTOController@index')->name('cto.index');
                    Route::any('update/{id}','MyCTOController@edit')->name('cto.edit');
                    Route::post('delete/{id}','MyCTOController@delete')->name('cto.delete');
                    Route::post('delete-all','MyCTOController@delete_all')->name('cto.delete_all');
                    Route::any('profile/{id?}','MyCTOController@profile')->name('cto.profile');
                    Route::any('security/{id}','MyCTOController@security')->name('cto.security');
                    Route::any('/export-criteria','MyCTOController@export_criteria')->name('cto.export_criteria');
                    Route::any('/export','MyCTOController@export')->name('cto.export');
                    Route::post('/change-status','MyCTOController@change_status')->name('cto.change_status');

                });

                /*Student*/
                Route::prefix('user-student')->group(function (){
                Route::get('/','StudentController@index')->name('student.index');
                Route::any('/create','StudentController@create')->name('student.create');
                Route::post('/insertstudent','StudentController@store')->name('student.store');
                Route::any('edit/{id}','StudentController@edit')->name('student.edit');
                Route::any('/student/update-section','StudentController@updateProgramSection')->name('student.updateSection');

                Route::any('procedurePasswordChange/{lock_id?}','StudentController@procedurePasswordChange')->name('student.procedurePasswordChange'); 
                Route::any('/update/{id}','StudentController@update')->name('student.update');
                Route::any('profile/{id}','StudentController@profile')->name('student.profile');
                Route::any('security/{id}','StudentController@security')->name('student.security');    
                Route::post('delete/{id}','StudentController@delete')->name('student.delete');
                Route::post('/change-status','StudentController@change_status')->name('student.change_status');
                Route::get('assigned-program/{id}','StudentController@assignedProgram')->name('student.assigned_program');
                Route::any('assign-course/{id}','StudentController@assignCourse')->name('student.assign_course');
                Route::any('course_details/{id}','StudentController@courseDetails')->name('student.course_details');
                Route::any('program_details/{id}','StudentController@program_details')->name('student.program_details');
                Route::any('/program_details_update/{id}','StudentController@program_details_update')->name('student.program_details_update');
                Route::any('assign_student_courses/{id}/{program_student_id}','StudentController@assign_student_courses')->name('student.assign_student_courses');
                Route::any('/export-criteria','StudentController@export_criteria')->name('student.export_criteria');
                Route::any('/export','StudentController@export')->name('student.export');

                Route::post('delete_course/{id}','StudentController@delete_course')->name('student.course_details.delete');


                Route::any('basic_information/{id}','StudentController@basic_information')->name('student.basic_information');
                Route::any('change-academic-info/{id}','StudentController@ChangeAcadmicInfo')->name('student.ChangeAcadmicInfo');
                Route::post('update-academic-info', 'StudentController@UpdateAcadmicInfo')->name('student.UpdateAcadmicInfo');
                Route::post('delete-academic-info', 'StudentController@DeleteAcademicInfo')->name('student.DeleteAcademicInfo');
                Route::any('/blukImportShowimportdata/{type}/{id}','StudentController@showimportdata')->name('student.bulkimport.showimportdata');
                Route::any('/bulkedit_student/{id}', 'StudentController@bulkedit_student')->name('student.bulkimport.bulkedit_student');
                

                });


                /*Teacher*/
                Route::prefix('user-teacher')->group(function (){
                    Route::get('/','AdminTeacherController@index')->name('adminteacher.index');
                    Route::any('/create','AdminTeacherController@create')->name('adminteacher.create');
                    Route::any('edit/{id}','AdminTeacherController@edit')->name('adminteacher.edit'); 
                    Route::any('/update/{id}','AdminTeacherController@update')->name('adminteacher.update');
                    Route::any('profile/{id}','AdminTeacherController@profile')->name('adminteacher.profile');
                    Route::any('security/{id}','AdminTeacherController@security')->name('adminteacher.security');  
                    Route::post('delete/{id}','AdminTeacherController@delete')->name('adminteacher.delete');
                    Route::post('/change-status','AdminTeacherController@change_status')->name('adminteacher.change_status');
                    Route::delete('giveMultipleRole/{id}','AdminTeacherController@giveMultipleRole')->name('adminteacher.giveMultipleRole');
                    Route::any('/assignNewRole/{id}','AdminTeacherController@assignNewRole')->name('adminteacher.assignNewRole');
                    Route::any('/assigned-role-update/{id}/{user_id?}','AdminTeacherController@assignedRoleUpdate')->name('adminteacher.assignedRoleUpdate');
                    Route::any('/assignedRoleAjax/{id}','AdminTeacherController@assignedRoleAjax')->name('adminteacher.assignedRoleAjax');
                    Route::post('delete-role/{id}','AdminTeacherController@deleteRole')->name('adminteacher.deleteRole');
                    Route::any('/export-criteria','AdminTeacherController@export_criteria')->name('adminteacher.export_criteria');
                    Route::any('/export','AdminTeacherController@export')->name('adminteacher.export');
                    Route::any('/blukImportShowimportdata/{type}/{id}','AdminTeacherController@showimportdata')->name('adminteacher.bulkimport.showimportdata');
                    Route::any('/bulkedit_teacher/{id}', 'AdminTeacherController@bulkEdit_teacher')->name('adminteacher.bulkimport.bulkedit_teacher');
                });


            

                /*role*/
                Route::prefix('role')->group(function (){
                    Route::get('/','RoleController@index')->name('role.index');
                    Route::get('/getAjax','RoleController@getAjax')->name('role.getAjax');
                    Route::any('/create','RoleController@create')->name('role.create');
                    Route::any('/edit/{id}','RoleController@edit')->name('role.edit');
                    Route::any('/delete/{id}','RoleController@delete')->name('role.delete');
                    Route::post('/change-status','RoleController@change_status')->name('role.change_status');
                    Route::any('/permission/{id}','RoleController@permission')->name('role.permission');
                    Route::any('/permissionAdd','RoleController@permissionAdd')->name('role.permissionAdd');
                    Route::any('/update-permission/{id}','RoleController@permissionUpdate')->name('role.update_permission');
                    Route::any('/permissionRemove','RoleController@permissionRemove')->name('role.permissionRemove');

                    Route::any('/updateUserLastlogin/{role_id?}','RoleController@updateUserLastlogin')->name('role.updateUserLastlogin');


                });


                

                /*==== Result Formate Header ===*/
                Route::prefix('result-formate-marks-division')->group(function (){
                Route::any('/','ResultFormateMarksDivisionController@index')->name('result_formate_marks_division.index');
                Route::any('/edit/{mid}/{hid}/{id}','ResultFormateMarksDivisionController@update')->name('result_formate_marks_division.update');
                Route::any('/edit-scale/{hid}/{id}','ResultFormateMarksDivisionController@update_scale')->name('result_formate_marks_division.update_scale');
                });

                Route::prefix('partial-marks-set-rules')->group(function (){
                    Route::any('/{id}','PartialMarkSetRuleController@index')->name('partial_marks_set_rules.index');
                    Route::any('/create/{id}','PartialMarkSetRuleController@create')->name('partial_marks_set_rules.create');
                    Route::any('/update/{id}','PartialMarkSetRuleController@update')->name('partial_marks_set_rules.update');
                    Route::post('/delete/{id}','PartialMarkSetRuleController@delete')->name('partial_marks_set_rules.delete');

                });


                /*==== Client Setting ===*///Aivie Ladge-webel 20.12.23
                Route::prefix('client-setting')->group(function (){
                    Route::any('/','ClientSettingController@index')->name('client_setting.index');
                    Route::any('/create','ClientSettingController@create')->name('client_setting.create');
                    Route::any('/edit/{id}','ClientSettingController@update')->name('client_setting.update');
                    Route::any('/delete/{id}','ClientSettingController@delete')->name('client_setting.delete');
                    Route::post('/change-status','ClientSettingController@change_status')->name('client_setting.change_status');
                });
                


                /*==================  Question Bank ===================*/



            

        


                /*=== Library ===*/

                Route::prefix('library')->group(function (){

                    Route::any('/','LibraryController@index')->name('library');

                    Route::any('/create','LibraryController@create')->name('library.create');
                    Route::any('/edit/{id}','LibraryController@edit')->name('library.edit');
                    Route::post('/change-status','LibraryController@change_status')->name('library.change_status');

                    Route::any('/delete/{id}','LibraryController@delete')->name('library.delete');

                    Route::any('/integrated-question/{id}','LibraryController@integratedQuestion')->name('library.integrated-question');

                    Route::any('/integrated-question/bulkAddRemove/{id}','LibraryController@bulkAddRemove')->name('library.bulkAddRemove');

                    Route::any('/integrated-question-ajax/{id}/{type?}','LibraryController@integratedQuestionAjax')->name('library.integrated-question-ajax');

                    Route::any('/remove-integrated-question/{id}','LibraryController@removeIntegratedQuestion')->name('library.remove-integrated-question');

                    Route::any('/integrated-formate/{id}','LibraryController@integratedFormate')->name('library.integrated-formate');

                    Route::any('/removeLibraryQuestion/{id}','LibraryController@removeLibraryQuestion')->name('library.removeLibraryQuestion');

                });
                

                /*Exam Template*/
                Route::prefix('exam_template')->group(function (){
                    Route::get('/','ExamTemplateController@index')->name('exam_template');
                    Route::get('/getAjax','ExamTemplateController@getAjax')->name('exam_template.getAjax');
                    Route::any('/create','ExamTemplateController@create')->name('exam_template.create');

                    Route::post('/change-status','ExamTemplateController@change_status')->name('exam_template.change_status');

                    Route::any('/edit/{id}','ExamTemplateController@edit')->name('exam_template.edit');
                    Route::any('/view/{id}','ExamTemplateController@view')->name('exam_template.view');
                    Route::any('/delete/{id}','ExamTemplateController@delete')->name('exam_template.delete');
                    Route::get('/exam-configuration','ExamTemplateController@examConfiguationAjax')->name('exam_template.examConfiguationAjax');
                });



                Route::prefix('testGuard')->group(function (){
                    Route::get('/','TestGuardController@index')->name('testGuard');
                    Route::get('/getAjax','TestGuardController@getAjax')->name('testGuard.getAjax');

                    Route::any('/create-online/{type}','TestGuardController@createOnline')->name('testGuard.create-online');

                    Route::any('/create','TestGuardController@create')->name('testGuard.create');

                    Route::any('/change_offline_paper_status/{exam_id}/{status}/{approve_status}/{final_approval?}','TestGuardController@changeOfflinePaperStatus')->name('testGuard.change_offline_paper_status');

                    Route::any('/template','TestGuardController@template')->name('testGuard.template');
                    
                    Route::any('/edit/{id}','TestGuardController@edit')->name('testGuard.edit');
                    
                    Route::get('/exam-configuration','TestGuardController@examConfiguationAjax')->name('testGuard.examConfiguationAjax');

                    Route::any('/assign-questionSelection/{id}/{cofig_dtail_id?}/{type?}','TestGuardController@assignQuestionSelection')->name('testGuard.assignQuestionSelection');

                    Route::any('/QuestionLebelCreate','TestGuardController@QuestionLebelCreate')->name('testGuard.QuestionLebelCreate');
                    Route::any('/assignOfflineQuestion','TestGuardController@assignOfflineQuestion')->name('testGuard.assignOfflineQuestion');

                    Route::any('/create_offline_questionPaper','TestGuardController@create_offline_questionPaper')->name('testGuard.create_offline_questionPaper');

                    Route::any('/assign-questionSelection-offline/{id}/{cofig_dtail_id?}/{sl_id?}/{leble_id?}/{type?}','TestGuardController@assignQuestionSelectionOffline')->name('testGuard.assignQuestionSelectionOffline');

                    Route::any('/add-questionSelection/{id}','TestGuardController@addQuestionSelection')->name('testGuard.addQuestionSelection');

                    Route::any('/attendance-in-center/{id}','TestGuardController@attendance_in_centre')->name('testGuard.AttendanceInCenter');
                    Route::any('/remove-attendance-in-center/{id}','TestGuardController@remove_attendance_in_centre')->name('testGuard.RemoveAttendanceInCenter');

                    Route::any('/remove_attendance_in_center_new/{id}','TestGuardController@remove_attendance_in_centre_new')->name('testGuard.RemoveAttendanceInCenterNew');

                    Route::any('/attendance_in_center_new/{id}','TestGuardController@attendance_in_centre_new')->name('testGuard.AttendanceInCenterNew');

                    Route::get('/getAjaxQuestion/{id}','TestGuardController@getAjaxQuestion')->name('testGuard.getAjaxQuestion');

                    Route::any('/remove_exam_question/{id}','TestGuardController@removeExamQuestion')->name('testGuard.removeExamQuestion');

                    Route::any('/remove_exam_question_lebel/{id}','TestGuardController@removeExamQuestionLebel')->name('testGuard.removeExamQuestionLebel');

                    Route::any('/remove_exam_question_sl/{id}','TestGuardController@removeExamQuestionSl')->name('testGuard.removeExamQuestionSl');

                    Route::any('/delete/{id}','TestGuardController@delete')->name('testGuard.delete');
                    
                    Route::any('/assign_student_exam/{id}','TestGuardController@assignStudentExam')->name('testGuard.assignStudentExam');

                    Route::any('/student_reset_exam/{assign_exam_student_id}','TestGuardController@student_reset_exam')->name('testGuard.student_reset_exam');

                    Route::any('/getSssignStudentExamAjax/{id}','TestGuardController@getSssignStudentExamAjax')->name('testGuard.getSssignStudentExamAjax');

                    Route::any('/newSssignStudentExamAjax/{id}','TestGuardController@newSssignStudentExamAjax')->name('testGuard.newSssignStudentExamAjax');

                    Route::any('/assign_teacher_exam/{id}','TestGuardController@assignTeacherExam')->name('testGuard.assignTeacherExam');

                    Route::any('/assign_teacher_exam_delete/{id}','TestGuardController@assignTeacherExamDelete')->name('testGuard.assignTeacherExamDelete');

                    Route::any('/assign_teacher_exam_delete_details/{id}','TestGuardController@assignTeacherExamDetails')->name('testGuard.assignTeacherExamDetails');

                    Route::any('/assignTeacherExamDetailsAjax/{id}','TestGuardController@assignTeacherExamDetailsAjax')->name('testGuard.assignTeacherExamDetailsAjax');
                    Route::any('/newassignTeacherExamDetailsAjax/{id}','TestGuardController@newassignTeacherExamDetailsAjax')->name('testGuard.newassignTeacherExamDetailsAjax');

                    Route::any('/getSssignTeacherExamAjax/{id}','TestGuardController@getSssignTeacherExamAjax')->name('testGuard.getSssignTeacherExamAjax');

                    Route::any('/newSssignTeacherExamAjax/{id}','TestGuardController@newSssignTeacherExamAjax')->name('testGuard.newSssignTeacherExamAjax');

                    Route::prefix('schedule-exam')->group(function (){
                        Route::any('/','TestGuardController@schedule_exam')->name('testGuard.schedule_exam');
                        Route::any('/update','TestGuardController@schedule_exam_update')->name('testGuard.schedule_exam.update');
                    });

                    Route::any('/result-process/{examination_id}','ExamSetupController@resultProcess')->name('testGuard.resultProcess');
                    
                    Route::prefix('publish-exam')->group(function (){
                        Route::any('/','TestGuardController@publish_exam')->name('testGuard.publish_exam');
                        Route::any('/update','TestGuardController@publishExamAjax')->name('testGuard.publishExam');
                    });

                    Route::any('/assign_exam_teacher_student/{id}','TestGuardController@assignExamTeacherStudent')->name('testGuard.assignExamTeacherStudent');

                    Route::any('/demo_exam/{id}','TestGuardController@demoExam')->name('testGuard.demoExam');

                    

                    // TestGuard Slot
                    Route::prefix('slot')->group(function (){
                        Route::get('/{exam_xonfig_id?}','TestGuardslotController@index')->name('testGuard.tabs.slot');
                        Route::any('/cerate/{exam_xonfig_id}','TestGuardslotController@create')->name('testGuard.tabs.slot.create');
                                        
                        Route::any('/update/{slot_id?}', 'TestGuardslotController@update')->name('testGuard.tabs.slot.update');
                        Route::post('/delete/{slot_id?}', 'TestGuardslotController@delete')->name('testGuard.tabs.slot.delete');
                    });
                    
                    // TestGuard Centre
                    Route::prefix('centre')->group(function (){
                        Route::get('/{exam_xonfig_id?}','TestGuardcentreController@index')->name('testGuard.tabs.centre');
                        Route::any('/create/{exam_xonfig_id?}','TestGuardcentreController@create')->name('testGuard.tabs.centre.create');
                        Route::any('/update/{gurd_exam_center_id?}','TestGuardcentreController@update')->name('testGuard.tabs.centre.update');
                        Route::post('/delete/{exam_xonfig_id?}','TestGuardcentreController@delete')->name('testGuard.tabs.centre.delete');
                    });
                    Route::get('/exam-paper/{exam_xonfig_id?}','TestGuardExamPaperController@index')->name('testGuard.exam_paper');

                    Route::prefix('exam_series')->group(function (){
                        Route::get('/','ExamSeriesController@index')->name('testGuard.exam_series');
                        Route::any('/create','ExamSeriesController@create')->name('testGuard.exam_series.create');

                        Route::any('/update/{id}','ExamSeriesController@update')->name('testGuard.exam_series.update');
                        Route::any('/delete/{rapa_schedule_id}','ExamSeriesController@delete')->name('testGuard.exam_series.delete');
                        
                        
                        //Route::get('/assessment','RapaExamController@assessment')->name('testGuard.exam_series.assessment');
                        Route::get('/rapa-assessment/rapa-assessment-generate/{rapa_scdtls_id}','RapaExamController@rapaAssessmentGenerate')->name('testGuard.exam_series.assessment.rapa-assessment-generate');               
                        
                        
                        Route::get('/assessment/{rapa_sc_id}','RapaExamController@assessment')->name('testGuard.exam_series.assessment');
                        
                        Route::any('/assessment/datepicker/{sc_id}/{type}/{is_start}','ExamSeriesController@protfolioSOPDateFrom')->name('testGuard.exam_series.protfolioSOPDateFrom');

                        Route::any('/exam-assessment/assesmentModalFrom/{sc_id}/{rapa_type}','ExamSeriesController@assesmentModalFrom')->name('testGuard.exam_series.assesmentModalFrom');
                        
                        Route::any('/assessment/create/{rapa_sc_id}/{rapa_scdetails_id}/{type}','RapaExamController@assessment_create')->name('testGuard.exam_series.assessment.create');

                        Route::any('/assessment/template/{rapa_sc_id}/{rapa_scdetails_id}/{type}','RapaExamController@template')->name('testGuard.exam_series.template');

                        Route::any('/assessment/edit/{rapa_sc_id}/{rapa_scdetails_id}/{exam_config_id}/{type}','RapaExamController@assessment_edit')->name('testGuard.exam_series.assessment.assessment_edit');

                        
                        Route::get('/exam-configuration','RapaExamController@examConfiguationAjax')->name('testGuard.exam_series.examConfiguationAjax');

                        Route::any('/assign-questionSelection/{id}/{cofig_dtail_id?}/{type?}','RapaExamController@assignQuestionSelection')->name('testGuard.exam_series.assignQuestionSelection');

                        Route::any('/add-questionSelection/{id}','RapaExamController@addQuestionSelection')->name('testGuard.exam_series.addQuestionSelection');

                        Route::any('/remove_exam_question/{id}','RapaExamController@removeExamQuestion')->name('testGuard.exam_series.removeExamQuestion');
                        
                        Route::any('/assign_student_list/{id}','OnlineExamStudentListController@assignStudentlist')->name('testGuard.exam_series.assignStudentlist');
                        Route::any('/add_student_list/{id}','OnlineExamStudentListController@addStudentlist')->name('testGuard.exam_series.addStudentlist');

                        Route::any('/bulk-assign-student','OnlineExamStudentListController@bulk_upload_by_section')->name('rapa.onlineexam.bulk_upload_by_section');
                        
                        Route::get('/slots/{exam_config_id}','RapaslotController@slot_index')->name('testGuard.exam_series.slots');
                        Route::any('/slots/create/{exam_xonfig_id}','RapaslotController@slot_create')->name('testGuard.exam_series.slots.create'); // exam_config_id replaced with rapa_sc_dtls_id

                        Route::any('/slots/update/{slot_id?}', 'RapaslotController@update')->name('testGuard.exam_series.slot.update');
                        Route::post('/slots/delete/{slot_id?}', 'RapaslotController@delete')->name('testGuard.exam_series.slot.delete');

                        Route::any('/ropo-slots/addmore', 'RapaslotController@addmore')->name('testGuard.exam_series.slot.addmore');
                        
                        
                        // exam_xonfig_id => sc_dtls_id
                        Route::get('/paper/{exam_xonfig_id}','ExamSeriesController@paper_index')->name('testGuard.exam_series.paper'); 
                        
                        // exam_xonfig_id => sc_dtls_id
                        Route::get('/invigilator/{exam_xonfig_id}','ExamSeriesController@invigilator_list')->name('testGuard.exam_series.invigilator');
                        
                        Route::get('/assign_students','ExamSeriesController@assignStudentExam')->name('testGuard.exam_series.assign_students');

                        Route::any('/slot/student/{exam_id}','RapaslotController@student')->name('testGuard.exam_series.slot.student');

                        Route::any('/auto_assign_students','ExamSeriesController@autoassignStudentExam')->name('testGuard.exam_series.auto_assign_students');

                        Route::get('/assign_invigilator','ExamSeriesController@invigilator_create')->name('testGuard.exam_series.assign_invigilator');

                        Route::prefix('exam_reports')->group(function (){
                            Route::get('/index/{ra_scdtls_id}','OnlineExamReportController@exam_report_index')->name('online_exam.post_exam_reports');
                            Route::get('/student_exam_report','OnlineExamReportController@student_exam_report')->name('online_exam.post_exam_reports.student_exam_report');
                            Route::get('/student_exam_report_files','OnlineExamReportController@student_exam_report_files')->name('online_exam.post_exam_reports.student_exam_report_files');
                        });

                    
                        Route::prefix('gd_reports')->group(function (){
                            Route::get('/index/{ra_scdtls_id}','GDReportController@exam_report_index')->name('gd_reports.exam_report_index');
                            Route::get('/student_exam_report','GDReportController@student_exam_report')->name('gd_reports.student_exam_report');
                        });

                        Route::prefix('pi_reports')->group(function (){
                            Route::get('/index/{ra_scdtls_id}','PIReportController@exam_report_index')->name('pi_reports.exam_report_index');
                            Route::get('/student_exam_report','PIReportController@student_exam_report')->name('pi_reports.student_exam_report');
                        });
                    });

                    Route::prefix('group_discussions')->group(function (){
                        Route::any('/create/{rapa_sc_id}/{rapa_scdetails_id}/{type}','GDController@create')->name('testGuard.gd.create');
                        Route::any('/edit/{rapa_sc_id}/{rapa_scdetails_id}/{exam_config_id}/{type}','GDController@edit')->name('testGuard.gd.edit');

                        Route::prefix('rubric')->group(function (){
                            Route::get('/{rapa_schedule_details_id}','GDController@rubric')->name('testGuard.gd.rubric');
                            Route::any('/create/{rapa_schedule_details_id}','GDController@rubric_create')->name('testGuard.gd.rubric.create');   
                            Route::any('/edit/{id}','GDController@rubric_update')->name('testGuard.gd.rubric.update'); 
                            Route::any('/delete/{id}','GDController@rubric_delete')->name('testGuard.gd.rubric.delete');    
                        });

                        Route::get('/student_list','GDController@student_list')->name('testGuard.gd.student_list');

                        Route::prefix('panel')->group(function (){
                            Route::get('/index/{ra_scdtls_id}','GDPanelController@index')->name('testGuard.gd.panel');
                            Route::any('/create/{ra_scdtls_id}','GDPanelController@create')->name('testGuard.gd.panel_create');
                            Route::any('/edit/{ra_scdtls_id}/{examination_id}','GDPanelController@editpanel')->name('testGuard.gd.editpanel');
                            Route::post('/delete/{ra_scdtls_id}/{examination_id}', 'GDPanelController@deletePanel')->name('testGuard.gd.deletepanel');
                        });

                        Route::any('/student/{ra_scdtls_id}','GDController@student')->name('testGuard.gd.student');

                        Route::any('/edit/{rapa_sc_id}/{rapa_scdetails_id}/{exam_config_id}/{type}','GDController@edit')->name('testGuard.gd.edit');
                    });

                    Route::prefix('personal_interview')->group(function (){
                        Route::any('/create/{rapa_sc_id}/{rapa_scdetails_id}/{type}','PersonalInterviewController@create')->name('testGuard.personal_interview.create');
                        Route::any('/edit/{rapa_sc_id}/{rapa_scdetails_id}/{exam_config_id}/{type}','PersonalInterviewController@pi_edit')->name('testGuard.personal_interview.pi_edit');

                        Route::prefix('rubric')->group(function (){
                            Route::get('/{rapa_schedule_details_id}','PersonalInterviewController@rubric')->name('testGuard.pi.rubric');
                            Route::any('/create/{rapa_schedule_details_id}','PersonalInterviewController@rubric_create')->name('testGuard.pi.rubric.create');   
                            Route::any('/edit/{id}','PersonalInterviewController@rubric_update')->name('testGuard.pi.rubric.update'); 
                            Route::any('/delete/{id}','PersonalInterviewController@rubric_delete')->name('testGuard.pi.rubric.delete');    
                        }); 
                        Route::get('/assign_student','PersonalInterviewController@assign_student')->name('testGuard.personal_interview.assign_student');
                        Route::get('/panel/{rapa_schedule_details_id}','PersonalInterviewController@panel')->name('testGuard.personal_interview.panel');
                        Route::any('/add_panel/{ra_scdtls_id}','PersonalInterviewController@addpanel')->name('testGuard.personal_interview.addpanel');
                        Route::any('/edit_panel/{rapa_schedule_details_id}/{examination_id}','PersonalInterviewController@editpanel')->name('testGuard.personal_interview.editpanel');
                        Route::post('/delete_panel/{rapa_schedule_details_id}/{examination_id}', 'PersonalInterviewController@deletePanel')->name('testGuard.personal_interview.deletepanel');

                        Route::any('/student/{ra_scdtls_id}','PersonalInterviewController@student')->name('testGuard.personal_interview.student');

                        

                        Route::any('/edit/{rapa_sc_id}/{rapa_scdetails_id}/{exam_config_id}/{type}','PersonalInterviewController@pi_edit')->name('testGuard.personal_interview.pi_edit');

                    });
                });

                Route::prefix('exam_setup')->group(function (){
                    Route::get('/','ExamSetupController@index')->name('exam_setup');
                    Route::get('/getAjax','ExamSetupController@getAjax')->name('exam_setup.getAjax');

                    Route::any('/create-online/{type}','ExamSetupController@createOnline')->name('exam_setup.create-online');

                    Route::any('/create/{type}','ExamSetupController@create')->name('exam_setup.create');


                    Route::any('/change_offline_paper_status/{exam_id}/{status?}/{approve_status?}/{final_approval?}','ExamSetupController@changeOfflinePaperStatus')->name('exam_setup.change_offline_paper_status');

                    Route::any('/template','ExamSetupController@template')->name('exam_setup.template');
                    
                    Route::any('/edit/{id}','ExamSetupController@edit')->name('exam_setup.edit');
                    
                    Route::any('/exam-configuration','ExamSetupController@examConfiguationAjax')->name('exam_setup.examConfiguationAjax');

                    Route::any('/assign-questionSelection/{id}/{cofig_dtail_id?}/{type?}','ExamSetupController@assignQuestionSelection')->name('exam_setup.assignQuestionSelection');

                    Route::any('/QuestionLebelCreate','ExamSetupController@QuestionLebelCreate')->name('exam_setup.QuestionLebelCreate');
                    Route::any('/assignOfflineQuestion','ExamSetupController@assignOfflineQuestion')->name('exam_setup.assignOfflineQuestion');

                    Route::any('/create_offline_questionPaper','ExamSetupController@create_offline_questionPaper')->name('exam_setup.create_offline_questionPaper');

                    Route::any('/assign-questionSelection-offline/{id}/{cofig_dtail_id?}/{sl_id?}/{leble_id?}/{type?}','ExamSetupController@assignQuestionSelectionOffline')->name('exam_setup.assignQuestionSelectionOffline');

                    Route::any('/add-questionSelection/{id}','ExamSetupController@addQuestionSelection')->name('exam_setup.addQuestionSelection');

                    Route::any('/attendance-in-center/{id}','ExamSetupController@attendance_in_centre')->name('exam_setup.AttendanceInCenter');
                    Route::any('/remove-attendance-in-center/{id}','ExamSetupController@remove_attendance_in_centre')->name('exam_setup.RemoveAttendanceInCenter');


                    Route::any('/remove_attendance_in_center_new/{id}','ExamSetupController@remove_attendance_in_centre_new')->name('exam_setup.RemoveAttendanceInCenterNew');

                    Route::any('/attendance_in_center_new/{id}','ExamSetupController@attendance_in_centre_new')->name('exam_setup.AttendanceInCenterNew');



                    Route::get('/getAjaxQuestion/{id}','ExamSetupController@getAjaxQuestion')->name('exam_setup.getAjaxQuestion');

                    Route::any('/remove_exam_question/{id}','ExamSetupController@removeExamQuestion')->name('exam_setup.removeExamQuestion');
                    Route::post('/bulk_delete_exam_question', 'ExamSetupController@bulkDeleteExamQuestion')->name('exam_setup.bulk_delete_exam_question');
                    

                    Route::any('/remove_exam_question_lebel/{id}','ExamSetupController@removeExamQuestionLebel')->name('exam_setup.removeExamQuestionLebel');

                    Route::any('/remove_exam_question_sl/{id}','ExamSetupController@removeExamQuestionSl')->name('exam_setup.removeExamQuestionSl');

                    
                

                    Route::any('/delete/{id}','ExamSetupController@delete')->name('exam_setup.delete');
                    Route::any('/schedule_delete/{id}','ExamSetupController@schedule_delete')->name('exam_setup.schedule_delete');

                    
                    Route::any('/assign_student_exam/{id}','ExamSetupController@assignStudentExam')->name('exam_setup.assignStudentExam');
                    Route::any('/assign_not_listed_students/{examination_id}','ExamSetupController@assignNotListedStudent')->name('exam_setup.assign_not_list_students');

                    Route::post('/photo-verification-status', 'ExamSetupController@change_photo_verification_status')->name('exam_setup.change_photo_verification_status');
                    Route::post('/live-streaming-status', 'ExamSetupController@change_live_streaming_status')->name('exam_setup.change_live_streaming_status');

                    //Route::any('/delete_assign_student_exam/{id}','ExamSetupController@DeleteAssignStudentExam')->name('exam_setup.deleteAssignStudentExam');


                    Route::any('/student_reset_exam/{assign_exam_student_id}','ExamSetupController@student_reset_exam')->name('exam_setup.student_reset_exam');


                    Route::any('/student_reset_exam_form/{assign_exam_student_id}','ExamSetupController@student_reset_exam_form')->name('exam_setup.student_reset_exam_form');

                    

                    Route::any('/getSssignStudentExamAjax/{id}','ExamSetupController@getSssignStudentExamAjax')->name('exam_setup.getSssignStudentExamAjax');

                    Route::any('/newSssignStudentExamAjax/{id}','ExamSetupController@newSssignStudentExamAjax')->name('exam_setup.newSssignStudentExamAjax');


                    

                    Route::any('/assign_teacher_exam/{id}','ExamSetupController@assignTeacherExam')->name('exam_setup.assignTeacherExam');

                    Route::any('/assign_teacher_exam_delete/{id}','ExamSetupController@assignTeacherExamDelete')->name('exam_setup.assignTeacherExamDelete');


                    Route::any('/assign_teacher_exam_delete_details/{id}','ExamSetupController@assignTeacherExamDetails')->name('exam_setup.assignTeacherExamDetails');

                    

                    Route::any('/assignTeacherExamDetailsAjax/{id}','ExamSetupController@assignTeacherExamDetailsAjax')->name('exam_setup.assignTeacherExamDetailsAjax');
                    Route::any('/newassignTeacherExamDetailsAjax/{id}','ExamSetupController@newassignTeacherExamDetailsAjax')->name('exam_setup.newassignTeacherExamDetailsAjax');

                    


                    Route::any('/getSssignTeacherExamAjax/{id}','ExamSetupController@getSssignTeacherExamAjax')->name('exam_setup.getSssignTeacherExamAjax');

                    Route::any('/newSssignTeacherExamAjax/{id}','ExamSetupController@newSssignTeacherExamAjax')->name('exam_setup.newSssignTeacherExamAjax');

                    Route::any('/delete_exam/{id}','ExamSetupController@delete_exam')->name('exam_setup.delete_exam');

                    Route::prefix('schedule-exam')->group(function (){
                        Route::any('/','ExamSetupController@schedule_exam')->name('exam_setup.schedule_exam');
                        Route::any('/update','ExamSetupController@schedule_exam_update')->name('exam_setup.schedule_exam.update');
                        Route::any('/schedule_exam_slot','ExamSetupController@schedule_exam_slot')->name('exam_setup.schedule_exam_slot');
                        Route::get('/get-slots-by-date', 'ExamSetupController@getSlotsByDate')->name('exam_setup.get_slots_by_date');
                        Route::post('/remove-schedule', 'ExamSetupController@removeSchedule')->name('exam_setup.remove_schedule');
                        Route::any('/slot_assign','ExamSetupController@schedule_exam_slot_create')->name('exam_setup.schedule_exam_slot.create');
                    });

                    Route::any('/result-process/{examination_id}/{elp_schedule_id?}','ExamSetupController@resultProcess')->name('exam_setup.resultProcess');


                    Route::any('/result-re-process/{examination_id}/{elp_schedule_id?}','ExamSetupController@resultReProcess')->name('exam_setup.resultReProcess');
                    
                    //Route::any('/publish-exam','ExamSetupController@publishExamAjax')->name('exam_setup.publishExam');
                    Route::prefix('publish-exam')->group(function (){
                        Route::any('/','ExamSetupController@publish_exam')->name('exam_setup.publish_exam');
                        Route::any('/update','ExamSetupController@publishExamAjax')->name('exam_setup.publishExam');
                    });

                    Route::any('/assign_exam_teacher_student/{id}','ExamSetupController@assignExamTeacherStudent')->name('exam_setup.assignExamTeacherStudent');

                    Route::any('/demo_exam/{id}','ExamSetupController@demoExam')->name('exam_setup.demoExam');




                    Route::any('/send_mail_for_view_solution/{examination_id}','ExamSetupController@send_mail_for_view_solution')->name('exam_setup.send_mail_for_view_solution');
                    Route::any('/getStudentExamAjaxForViewSolution/{id}','ExamSetupController@getStudentExamAjaxForViewSolution')->name('exam_setup.getStudentExamAjaxForViewSolution');


                });

                Route::prefix('slot')->group(function (){
                    Route::get('/','SlotController@index')->name('slot');
                    Route::any('/create','SlotController@create')->name('slot.create');
                    Route::any('/update/{id}','SlotController@update')->name('slot.update');
                    Route::post('/delete/{id}','SlotController@delete')->name('slot.delete');
                    Route::any('/assign_invigilator_exam_slot/{id}','SlotController@assignTeacherExam')->name('slot.assignTeacherSlot');
                    Route::get('/get-assignment-row', 'SlotController@getAssignmentRow')->name('slot.getAssignmentRow');
                    Route::any('/getSssignInvigilatorExamSlotAjax/{id}','SlotController@getSssignTeacherExamAjax')->name('slot.getSssignTeacherExamAjax');
                    Route::any('/newSssignInvigilatorExamSlotAjax/{id}','SlotController@newSssignTeacherExamAjax')->name('slot.newSssignTeacherExamAjax');
                    Route::any('/assign_invigilator_exam_slot_delete_details/{id}','SlotController@assignTeacherExamDetails')->name('slot.assignInvigilatorExamSlotDetails');
                    Route::any('/assign_invigilator_exam_slot_delete/{id}','SlotController@assignTeacherExamDelete')->name('slot.assignInvigilatorExamSlotDelete');
                    Route::any('/assignInvigilatorExamSlotDetailsAjax/{id}','SlotController@assignTeacherExamDetailsAjax')->name('slot.assignInvigilatorExamSlotDetailsAjax');
                    Route::any('/newassignInvigilatorExamSlotDetailsAjax/{id}','SlotController@newassignTeacherExamDetailsAjax')->name('slot.newassignInvigilatorExamSlotDetailsAjax');
                    Route::post('/invigilator_student_refresh', 'SlotController@refreshSlot')->name('slot.refresh');                
                });

            //Route::prefix('proctoring_exam')->group(function (){
                Route::get('/proctoring_list','ExamSetupController@proctoring_list')->name('proctoring');


                Route::get('/proctoring_action_value','ExamSetupController@proctoring_action_value')->name('proctoring.proctoring_action_value');
                Route::post('/action_value_delete/{id}','ExamSetupController@action_value_delete')->name('proctoring.action_value_delete');
                Route::post('/change-status','ExamSetupController@change_status')->name('proctoring.change_status');
                Route::any('/proctoring_create','ExamSetupController@proctoring_create')->name('proctoring.create');
                Route::any('/proctoring_update/{action_id}','ExamSetupController@proctoring_update')->name('proctoring.proctoring_update');


                Route::get('/proctoring_response_value','ExamSetupController@proctoring_response_value')->name('proctoring.proctoring_response_value');
                Route::post('/response_value_delete/{id}','ExamSetupController@response_value_delete')->name('proctoring.response_value_delete');
                Route::post('/response_change_status','ExamSetupController@response_change_status')->name('proctoring.response_change_status');
                Route::any('/proctoring_response_create','ExamSetupController@proctoring_response_create')->name('proctoring.proctoring_response_create');
                Route::any('/proctoring_response_update/{respone_value_id}','ExamSetupController@proctoring_response_update')->name('proctoring.proctoring_response_update');

                Route::post('/change_is_proctoring_exam','ExamSetupController@change_is_proctoring_exam')->name('proctoring.change_is_proctoring_exam');

                Route::post('/change_status_need_to_process','ExamSetupController@change_status_need_to_process')->name('proctoring.change_status_need_to_process');

                Route::post('/response_change_status_need_to_process','ExamSetupController@response_change_status_need_to_process')->name('proctoring.response_change_status_need_to_process');
            //});
            
                /* Schedule Exam */

                Route::prefix('foil_distribution')->group(function (){
                    Route::any('/','FoilDistributionController@index')->name('foil_distribution');
                    Route::any('/bulk_distribution', 'FoilDistributionController@bulk_distribution')->name('foil_distribution.bulk');
                    Route::any('/bulk-assign', 'FoilDistributionController@bulk_assign_single_teacher')->name('foil_distribution.bulk_assign');
                    Route::post('/bulk-assign-multiple-teacher', 'FoilDistributionController@bulk_assign_multiple_teacher')->name('foil_distribution.bulk_assign_multiple_teacher');
                    Route::post('/bulk-assign-all-teacher', 'FoilDistributionController@bulk_assign_all_teacher')->name('foil_distribution.bulk_assign_all_teacher');
                });

                Route::prefix('top_sheet')->group(function (){
                    Route::any('/','TopsheetController@index')->name('top_sheet');
                    Route::any('/review','TopsheetController@index')->name('top_sheet.review');
                    Route::any('/view/{top_sheet_details_id}', 'TopsheetController@view')->name('top_sheet.view');
                    Route::any('/update-detail', 'TopsheetController@updateDetail')->name('top_sheet.updateDetail');
                    Route::any('/mark-indi-student-attendance','TopsheetController@markIndiStudentAttendance')->name('top_sheet.markIndiStudentAttendance');
                    Route::any('/add-evaluator/{top_sheet_details_id}','TopsheetController@add_evaluator')->name('top_sheet.add_evaluator');
                    Route::any('/add-scrutinizer/{top_sheet_details_id}','TopsheetController@add_scrutinizer')->name('top_sheet.add_scrutinizer');
                    Route::any('/add-head-examiner/{top_sheet_details_id}','TopsheetController@add_head_examiner')->name('top_sheet.add_head_examiner');
                    Route::any('/foil-download/{top_sheet_details_id}', 'TopsheetController@foil_download')->name('top_sheet.foil_download');
                    Route::get('/top-sheet/get-detail', 'TopsheetController@getTopSheetDetail')->name('top_sheet.get_detail');
                    Route::any('/add-review-scrutinizer/{top_sheet_details_id}','TopsheetController@add_review_scrutinizer')->name('top_sheet.add_review_scrutinizer');
                    Route::any('/add-review-head-examiner/{top_sheet_details_id}','TopsheetController@add_review_head_examiner')->name('top_sheet.add_review_head_examiner');
                });

                Route::prefix('schedule-exam-setup')->group(function (){
                    Route::get('/','ScheduleExamSetupController@index')->name('schedule_exam_setup');
                    Route::get('/getAjax','ScheduleExamSetupController@getAjax')->name('schedule_exam_setup.getAjax');

                    Route::any('/create/{schedule_details_id}/{type}','ScheduleExamSetupController@create')->name('schedule_exam_setup.create');
                    Route::any('/edit/{schedule_details_id}/{type}','ScheduleExamSetupController@edit')->name('schedule_exam_setup.edit');

                    Route::any('/template','ScheduleExamSetupController@template')->name('schedule_exam_setup.template');

                    Route::get('/exam-configuration','ScheduleExamSetupController@examConfiguationAjax')->name('schedule_exam_setup.examConfiguationAjax');

                    Route::get('/schedule_details_wise_paper/{schedule_details_id}','ScheduleExamSetupController@scheduleDetailsWisePaper')->name('schedule_exam_setup.schedule_details_wise_paper');
                    Route::any('/upload_question_paper/{schedule_details_id}','ScheduleExamSetupController@uploadQuestionPaper')->name('schedule_exam_setup.uploadQuestionPaper');

                    Route::any('/change_generate_paper_status}','ScheduleExamSetupController@change_generate_paper_status')->name('schedule_exam_setup.change_generate_paper_status');

                    Route::any('/generate_paper/{id}','ScheduleExamSetupController@generate_paper')->name('schedule_exam_setup.generate_paper'); 

                    Route::any('/assign_teacher_exam/{id}','ScheduleExamSetupController@assignTeacherExam')->name('schedule_exam_setup.assignTeacherExam');

                    Route::any('/assign_teacher_exam_delete/{id}','ScheduleExamSetupController@assignTeacherExamDelete')->name('schedule_exam_setup.assignTeacherExamDelete');


                    Route::any('/assign_teacher_exam_delete_details/{id}','ScheduleExamSetupController@assignTeacherExamDetails')->name('schedule_exam_setup.assignTeacherExamDetails');            

                    Route::any('/assignTeacherExamDetailsAjax/{id}','ScheduleExamSetupController@assignTeacherExamDetailsAjax')->name('schedule_exam_setup.assignTeacherExamDetailsAjax');
                    Route::any('/newassignTeacherExamDetailsAjax/{id}','ScheduleExamSetupController@newassignTeacherExamDetailsAjax')->name('schedule_exam_setup.newassignTeacherExamDetailsAjax');

                    Route::any('/getSssignTeacherExamAjax/{id}','ScheduleExamSetupController@getSssignTeacherExamAjax')->name('schedule_exam_setup.getSssignTeacherExamAjax');

                    Route::any('/newSssignTeacherExamAjax/{id}','ScheduleExamSetupController@newSssignTeacherExamAjax')->name('schedule_exam_setup.newSssignTeacherExamAjax');

                    Route::any('/assign_exam_teacher_student/{id}','ScheduleExamSetupController@assignExamTeacherStudent')->name('schedule_exam_setup.assignExamTeacherStudent');


                    Route::any('/delete/{id}','ScheduleExamSetupController@delete')->name('schedule_exam_setup.delete');



                    Route::any('/set_schedule_exam_paper/{exam_id}/{status}','ScheduleExamSetupController@set_schedule_exam_paper')->name('schedule_exam_setup.set_schedule_exam_paper');

                    Route::any('/assign-questionSelection-offline/{id}/{cofig_dtail_id?}/{sl_id?}/{leble_id?}/{type?}','ScheduleExamSetupController@assignQuestionSelectionOffline')->name('schedule_exam_setup.assignQuestionSelectionOffline');

                    Route::post('/create-schedule-paper-automatically', 'ScheduleExamSetupController@createSchedulePaperAutomatically')->name('create.schedule.paper.automatically');

                });

                Route::prefix('assign_hod')->group(function (){
                    Route::get('/','ScheduleExamSetupController@assign_hod')->name('assign_hod');
                    Route::any('/allocatedpaperofhod', 'ScheduleExamSetupController@allocatedpaperofhod')->name('assign_hod.allocatedpaperofhod');

                    Route::any('/unallocatedpaperofhod', 'ScheduleExamSetupController@unallocatedpaperofhod')->name('assign_hod.unallocatedpaperofhod');
                });

                Route::prefix('schedule-exam-setup-attendance')->group(function (){
                    Route::get('/','ScheduleExamAttendanceController@index')->name('schedule_exam_setup.exam_attendance');

                    Route::get('/exam-attendance/{schedule_id?}','ScheduleExamAttendanceController@scheduleExamAttendance')->name('schedule_exam_setup.attendance');

                    Route::get('/student-attendance/{foil_id}','ScheduleExamAttendanceController@studentAttendance')->name('schedule_exam_setup.studentAttendance');

                    Route::any('/mark-all-student-attendance','ScheduleExamAttendanceController@markAllStudentAttendance')->name('schedule_exam_setup.markAllStudentAttendance');

                    Route::any('/mark-indi-student-attendance','ScheduleExamAttendanceController@markIndiStudentAttendance')->name('schedule_exam_setup.markIndiStudentAttendance');
                });

                Route::prefix('schedule-exam-paper-allotment')->group(function (){
                    Route::any('/','ExamPaperAllotmentController@index')->name('schedule_exam_setup.exampaperallotment');
                
                Route::get('/schedule_details_wise_paper/{schedule_details_id}','ExamPaperAllotmentController@scheduleDetailsWisePaper')->name('schedule_exam_setup.paper_allotment.schedule_details_wise_paper'); 

                    Route::any('/assign_teacher_exam/{id}','ExamPaperAllotmentController@assignTeacherExam')->name('schedule_exam_setup.paper_allotment.assignTeacherExam');

                    Route::any('/assign_teacher_exam_delete/{id}','ExamPaperAllotmentController@assignTeacherExamDelete')->name('schedule_exam_setup.paper_allotment.assignTeacherExamDelete');


                    Route::any('/assign_teacher_exam_delete_details/{id}','ExamPaperAllotmentController@assignTeacherExamDetails')->name('schedule_exam_setup.paper_allotment.assignTeacherExamDetails');

                    

                    Route::any('/assignTeacherExamDetailsAjax/{id}','ExamPaperAllotmentController@assignTeacherExamDetailsAjax')->name('schedule_exam_setup.paper_allotment.assignTeacherExamDetailsAjax');
                    Route::any('/newassignTeacherExamDetailsAjax/{id}','ExamPaperAllotmentController@newassignTeacherExamDetailsAjax')->name('schedule_exam_setup.paper_allotment.newassignTeacherExamDetailsAjax');

                    Route::any('/getSssignTeacherExamAjax/{id}','ExamPaperAllotmentController@getSssignTeacherExamAjax')->name('schedule_exam_setup.paper_allotment.getSssignTeacherExamAjax');

                    Route::any('/newSssignTeacherExamAjax/{id}','ExamPaperAllotmentController@newSssignTeacherExamAjax')->name('schedule_exam_setup.paper_allotment.newSssignTeacherExamAjax');

                    Route::any('/assign_exam_teacher_student/{id}','ExamPaperAllotmentController@assignExamTeacherStudent')->name('schedule_exam_setup.paper_allotment.assignExamTeacherStudent');

                    Route::any('/auto-paper-allotment/{id}','ExamPaperAllotmentController@AutoPaperAllotment')->name('schedule_exam_setup.paper_allotment.AutoPaperAllotment');

                    Route::any('/assign-teacher-student-exam/{exam_id}/{assigned_teacher_id?}','ExamPaperAllotmentController@assignTeacherStudentExamList')->name('schedule_exam_setup.paper_allotment.assignTeacherStudentExamList');

                    Route::any('/assignedTeacherStudentExamAjax/{exam_id}/{assigned_teacher_id?}','ExamPaperAllotmentController@assignedTeacherStudentExamAjax')->name('schedule_exam_setup.paper_allotment.assignedTeacherStudentExamAjax');

                    Route::any('/reAllocateStudent/{exam_id}','ExamPaperAllotmentController@reAllocateStudent')->name('schedule_exam_setup.paper_allotment.reAllocateStudent');


                });

                Route::prefix('upload_ans_sheet')->group(function (){
                Route::get('/','ScheduleExamAnswerSheetController@index')->name('schedule_exam_setup.upload_ans_sheet');
                Route::get('/exam-foil-list/{schedule_id}','ScheduleExamAnswerSheetController@examFoilList')->name('schedule_exam_setup.examFoilList');
                Route::get('/present-student/{foil_id}','ScheduleExamAnswerSheetController@presentStudent')->name('schedule_exam_setup.presentStudent');
                Route::any('/upload-student-answersheet','ScheduleExamAnswerSheetController@uploadStudentAnswersheet')->name('schedule_exam_setup.uploadStudentAnswersheet');
                });


            

                Route::prefix('schedule-exam-marks')->group(function (){
                    Route::any('/exam-foil','MarksEntryController@index')->name('schedule_exam_marks.examFoilList');
                    Route::get('/present-student-list/{foil_id}','MarksEntryController@presentStudentForMarksEntry')->name('schedule_exam_marks.presentStudentForMarksEntry');
                    Route::any('/schedule-exam-marks-entry','MarksEntryController@scheduleExamMarksEntry')->name('schedule_exam_marks.scheduleExamMarksEntry');


                });







                Route::any('category','CategoriesController@index')->name('category.index');
                Route::get('/category/{slug}','CategoriesController@show')->name('category.show');
                Route::post('/category/insert','CategoriesController@categoryStore')->name('cat.store'); 
                Route::get('reposition/category', 'CategoriesController@reposition')->name('category.category_reposition');       
                
                /* Course Template Management */
                Route::prefix('course-template')->group(function (){
                    Route::any('/','CourseTemplateController@index')->name('coursetemplate.index');
                    Route::any('/create_step1','CourseTemplateController@createStep1')->name('coursetemplate.create_step1');
                    Route::any('/create','CourseTemplateController@create')->name('coursetemplate.create');
                    Route::post('/store','CourseTemplateController@store')->name('coursetemplate.store');
                    Route::any('/edit/{id}','CourseTemplateController@edit')->name('coursetemplate.edit');
                    Route::post('/delete/{id}','CourseTemplateController@delete')->name('coursetemplate.delete');
                    Route::post('/change-status','CourseTemplateController@change_status')->name('coursetemplate.change_status');
                    Route::get('/show-hierarchy/{id}','CourseTemplateController@showHeiarchy')->name('coursetemplate.show_heiarchy');
                    Route::post('/coursetemplate/delete-structure', 'CourseTemplateController@deleteTemplateStructure')->name('coursetemplate.delete_structure');
                });
                



                /* Course Management */

                Route::prefix('course-mst')->group(function (){
                    Route::any('/','CourseMasterController@index')->name('course-mst.index');
                    Route::any('/create','CourseMasterController@create')->name('course-mst.create');
                    Route::post('/store','CourseMasterController@store')->name('course-mst.store');
                    Route::any('/edit/{id}','CourseMasterController@edit')->name('course-mst.edit');
                    Route::post('/change-status','CourseMasterController@change_status')->name('course-mst.change_status');
                    Route::any('/destroy/{id}','CourseMasterController@destroy')->name('course-mst.destroy');
                    Route::any('/settings/{id}','CourseMasterController@settings')->name('course.settings');
                    Route::any('/get_elective_data','CourseMasterController@getDetails')->name('course-mst.getDetails');

                    Route::post('/change_academic_exam_paper_status','CourseMasterController@change_academic_exam_paper_status')->name('course-mst.change_academic_exam_paper_status');
                    Route::post('/change_schedule_exam_paper_status','CourseMasterController@change_schedule_exam_paper_status')->name('course-mst.change_schedule_exam_paper_status');

                    Route::prefix('course-outcomes')->group(function (){
                        Route::any('/{course_id}','CourseMasterController@co')->name('course.co');
                        Route::any('/co_create/{course_id}','CourseMasterController@co_create')->name('course.co.co_create');
                        Route::any('/edit/{id}','CourseMasterController@edit')->name('course.co.edit');

                        Route::post('/change_status_co','CourseMasterController@change_status_co')->name('course.co.change_status_co');

                        Route::any('/edit_co/{co_id}','CourseMasterController@edit_co')->name('course.co.edit_co');

                        Route::any('/active_course_copo_add/{id}','CourseMasterController@active_course_copo_add')->name('course.co.active_course_copo_add')->where('id', '[0-9]+');

                        Route::any('/active_course_copo_edit/{id}/{course_id}','CourseMasterController@active_course_copo_edit')->name('course.co.active_course_copo_edit')->where('id', '[0-9]+');

                        Route::any('/delete_co/{id}/{mst_courses_id}','CourseMasterController@delete_co')->name('course.co.delete_co');


                    });

                    Route::any('/student-auto-assign/{module?}/{id?}/{id2?}/{id3?}','CourseMasterController@autoStudentCourseAssign')->name('course.autoStudentCourseAssign');


                    Route::any('/image_upload','CourseMasterController@image_upload')->name('course.image_upload');
                    Route::any('/image_upload_save/{course_id}','CourseMasterController@image_upload_save')->name('course.image_upload_save');
                    Route::any('/export-criteria','CourseMasterController@export_criteria')->name('course-mst.export_criteria');
                    Route::any('/export','CourseMasterController@export')->name('course-mst.export');


                });


                Route::prefix('student-registration')->group(function (){
                    Route::any('/','StudentRegistrationController@index')->name('student-registration.index');
                    Route::any('/register-student','StudentRegistrationController@registerStudent')->name('student-registration.register_student');
                    Route::any('/temp-student-registration','StudentRegistrationController@tempStudentRegistration')->name('student-registration.temp_student_registration');
                    Route::any('/student-unregistration','StudentRegistrationController@studentUnRegistration')->name('student-registration.studentUnRegistration');
                });

                Route::prefix('student-program-swapping')->group(function (){
                    Route::any('/','StudentProgramChangeController@index')->name('student-program-swapping.index');
                    Route::any('/student-program-change','StudentProgramChangeController@studentProgramChange')->name('student-program-swapping.studentProgramChange');
                });

                Route::prefix('course-mgt')->group(function (){
                    Route::any('/','CourseController@index')->name('course.index');
                    Route::any('/elective','CourseController@index')->name('course.elective');
                    Route::any('/choose-term','CourseController@chooseTerm')->name('course.choose_term');
                    Route::any('/create_active_course/{term}/{program_id?}','CourseController@createActiveCourse')->name('course.create_active_course');
                    
                    Route::any('/assign_active_course/{term}','CourseController@assignActiveCourse')->name('course.assign_active_course');            
                    Route::any('/edit_assign_active_course/{term}/{program_id}','CourseController@editAssignActiveCourse')->name('course.edit_assign_active_course');
                    Route::any('/discurd_active_course/{term}/{program_id}','CourseController@discurdActiveCourse')->name('course.discurd_active_course');
                    Route::any('/create','CourseController@create')->name('course.create');
                    Route::post('/store','CourseController@store')->name('course.store');
                    Route::any('/settings/{id}','CourseController@edit')->name('course.edit');
                    Route::any('/course-by-academic-structure','CourseController@getCoursesByAcademicStructure')->name('course.by_academic_structure');
                    Route::any('/section-by-course','CourseController@getSectionsByCourse')->name('course.section_by_course');


                    Route::any('/settings_course_import_export/{id}','CourseController@settings_course_import_export')->name('course.settings_course_import_export');

                    Route::any('/settings_get_term_by_program','CourseController@settings_get_term_by_program')->name('course.settings_get_term_by_program');

                    Route::any('/settings_get_course_by_terms_id','CourseController@settings_get_course_by_terms_id')->name('course.settings_get_course_by_terms_id');

                    Route::any('/get_section_course_id','CourseController@get_section_course_id_with_separation')->name('course.get_section_course_id');

                    Route::any('/get_all_course','CourseController@get_all_course')->name('course.get_all_course');

                    Route::any('/export-criteria','CourseController@export_criteria')->name('course.export_criteria');
                    Route::any('/export','CourseController@export')->name('course.export');


                    Route::prefix('contents')->group(function (){
                        Route::any('/{id}','CourseContentController@content')->name('course.content')->where('id', '[0-9]+');
                        Route::any('/structure/{id}/{sid?}','CourseContentController@content_structure')->name('course.content_structure');
                        Route::any('/view-structure/{id}/{sid?}','CourseContentController@view_structure')->name('course.view_structure');
                        Route::any('delete-structure/{id}/{sid}','CourseContentController@delete_structure')->name('course.delete_structure');
                        Route::post('/change-structure-status','CourseContentController@change_structure_status')->name('course.structure_change_status');
                        Route::any('/data/{id}/{sid}/{cid?}','CourseContentController@content_data')->name('course.content_data');
                        Route::any('view/{id}/{content_session_id}','CourseContentController@view_content')->name('course.view_content');
                        Route::any('delete/{id}/{content_session_id}','CourseContentController@delete_content')->name('course.delete_content');
                        Route::any('get-course-structure','CourseContentController@get_course_structure')->name('course.get_course_structure');
                        Route::any('copy-content','CourseContentController@copy_content')->name('course.copy_content');
                        Route::any('move-content','CourseContentController@move_content')->name('course.move_content');
                        Route::any('paste-content','CourseContentController@paste_content')->name('course.paste_content');
                        Route::any('undo-content','CourseContentController@undo_content')->name('course.undo_content');
                        Route::post('/change-content-status','CourseContentController@change_content_status')->name('course.content_change_status');
                        Route::post('/update-order','CourseStructureOrderingController@updateOrder')->name('course.update_order');
                        Route::post('/course/save-scorm-progress', 'CourseContentController@saveScormProgress')->name('course.save-scorm-progress');
                        Route::post('/course/get-scorm-progress', 'CourseContentController@getScormProgress')->name('course.get-scorm-progress');     
                    });

                    Route::prefix('students')->group(function (){
                        Route::any('/{id}','CourseController@student')->name('course.student')->where('id', '[0-9]+');
                        Route::any('/{id}/assign-student/{sid}/{up_id?}','CourseController@assign_students_by_section')->name('course.assign_students_by_section');
                        Route::any('/{id}/remove-student/{sid}','CourseController@remove_students_by_section')->name('course.remove_students_by_section');
                        Route::any('/{id}/delete-student/{sid}','CourseController@delete_student')->name('course.delete_student');

                        Route::any('/{id}/section/{sid}/{up_id?}','CourseController@section_student')->name('course.section_student');

                        Route::any('/{id}/bulk-assign-student/{sid}','CourseController@bulk_upload_by_section')->name('course.bulk_upload_by_section');
                        
                        
                        Route::any('/{id}/group-assign/{sid}/{up_id?}','CourseController@group_assign_student')->name('course.group_assign_student');
                        Route::any('/{id}/remove-group-assign/{sid}/{up_id?}','CourseController@remove_group_assign_student')->name('course.remove_group_assign_student');

                        Route::any('/{id}/remove_group_from_student/{sid}/{group_id}/{up_id?}','CourseController@remove_group_from_student')->name('course.remove_group_from_student');
                        
                        Route::any('/{id}/change-student-group/{sid}/{groupid?}','CourseController@change_student_group')->name('course.change_student_group');

                    });

                    Route::prefix('pages')->group(function (){
                        Route::any('/{id}','CoursePageController@index')->name('course.page')->where('id', '[0-9]+');
                        Route::any('/create/{id}','CoursePageController@create')->name('course.create_page');
                        Route::any('/update/{id}/{pid}','CoursePageController@update')->name('course.update_page');
                        Route::any('/delete/{pid}','CoursePageController@delete')->name('course.delete_page');
                        Route::post('/change-status','CoursePageController@change_status')->name('course.page_change_status');
                        Route::any('/viewpage/{id}/{course_id}','CoursePageController@viewpage')->name('pages.viewpage');
                    });

                    Route::prefix('announcement')->group(function (){
                        Route::any('/{id}','CourseAnnouncementController@index')->name('course.announcement')->where('id', '[0-9]+');
                        Route::any('/create/{id}','CourseAnnouncementController@create')->name('course.create_announcement');
                        Route::any('/update/{id}/{pid}','CourseAnnouncementController@update')->name('course.update_announcement');
                        Route::any('/delete/{id}/{pid}','CourseAnnouncementController@delete')->name('course.delete_announcement');
                        Route::post('/change-status','CourseAnnouncementController@change_status')->name('course.announcement_change_status');

                        Route::any('/download-file/{id}','CourseAnnouncementController@download_file')->name('course.announcement_download_pdf_file');
                        
                    });
                    
                    Route::prefix('sections')->group(function (){
                        Route::any('/{id}','CourseSectionController@section')->name('course.section');
                        Route::any('/create/{id}','CourseSectionController@create_section')->name('course.create_section');
                        Route::any('/update/{id}/{csid}','CourseSectionController@update_section')->name('course.update_section');
                        Route::any('/delete/{id}','CourseSectionController@delete_section')->name('course.delete_section');
                    });

                    
                    Route::any('/co_po/{id}','CourseCoPoController@index')->name('course.copo')->where('id', '[0-9]+');

                    Route::any('/active_course_copo_add/{id}','CourseCoPoController@active_course_copo_add')->name('course.active_course_copo_add')->where('id', '[0-9]+');

                    Route::any('/co_po_edit/{id}/{university_program_id}','CourseCoPoController@co_po_edit')->name('course.co_po_edit');


                    Route::any('/getCoOnLoad','CourseCoPoController@getCoOnLoad')->name('course.getCoOnLoad');

                    Route::any('/getCoRow','CourseCoPoController@getCoRow')->name('course.getCoRow');

                    Route::any('/delete_co/{id}','CourseCoPoController@delete_co')->name('master_setup.delete_co');


                    Route::prefix('examination')->group(function (){
                        Route::any('/{id}','CourseExaminationController@index')->name('course.examination');
                        Route::get('/admin-confirm-paper-checked/{id}','CourseExaminationController@confirm_paper_checked')->name('admin.examination.confirm_paper_checked');
                        Route::post('/admin-result-process/{id}/{elp_schedule_id?}','CourseExaminationController@result_process')->name('admin.examination.result_process');
                        
                    });

                    Route::prefix('quizzes')->group(function (){
                        Route::any('/{id}','CourseQuizzesController@index')->name('course.quizzes');
                        
                    });

                    Route::prefix('assignment')->group(function (){
                        Route::any('/{id}','CourseAssignmentController@index')->name('course.assignment');
                        
                    });

                    
                    Route::post('/update/{id}','CourseController@update')->name('course.update');
                    Route::any('/destroy/{id}','CourseController@destroy')->name('course.destroy');
                    Route::post('/change-status','CourseController@change_status')->name('course.change_status');
                    Route::get('/get-courses/{term_id}','CourseController@getcoursesbyterm')->name('coursesbyterm');




                    Route::prefix('assign-students-new-course')->group(function (){
                        Route::any('/{id}','CourseController@assignStudentNewCourse')->name('course.assignStudentNewCourse');
                    });
                    
                    Route::any('/assign-students','CourseController@assignStudentCourse')->name('course.assignStudentCourse');

                    Route::prefix('marking_scheme')->group(function (){
                        Route::any('/{id}','CourseMarkingSchemeController@marking_scheme')->name('course.marking_scheme');
                        Route::post('/ajax/get-marking-scheme', 'CourseMarkingSchemeController@getMarkingSchemeByAjax')->name('ajax.getMarkingSchemeByAjax');
                        Route::any('/active-course/save-marking-scheme', 'CourseMarkingSchemeController@saveMarkingScheme')->name('course.save_marking_scheme');

                        Route::any('/create_rubric/{id}/{tran_gc_marking_scheme_id}', 'CourseMarkingSchemeController@create_rubric')->name('course.create_rubric');
                        Route::any('/getRubricRowTemplate/{id}','CourseMarkingSchemeController@getRubricRowTemplate')->name('course.getRubricRowTemplate');

                        Route::any('/scheme-rubric-details-info/{msc_id}', 'CourseMarkingSchemeController@schemeDetailsInfo')->name('grading-certificate.marking-scheme.scheme-rubric-details-info');
                        

                        Route::any('/create-rubric/{gc_marking_scheme_course_id}/{tran_gc_marking_scheme_id?}', 'CourseMarkingSchemeController@create_rubric_marks')->name('course.marking_scheme.create_rubric');
                        Route::any('/performance-indicator/{gc_marking_scheme_course_id}/{tran_gc_marking_scheme_id?}', 'CourseMarkingSchemeController@rubric_performance_indicators')->name('course.marking_scheme.performance_indicators');
                        Route::any('/score-mapping/{gc_marking_scheme_course_id}/{tran_gc_marking_scheme_id?}', 'CourseMarkingSchemeController@rubric_score_mapping')->name('course.marking_scheme.score_mapping');
                        Route::any('/review-save/{gc_marking_scheme_course_id}/{tran_gc_marking_scheme_id?}', 'CourseMarkingSchemeController@rubric_review_save')->name('course.marking_scheme.review_save');
                        Route::any('/add-row/{gc_marking_scheme_course_id}/{tran_gc_marking_scheme_id?}', 'CourseMarkingSchemeController@addIndicatorRow')->name('course.marking_scheme.add_indicator_row');
                        Route::any('/add-rubric-row/{gc_marking_scheme_course_id}/{tran_gc_marking_scheme_id?}', 'CourseMarkingSchemeController@addPerformanceRow')->name('course.marking_scheme.add_performance_row');
                        Route::any('/fetch-cos/{cid}/{msid}','CourseMarkingSchemeController@fetch_co')->name('course.marking_scheme.fetch_co');



                    });

                    Route::prefix('grading-scheme')->group(function (){
                    Route::any('/{cid}','CourseGradingSchemeController@grading_scheme')->name('course.grading_scheme');
                    Route::any('/edit/{cid}/{id}','CourseGradingSchemeController@update')->name('course.grading_scheme.update');
                    Route::any('/edit-scale/{cid}','CourseGradingSchemeController@update_scale')->name('course.grading_scheme.update_scale'); 
                    Route::any('/apply/{cid}','CourseGradingSchemeController@apply')->name('course.grading_scheme.apply');
                    Route::any('/delete/{cid}','CourseGradingSchemeController@delete')->name('course.grading_scheme.delete'); 
                    });

                });

                Route::prefix('course-enrollment')->group(function (){
                    Route::any('/programbyterm/{term_id?}','TermsController@program_by_term')->name('terms.program_by_term');
                });

                /* Course Structure */
                Route::prefix('course-structure')->group(function (){
                    Route::any('view/{type}/{id}','CourseStructureController@view')->name('coursestructure.index');
                    Route::get('/show','CourseStructureController@show')->name('coursestructure.show');
                    Route::get('/show-grid','CourseStructureController@show_grid')->name('coursestructure.show_grid');
                    Route::post('/store','CourseStructureController@store')->name('coursestructure.store');
                    Route::any('cms/add/{type}/{struct_id}','CourseStructureController@add_content')->name('coursestructure.add_content');
                    Route::any('cms/edit/{content_session_id}','CourseStructureController@edit_content')->name('coursestructure.edit_content');
                    Route::any('cms/view/{content_session_id}','CourseStructureController@view_content')->name('coursestructure.view_content');
                    Route::post('/store-content/{id}','CourseStructureController@store_content')->name('coursestructure.store_content');
                });
                
                /* Batch Management */
                Route::prefix('batch_copy')->group(function (){
                    Route::any('/', 'BatchController@index')->name('batch.index');
                    Route::any('/create','BatchController@create')->name('batch.create');
                    Route::post('/store','BatchController@store')->name('batch.store');
                    Route::any('/edit/{id}', 'BatchController@show')->name('batch.edit');
                    Route::post('/update/{id}','BatchController@update')->name('batch.update');
                });

                /* Holiday Management */
                // Route::prefix('holiday')->group(function (){
                //     Route::any('/', 'HolidayController@index')->name('holiday.index');
                //     Route::post('/store','HolidayController@store')->name('holiday.store');
                //     Route::any('/edit/{id}', 'HolidayController@show')->name('holiday.edit');
                //     Route::post('/update/{id}','HolidayController@update')->name('holiday.update');
                // });

                Route::prefix('holiday')->group(function (){
                    Route::any('/','HolidayController@index')->name('holiday.index');
                    Route::any('/create','HolidayController@create')->name('holiday.create');
                    Route::any('/update/{id}','HolidayController@update')->name('holiday.update');
                    Route::any('/delete/{id}','HolidayController@delete')->name('holiday.delete');
                    Route::any('/view/{id}','HolidayController@view')->name('holiday.view');
                    Route::any('/download-attachment/{id}','HolidayController@download')->name('holiday.download');
                    Route::post('/change-status','HolidayController@change_status')->name('holiday.change_status');
                });
                

                /* Routine Management */
                Route::prefix('routine')->group(function (){
                    Route::any('/', 'RoutineController@index')->name('routine.index');
                    Route::any('/fetch-events', 'RoutineController@fetch_events')->name('routine.fetch_events');
                    Route::any('/create', 'RoutineController@create')->name('routine.create');
                    Route::any('/add-repetition-row', 'RoutineController@addRepetitionRow')->name('routine.addRepetitionRow');
                    Route::post('/delete','RoutineController@deleteRoutine')->name('routine.delete');
                    Route::any('/route_schedule', 'RoutineController@routeSchedule')->name('routine.route_schedule');
                    Route::any('/route_schedule/modify-delete/{id}','RoutineController@routeScheduleModifyDelete')->name('routine.routeScheduleModifyDelete');
                    Route::post('/route_schedule/delete/{id}','RoutineController@routeScheduleDelete')->name('routine.routeScheduleDelete');
                    Route::post('/route_schedule/change-status','RoutineController@schduleChangeStatus')->name('routine.schduleChangeStatus');

                    Route::any('/join-online-class/{routine_id}', 'RoutineController@join_online_class')->name('routine.join_online_class');


                    Route::any('/attandance/{routine_id}','RoutineAttandanceController@attandance')->name('routine.attandance');

                    Route::any('/attandance_clear/{routine_id}','RoutineAttandanceController@attandance_clear')->name('routine.attandance_clear');
                });

                Route::prefix('time-table')->group(function (){
                    Route::any('/', 'TimeTableController@index')->name('timetable.index');
                    Route::any('/fetch-events', 'TimeTableController@fetchTimeTable')->name('timetable.fetch_events');
                    Route::any('/create', 'TimeTableController@create')->name('timetable.create');
                    Route::any('/get-template-details', 'TimeTableController@getTemplateDetails')->name('timetable.getTemplateDetails');
                    Route::any('/check-existing-mapping', 'TimeTableController@checkExistingMapping')->name('ajax.checkExistingMapping');
                });


                Route::prefix('exam-routine')->group(function (){
                    Route::any('/', 'ExamRoutineController@index')->name('exam_routine.index');
                    Route::any('/create', 'ExamRoutineController@create')->name('exam_routine.create');
                    Route::any('/manual-create', 'ExamRoutineController@manual_create')->name('exam_routine.manual_create');
                    Route::any('/fetch-events', 'ExamRoutineController@fetch_events')->name('exam_routine.fetch_events');
                    Route::any('/delete', 'ExamRoutineController@delete')->name('exam_routine.delete');
                });

                Route::prefix('exam-room')->group(function (){
                  Route::any('/', 'ExamRoomController@index')->name('exam_room.index');
                  Route::any('/add/{id}', 'ExamRoomController@add')->name('exam_room.add');
                  Route::any('/update/{id}/{rid}', 'ExamRoomController@update')->name('exam_room.update');
                  Route::any('/view/{id}', 'ExamRoomController@view')->name('exam_room.view');
                  Route::any('/view-individual/{id}/{rid}', 'ExamRoomController@view_individual')->name('exam_room.view_individual');
                  Route::any('/delete/{id}', 'ExamRoomController@delete')->name('exam_room.delete');
                });


                Route::prefix('sheet-matrix')->group(function (){
                    Route::any('/', 'SheetMatrixController@index')->name('sheet_matrix.index');
                    Route::any('/create/{id}', 'SheetMatrixController@create')->name('sheet_matrix.create');
                    Route::any('/view-sheet-matrix/{id}','SheetMatrixController@sheetMatrixView')->name('sheet_matrix.view');
                });

                /* OMP Setup*/
                Route::prefix('omp')->group(function (){
                    Route::any('/', 'OmpController@index')->name('omp.index');
                    Route::any('/create','OmpController@create')->name('omp.create');
                    Route::any('/update/{id}','OmpController@update')->name('omp.update');
                    Route::any('/delete/{id}','OmpController@delete')->name('omp.delete');
                    Route::any('/view/{id}','OmpController@view')->name('omp.view');
                    Route::any('/download-attachment/{id}','OmpController@download')->name('omp.download');
                    Route::post('/change-status','OmpController@change_status')->name('omp.change_status');


                });


                Route::prefix('zoom')->group(function (){
                    Route::get('setting','ZoomController@setting')->name('zoom.setting');
                    Route::get('dashboard','ZoomController@dashboard')->name('zoom.index');
                    Route::post('token/update','ZoomController@updateToken')->name('updateToken');
                    Route::get('create/meeting','ZoomController@create')->name('meeting.create');
                    Route::delete('delete/meeting/{id}','ZoomController@delete')->name('zoom.delete');
                    Route::post('store/new/meeting','ZoomController@store')->name('zoom.store');
                    Route::get('edit/meeting/{meetingid}','ZoomController@edit')->name('zoom.edit');
                    Route::post('update/meeting/{meetingid}','ZoomController@updatemeeting')->name('zoom.update');
                    Route::get('show/meeting/{meetingid}','ZoomController@show')->name('zoom.show');

                    Route::any('/fetch-zoom-meeting-details/{routine_id?}', 'ZoomController@fetchZoomMeetingDetails')->name('admin.zoom.fetchZoomMeetingDetails');


                });

                Route::prefix('announcement')->group(function (){
                    Route::any('/','AnnouncementsContoller@index')->name('announcement.index');
                    Route::any('/create','AnnouncementsContoller@create')->name('announcement.create');
                    Route::any('/update/{id}','AnnouncementsContoller@update')->name('announcement.update');
                    Route::any('/delete/{id}','AnnouncementsContoller@delete')->name('announcement.delete');
                    Route::any('/view/{id}','AnnouncementsContoller@view')->name('announcement.view');
                    Route::any('/download-attachment/{id}','AnnouncementsContoller@download')->name('announcement.download');
                    Route::post('/change-status','AnnouncementsContoller@change_status')->name('announcement.change_status');



                    Route::any('/get-program-by-academic_group_id','AnnouncementsContoller@getProgramByAcademicGroup')->name('announcement.getProgramByAcademicGroup');

                    Route::any('/get-course-by-program','AnnouncementsContoller@getCourseByProgramNew')->name('announcement.getCourseByProgramNew');


                });
                /* Report Management */
                Route::prefix('report')->group(function (){
                    Route::prefix('terms_details')->group(function (){
                        Route::any('/','TermsDetailsController@index')->name('terms_details.index');
                        Route::any('/terms_wise_program_details/{id}','TermsDetailsController@terms_wise_program_details')->name('terms_details.terms_wise_program_details');
                        Route::any('/course_view_by_program/{program_id}/{term_id}','TermsDetailsController@course_view_by_program')->name('terms_details.course_view_by_program');
                        Route::any('/student_view_by_program/{program_id}/{term_id}','TermsDetailsController@student_view_by_program')->name('terms_details.student_view_by_program');

                        Route::any('/section_list_by_course/{program_id}/{course_id}','TermsDetailsController@section_list_by_course')->name('terms_details.section_list_by_course');


                        Route::any('/getStudentsBySection/{id}/{sid}/{university_program_id?}','TermsDetailsController@getStudentsBySection')->name('terms_details.getStudentsBySection');

                        Route::any('/getStudentsByCourse/{course_id}/{program_id?}','TermsDetailsController@getStudentsByCourse')->name('terms_details.getStudentsByCourse');

                        Route::any('/getTeacherBySection/{id}/{sid}','TermsDetailsController@getTeacherBySection')->name('terms_details.getTeacherBySection');

                    });

                    Route::any('/examinations','ReportsContoller@examinations')->name('reports.examinations');
                    Route::any('/course-completion','ReportsContoller@courseCompletion')->name('reports.course_completion');
                    Route::any('/course-completion-export','ReportsContoller@courseCompletionReportExport')->name('reports.course_completion.export');

                    Route::any('/dept_program','ReportsContoller@dept_program')->name('reports.dept_program');
                    Route::any('/semester_attendance','ReportsContoller@semester_attendance')->name('reports.semester_attendance');
                    Route::any('/semester_attendance_course/{user_id}/{term_id}','ReportsContoller@semester_attendance_courses')->name('reports.semester_attendance_course');
                    Route::any('/semester_attendance_export','ReportsContoller@semesterAttendanceReportExport')->name('reports.semester_attendance.export');

                    Route::any('/dept_program/staff','ReportsContoller@deptprogramstaff')->name('reports.deptprogramstaff');

                    Route::any('/dept_program/teacher/{id}','ReportsContoller@deptprogramteacher')->name('reports.deptprogramteacher');

                    Route::any('/dept_program/student/{id}','ReportsContoller@deptprogramstudent')->name('reports.deptprogramstudent');

                    Route::any('/examinations/attendance/{id}','ReportsContoller@examination_attendance')->name('reports.examination_attendance');
                    Route::any('/examinations/score/{id}','ReportsContoller@examination_score')->name('reports.examination_score');

                    Route::any('/student-activity/attandance','ReportsContoller@student_activity_attandance')->name('reports.student_activity_attandance');
                    Route::any('/student-activity/student-attandance-report/{course_id}/{student_id}/{academic_struct_id?}/{term_id?}','ReportsContoller@student_struct_attendance_report')->name('reports.student_struct_attendance_report');
                    Route::any('/student-activity/course-performance','ReportsContoller@student_activity_course_performance')->name('reports.student_activity_course_performance');
                    Route::any('/student-activity/student-course-performance-report/{student_id}/{program_id}/{term_id}/{course_id}','ReportsContoller@student_course_performance_report')->name('reports.student_course_performance_report');
                    
                    Route::any('/teacher-activity/attandance','ReportsContoller@teacher_activity_attandance')->name('reports.teacher_activity_attandance');
                    Route::any('/teacher-activity/course-performance','ReportsContoller@teacher_activity_course_performance')->name('reports.teacher_activity_course_performance');
                    Route::any('/teacher-activity/course-progress','ReportsContoller@teacher_activity_course_progress')->name('reports.teacher_activity_course_progress');
                    Route::any('/teacher-activity/lession-plan/{user_id}/{term_id}/{course_id}','ReportsContoller@teacher_activity_lession_plan')->name('reports.teacher_activity_lession_plan');
                    Route::get('/ajax/teacher-lesson-plan', 'ReportsContoller@ajaxTeacherLessonPlan')->name('ajax.teacher.lessonplan');
                    Route::any('/class-allotment','ReportsContoller@class_allotment_report')->name('reports.class_allotment');




                    Route::any('/course-students','ReportsContoller@course_students')->name('reports.course_students');
                    Route::any('/course-students-list/{cid}','ReportsContoller@course_student_lists')->name('reports.course_student_lists');

                    Route::any('/course-teachers','ReportsContoller@course_teachers')->name('reports.course_teachers');

                    Route::any('/course-engagement/content','ReportsContoller@course_engagement_content')->name('reports.course_engagement_content');
                    Route::any('/course-engagement/student-activity','ReportsContoller@course_engagement_student_activity')->name('reports.course_engagement_student_activity');
                    Route::any('/course-engagement/students/{course_id}','ReportsContoller@course_engagement_students')->name('reports.course_engagement_students');

                    Route::get('/exam_export_list','ExamSetupController@exam_export_list')->name('reports.exam_export_list');

                    Route::any('/exam_export_view/{examination_id}','ExamSetupController@exam_export_view')->name('reports.exam_export_list.exam_export_view');

                    Route::post('/change_sms_gate_data_approve_status','ExamSetupController@change_sms_gate_data_approve_status')->name('reports.change_sms_gate_data_approve_status');


                    Route::get('/export_absent_list','ExamSetupController@export_absent_list')->name('reports.export_absent_list');
                    Route::any('/export_absent_view','ExamSetupController@exam_export_absent_view')->name('reports.export_absent_view');


                    Route::get('/student_course_allocation','StudentController@student_course_allocation')->name('reports.student_course_allocation');

                    Route::get('/student_list','ReportsContoller@student_list')->name('reports.student_list');


                    Route::prefix('permission')->group(function(){
                        Route::any('/meaning_of_permission','PermissionController@meaning_of_permission')->name('permission.meaning_of_permission');

                        Route::any('/update_meaning_of_permission/{id}','PermissionController@update_meaning_of_permission')->name('permission.meaning_of_permission.update');

                        Route::any('/meaning_of_permission_view_more/{id}','PermissionController@meaning_of_permission_view_more')->name('permission.meaning_of_permission.meaning_of_permission_view_more');
                    });

                    Route::prefix('certificate_logs')->group(function(){
                        Route::any('/index','ReportsContoller@certificate_logs_index')->name('reports.certificate_logs_index');
                        Route::any('/view/{ind_student_certification_id}','ReportsContoller@certificate_logs_view')->name('reports.certificate_logs_view');
                    });

                    Route::prefix('exam')->group(function (){

                        
                        Route::any('/running-exam','ReportsContoller@running_exam')->name('reports.exam.running');
                        Route::any('/todays-exam','ReportsContoller@todays_exam')->name('reports.exam.todays');
                        Route::any('/upcoming-exam','ReportsContoller@upcoming_exam')->name('reports.exam.upcoming');

                        Route::any('/completed-exam','ReportsContoller@completed_exam')->name('reports.exam.completed');


                        Route::any('/list-exam','ReportsContoller@list_exam')->name('reports.exam.list');

                        Route::any('/list-exam-attence','ReportsContoller@list_attence')->name('reports.exam.list_attence');
                        Route::any('/list-exam-marks','ReportsContoller@list_marks')->name('reports.exam.list_marks');

                        Route::any('/attendence-exam/{examination_id}','ReportsContoller@attendence_exam')->name('reports.exam.attendence');

                        Route::any('/marks_exam/{examination_id}','ReportsContoller@marks_exam')->name('reports.exam.marks_exam');

                        Route::any('/exam_report/{examination_id}/{student}','ReportsContoller@exam_report')->name('reports.exam.exam_report');

                        

                        Route::any('/student_deatils/{examination_id}/{student_id}','ReportsContoller@student_deatils')->name('reports.exam.student_deatils');

                    });

                    Route::prefix('course')->group(function (){
                        Route::prefix('todays-classes')->group(function () {
                            Route::any('/','ReportsContoller@attendance')->name('reports.attendance');
                            Route::any('/online','ReportsContoller@onlineAttendanceAjax')->name('reports.onlineAttendanceAjax');
                            Route::any('/offline','ReportsContoller@offlineAttendanceAjax')->name('reports.offlineAttendanceAjax');
                            Route::any('/todays_classes_export','ReportsContoller@todaysAttendanceReportExport')->name('reports.todays_classes.export');
                        });
                    
                        //Route::any('/todays-course/{type?}','ReportsContoller@todays_course')->name('reports.course.todays');
                        Route::any('/student-course','ReportsContoller@student_course')->name('reports.course.student');

                        Route::any('/student-course-list/{course_id}','ReportsContoller@student_course_list')->name('reports.course.student.list');

                        Route::any('/instractor-course','ReportsContoller@instractor_course')->name('reports.course.instractor');
                        
                        Route::any('/attendence-course-list','ReportsContoller@attendence_course_list')->name('reports.course.attendance_list');
                        Route::any('/attendence-course/{course_id}','ReportsContoller@attendence_course')->name('reports.course.attendance');


                        Route::any('/attendence-routine-course/{routine_id}/{section_id?}','ReportsContoller@attendence_routine_course')->name('reports.course.routine_attendance');

                    });

                    Route::prefix('curriculum')->group(function (){
                        Route::any('/program','ReportsContoller@curriculum_program')->name('reports.curriculum_program');
                        Route::any('/program_export','ReportsContoller@curriculumProgramReportExport')->name('reports.curriculum_program.export');
                        Route::any('/semester','ReportsContoller@curriculum_semester')->name('reports.curriculum_semester');
                        Route::any('/semester_export','ReportsContoller@curriculumSemesterReportExport')->name('reports.curriculum_semester.export');
                        Route::any('/course','ReportsContoller@curriculum_course')->name('reports.curriculum_course');
                        // Route::any('/course-details','ReportsContoller@curriculum_course_details')->name('reports.curriculum_course_details');
                        Route::prefix('course-details')->group(function () {
                            Route::any('/','ReportsContoller@curriculum_course_details')->name('reports.curriculum_course_details');
                            Route::any('/attendance','ReportsContoller@courseDetailsAttendanceAjax')->name('reports.courseDetailsAttendanceAjax');
                            Route::any('/gradebook','ReportsContoller@courseDetailsGradebookAjax')->name('reports.courseDetailsGradebookAjax');
                            Route::any('/student-progress','ReportsContoller@curriculum_student_progress')->name('reports.curriculum_student_progress');
                            // Route::any('/todays_classes_export','ReportsContoller@todaysAttendanceReportExport')->name('reports.todays_classes.export');
                        });
                    });

                    Route::any('/user-count-analytics/{city_id?}/{state_id?}/{country_id?}','ReportsContoller@user_count_report')->name('reports.user_count_report');
                    Route::get('/user_structure_count_report/{academic_struct_id}', 'ReportsContoller@user_structure_count_report')->name('reports.user_structure_count_report');
                    Route::get('/student-engagement-structure/{academic_struct_id}', 'ReportsContoller@student_engagement_by_structure')->name('reports.student.engagement.by.structure');
                    Route::get('/course-by-structure/{academic_struct_id}/{term_id?}', 'ReportsContoller@course_by_structure')->name('reports.course.by.structure');
                    Route::get('/course-structure-attendance/{academic_struct_id}/{term_id?}', 'ReportsContoller@attendence_by_course_structure')->name('reports.course.structure.attendance');
                    Route::get('/teacher-activity-structure/{academic_struct_id}', 'ReportsContoller@teacher_activity_by_structure')->name('reports.teacherActivity.structure');

                    Route::any('/cityDetailsView','ReportsContoller@cityDetailsView')->name('reports.cityDetailsView');

                    Route::any('/cityTableTitleData','ReportsContoller@cityTableTitleData')->name('reports.cityTableTitleData');

                    Route::any('/stateReportExport','ReportsContoller@stateReportExport')->name('reports.stateReportExport');





                    /*
                    Route::prefix('attendance')->group(function (){
                        Route::any('/running-exam','ReportsContoller@running_exam_attendance')->name('reports.attendance.running_exam');
                    });
                    */
                });

                Route::any('/provisional_result_check','ReportsContoller@provisionalResultCheck')->name('reports.provisional_result_check');
                Route::any('/student_details/{schedule_id}/{upcs_id}','ReportsContoller@studentCourseData')->name('reports.provisional_result_check_course_details');
                Route::any('/marksheet-view/{student_id}', 'ReportsContoller@studentMarkssheet')->name('reports.marksheet-view');


                /* Bulk import */
                Route::prefix('bulk-import')->group(function (){
                    Route::any('/','BulkImportContoller@index')->name('bulkimport.index');
                    Route::any('/blukImportForm/{type?}/{page?}','BulkImportContoller@blukImportForm')->name('bulkimport.blukImportForm');
                    Route::any('/blukImporStaff/{slug?}/{page?}','BulkImportContoller@blukImporStaff')->name('bulkimport.blukImporStaff');
                    Route::any('/blukImportShowimportfiles/{type}','BulkImportContoller@showimportfiles')->name('bulkimport.showimportfiles');
                    Route::any('/blukImportShowimportdata/{type}/{id}','BulkImportContoller@showimportdata')->name('bulkimport.showimportdata');

                    Route::any('/blukImportIndividualData','BulkImportContoller@blukImportIndividualData')->name('bulkimport.blukImportIndividualData');

                    Route::any('/question-bulk-import/{course_id?}','BulkImportContoller@bulkImportQuestionFromCourse')->name('bulkimport.bulkImportQuestionFromCourse');

                    //Route::any('/bulkimport', ['BulkImportContoller@bulkimport'])->name('bulkimport.import');


                    Route::any('/bulkedit_staff/{id}', 'BulkImportContoller@bulkEdit_staff')->name('bulkimport.bulkedit_staff');
                    Route::any('/bulkedit_teacher/{id}', 'BulkImportContoller@bulkEdit_teacher')->name('bulkimport.bulkedit_teacher');
                    Route::any('/bulkedit_student/{id}', 'BulkImportContoller@bulkEdit_student')->name('bulkimport.bulkEdit_student');
                    Route::any('/bulkEdit_program/{id}', 'BulkImportContoller@bulkEdit_program')->name('bulkimport.bulkEdit_program');

                    Route::any('/bulkEdit_course_criteria/{id}', 'BulkImportContoller@bulkEdit_course_criteria')->name('bulkimport.bulkEdit_course_criteria');

                    Route::any('/bulkEdit_question/{id}/{qt_id?}', 'BulkImportContoller@bulkEdit_question')->name('bulkimport.bulkEdit_question');

                    Route::any('/bulkEdit_course_master/{id}', 'BulkImportContoller@bulkEdit_course_master')->name('bulkimport.bulkEdit_course_master');

                    Route::any('/bulkEdit_course_student/{id}', 'BulkImportContoller@bulkEdit_course_student')->name('bulkimport.bulkEdit_course_student');


                    Route::any('/bulkEdit_backlog_student_data_result_entry/{id}', 'BulkImportContoller@bulkEdit_backlog_student_data_result_entry')->name('bulkimport.bulkEdit_backlog_student_data_result_entry');
                    
                    Route::any('/bulkEdit_student_register/{id}', 'BulkImportContoller@bulkEdit_student_register')->name('bulkimport.bulkEdit_student_register');

                    Route::any('/bulkEdit_active_course/{id}', 'BulkImportContoller@bulkEdit_active_course')->name('bulkimport.bulkEdit_active_course');

                    Route::any('/bulkEdit_student_profile_data/{id}', 'BulkImportContoller@bulkEdit_student_profile_data')->name('bulkimport.bulkEdit_student_profile_data');

                    Route::any('/bulkEdit_student_profile_bulk_data_modify/{id}', 'BulkImportContoller@bulkEdit_student_profile_bulk_data_modify')->name('bulkimport.bulkEdit_student_profile_bulk_data_modify');
                    

                    Route::any('/bulkEdit_gender/{id}', 'BulkImportContoller@bulkEdit_gender')->name('bulkimport.bulkEdit_gender');

                    Route::any('/bulkEdit_gender_bulk_data_modify/{id}', 'BulkImportContoller@bulkEdit_gender_bulk_data_modify')->name('bulkimport.bulkEdit_gender_bulk_data_modify');

                    Route::any('/bulkEdit_examination/{id}', 'BulkImportContoller@bulkEdit_examination')->name('bulkimport.bulkEdit_examination');

                    Route::any('/bulkEdit_examination_bulk_data_modify/{id}', 'BulkImportContoller@bulkEdit_examination_bulk_data_modify')->name('bulkimport.bulkEdit_examination_bulk_data_modify');

                    Route::any('/bulkEdit_question_difficulty/{id}', 'BulkImportContoller@bulkEdit_question_difficulty')->name('bulkimport.bulkEdit_question_difficulty');

                    Route::any('/bulkEdit_question_difficulty_bulk_data_modify/{id}', 'BulkImportContoller@bulkEdit_question_difficulty_bulk_data_modify')->name('bulkimport.bulkEdit_question_difficulty_bulk_data_modify');

                    Route::any('/bulkEdit_question_categories/{id}', 'BulkImportContoller@bulkEdit_question_categories')->name('bulkimport.bulkEdit_question_categories');

                    Route::any('/bulkEdit_question_categories_bulk_data_modify/{id}', 'BulkImportContoller@bulkEdit_question_categories_bulk_data_modify')->name('bulkimport.bulkEdit_question_categories_bulk_data_modify');

                    Route::any('/bulkEdit_grading_scheme/{id}', 'BulkImportContoller@bulkEdit_grading_scheme')->name('bulkimport.bulkEdit_grading_scheme');

                    Route::any('/bulkEdit_grading_scheme_bulk_data_modify/{id}', 'BulkImportContoller@bulkEdit_grading_scheme_bulk_data_modify')->name('bulkimport.bulkEdit_grading_scheme_bulk_data_modify');

                    Route::any('/bulkEdit_course_type/{id}', 'BulkImportContoller@bulkEdit_course_type')->name('bulkimport.bulkEdit_course_type');

                    Route::any('/bulkEdit_course_type_bulk_data_modify/{id}', 'BulkImportContoller@bulkEdit_course_type_bulk_data_modify')->name('bulkimport.bulkEdit_course_type_bulk_data_modify');

                    Route::any('/bulkEdit_degree_type/{id}', 'BulkImportContoller@bulkEdit_degree_type')->name('bulkimport.bulkEdit_degree_type');

                    Route::any('/bulkEdit_degree_type_bulk_data_modify/{id}', 'BulkImportContoller@bulkEdit_degree_type_bulk_data_modify')->name('bulkimport.bulkEdit_degree_type_bulk_data_modify');

                    Route::any('/bulkEdit_course_category/{id}', 'BulkImportContoller@bulkEdit_course_category')->name('bulkimport.bulkEdit_course_category');

                    Route::any('/bulkEdit_course_category_bulk_data_modify/{id}', 'BulkImportContoller@bulkEdit_course_category_bulk_data_modify')->name('bulkimport.bulkEdit_course_category_bulk_data_modify');

                    Route::any('/bulkEdit_award/{id}', 'BulkImportContoller@bulkEdit_award')->name('bulkimport.bulkEdit_award');

                    Route::any('/bulkEdit_award_bulk_data_modify/{id}', 'BulkImportContoller@bulkEdit_award_bulk_data_modify')->name('bulkimport.bulkEdit_award_bulk_data_modify');

                    Route::any('/bulkEdit_semester_nature/{id}', 'BulkImportContoller@bulkEdit_semester_nature')->name('bulkimport.bulkEdit_semester_nature');

                    Route::any('/bulkEdit_semester_nature_bulk_data_modify/{id}', 'BulkImportContoller@bulkEdit_semester_nature_bulk_data_modify')->name('bulkimport.bulkEdit_semester_nature_bulk_data_modify');

                    Route::any('/bulkEdit_holiday_type/{id}', 'BulkImportContoller@bulkEdit_holiday_type')->name('bulkimport.bulkEdit_holiday_type');

                    Route::any('/bulkEdit_holiday_type_bulk_data_modify/{id}', 'BulkImportContoller@bulkEdit_holiday_type_bulk_data_modify')->name('bulkimport.bulkEdit_holiday_type_bulk_data_modify');

                    Route::any('/bulkEdit_routine_categories/{id}', 'BulkImportContoller@bulkEdit_routine_categories')->name('bulkimport.bulkEdit_routine_categories');

                    Route::any('/bulkEdit_routine_categories_bulk_data_modify/{id}', 'BulkImportContoller@bulkEdit_routine_categories_bulk_data_modify')->name('bulkimport.bulkEdit_routine_categories_bulk_data_modify');

                    Route::any('/bulkEdit_camera/{id}', 'BulkImportContoller@bulkEdit_camera')->name('bulkimport.bulkEdit_camera');

                    Route::any('/bulkEdit_camera_bulk_data_modify/{id}', 'BulkImportContoller@bulkEdit_camera_bulk_data_modify')->name('bulkimport.bulkEdit_camera_bulk_data_modify');

                    Route::any('/bulkEdit_rfid/{id}', 'BulkImportContoller@bulkEdit_rfid')->name('bulkimport.bulkEdit_rfid');

                    Route::any('/bulkEdit_rfid_bulk_data_modify/{id}', 'BulkImportContoller@bulkEdit_rfid_bulk_data_modify')->name('bulkimport.bulkEdit_rfid_bulk_data_modify');

                    Route::any('/bulkEdit_rfid/{id}', 'BulkImportContoller@bulkEdit_rfid')->name('bulkimport.bulkEdit_rfid');

                    Route::any('/bulkEdit_rfid_bulk_data_modify/{id}', 'BulkImportContoller@bulkEdit_rfid_bulk_data_modify')->name('bulkimport.bulkEdit_rfid_bulk_data_modify');

                    Route::any('/bulkEdit_section/{id}', 'BulkImportContoller@bulkEdit_section')->name('bulkimport.bulkEdit_section');

                    Route::any('/bulkEdit_section_bulk_data_modify/{id}', 'BulkImportContoller@bulkEdit_section_bulk_data_modify')->name('bulkimport.bulkEdit_section_bulk_data_modify');

                    Route::any('/bulkEdit_term_type/{id}', 'BulkImportContoller@bulkEdit_term_type')->name('bulkimport.bulkEdit_term_type');

                    Route::any('/bulkEdit_term_type_bulk_data_modify/{id}', 'BulkImportContoller@bulkEdit_term_type_bulk_data_modify')->name('bulkimport.bulkEdit_term_type_bulk_data_modify');

                    Route::any('/bulkEdit_staff_bulk_data_modify/{id}', 'BulkImportContoller@bulkEdit_staff_bulk_data_modify')->name('bulkimport.bulkEdit_staff_bulk_data_modify');

                    Route::any('/bulkEdit_teacher_bulk_data_modify/{id}', 'BulkImportContoller@bulkEdit_teacher_bulk_data_modify')->name('bulkimport.bulkEdit_teacher_bulk_data_modify');

                    Route::any('/bulkEdit_student_bulk_data_modify/{id}', 'BulkImportContoller@bulkEdit_student_bulk_data_modify')->name('bulkimport.bulkEdit_student_bulk_data_modify');

                    Route::any('/bulkEdit_course_master_bulk_data_modify/{id}', 'BulkImportContoller@bulkEdit_course_master_bulk_data_modify')->name('bulkimport.bulkEdit_course_master_bulk_data_modify');

                    Route::any('/bulkEdit_programs_bulk_data_modify/{id}', 'BulkImportContoller@bulkEdit_programs_bulk_data_modify')->name('bulkimport.bulkEdit_programs_bulk_data_modify');

                    Route::any('/bulkEdit_question_type_bulk_data_modify/{id}', 'BulkImportContoller@bulkEdit_question_type_bulk_data_modify')->name('bulkimport.bulkEdit_question_type_bulk_data_modify');

                    Route::any('/bulkEdit_question_type_bulk_data_modify_new/{id}', 'BulkImportContoller@bulkEdit_question_type_bulk_data_modify_new')->name('bulkimport.bulkEdit_question_type_bulk_data_modify_new');

                    Route::any('/blukImporTeacher','BulkImportContoller@blukImporTeacher')->name('bulkimport.blukImporTeacher');

                    Route::any('/blukImportConfiguration/{slug?}','BulkImportContoller@blukImportConfiguration')->name('bulkimport.blukImportConfiguration');

                    Route::any('/getBulkImportRow','BulkImportContoller@getBulkImportRow')->name('bulkimport.getBulkImportRow');

                    Route::any('/getBulkImportSubmit','BulkImportContoller@getBulkImportSubmit')->name('bulkimport.getBulkImportSubmit');

                    Route::any('/getBulkImportDeleteRow/{slug}/{fieldvalidation_id}','BulkImportContoller@getBulkImportDeleteRow')->name('bulkimport.getBulkImportDeleteRow');


                    Route::any('/blukImportConfiguration_ONE/{slug?}','BulkImportContoller@blukImportConfiguration_ONE')->name('bulkimport.blukImportConfiguration_ONE');
                    Route::any('/getBulkImportSubmit_ONE','BulkImportContoller@getBulkImportSubmit_ONE')->name('bulkimport.getBulkImportSubmit_ONE');

                    Route::any('/blukexport/exporturl','BulkImportContoller@getexporturl')->name('blukexport.getexporturl');

                    Route::any('/blukexport/{slug}/{role?}/{id1?}/{id2?}','BulkImportContoller@export')->name('blukexport.export');
                

                    //Route::any('/blukexport/{slug}/{role?}','BulkImportContoller@export')->name('bulkimport.export');

                    Route::any('/bulk_academic_structure/level/{id}','BulkImportContoller@bulk_level_list')->name('bulk_academic_structure.level.index')->where('id', '[0-9]+');

                    Route::any('/bulkEdit_holiday/{id}', 'BulkImportContoller@bulkEdit_holiday')->name('bulkimport.bulkEdit_holiday');

                    Route::any('/get_semester_with_program/{id}', 'BulkImportContoller@get_semester_with_program')->name('bulkimport.get_semester_with_program');

                    Route::any('/bulkEdit_schedule_student/{id}', 'BulkImportContoller@bulkEdit_schedule_student')->name('bulkimport.bulkEdit_schedule_student');

                    Route::any('/exam_venue_by_course_id/{id}', 'BulkImportContoller@exam_venue_by_course_id')->name('bulkimport.exam_venue_by_course_id');

                    Route::any('/foil_no_by_exam_venue_id/{id}', 'BulkImportContoller@foil_no_by_exam_venue_id')->name('bulkimport.foil_no_by_exam_venue_id');

                    Route::any('/bulkEdit_exam_attendance_upload/{id}', 'BulkImportContoller@bulkEdit_exam_attendance_upload')->name('bulkimport.bulkEdit_exam_attendance_upload');

                    Route::any('/bulkEdit_class_attendance', 'BulkImportContoller@bulkEdit_class_attendance')->name('bulkimport.bulkEdit_class_attendance');

                    Route::any('/get_semester_by_terms/{id}', 'BulkImportContoller@get_semester_by_terms')->name('bulkimport.get_semester_by_terms');

                    Route::any('/blukImportStudentCourse','BulkImportContoller@blukImportStudentCourse')->name('bulkimport.blukImportStudentCourse');


                    Route::any('/blukImportShowimportlogdata/{type}/{id}','BulkImportContoller@showimportlogdata')->name('bulkimport.showimportlogdata');



                    Route::any('/CourseCriteriaList','BulkImportContoller@CourseCriteriaList')->name('bulkimport.CourseCriteriaList');

                    // Route::any('/profileImageUpload/{upload_row_count?}','BulkImportContoller@profileImageUpload')->name('bulkimport.profileImageUpload');
                    Route::any('/profileImageUpload/{slug?}','BulkImportContoller@profileImageUpload')->name('bulkimport.profileImageUpload');
                    Route::any('/bulkEdit_student_profile_image/{id}', 'BulkImportContoller@bulkEdit_student_profile_image')->name('bulkimport.bulkEdit_student_profile_image');
                    Route::post('/student_profile_image_delete/{bulk_import_details_id}', 'BulkImportContoller@student_profile_image_delete')->name('bulkimport.student_profile_image_delete');

                    /* Student Signature Start*/
                    Route::any('/signature_upload/{slug?}','BulkImportContoller@studentSignatureUpload')->name('bulkimport.studentSignatureUpload');
                    Route::any('/bulkEdit_student_signature/{id}', 'BulkImportContoller@bulkEdit_student_signature_data')->name('bulkimport.bulkEdit_student_signature_data');
                    Route::post('/student_signature_delete/{bulk_import_details_id}', 'BulkImportContoller@student_signature_data_delete')->name('bulkimport.student_signature_data_delete');
                    /* Student Signature End*/

                    Route::any('/bulkEditstudent_class_attendance/{id}', 'BulkImportContoller@bulkEditstudent_class_attendance')->name('bulkimport.bulkEditstudent_class_attendance');
                    Route::any('/bulkEdit_exam_routine/{id}', 'BulkImportContoller@bulkEdit_exam_routine')->name('bulkimport.bulkEdit_exam_routine');
                    Route::any('/bulkEdit_seat_matrix/{id}', 'BulkImportContoller@bulkEdit_seat_matrix')->name('bulkimport.bulkEdit_seat_matrix');

                });

                Route::any('subcategory','SubcategoryController@index')->name('subcategory.index');
                Route::any('childcategory','ChildcategoryController@index')->name('childcategory.index');
                
                
                Route::any('courseinclude','CourseincludeController@index')->name('courseinclude.index');
                Route::any('coursechapter','CoursechapterController@index')->name('coursechapter.index');
                Route::any('whatlearns','WhatlearnsController@index')->name('whatlearns.index');
                Route::any('relatedcourse','RelatedcourseController@index')->name('relatedcourse.index');
                Route::any('questionanswer','QuestionanswerController@index')->name('questionanswer.index');
                Route::any('courseanswer', 'AnswerController@index')->name('courseanswer.index');
                Route::any('courseclass','CourseclassController@index')->name('courseclass.index');
                Route::any('reviewrating','ReviewratingController@index')->name('reviewrating.index');
                Route::any('announsment','AnnounsmentController@index')->name('announsment.index');

                

                

                Route::post('/subcategory/insert','SubcategoryController@SubcategoryStore')->name('child.store');
                Route::put('/course/include/{id}','CourseController@testup')->name('corinc.update');
                Route::put('/course/whatlearns/{id}','CourseController@test')->name('what.update');
                Route::put('/course/coursechapter/{id}','CourseController@tes')->name('chapter.update');
                Route::get('send', 'CourseclassController@store')->name('notification');

                Route::any('courselang','CourseLanguageController@index')->name('courselang.index');
                Route::get("admin/dropdown","CourseController@upload_info")->name('courselang.dropdown');
                Route::get("admin/gcat","CourseController@gcato")->name('courselang.gcat');

                Route::get('/admin/import/quiz', 'QuizController@importquiz')->name('import.quiz');
                Route::post('admin/import', 'QuizController@import')->name('import');

                Route::get('quiz/review', 'QuizController@quizreview')->name('quiz.review');
                Route::post('quizreview/approve/{id}', 'QuizController@quizreviewQuick')->name('quizreview.quick');
                Route::get('all/instructor', 'InstructorRequestController@allinstructor')->name('all.instructor');



                Route::post('/quickupdate/course/{id}','QuickUpdateController@courseQuick')->name('course.quick');
                Route::post('/quickupdate/user/{id}','QuickUpdateController@userQuick')->name('user.quick');
                Route::post('/quickupdate/slider/{id}','QuickUpdateController@sliderQuick')->name('slider.quick');
                Route::post('/quickudate/course/{id}','QuickUpdateController@courseabc')->name('course.featured');
                Route::post('/quickupdate/category/{id}','QuickUpdateController@categoryQuick')->name('category.quick');
                Route::post('/quickupdate/language/{id}','QuickUpdateController@languageQuick')->name('language.quick');
                Route::post('/quickupdate/pag/{id}','QuickUpdateController@pageQuick')->name('page.quick');
                Route::post('/quickupdate/what/{id}','QuickUpdateController@whatQuick')->name('what.quick');
                Route::post('/quickupdate/ansr/{id}','QuickUpdateController@ansrQuick')->name('ansr.quick');
                Route::post('/quickupdate/Chapter/{id}','QuickUpdateController@ChapterQuick')->name('Chapter.quick');
                Route::post('/quickupdate/testimonial/{id}','QuickUpdateController@testimonialQuick')->name('testimonial.quick');


                Route::post('/quickupdate/subcategory/{id}','QuickUpdateController@subcategoryQuick')->name('subcategory.quick');
                Route::post('/quickupdate/childcategory/{id}','QuickUpdateController@childcategoryQuick')->name('childcategory.quick');
                Route::post('/quickupdate/y/{id}','QuickUpdateController@categoryfQuick')->name('categoryf.quick');
                Route::post('/quickupdate/blog_status/{id}','QuickUpdateController@blog_statusQuick')->name('blog.status.quick');
                Route::post('/quickupdate/blog_approved/{id}','QuickUpdateController@blog_approvedQuick')->name('blog.approved.quick');
                Route::post('/quickupdate/status/{id}','QuickUpdateController@reviewstatusQuick')->name('reviewstatus.quick');


                Route::post('/quickupdate/approved/{id}','QuickUpdateController@reviewapprovedQuick')->name('reviewapproved.quick');
                Route::post('/quickupdate/featured/{id}','QuickUpdateController@reviewfeaturedQuick')->name('reviewfeatured.quick');
                Route::post('/quickupdate/faq/{id}','QuickUpdateController@faqQuick')->name('faq.quick');
                Route::post('/quickupdate/faqinstructor/{id}','QuickUpdateController@faqInstructorQuick')->name('faqInstructor.quick');

                Route::post('/quickupdate/order/{id}','QuickUpdateController@orderQuick')->name('order.quick');
                Route::any('bundle', 'BundleCourseController@index')->name('bundle.index');
                Route::any('coursereview', 'CourseReviewController@index')->name('coursereview.index');
                Route::any('refundpolicy', 'RefundPolicyController@index')->name('refundpolicy.index');
                Route::any('refundorder', 'RefundController@index')->name('refundorder.index');




                Route::prefix('course_contain_exam_setup')->group(function (){
                Route::get('/','CourseContainExamSetupController@index')->name('course_contain_exam_setup');
                Route::get('/getAjax','CourseContainExamSetupController@getAjax')->name('course_contain_exam_setup.getAjax');

                Route::any('/create/{type}/{cid?}/{lid?}','CourseContainExamSetupController@create')->name('course_contain_exam_setup.create');

                Route::any('/create-assignment/{type}/{cid?}/{lid?}','CourseContainExamSetupController@createAssignment')->name('course_contain_exam_setup.createAssignment');

                Route::any('/template','CourseContainExamSetupController@template')->name('course_contain_exam_setup.template');
                
                Route::any('/edit/{id}/{cid?}/{lid?}','CourseContainExamSetupController@edit')->name('course_contain_exam_setup.edit');
                Route::any('/schedule/{id}/{cid?}/{lid?}','CourseContainExamSetupController@scheduleQuizAssignment')->name('course_contain_exam_setup.scheduleQuizAssignment');

                Route::any('/edit-assignment/{id}/{cid?}/{lid?}','CourseContainExamSetupController@assignmentEdit')->name('course_contain_exam_setup.assignmentEdit');
                
                Route::get('/exam-configuration','CourseContainExamSetupController@examConfiguationAjax')->name('course_contain_exam_setup.examConfiguationAjax');

                Route::any('/assign-questionSelection/{id}/{cid?}/{lid?}/{cofig_dtail_id?}/{type?}','CourseContainExamSetupController@assignQuestionSelection')->name('course_contain_exam_setup.assignQuestionSelection');

                Route::any('/add-questionSelection/{id}','CourseContainExamSetupController@addQuestionSelection')->name('course_contain_exam_setup.addQuestionSelection');


                Route::get('/getAjaxQuestion/{id}','CourseContainExamSetupController@getAjaxQuestion')->name('course_contain_exam_setup.getAjaxQuestion');

                Route::any('/remove_exam_question/{id}','CourseContainExamSetupController@removeExamQuestion')->name('course_contain_exam_setup.removeExamQuestion');

                Route::any('/assign-student-quiz-assignment/{exam_id}/{course_session_id}','CourseContainExamSetupController@assignStudentQuizAssignment')->name('course_contain_exam_setup.assignStudentQuizAssignment');

                
                

                Route::any('/delete/{id}','CourseContainExamSetupController@delete')->name('course_contain_exam_setup.delete');
                
                Route::any('/assign_student_exam/{id}','CourseContainExamSetupController@assignStudentExam')->name('course_contain_exam_setup.assignStudentExam');

                //Route::any('/delete_assign_student_exam/{id}','CourseContainExamSetupController@DeleteAssignStudentExam')->name('course_contain_exam_setup.deleteAssignStudentExam');

                Route::any('/getSssignStudentExamAjax/{id}','CourseContainExamSetupController@getSssignStudentExamAjax')->name('course_contain_exam_setup.getSssignStudentExamAjax');

                Route::any('/newSssignStudentExamAjax/{id}','CourseContainExamSetupController@newSssignStudentExamAjax')->name('course_contain_exam_setup.newSssignStudentExamAjax');


                

                Route::any('/assign_teacher_exam/{id}','CourseContainExamSetupController@assignTeacherExam')->name('course_contain_exam_setup.assignTeacherExam');

                Route::any('/assign_teacher_exam_delete/{id}','CourseContainExamSetupController@assignTeacherExamDelete')->name('course_contain_exam_setup.assignTeacherExamDelete');


                Route::any('/assign_teacher_exam_delete_details/{id}','CourseContainExamSetupController@assignTeacherExamDetails')->name('course_contain_exam_setup.assignTeacherExamDetails');

                

                Route::any('/assignTeacherExamDetailsAjax/{id}','CourseContainExamSetupController@assignTeacherExamDetailsAjax')->name('course_contain_exam_setup.assignTeacherExamDetailsAjax');
                Route::any('/newassignTeacherExamDetailsAjax/{id}','CourseContainExamSetupController@newassignTeacherExamDetailsAjax')->name('course_contain_exam_setup.newassignTeacherExamDetailsAjax');

                


                Route::any('/getSssignTeacherExamAjax/{id}','CourseContainExamSetupController@getSssignTeacherExamAjax')->name('course_contain_exam_setup.getSssignTeacherExamAjax');

                Route::any('/newSssignTeacherExamAjax/{id}','CourseContainExamSetupController@newSssignTeacherExamAjax')->name('course_contain_exam_setup.newSssignTeacherExamAjax');

                Route::prefix('schedule-exam')->group(function (){
                    Route::any('/','CourseContainExamSetupController@schedule_exam')->name('course_contain_exam_setup.schedule_exam');
                    Route::any('/update','CourseContainExamSetupController@schedule_exam_update')->name('course_contain_exam_setup.schedule_exam.update');
                });

                Route::any('/result-process/{examination_id}/{elp_schedule_id?}','CourseContainExamSetupController@resultProcess')->name('course_contain_exam_setup.resultProcess');
                
                //Route::any('/publish-exam','CourseContainExamSetupController@publishExamAjax')->name('course_contain_exam_setup.publishExam');
                Route::prefix('publish-exam')->group(function (){
                    Route::any('/','CourseContainExamSetupController@publish_exam')->name('course_contain_exam_setup.publish_exam');
                    Route::any('/update','CourseContainExamSetupController@publishExamAjax')->name('course_contain_exam_setup.publishExam');
                });

                Route::any('/assign_exam_teacher_student/{id}','CourseContainExamSetupController@assignExamTeacherStudent')->name('course_contain_exam_setup.assignExamTeacherStudent');

                Route::any('/demo_exam/{id}','CourseContainExamSetupController@demoExam')->name('course_contain_exam_setup.demoExam');

                Route::any('/re-allocate-student-exam/{id}/{cid}/{lid}','CourseContainExamSetupController@reAllocateStudentExam')->name('course_contain_exam_setup.reAllocateStudentExam');

                
            });



                /*//////////////////// Poll //////////////////////*/
                Route::prefix('poll')->group(function (){
                    Route::any('/create/{cid?}/{sid?}', 'PollController@create')->name('poll.create');
                    Route::any('/update/{pid}/{cid?}/{sid?}/{ccid?}', 'PollController@update')->name('poll.update');
                    Route::any('/settings/{pid}/{cid?}/{sid?}/{ccid?}', 'PollController@settings')->name('poll.settings');
                    Route::post('/delete', 'PollController@delete')->name('poll.delete');
                    Route::post('/delete-question', 'PollController@delete_question')->name('poll.delete_question');
                    Route::post('/delete-question-option', 'PollController@delete_question_option')->name('poll.delete_question_option');
                });
                /*//////////////////// Poll //////////////////////*/
                	/*//////////////////// Survey //////////////////////*/
                Route::prefix('survey')->group(function (){
                    Route::any('/create/{cid}/{sid}', 'SurveyController@create')->name('survey.survey_create');
                    Route::any('/add-question/{id}/{cid}/{sid}', 'SurveyController@addQuestion')->name('survey.survey_add_question');
                    Route::any('/settings/{id}/{cid}/{sid}', 'SurveyController@settings')->name('survey.survey_settings');
                    Route::any('/view_response/{id}/{cid}/{sid}','SurveyController@view_response')->name('survey.survey_view_response');
                    Route::any('/preview/{id}/{cid}/{sid}','SurveyController@preview')->name('survey.survey_preview');
                    Route::get('/survey/question-row', 'SurveyController@getQuestionRow')->name('survey.question.row');
                    Route::any('/survey_comment/{id}/{cid}/{sid}','SurveyController@surveyContentSideModal')->name('survey.survey_comment_side_modal');

                                
                });
                /*//////////////////// Email Management //////////////////////*/
                Route::prefix('email-management')->group(function (){
                    Route::any('/', 'EmailManagementController@list_automated_notification')->name('emailmanagement.list_automated_notification');
                    Route::any('/add_automated_notification', 'EmailManagementController@add_automated_notification')->name('emailmanagement.add_automated_notification');
                    Route::any('/add_sms_notification', 'EmailManagementController@add_sms_notification')->name('emailmanagement.add_sms_notification');
                    Route::any('/add_push_notification', 'EmailManagementController@add_push_notification')->name('emailmanagement.add_push_notification');

                    Route::any('/list_manual_notification', 'EmailManagementController@list_manual_notification')->name('emailmanagement.list_manual_notification');
                    Route::any('/add_email_manual_notification', 'EmailManagementController@add_email_manual_notification')->name('emailmanagement.add_email_manual_notification');

                    Route::any('/specific_users', 'EmailManagementController@specific_users')->name('emailmanagement.specific_users');

                    Route::any('/add_sms_manual_notification', 'EmailManagementController@add_sms_manual_notification')->name('emailmanagement.add_sms_manual_notification');

                    Route::any('/add_announcement_manual_notification', 'EmailManagementController@add_announcement_manual_notification')->name('emailmanagement.add_announcement_manual_notification');

                    Route::any('/specific_users_filter_dd', 'EmailManagementController@specific_users_filter_dd')->name('emailmanagement.specific_users_filter_dd');
                });
                /*//////////////////// Email Management //////////////////////*/

                /* ================== evaluate result parameter ========================= */
                Route::prefix('evaluate_result_parameter')->group(function (){
                    Route::any('/','EvaluateResultParameterController@index')->name('evaluate_result_parameter');
                    Route::any('/grading_scheme/add/{id}','EvaluateResultParameterController@gradingSchemeAdd')->name('evaluate_result_parameter.add_grading_scheme');
                    Route::any('/marking_scheme/add/{id}','EvaluateResultParameterController@markingSchemeAdd')->name('evaluate_result_parameter.add_marking_scheme');
                });

                /*************************** Exam Schedule ****************************/
                Route::prefix('exam-schedule')->group(function (){
                    Route::any('/', 'ExamScheduleController@index')->name('exam_schedule');
                    Route::any('/create', 'ExamScheduleController@create')->name('exam_schedule.create');
                    Route::any('/details/{sid}', 'ExamScheduleController@details')->name('exam_schedule.details');
                    Route::any('/delete/{examination_schedule_id}', 'ExamScheduleController@delete')->name('exam_schedule.delete');
                    Route::any('/finalise/{examination_schedule_id}', 'ExamScheduleController@finaliseStudent')->name('exam_schedule.finalise');
                    Route::any('/readyForResultProcess/{examination_schedule_id}', 'ExamScheduleController@readyForResultProcess')->name('exam_schedule.ready_for_result_process');
                    Route::any('/review_finalize/{examination_schedule_id}', 'ExamScheduleController@review_result_finalize')->name('exam_schedule.review_result_finalize');
                    Route::post('/change-status','ExamScheduleController@change_status')->name('exam_schedule.change_status');
                    Route::post('/delete-semester','ExamScheduleController@deleteSemesterFromSchedule')->name('exam_schedule.delete_semester');
                    Route::delete('/{schedule_id}/course/{course_id}', 'ExamScheduleController@deleteCourseFromSchedule');
                    Route::any('/create_schedule', 'ExamScheduleController@createScheduleCourse')->name('exam_schedule.create_schedule_course');
                    Route::any('/schedule/course', 'ExamScheduleController@storeScheduleCourse')->name('exam_schedule.store_schedule_course');
                    Route::post('/process-automation', 'ExamScheduleController@processAutomation')->name('exam_schedule.process_automation');
                    Route::any('/student-enrollment-regular/{examination_schedule_id}', 'ExamScheduleController@student_enrollment_regular')->name('exam_schedule.student_enrollment_regular');
                    Route::any('/student-enrollment-backlog/{examination_schedule_id}', 'ExamScheduleController@student_enrollment_backlog')->name('exam_schedule.student_enrollment_backlog');
                    Route::any('/enrollment_submit', 'ExamScheduleController@enrollment_submit')->name('exam_schedule.enrollment_submit');
                });

                Route::prefix('review-exam-schedule')->group(function (){
                    Route::any('/review_exam_list/{examination_schedule_id}', 'ReviewExamScheduleController@index')->name('review_exam_schedule');
                    Route::any('/create/{examination_schedule_id}', 'ReviewExamScheduleController@create')->name('review_exam_schedule.create');
                    Route::any('/details/{sid}', 'ReviewExamScheduleController@details')->name('review_exam_schedule.details');
                    Route::any('/delete/{examination_schedule_review_id}', 'ReviewExamScheduleController@delete')->name('review_exam_schedule.delete');
                    //Route::any('/finalise/{examination_schedule_id}', 'ReviewExamScheduleController@finaliseStudent')->name('review_exam_schedule.finalise');
                    Route::post('/change-status','ReviewExamScheduleController@change_status')->name('review_exam_schedule.change_status');
                    Route::post('/delete-semester','ReviewExamScheduleController@deleteSemesterFromSchedule')->name('review_exam_schedule.delete_semester');
                    // Route::delete('/{review_schedule_id}/course/{course_id}', 'ReviewExamScheduleController@deleteCourseFromSchedule');
                    Route::any('/review-exam-schedule/{review_schedule_id}/course/{course_id}', 'ReviewExamScheduleController@deleteCourseFromSchedule')->name('review-exam-schedule.course.delete');
                    Route::any('/review-exam-create-schedule', 'ReviewExamScheduleController@reviewcreateScheduleCourse')->name('review_exam_schedule.review_exam_create_schedule_course');
                    Route::any('/schedule/course', 'ReviewExamScheduleController@storeScheduleCourse')->name('review_exam_schedule.store_schedule_course');
                    //Route::post('/process-automation', 'ReviewExamScheduleController@processAutomation')->name('exam_schedule.process_automation');
                    // Route::any('/student-enrollment-regular/{examination_schedule_id}', 'ExamScheduleController@student_enrollment_regular')->name('exam_schedule.student_enrollment_regular');
                    // Route::any('/student-enrollment-backlog/{examination_schedule_id}', 'ExamScheduleController@student_enrollment_backlog')->name('exam_schedule.student_enrollment_backlog');
                    // Route::any('/enrollment_submit', 'ExamScheduleController@enrollment_submit')->name('exam_schedule.enrollment_submit');
                });

                Route::any('/exam-schedule/run-sps', 'ScheduleExamSPController@runExamScheduleSPs')->name('exam-schedule.run-sps');
                
                /*************************** Exam Schedule ****************************/

                Route::prefix('exam-schedule-allow-for-enrollment')->group(function (){
                    Route::any('/', 'ExamEnrollmentController@exam_schedule_allow_for_enrollment')->name('exam_schedule_allow_for_enrollment');
                    Route::any('/student-enrollment-regular/{examination_schedule_id}', 'ExamScheduleController@student_enrollment_regular')->name('exam_schedule.student_enrollment_regular');
                    Route::any('/student-enrollment-backlog/{examination_schedule_id}', 'ExamScheduleController@student_enrollment_backlog')->name('exam_schedule.student_enrollment_backlog');
                });
                /*************************** Venue Start ****************************/
                Route::prefix('exam_venue')->group(function (){

                    Route::any('/', 'ExamVenueController@index')->name('exam_venue.index');
                    Route::any('/assign_exam_venue/{id}', 'ExamVenueController@assign_exam_venue')->name('exam_venue.assign_exam_venue');
                    Route::any('/assign_exam_venue_update/{id}', 'ExamVenueController@assign_exam_venue_update')->name('exam_venue.assign_exam_venue_update');


                    Route::any('/add_exam_venue_by_schedule', 'ExamVenueController@add_exam_venue_by_schedule')->name('exam_venue.add_exam_venue_by_schedule');

                    Route::any('/assign_exam_venue_by_schedule/{id}', 'ExamVenueController@assign_exam_venue_by_schedule')->name('exam_venue.assign_exam_venue_by_schedule');

                    Route::any('/assign_exam_venue_update_by_schedule/{id}', 'ExamVenueController@assign_exam_venue_update_by_schedule')->name('exam_venue.assign_exam_venue_update_by_schedule');


                });
                Route::prefix('student_venue')->group(function (){

                    Route::any('/', 'StudentVenueController@assign_student')->name('student_venue.index');
                    Route::any('/view_assign_student_details/{id}', 'StudentVenueController@view_assign_student_details')->name('student_venue.view_assign_student_details');

                    Route::any('/get_venue_by_schedule', 'StudentVenueController@get_venue_by_schedule')->name('student_venue.get_venue_by_schedule');
                    Route::any('/get_search_student', 'StudentVenueController@get_search_student')->name('student_venue.get_search_student');
                    Route::any('/unallocatedStudents', 'StudentVenueController@unallocatedStudents')->name('student_venue.unallocatedStudents');

                    Route::any('/allocatedStudents', 'StudentVenueController@allocatedStudents')->name('student_venue.allocatedStudents');


                });        
                Route::prefix('venue_foil')->group(function (){

                    Route::any('/', 'VenueFoilController@index')->name('venue_foil.index');
                    Route::any('/add_venue_foil', 'VenueFoilController@add_venue_foil')->name('venue_foil.add_venue_foil');
                    Route::any('/venue_foil_assign_student/{id}', 'VenueFoilController@venue_foil_assign_student')->name('venue_foil.venue_foil_assign_student');
                    Route::any('/generate_foil_no','VenueFoilController@generate_foil_no')->name('venue_foil.generate_foil_no');

                });
                Route::prefix('generate_admit_card')->group(function (){

                    Route::any('/', 'VenueGenerateAdmitController@index')->name('generate_admit_card.index');
                    Route::any('/finalize_application', 'VenueGenerateAdmitController@finalize_application')->name('generate_admit_card.finalize_application');
                    Route::any('/generate_new_admit_card','VenueGenerateAdmitController@generate_new_admit_card')->name('generate_admit_card.generate_new_admit_card');
                    Route::any('/admit_card_assign_student/{id}', 'VenueGenerateAdmitController@admit_card_assign_student')->name('generate_admit_card.admit_card_assign_student');
                    Route::any('/add_new_admit_card/{id}', 'VenueGenerateAdmitController@add_new_admit_card')->name('generate_admit_card.add_new_admit_card');
                    Route::any('/admit_card_publish/{id}', 'VenueGenerateAdmitController@admit_card_publish')->name('generate_admit_card.admit_card_publish');

                });

                Route::prefix('admit_card_print')->group(function (){
                    Route::any('/', 'VenueAdmitCardPrintController@index')->name('admit_card_print.index');
                    
                    Route::any('/get_venue_by_schedule_details_id', 'VenueAdmitCardPrintController@get_venue_by_schedule_details_id')->name('admit_card_print.get_venue_by_schedule_details_id');
                    Route::any('/get_foil_by_venue_id', 'VenueAdmitCardPrintController@get_foil_by_venue_id')->name('admit_card_print.get_foil_by_venue_id');


                    Route::any('/block_wise_admin_card_print', 'VenueAdmitCardPrintController@block_wise_admin_card_print')->name('admit_card_print.block_wise_admin_card_print');

                    Route::any('/individual_admin_card_print/{id}', 'VenueAdmitCardPrintController@individual_admin_card_print')->name('admit_card_print.individual_admin_card_print');

                    Route::any('/all_card_print/{id}/{university_program_id?}/{program_id?}', 'VenueAdmitCardPrintController@all_card_print')->name('admit_card_print.all_card_print');
                    Route::any('/individual_card_print/{id}', 'VenueAdmitCardPrintController@individual_card_print')->name('admit_card_print.individual_card_print');

                });

                Route::prefix('attendance_sheet_print')->group(function (){

                    Route::any('/', 'VenuePrintAttendanceSheetController@index')->name('attendance_sheet_print.index');

                    Route::get('/student-attendance/{foil_id}','VenuePrintAttendanceSheetController@studentAttendance')->name('attendance_sheet_print.studentAttendance');

                    Route::any('/markAllStudentAttendance','VenuePrintAttendanceSheetController@markAllStudentAttendance')->name('attendance_sheet_print.markAllStudentAttendance');

                    Route::any('/print/{id}','VenuePrintAttendanceSheetController@print')->name('attendance_sheet_print.print');
                    Route::get('/bulk-print', 'VenuePrintAttendanceSheetController@bulkPrint')->name('attendance_sheet_print.bulk_print');

                });
                

                Route::get('/admission_for_program','AdmissionFormController@index')->name('programadmission.index');
                Route::any('/admission_for_program/view/{program_existing_student_id}', 'AdmissionFormController@view')->name('programadmission.view');
                Route::post('admission_for_program/delete/{program_existing_student_id}', 'AdmissionFormController@delete')->name('programadmission.delete');
            

                Route::get('/schedule_details_wise_paper_list','QuestionPaperPrintController@scheduleDetailsWisePaperList')->name('question_paper_print.schedule_details_wise_paper_list');



                Route::prefix('student_marksheet_print')->group(function (){


                Route::any('/','StudentMarksheetPrintController@index')->name('student_marksheet_print.index');    

                Route::any('/marksheet_print/{id}','StudentMarksheetPrintController@marksheet_print')->name('student_marksheet_print.marksheet_print');

                Route::any('/sample_print/{id}','StudentMarksheetPrintController@sample_print')->name('student_marksheet_print.sample_print');

                

                Route::any('/individual_marksheet_print','StudentMarksheetPrintController@individual_marksheet_print')->name('student_marksheet_print.individual_marksheet_print');


                Route::any('/program_list_by_schedule/{id}','StudentMarksheetPrintController@program_list_by_schedule')->name('student_marksheet_print.program_list_by_schedule');

                Route::any('/marksheet-print-view','StudentMarksheetPrintController@marksheet_print_view')->name('student_marksheet_print.marksheet_print_view');
                Route::any('/attendancesheet-print-view','StudentMarksheetPrintController@attendancesheet_print_view')->name('student_attendance_sheet_print.attendancesheet_print_view');


                });

                Route::prefix('evaluation')->group(function (){
                    Route::get('/','ExaminationEvaluationController@index')->name('examination.evaluation');
                    Route::get('/details/{id}','ExaminationEvaluationController@evaluation_details')->name('examination.evaluation_details');
                    Route::get('check-bulk-papers/{exam_type}/{examination_id}','ExaminationEvaluationController@checkBulkPapers')->name('examination.segregate_details');
                    Route::get('segrigation/{exam_type}/{examination_id}/{topsheetId}','ExaminationSegrigationController@checkBulkPapers')->name('examination.segregate_marks');
                    Route::get('/marks-edit/{student_id?}', 'ExaminationEvaluationController@marksEdit')->name('examination.marks_edit');
                    Route::any('/save-marks','ExaminationEvaluationController@save_marks_edit')->name('examination.save_marks');
                    Route::post('/segrigated-marks-entry/{exam_type}/{id}', 'ExaminationSegrigationController@saveBulkMarks')->name('examination.segrigatedMarksEntry');
                });

                Route::prefix('result_process')->group(function (){
                    Route::any('/','TermResultProcessController@result_process_new')->name('result_process');
                    // Route::any('/','ResultProcessController@index')->name('result_process.index');
                    Route::any('/process/{var_examination_schedule_id}','ResultProcessController@process')->name('result_process.process');
                    Route::any('/paper-result-process/{var_examination_schedule_id}','ResultProcessController@paperSpecificResultpage')->name('result_process-paper');
                    Route::any('/schedule-result-process}','ResultProcessController@scheduleSpecificResultProcess')->name('result_process-schedule-specific');
                    Route::any('/paper-specific-result-process}','ResultProcessController@paperSpecificResultProcess')->name('result_process-paper-specific');

                });


                Route::prefix('manual_result_entry')->group(function (){
                    Route::get('/','ManualResultEntryController@index')->name('manual_result_entry.index');

                    Route::get('/manual_entry/{examination_schedule_details_id}/{type}/{schedule_st_id?}','ManualResultEntryController@manual_entry')->name('manual_result_entry.manual_entry');

                    Route::any('/scheduleExamOthersMarksEntry','ManualResultEntryController@scheduleExamOthersMarksEntry')->name('manual_result_entry.scheduleExamOthersMarksEntry');
                });

                Route::prefix('result')->group(function (){
                    Route::any('/','ManualResultEntryController@index')->name('result.index');
                
                });

                Route::prefix('schedule-result-template')->group(function (){
                    Route::any('/','ScheduleResultTemplateController@index')->name('schedule_result_template.index');
                    Route::any('/update/{esid}/{upid}/{pid}','ScheduleResultTemplateController@update')->name('schedule_result_template.update');
                });

                Route::prefix('result-template')->group(function (){
                    Route::any('/template','ResultTemplateController@index')->name('result_template');
                    Route::any('/create','ResultTemplateController@create')->name('result_template.create');
                    Route::any('/edit/{id}','ResultTemplateController@edit')->name('result_template.edit');
                    Route::post('/change-status','UserController@change_status')->name('result_template.change_status');
                });


                


                Route::prefix('faq')->group(function (){
                    Route::any('/faq_details/{faq_id}','FaqController@faq_details')->name('faq.details');
                    Route::any('/faq_create','FaqController@create')->name('faq.faq_create');
                    Route::any('/faq_edit/{faq_id}','FaqController@edit')->name('faq.editfaq');
                    Route::any('/list','FaqController@faq_list')->name('faq.list');

                    Route::any('/master_setupfaq_details/{faq_id}','FaqController@master_setupfaq_details')->name('faq.master_setupfaq_details');

                    Route::any('/update_history/{faq_id}','FaqController@update_history')->name('faq.update_history');
                    Route::post('/change-status','FaqController@change_status')->name('faq.change_status');
                    Route::any('/delete/{id}','FaqController@delete')->name('faq.delete');
                    Route::any('/faq_search','FaqController@faq_search')->name('faq.faq_search');


                    Route::any('/change_sequence','FaqController@change_sequence')->name('faq.change_sequence');
                    Route::post('/update_faq_order','FaqController@updateFaqOrder')->name('faq.update_faq_order');
                });


                // =========Email Template Route Start=================//
                Route::prefix('email-template')->group(function (){
                	Route::any('/','EmailTemplateController@index')->name('email_template.index');
                	Route::any('/edit_form','EmailTemplateController@edit_form')->name('email_template.edit_form');
                	Route::any('/update','EmailTemplateController@update')->name('email_template.update');


                });
                // =========Email Template Route end=================//
                

                require_once('admin_main.php');
                    
            
            });

            // =========Notification Panel=================
            Route::prefix('notification')->group(function () {
                Route::any('/inbox', 'NotificationPanelController@inbox')->name('notification.inbox');
                Route::get('/inbox_view/{id}', 'NotificationPanelController@inbox_view')->name('notification.inbox_view');
                Route::any('/create_notification', 'NotificationPanelController@create_notification')->name('notification.create_notification');
                Route::any('/sent', 'NotificationPanelController@sent')->name('notification.sent');
                Route::get('/default', 'NotificationPanelController@default')->name('notification.default');
                Route::get('/getCourseForm', 'NotificationPanelController@getCourseForm')->name('notification.getCourseForm');
                Route::get('/getProgramForm', 'NotificationPanelController@getProgramForm')->name('notification.getProgramForm');
                Route::get('/getAccountForm', 'NotificationPanelController@getAccountForm')->name('notification.getAccountForm');

                Route::post('/change-status','NotificationPanelController@change_status')->name('notification.change_status');

                Route::post('/notification_delete/{notification_user_id}','NotificationPanelController@notification_delete')->name('notification.notification_delete');

                Route::post('/notification_sent_delete/{notification_message_id}','NotificationPanelController@notification_sent_delete')->name('notification.notification_sent_delete');


            });


            Route::prefix('grading-certificate')->group(function () {

                Route::prefix('marking-scheme')->group(function () {
                    Route::any('/', 'MarkingSchemeController@index')->name('grading-certificate.marking-scheme');
                    Route::any('/create/{id?}', 'MarkingSchemeController@create')->name('grading-certificate.marking-scheme.create');
                    //Route::any('/edit/{id}', 'MarkingSchemeController@create')->name('grading-certificate.marking-scheme.create');
                    Route::any('/apply_course/{mch_id}/{type?}', 'MarkingSchemeController@course_apply')->name('grading-certificate.marking-scheme.course_apply');
                    Route::any('/apply_course_master/{mch_id}/{type?}', 'MarkingSchemeController@course_master_apply')->name('grading-certificate.marking-scheme.course_master_apply');
                    Route::any('/new_course', 'MarkingSchemeController@new_course')->name('grading-certificate.marking-scheme.new_course');
                    Route::any('/assign_course/{id}', 'MarkingSchemeController@assign_course')->name('grading-certificate.marking-scheme.assign_course');
                    Route::any('/assign_course_master/{id}', 'MarkingSchemeController@assign_course_master')->name('grading-certificate.marking-scheme.assign_course_master');
                    Route::any('/delete_course/{id}', 'MarkingSchemeController@delete_courses')->name('grading-certificate.marking-scheme.course_delete');
                    Route::any('/delete_course_mst/{id}', 'MarkingSchemeController@mst_course_delete')->name('grading-certificate.marking-scheme.mst_course_delete');
                    Route::any('/remove_course/{id}', 'MarkingSchemeController@remove_course')->name('grading-certificate.marking-scheme.course_remove');
                    Route::any('/delete_scheme', 'MarkingSchemeController@delete_scheme')->name('grading-certificate.marking-scheme.delete_scheme');

                    Route::any('/scheme-details-info/{id?}', 'MarkingSchemeController@schemeDetailsInfo')->name('grading-certificate.marking-scheme.scheme-details-info');
                    Route::any('/view/{id?}', 'MarkingSchemeController@view')->name('grading-certificate.marking-scheme.view');
                    Route::any('/create-rubric/{tran_gc_marking_scheme_id?}', 'MarkingSchemeController@create_rubric')->name('marking_scheme.create_rubric');
                    Route::any('/performance-indicator/{tran_gc_marking_scheme_id?}', 'MarkingSchemeController@rubric_performance_indicators')->name('marking_scheme.performance_indicators');
                    Route::any('/score-mapping/{tran_gc_marking_scheme_id?}', 'MarkingSchemeController@rubric_score_mapping')->name('marking_scheme.score_mapping');
                    Route::any('/review-save/{tran_gc_marking_scheme_id?}', 'MarkingSchemeController@rubric_review_save')->name('marking_scheme.review_save');
                    Route::any('/add-row', 'MarkingSchemeController@addIndicatorRow')->name('marking_scheme.add_indicator_row');
                    Route::any('/add-rubric-row', 'MarkingSchemeController@addPerformanceRow')->name('marking_scheme.add_performance_row');


                });

                Route::prefix('gradebook')->group(function () {
                    Route::any('/{type?}', 'GradeBookController@index')->name('grading-certificate.gradebook.index');
                    Route::get('/scheme-details-info/{header_id}/{course_id}', 'GradeBookController@schemeDetailsInfo')
                                ->where('header_id', '[0-9]+')  
                                ->name('grading-certificate.gradebook.scheme-details-info');
                });

                Route::prefix('result_publish')->group(function () {
                    Route::any('/', 'ResultPublishController@index')->name('grading-certificate.result_publish.index');
                    Route::post('/publish-all', 'ResultPublishController@publishAll')->name('grading-certificate.result_publish.publish_all');
                });

                Route::prefix('certificates')->group(function () {
                    Route::any('/index', 'CertificatesController@index')->name('grading-certificate.certificates.index');
                    Route::get('/scheme-details-info/{result_formate_header_id}/{course_id}', 'CertificatesController@schemeDetailsInfo')->name('grading-certificate.certificates.scheme-details-info');
                    Route::get('/scheme-info/{course_id}', 'CertificatesController@schemeInfo')->name('grading-certificate.certificates.scheme-info');
                    
                    Route::any('/getDepartmentbycentre','CertificatesController@getDepartmentbycentre')->name('ajax.getDepartmentbycentre');        
                    Route::any('/getUniversityprogramBydept','CertificatesController@getUniversityprogramBydept')->name('ajax.getUniversityprogramBydept');        
                    Route::any('/getProgramByTermAndUniversityProgram','CertificatesController@getProgramByTermAndUniversityProgram')->name('ajax.getProgramByTermAndUniversityProgram');        
                    Route::post('/certificate-change-status', 'CertificatesController@certificateChangeStatus')->name('certificate.change_status');
                
                    Route::prefix('template')->group(function () {
                        Route::any('/', 'CertificatesController@index')->name('grading-certificate.certificates.template');
                        Route::any('/program-create', 'CertificatesController@template_create')->name('grading-certificate.certificates.template.program_create');
                        Route::any('/details-info', 'CertificatesController@templateDetailsInfo')->name('grading-certificate.certificates.template-details-info');
                        Route::any('/settings/{template_id}', 'CertificatesController@settings')->name('grading-certificate.certificates.settings');
                        Route::any('/set-paramters/{template_id}', 'CertificatesController@set_parameters')->name('grading-certificate.certificates.set_parameters');
                        Route::any('/preview/{template_id}', 'CertificatesController@preview')->name('grading-certificate.certificates.preview');

                        Route::any('/course-create', 'CertificatesController@course_template_create')->name('grading-certificate.certificates.template.course_create');
                        Route::any('/course-set-paramters/{template_id}', 'CertificatesController@course_set_parameters')->name('grading-certificate.certificates.course_set_parameters');
                        Route::any('/course-preview/{template_id}', 'CertificatesController@course_preview')->name('grading-certificate.certificates.course_preview');

                        Route::get('/certificate-demo', 'CertificatesController@certificate_demo')->name('grading-certificate.certificates.certificate_demo');

                        Route::any('/delete/{id}', 'CertificatesController@template_delete')->name('certificate.template_delete');
                        Route::post('/change-status','CertificatesController@template_change_status')->name('certificate.template_change_status');

                    });

                    Route::prefix('program_certificate')->group(function () {
                        Route::any('/', 'CertificatesController@program_certificate')->name('grading-certificate.certificates.program_certificate');
                        Route::any('/generate_certificate', 'CertificatesController@generate_program_certificate')->name('grading-certificate.certificates.program_certificate.generate_program_certificate');
                        Route::any('/view_students/{university_program_id}', 'CertificatesController@view_program_students')->name('grading-certificate.certificates.program_certificate.view_students');
                        Route::any('/view_non_published_program_students', 'CertificatesController@view_non_published_program_students')->name('grading-certificate.certificates.program_certificate.view_non_published_program_students');
                        Route::any('/transcript/{program_student_id}', 'CertificatesController@transcript')->name('grading-certificate.certificates.program_certificate.transcript');
                        Route::any('/generate/{ind_student_certification_id}', 'CertificatesController@program_certificate_preview')->name('grading-certificate.certificates.program_certificate_preview');
                        Route::get('/get_certificate_template', 'CertificatesController@getProgramTemplate')->name('grading-certificate.get-program-certificate-template');
                    });

                    Route::prefix('course_certificate')->group(function () {
                        Route::any('/', 'CertificatesController@course_certificate')->name('grading-certificate.certificates.course_certificate');
                        Route::any('/generate_certificate', 'CertificatesController@generate_certificate')->name('grading-certificate.certificates.course_certificate.generate_certificate');
                        Route::any('/view_published_course_students', 'CertificatesController@view_non_published_course_students')->name('grading-certificate.certificates.course_certificate.view_published_course_students');
                        Route::get('/unpublish_view_students/{course_id}', 'CertificatesController@view_unpublish_course_students')->name('grading-certificate.certificates.course_certificate.unpublish_view_students');
                        Route::get('/publish_view_students/{course_id}', 'CertificatesController@view_publish_course_students')->name('grading-certificate.certificates.course_certificate.publish_view_students');
                        Route::any('/generate/{ind_student_certification_id}', 'CertificatesController@course_certificate_preview')->name('grading-certificate.certificates.course_certificate_preview');
                        Route::get('/get_certificate_template', 'CertificatesController@getCourseTemplate')->name('grading-certificate.get-course-certificate-template');
                        Route::post('/change_status', 'CertificatesController@coursecertificateChangeStatus')->name('certificate.course.change_status');
                    });

                });

                Route::prefix('marksheet')->group(function () {
                    Route::any('/', 'MarksheetController@index')->name('grading-certificate.marksheet.index');
                    Route::any('/new_marksheet', 'MarksheetController@new_marksheet')->name('grading-certificate.marksheet.new_marksheet');
                    Route::any('/backlog_marksheet', 'MarksheetController@new_marksheet')->name('grading-certificate.marksheet.backlog_new_marksheet');
                    Route::any('/generate_marksheet', 'MarksheetController@generate_marksheet')->name('grading-certificate.marksheet.generate_marksheet');
                    Route::any('/student_marksheet', 'MarksheetController@student_list_new_marksheet')->name('grading-certificate.marksheet.student_list_for_marksheet');
                    Route::any('/finalize_student_marksheet', 'MarksheetController@finalize_student_list_new_marksheet')->name('grading-certificate.marksheet.finalize_student_list_for_marksheet');
                    Route::post('/finalize-students/{university_program_id}/{program_id}', 'MarksheetController@finalize_selected_students')->name('grading-certificate.marksheet.finalize_selected_students');
                    Route::any('/student_marksheet_profile/{student_id}/{term_id}/{university_program_id}/{program_id}', 'MarksheetController@student_marksheet_profile')->name('grading-certificate.marksheet.student_marksheet_profile');
                    Route::any('/finalize_student_marksheet_profile/{student_id}/{term_id}/{university_program_id}/{program_id}', 'MarksheetController@finalize_student_marksheet_profile')->name('grading-certificate.marksheet.finalize_student_marksheet_profile');
                    Route::any('/marksheet_print/{student_id}/{term_id}/{university_program_id}/{program_id}','MarksheetController@marksheet_print')->name('student_marksheet_print.marksheet_print');
                    Route::any('/bulk_marksheet_print/{term_id}/{university_program_id}/{program_id}','MarksheetController@bulk_marksheet_print')->name('student_marksheet_print.bulk_marksheet_print');
                    Route::get('/grade_details', 'MarksheetController@grade_details')->name('grading-certificate.marksheet.grade_details');
                });

                Route::any('/datatable', 'DatatableController@index')->name('grading-certificate.datatable');

            });

            Route::prefix('curriculum-certificates')->group(function () {
                    Route::any('/index', 'CurriculumCertificatesController@index')->name('curriculum-certificate.certificates.index');
                    Route::get('/scheme-details-info/{result_formate_header_id}/{course_id}', 'CurriculumCertificatesController@schemeDetailsInfo')->name('curriculum-certificate.certificates.scheme-details-info');
                    Route::get('/scheme-info/{course_id}', 'CurriculumCertificatesController@schemeInfo')->name('curriculum-certificate.certificates.scheme-info');
                    
                    Route::post('/certificate-change-status', 'CurriculumCertificatesController@certificateChangeStatus')->name('curriculum-certificate.change_status');
                
                    Route::prefix('template')->group(function () {
                        Route::any('/', 'CurriculumCertificatesController@index')->name('curriculum-certificate.certificates.template');
                        Route::any('/program-create', 'CurriculumCertificatesController@template_create')->name('curriculum-certificate.certificates.template.program_create');
                        Route::any('/details-info', 'CurriculumCertificatesController@templateDetailsInfo')->name('curriculum-certificate.certificates.template-details-info');
                        Route::any('/settings/{template_id}', 'CurriculumCertificatesController@settings')->name('curriculum-certificate.certificates.settings');
                        Route::any('/set-paramters/{template_id}', 'CurriculumCertificatesController@set_parameters')->name('curriculum-certificate.certificates.set_parameters');
                        Route::any('/preview/{template_id}', 'CurriculumCertificatesController@preview')->name('curriculum-certificate.certificates.preview');

                        Route::any('/course-create', 'CurriculumCertificatesController@course_template_create')->name('curriculum-certificate.certificates.template.course_create');
                        Route::any('/course-set-paramters/{template_id}', 'CurriculumCertificatesController@course_set_parameters')->name('curriculum-certificate.certificates.course_set_parameters');
                        Route::any('/course-preview/{template_id}', 'CurriculumCertificatesController@course_preview')->name('curriculum-certificate.certificates.course_preview');

                        Route::get('/certificate-demo', 'CurriculumCertificatesController@certificate_demo')->name('curriculum-certificate.certificates.certificate_demo');

                        Route::any('/delete/{id}', 'CurriculumCertificatesController@template_delete')->name('curriculum-certificate.template_delete');
                        Route::post('/change-status','CurriculumCertificatesController@template_change_status')->name('curriculum-certificate.template_change_status');

                    });

                    Route::prefix('program_certificate')->group(function () {
                        Route::any('/', 'CertificatesController@program_certificate')->name('grading-certificate.certificates.program_certificate');
                        Route::any('/generate_certificate', 'CertificatesController@generate_program_certificate')->name('grading-certificate.certificates.program_certificate.generate_program_certificate');
                        Route::any('/view_students/{university_program_id}', 'CertificatesController@view_program_students')->name('grading-certificate.certificates.program_certificate.view_students');
                        Route::any('/view_non_published_program_students', 'CertificatesController@view_non_published_program_students')->name('grading-certificate.certificates.program_certificate.view_non_published_program_students');
                        Route::any('/transcript/{program_student_id}', 'CertificatesController@transcript')->name('grading-certificate.certificates.program_certificate.transcript');
                        Route::any('/generate/{ind_student_certification_id}', 'CertificatesController@program_certificate_preview')->name('grading-certificate.certificates.program_certificate_preview');
                        Route::get('/get_certificate_template', 'CertificatesController@getProgramTemplate')->name('grading-certificate.get-program-certificate-template');
                    });

                    Route::prefix('course_certificate')->group(function () {
                        Route::any('/', 'CertificatesController@course_certificate')->name('grading-certificate.certificates.course_certificate');
                        Route::any('/generate_certificate', 'CertificatesController@generate_certificate')->name('grading-certificate.certificates.course_certificate.generate_certificate');
                        Route::any('/view_published_course_students', 'CertificatesController@view_non_published_course_students')->name('grading-certificate.certificates.course_certificate.view_published_course_students');
                        Route::get('/unpublish_view_students/{course_id}', 'CertificatesController@view_unpublish_course_students')->name('grading-certificate.certificates.course_certificate.unpublish_view_students');
                        Route::get('/publish_view_students/{course_id}', 'CertificatesController@view_publish_course_students')->name('grading-certificate.certificates.course_certificate.publish_view_students');
                        Route::any('/generate/{ind_student_certification_id}', 'CertificatesController@course_certificate_preview')->name('grading-certificate.certificates.course_certificate_preview');
                        Route::get('/get_certificate_template', 'CertificatesController@getCourseTemplate')->name('grading-certificate.get-course-certificate-template');
                        Route::post('/change_status', 'CertificatesController@coursecertificateChangeStatus')->name('certificate.course.change_status');
                    });

                });


            // ================== Application Course For Student Panel ================


            Route::get('/application_course','ApplyCourseController@index')->name('application_course.index');
            Route::get('/application_course/courselist','ApplyCourseController@courselist')->name('application_course.courselist');


            Route::any('/chat/user/chatBlockUser','\App\Chatify\Http\Controllers\MessagesController@block_user')->name('chat.block_user');

            Route::any('/chat/user/updateBlockUser/{blocked_user_id}','\App\Chatify\Http\Controllers\MessagesController@update_block_user')->name('chat.update_block_user');

            Route::any('/chat/user/updateBlockUserUnblock/{blocked_user_id}','\App\Chatify\Http\Controllers\MessagesController@unblock_user')->name('chat.unblock_user');

        });


        Route::any('/privacy','PrivacyController@privacy_policy')->name('privacy');
        Route::any('/terms-of-use','PrivacyController@terms_of_use')->name('terms_of_use');
        Route::any('/about_us','PrivacyController@about_us')->name('about_us');



        Route::any('/autoAssignActiveCourse/{term_id}','TermsController@autoAssignActiveCourse')->name('terms.autoAssignActiveCourse');

        //Route::any('/aisPasswordChange','StudentPasswordChangeController@aisPasswordChange')->name('aisPasswordChange');



        Route::any('aisPasswordChange','StudentController@aisPasswordChange')->name('student.aisPasswordChange');

        /* ================== semester subject application ========================= */
        Route::prefix('semester_subject_application')->group(function () {
            Route::any('/','SemesterSubjectApplicationController@index')->name('semester_subject_application.index');
            Route::any('/show','SemesterSubjectApplicationController@show')->name('semester_subject_application.show');
            Route::any('/view-application/{user_id}','SemesterSubjectApplicationController@view_application')->name('semester_subject_application.view_application');
            Route::any('/application-approve/{id}', 'SemesterSubjectApplicationController@approve')->name('semester_subject_application.application.approve');
            Route::any('/application-reject/{id}', 'SemesterSubjectApplicationController@reject')->name('semester_subject_application.application.reject');
            Route::post('/bulk-approve', 'SemesterSubjectApplicationController@bulkApprove')->name('semester_subject_application.bulk_approve');
            Route::post('/semester-subject-application/assign-to-course', 'SemesterSubjectApplicationController@assignToCourse')->name('semester_subject_application.assign_to_course');
        });


});

Route::any('/paper_view/{assign_exam_student_id}','EmailSolutionViewController@index')->name('emailsolutionview.paper_view');

Route::any('/user_check/{exam_id}','EmailSolutionViewController@user_check')->name('emailsolutionview.user_check');

Route::any('/user_check_submit/{exam_id}','EmailSolutionViewController@user_check_submit')->name('emailsolutionview.user_check_submit');

Route::any('/showMailView/{exam_id}','ExamSetupController@showMailView')->name('emailsolutionview.showMailView');


/*==== Discussion Forum ===*/
Route::prefix('forum')->group(function (){
    Route::any('/','DiscussionController@index')->name('discussion_forum.index');
    Route::any('/comment/{id}','DiscussionController@commentpage')->name('discussion_forum.commentpage');
    Route::any('/discussion/post/{id}', 'DiscussionController@showPostForm')->name('discussion_forum.post_comment');
    Route::any('/discussion/create', 'DiscussionController@create')->name('discussion_forum.create');
    Route::any('/discussion/edit/{id}', 'DiscussionController@edit')->name('discussion_forum.edit');
    Route::any('/discussion/comment/edit/{id}', 'DiscussionController@editComment')->name('discussion_forum.editComment');
    Route::any('/discussion/reply', 'DiscussionController@reply')->name('discussion_forum.reply');
    Route::any('/discussion/rename', 'DiscussionController@rename_title')->name('discussion_forum.rename');
    Route::any('/discussion/comment', 'DiscussionController@storeComment')->name('discussion_forum.comment');
    Route::any('/discussion/replyComment', 'DiscussionController@replyComment')->name('discussion_forum.replyComment');
    Route::any('/discussion/editComment', 'DiscussionController@editCommentPage')->name('discussion_forum.editCommentPage');
    Route::any('/discussion/forum/like', 'DiscussionController@likePost')->name('discussion_forum.like');
    Route::any('/discussion/forum/like-post', 'DiscussionController@likePostCommentPage')->name('discussion_forum.like_commentpage');
    Route::any('/discussion/forum/follow', 'DiscussionController@followPost')->name('discussion_forum.follow');
    Route::any('/discussion/pin-comment', 'DiscussionController@pinComment')->name('discussion_forum.pin_comment');
    Route::any('/discussion/forum/delete', 'DiscussionController@deletePost')->name('discussion_forum.delete');
    Route::post('/discussion/forum/comment/like', 'DiscussionController@likeComment')->name('discussion_forum.likeComment');
    Route::post('/discussion/comment/delete', 'DiscussionController@deleteComment')->name('discussion_forum.deleteComment');
});

/*==== Ip Logs ===*/
Route::prefix('iplog')->group(function (){
    Route::any('/','IpLogController@index')->name('ip_logs.index');
    
});

/*==== Exam Enrollment ===*/
Route::prefix('exam-enrollment')->group(function () {
    Route::any('/', 'ExamEnrollmentController@index')->name('exam-enrollment.index');
    Route::get('/student-details/{student_id}/{examination_schedule_id}', 'ExamEnrollmentController@student_details')->name('exam-enrollment.student_details');
    Route::any('/payment/{student_id}/{examination_schedule_id}', 'ExamEnrollmentController@payment')->name('exam-enrollment.payment');
    Route::any('/pay-now/{student_id}/{examination_schedule_id}', 'ExamEnrollmentController@pay_now')->name('exam-enrollment.pay_now');
    Route::post('/submit',  'ExamEnrollmentController@submitSelectedCourses')->name('exam-enrollment.submit');
    Route::any('/bulk-approve', 'ExamEnrollmentController@bulkApprove')->name('exam-enrollment.bulk-approve');
    Route::any('/approve', 'ExamEnrollmentController@approve')->name('exam-enrollment.approve');
    Route::any('/reject-form', 'ExamEnrollmentController@rejectForm')->name('exam-enrollment.reject-form');
    Route::any('/reject', 'ExamEnrollmentController@reject')->name('exam-enrollment.reject');
    Route::any('/bulk-alert', 'ExamEnrollmentController@bulkAlert')->name('exam-enrollment.bulk-alert');
    Route::any('/alert', 'ExamEnrollmentController@alert')->name('exam-enrollment.alert');
    Route::any('/delete/{id}','ExamEnrollmentController@delete')->name('exam-enrollment.delete');
    Route::get('/after-approval-info/{student_id}/{examination_schedule_id}', 'ExamEnrollmentController@afterApprovalInfo')->name('exam-enrollment.after-approval-info');
});

Route::prefix('backlog-exam-enrollment')->group(function () {
    Route::any('/', 'BacklogExamEnrollmentController@index')->name('backlog-exam-enrollment.index');
    Route::get('/student-details/{student_id}/{examination_schedule_id}/{schedule_application_id}', 'BacklogExamEnrollmentController@student_details')->name('backlog-exam-enrollment.student_details');
    Route::any('/payment/{student_id}/{examination_schedule_id}', 'BacklogExamEnrollmentController@payment')->name('backlog-exam-enrollment.payment');
    Route::any('/pay-now/{schedule_application_id}', 'BacklogExamEnrollmentController@pay_now')->name('backlog-exam-enrollment.pay_now');
    Route::post('/submit/{schedule_application_id}',  'BacklogExamEnrollmentController@submitSelectedCourses')->name('backlog-exam-enrollment.submit');
    Route::any('/bulk-approve', 'BacklogExamEnrollmentController@bulkApprove')->name('backlog-exam-enrollment.bulk-approve');
    Route::any('/approve', 'BacklogExamEnrollmentController@approve')->name('backlog-exam-enrollment.approve');
    Route::any('/reject-form', 'BacklogExamEnrollmentController@rejectForm')->name('backlog-exam-enrollment.reject-form');
    Route::any('/reject', 'BacklogExamEnrollmentController@reject')->name('backlog-exam-enrollment.reject');
    Route::any('/bulk-alert', 'BacklogExamEnrollmentController@bulkAlert')->name('backlog-exam-enrollment.bulk-alert');
    Route::any('/alert', 'BacklogExamEnrollmentController@alert')->name('backlog-exam-enrollment.alert');
    Route::any('/delete/{id}','BacklogExamEnrollmentController@delete')->name('backlog-exam-enrollment.delete');
    Route::get('/after-approval-info/{student_id}/{examination_schedule_id}', 'BacklogExamEnrollmentController@afterApprovalInfo')->name('backlog-exam-enrollment.after-approval-info');
});

Route::prefix('paper-review')->group(function (){
    Route::any('/','PaperReviewController@index')->name('paper_review.index');
    // Route::any('/create','TermsController@create')->name('terms.create');
    // Route::any('/update/{id}','TermsController@update')->name('terms.update');
    // Route::post('/delete/{id}','TermsController@delete')->name('terms.delete');
    // Route::post('/change-status','TermsController@change_status')->name('terms.change_status');
    // Route::post('/change-admission','TermsController@change_admission')->name('terms.change_admission');
    // Route::any('/create-active-course/{term_id}','TermsController@createTermActiveCourse')->name('terms.createTermActiveCourse');
});

/*==== Review Exam Enrollment ===*/
Route::prefix('review-exam-enrollment')->group(function () {
    Route::any('/', 'ExamReviewEnrollmentController@index')->name('review-exam-enrollment.index');
    Route::get('/student-details/{student_id}/{examination_schedule_review_id}', 'ExamReviewEnrollmentController@student_details')->name('review-exam-enrollment.student_details');
    Route::any('/payment/{student_id}/{examination_schedule_review_id}', 'ExamReviewEnrollmentController@payment')->name('review-exam-enrollment.payment');
    Route::any('/pay-now/{student_id}/{examination_schedule_review_id}', 'ExamReviewEnrollmentController@pay_now')->name('review-exam-enrollment.pay_now');
    Route::post('/submit',  'ExamReviewEnrollmentController@submitSelectedCourses')->name('review-exam-enrollment.submit');
    Route::any('/bulk-approve', 'ExamReviewEnrollmentController@bulkApprove')->name('review-exam-enrollment.bulk-approve');
    Route::any('/approve', 'ExamReviewEnrollmentController@approve')->name('review-exam-enrollment.approve');
    Route::any('/reject-form', 'ExamReviewEnrollmentController@rejectForm')->name('review-exam-enrollment.reject-form');
    Route::any('/reject', 'ExamReviewEnrollmentController@reject')->name('review-exam-enrollment.reject');
    Route::any('/delete/{id}','ExamReviewEnrollmentController@delete')->name('review-exam-enrollment.delete');
    Route::get('/after-approval-info/{student_id}/{examination_schedule_review_id}', 'ExamReviewEnrollmentController@afterApprovalInfo')->name('review-exam-enrollment.after-approval-info');
});


/*==== Start Answer Sheet Upload ===*/
Route::prefix('answer_sheet')->group(function () {
    Route::any('/answersheet_login/{exam_id}', 'AnswerSheetUploadController@answersheet_login')->name('answer_sheet.login');
    Route::any('/answersheet_view/{assign_exam_student_id}','AnswerSheetUploadController@answersheet_view')->name('answer_sheet.answersheet_view');
    Route::any('/getResultViewRow', 'AnswerSheetUploadController@getResultViewRow')->name('answer_sheet.answersheetGetResultViewRow');
    Route::post('/answer-sheet-timer-save/{assign_exam_student_id}', 'AnswerSheetUploadController@answerSheetTimerSave')->name('answer_sheet.answerSheetTimerSave');


    Route::any('/answersheet_final_view/{assign_exam_student_id}','AnswerSheetUploadController@answersheet_final_view')->name('answer_sheet.answersheet_final_view');

    Route::any('/answersheet_final_submit','AnswerSheetUploadController@answersheet_final_submit')->name('answer_sheet.answersheet_final_submit');

    Route::any('/process_image_to_pdf','AnswerSheetUploadController@process_image_to_pdf')->name('answer_sheet.process_image_to_pdf');

});

Route::prefix('answer_sheet')->group(function () {
    Route::any('/login_answer-sheet/{exam_id}', 'AnswerSheetUploadAdminController@answersheet_login')->name('admin.answer_sheet.login');
    Route::any('/answersheet_view_admin/{assign_exam_student_id}','AnswerSheetUploadAdminController@answersheet_view')->name('admin.answer_sheet.answersheet_view');
    Route::any('/getResultViewRow_admin', 'AnswerSheetUploadAdminController@getResultViewRow')->name('admin.answer_sheet.answersheetGetResultViewRow');
    Route::post('/admin_answer_sheet_timer_save/{assign_exam_student_id}', 'AnswerSheetUploadAdminController@answerSheetTimerSave')->name('admin.answer_sheet.answerSheetTimerSave');


    Route::any('/answer_sheet_final_view/{assign_exam_student_id}','AnswerSheetUploadAdminController@answersheet_final_view')->name('admin.answer_sheet.answersheet_final_view');

    Route::any('/answer_sheet_final_submit','AnswerSheetUploadAdminController@answersheet_final_submit')->name('admin.answer_sheet.answersheet_final_submit');

    Route::any('/process-image-To-pdf_','AnswerSheetUploadAdminController@process_image_to_pdf')->name('admin.answer_sheet.process_image_to_pdf');
    Route::any('/answer_sheet_paper_admin/{assign_exam_student_id}','AnswerSheetUploadAdminController@answersheet_paper')->name('admin.answer_sheet.answersheet_paper');


});
Route::any('/live-exam-view-admin','AdminLiveExamController@indexLiveExam')->name('examination.index.live.exam');
Route::get('check-individual-paper-live/{exam_type}/{id}/{slot_invigilator_id}','StudentSummaryInvigilatorAdminController@checkIndividualPaper')->name('checkIndividualPaper.live');
Route::post('send-exam-link/{student_id}/{examination_id}', 'StudentSummaryInvigilatorAdminController@sendExamLink')->name('sendExamLink.live');
Route::post('/reset-answer-upload/{assign_exam_student_id}', 'StudentSummaryInvigilatorAdminController@resetAnswerUpload')->name('reset_answer_upload.live');
Route::get('exam/upload/verify/{token}', 'StudentSummaryInvigilatorAdminController@verifyExamUpload')->name('exam.upload.verify');
Route::post('exam/upload/submit', 'StudentSummaryInvigilatorAdminController@submitExamUpload')->name('exam.upload.submit');
Route::any('update-escalation-status-live','StudentSummaryInvigilatorAdminController@updateEscalationStatus')->name('update_escalation_status.live');
Route::get('check-bulk-papers-live/{exam_type}/{id}','StudentSummaryInvigilatorAdminController@checkBulkPapers')->name('checkBulkPapers.live');
Route::get('check-edit-bulk-papers-live/{exam_type}/{id}','StudentSummaryInvigilatorAdminController@checkEditBulkPapers')->name('checkEditBulkPapers.live');
Route::post('save-bulk-papers-live/{exam_type}/{id}','StudentSummaryInvigilatorAdminController@saveBulkPapers')->name('saveBulkPapers.live');
Route::post('/photo-verification-status-live', 'StudentSummaryInvigilatorAdminController@change_photo_verification_status')->name('change_photo_verification_status.live');
Route::post('/live-streaming-status-live', 'StudentSummaryInvigilatorAdminController@change_live_streaming_status')->name('change_live_streaming_status.live');
Route::any('/reupload_answersheet_approve_live/{assign_exam_student_id}','StudentSummaryInvigilatorAdminController@change_status')->name('admin_answer_sheet.reupload_answersheet_approve.live');
Route::get('/student_summary_live/{id}','AdminLiveExamController@studentSummary')->name('examination.student_summary.live');
Route::get('/student_summary_from_mytask_live/{id}','AdminLiveExamController@studentSummary_from_mytask')->name('examination.student_summary_from_mytask.live');
Route::get('/confirm-paper-checked-live/{id}','AdminLiveExamController@confirm_paper_checked')->name('examination.confirm_paper_checked.live');
Route::post('/result-process-live/{id}/{elp_schedule_id?}','AdminLiveExamController@result_process')->name('examination.result_process.live');

Route::get('admin-check-individual-paper/{exam_type}/{id}/{elps_id?}','StudentSummaryController@checkIndividualPaper')->name('admin.checkIndividualPaper');
Route::get('admin-check-bulk-papers/{exam_type}/{id}','StudentSummaryController@checkBulkPapers')->name('admin.checkBulkPapers');
Route::get('admin-check-edit-bulk-papers/{exam_type}/{id}','StudentSummaryController@checkEditBulkPapers')->name('admin.checkEditBulkPapers');
Route::get('/admin-marks-edit/{student_id?}', 'StudentSummaryController@marksEdit')->name('admin.marks_edit');
Route::any('/admin-save-marks-edit','StudentSummaryController@save_marks_edit')->name('admin.examination.save_marks_edit');
Route::any('save-bulk-papers/{exam_type}/{id}','StudentSummaryController@saveBulkPapers')->name('admin.saveBulkPapers');
Route::any('/admin-publish-result','StudentSummaryController@publishResult')->name('admin.assignments.publish_result');


Route::any('/admin-evaluation-marking/{id}','StudentSummaryController@evaluation_marking')->name('admin.examination.evaluation_marking');
Route::any('/admin-save-evaluation','StudentSummaryController@save_evaluation')->name('admin.examination.save_evaluation');
Route::any('/admin-upload-evaluation-annotation','StudentSummaryController@upload_annotation')->name('admin.examination.upload_annotation');

Route::any('/student_summary/{id}','StudentSummaryController@studentSummary')->name('admin.assignments.student_summary');
Route::get('admin/assessment/{id}','StudentSummaryController@assessment')->name('admin.assessment');
Route::get('/admin_student_summary_list/{id}','StudentSummaryController@studentSummarylist')->name('admin.assignments.student_summary_list');


Route::prefix('live-exam')->group(function (){
    Route::any('/today', 'LiveExamController@today')->name('live_exam.today');
    Route::any('/upcoming', 'LiveExamController@upcoming')->name('live_exam.upcoming');
    Route::any('/expired', 'LiveExamController@expired')->name('live_exam.expired');
    Route::any('/attendence_exam/{examination_id}', 'LiveExamController@attendence_exam')->name('live_exam.attendence_exam');
    Route::any('/exam-details/{examination_id}', 'LiveExamController@exam_details')->name('live_exam.exam_details');
    Route::any('/create-zoom-meeting-admin', 'AdminLiveExamController@createZoomMeeting')->name('admin.create.zoom.meeting');
    Route::get('/check-zoom-meeting-admin', 'AdminLiveExamController@checkZoomMeeting')->name('admin.check.zoom.meeting');
    Route::any('/exam/meeting-details/invigilator/admin', 'AdminLiveExamController@getExamMeetingDetailsByInvigilator')->name('admin.myexams.meet.invigilator.get');
    Route::get('/zoom-meeting-admin', 'AdminLiveExamController@showMeeting')->name('admin.myclass.showMeeting');
    Route::get('/clear-zoom-session-admin', 'AdminLiveExamController@clearZoomSession')->name('admin.myclass.zoom.session');
});
/*==== End Answer Sheet Upload ===*/

Route::any('/exam_infornation_side','AdminLiveExamController@exam_information')->name('examination.exam_information');

Route::prefix('sell-program')->group(function () {
    Route::post('/add', 'SellProgramController@addProgramToTerm')->name('sell_program.add');
    Route::get('/{term_id}', 'SellProgramController@index')->name('sell_program.index');
    Route::post('/save-details/{term_sell_program_id}', 'SellProgramController@saveProgramDetails')->name('sell_program.save_details');
    Route::get('/program-details/{term_sell_program_id}', 'SellProgramController@programDetails')->name('universityprogram.details');
    Route::post('/unassign', 'SellProgramController@unassignProgram')->name('sell_program.unassign');
});

Route::prefix('mentorship-diary')->group(function () {
    Route::prefix('mentors')->group(function () {
        Route::any('/','MentorController@index')->name('mentors.index');
        Route::any('/add-mentor','MentorController@mentor_add')->name('mentors.mentor_add');
        Route::any('/assign-mentor','MentorController@assign_mentor')->name('mentors.assign_mentor');
        Route::any('/students/{mentor_id}','MentorController@students')->name('mentors.students');
        Route::any('/add-student/{mentor_id}','MentorController@student_add')->name('mentors.student_add');
        Route::any('/assign-student/{mentor_id}','MentorController@assign_student')->name('mentors.assign_student');
        Route::any('/mentee-details/{student_id}','MentorController@student_details')->name('mentors.student_details');
        Route::any('/change-mentor/{mentor_id}/{student_id}','MentorController@change_mentor')->name('mentors.change_mentor');
        Route::any('/delete-mentor/{id}','MentorController@delete')->name('mentors.delete');
        Route::any('/add_mentor/{id}','MentorController@add_mentor')->name('mentors.add_mentor');
    });
 
    Route::prefix('change-mentor-request')->group(function () {
        Route::any('/','MentorController@changeMentorRequest')->name('mentors.change_mentor_request');
        Route::any('/review-student-list','MentorController@reviewStudentListAjax')->name('mentors.reviewStudentListAjax');
        Route::any('/pending-student-list','MentorController@pendingStudentRequestAjax')->name('mentors.pendingStudentRequestAjax');
        Route::any('/change-mentor/{mentor_id}/{student_id}','MentorController@change_mentor_with_reason')->name('mentors.change_mentor_with_reason');
    });
});
Route::prefix('term-calendar')->group(function (){
    Route::any('/','TermCalenderController@index')->name('term-calender.index');
    Route::any('/create','TermCalenderController@create')->name('term-calender.create');
    Route::any('/store','TermCalenderController@store')->name('term-calender.store');
    Route::any('/delete/{id}','TermCalenderController@deleteTermCalendar')->name('term-calender.deleteTermCalendar');

    
});
Route::any('institute-lead','InstituteLeadController@index')->name('institute-lead.index');
