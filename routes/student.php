<?php


use App\FaqStudent;
use App\FaqInstructor;
use App\User;
use App\Setting;
use App\CourseClass;
use App\Course;

Route::middleware(['is_active', 'auth'])->group(function () {
    // Route::get('/assigned-exam', 'StudentExaminationController@index')->name('myexams.show');
    Route::get('/assigned-course', 'StudentExaminationController@courses')->name('mycourse.list');
    Route::get('/course-view/{id}', 'StudentExaminationController@view_course')->name('mycourse.show');
    Route::get('/course-grid','StudentExaminationController@show_grid')->name('mycourse.show_grid');
    Route::any('course-content/{content_session_id}','StudentExaminationController@view_course_content')->name('mycourse.view_course_content');
    
    Route::post('/save-answer', 'StudentExaminationController@save_answer')->name('myexams.saveanswer');
    Route::post('/pause-exam', 'StudentExaminationController@pause_exam')->name('myexams.pauseexam');
    Route::post('/mark-review', 'StudentExaminationController@mark_review')->name('myexams.markreview');
    Route::post('/upload-answer-file', 'StudentExaminationController@save_answer_file')->name('myexams.upload_answer_file');
    Route::get('/end-exam', 'StudentExaminationController@end_exam')->name('myexams.end');
    


Route::group(['namespace' => 'Student', 'prefix' => 'student'], function()
{

    Route::any('/pre-processing-exam/{slug}/{id}', 'StudentExaminationController@pre_processing_exam')->name('myexams.preprocessing');

    Route::get('/exam-instruction', 'StudentExaminationController@instruction')->name('myexams.instruction');

    Route::get('/exam-result/{id}', 'StudentExaminationController@exam_result')->name('myexams.result');

    Route::any('/view-exam-paper/{id}', 'StudentExaminationController@view_exam_paper')->name('myexams.view_exam_paper');

    Route::get('/print-view-exam-paper', 'StudentExaminationController@print_view_exam_paper')->name('myexams.print_view_exam_paper');

    Route::get('/attandance','AttandanceController@attandance')->name('student.attandance');

    Route::post('/processing-exam', 'StudentExaminationController@processing_exam')->name('myexams.processing');



    Route::any('/resume-exam/{slug}/{id}', 'StudentExaminationController@resume_exam')->name('myexams.resume_exam');
    Route::any('/start-exam', 'StudentExaminationController@start_exam')->name('myexams.start');
    
    

      
    Route::prefix('announcement')->group(function (){
        Route::any('/','AnnouncementsContoller@index')->name('student.announcement.index');
        Route::any('/view/{id}','AnnouncementsContoller@view')->name('student.announcement.view');
        Route::any('/download-file/{id}','AnnouncementsContoller@download_file')->name('student.announcement.download');
    });

    Route::prefix('reports')->group(function (){
        Route::any('/exam','ReportsContoller@exam_report')->name('student.reports.exam');
        Route::any('/course','ReportsContoller@course_report')->name('student.reports.course');
        Route::any('/exam-leaderboard','ReportsContoller@exam_leaderboard_report')->name('student.reports.exam_leaderboard');
        Route::any('/term','ReportsContoller@term_report')->name('student.reports.term');
        Route::any('/attendance','ReportsContoller@attendance_report')->name('student.reports.attendance');
    });


      Route::prefix('course')->group(function (){

        Route::any('/','CourseController@index')->name('student.course.index');
        Route::prefix('contents')->group(function (){
            Route::any('/{id}','CourseContentController@content')->name('student.course.content')->where('id', '[0-9]+');
            Route::any('view/{id}/{content_session_id}','CourseContentController@view_content')->name('student.course.view_content');
        });

        Route::prefix('pages')->group(function (){
            Route::any('/{id}','CourseController@page')->name('student.course.page')->where('id', '[0-9]+');
            Route::any('/viewpage/{id}/{course_id}','CourseController@viewpage')->name('student.pages.viewpage');
        });

        Route::prefix('announcement')->group(function (){
            Route::any('/{id}','CourseAnnouncementController@index')->name('student.course.announcement')->where('id', '[0-9]+');
        });
      });

      Route::any('/examination','StudentExaminationController@index')->name('myexams.show');

      

     

      //Route::get('/examination','ExaminationContoller@index')->name('student.examination.index');

      Route::get('/holiday','HolidayContoller@index')->name('student.holiday.index');

    Route::prefix('routine')->group(function (){
        Route::any('/', 'RoutineContoller@index')->name('student.routine.index');
        Route::any('/fetch-events', 'RoutineContoller@fetch_events')->name('student.routine.fetch_events');
        Route::any('/join-online-class/{routine_id}', 'RoutineContoller@join_online_class')->name('student.routine.join_online_class');
    });



    /*//////////////////// Poll //////////////////////*/
        Route::prefix('studentpoll')->group(function (){
            Route::any('/showpoll1', 'PollController@showpoll_1')->name('studentpoll.showpoll1');
            Route::any('/showpoll2', 'PollController@showpoll_2')->name('studentpoll.showpoll2');

        });
    /*//////////////////// Poll //////////////////////*/



});


});