<?php

use App\FaqStudent;
use App\FaqInstructor;
use App\User;
use App\Setting;
use App\CourseClass;
use App\Course;


Route::group(['namespace' => 'Teacher', 'prefix' => 'teacher'], function()
{


	/* Question Bank */

	Route::prefix('question')->group(function (){

	Route::get('/','QuestionController@index')->name('teacher.question.index');

	Route::get('/getAjax','QuestionController@getAjax')->name('teacher.question.getAjax');

	Route::any('/create/','QuestionController@create')->name('teacher.question.create');

	Route::any('/store','QuestionController@store')->name('teacher.question.store');

	Route::any('/previous_contain','QuestionController@previousContain')->name('teacher.question.previous_contain');

	Route::any('/containAjax','QuestionController@containAjax')->name('teacher.question.containAjax');



	Route::any('/edit/{id}','QuestionController@edit')->name('teacher.question.edit');

	Route::any('/move/{id}','QuestionController@move')->name('teacher.question.move');

	Route::any('/updatestore/{id}','QuestionController@updatestore')->name('teacher.question.updatestore');





	Route::any('/export','QuestionController@export')->name('teacher.question.export');

	Route::any('/delete/{id}','QuestionController@delete')->name('teacher.question.delete');
	});


	Route::any('/attandance/{routine_id}','AttandanceController@attandance')->name('teacher.attandance');

	Route::get('/announcement','AnnouncementsContoller@index')->name('teacher.announcement.index');

	/* Course Management */
	Route::prefix('course-mgt')->group(function (){
		Route::any('/','CourseController@index')->name('teacher.course.index');
		Route::any('/create','CourseController@create')->name('teacher.course.create');
		Route::post('/store','CourseController@store')->name('teacher.course.store');
		Route::any('/settings/{id}','CourseController@edit')->name('teacher.course.edit');

		Route::prefix('contents')->group(function (){
				Route::any('/{id}','CourseController@content')->name('teacher.course.content')->where('id', '[0-9]+');
				Route::any('/structure/{id}/{sid?}','CourseController@content_structure')->name('teacher.course.content_structure');
				Route::any('/data/{id}/{sid}/{cid?}','CourseController@content_data')->name('teacher.course.content_data');
				Route::any('view/{id}/{content_session_id}','CourseController@view_content')->name('teacher.course.view_content');
		});

		// Route::prefix('students')->group(function (){
		// 		Route::any('/{id}','CourseController@student')->name('teacher.course.student')->where('id', '[0-9]+');
		// 		Route::any('/{id}/section/{sid}','CourseController@section_student')->name('teacher.course.section_student');
		// });


	    Route::prefix('students')->group(function (){
	        Route::any('/{id}','CourseController@student')->name('teacher.course.student')->where('id', '[0-9]+');
	        Route::any('/{id}/assign-student/{sid}','CourseController@assign_students_by_section')->name('teacher.course.assign_students_by_section');
	        Route::any('/{id}/remove-student/{sid}','CourseController@remove_students_by_section')->name('teacher.course.remove_students_by_section');
	        Route::any('/{id}/section/{sid}','CourseController@section_student')->name('teacher.course.section_student');
	    });


		Route::prefix('pages')->group(function (){
				Route::any('/{id}','CourseController@page')->name('teacher.course.page')->where('id', '[0-9]+');
				Route::any('/create/{id}','CourseController@create_page')->name('teacher.course.create_page');
				Route::any('/update/{id}/{pid}','CourseController@update_page')->name('teacher.course.update_page');
				Route::any('/delete/{id}/{pid}','CourseController@delete_page')->name('teacher.course.delete_page');
				Route::post('/change-status','CourseController@page_change_status')->name('teacher.course.page_change_status');
		});

		Route::prefix('announcement')->group(function (){
				Route::any('/{id}','CourseAnnouncementController@index')->name('teacher.course.announcement')->where('id', '[0-9]+');
				Route::any('/create/{id}','CourseAnnouncementController@create_page')->name('teacher.course.create_page1');
				Route::any('/update/{id}/{pid}','CourseAnnouncementController@update_page')->name('teacher.course.update_page2');
				Route::any('/delete/{id}/{pid}','CourseAnnouncementController@delete_page')->name('teacher.course.delete_page3');
				Route::post('/change-status','CourseAnnouncementController@page_change_status')->name('teacher.course.page_change_status4');
		});




		
		Route::prefix('sections')->group(function (){
				Route::any('/{id}','CourseController@section')->name('teacher.course.section');
				Route::any('/create/{id}','CourseController@create_section')->name('teacher.course.create_section');
		});
		
		Route::post('/update/{id}','CourseController@update')->name('teacher.course.update');
		Route::any('/destroy/{id}','CourseController@destroy')->name('teacher.course.destroy');
		Route::post('/change-status','CourseController@change_status')->name('teacher.course.change_status');
		Route::get('/get-courses/{term_id}','CourseController@getcoursesbyterm')->name('teacher.coursesbyterm');
	});

	Route::get('/examination','ExaminationContoller@index')->name('teacher.examination.index');

	Route::get('/student_summary/{id}','ExaminationContoller@studentSummary')->name('teacher.examination.student_summary');

	Route::get('/holiday','HolidayContoller@index')->name('teacher.holiday.index');

	Route::get('/routine','RoutineContoller@index')->name('teacher.routine.index');

	Route::get('/reports','ReportsContoller@index')->name('teacher.reports.index');

});

    Route::get('teacher/dashboard', 'TeacherController@index')->name('teacher.dashboard');
    Route::any('teacher/getExamAjax', 'TeacherController@getExamAjax')->name('teacher.getExamAjax');
    Route::post('teacher/search-papers','TeacherController@search_papers')->name('teacher.searchpapers');
    Route::get('teacher/assessment/{id}','TeacherController@assessment')->name('teacher.assessment');
    Route::any('teacher/assessment/add_feedback/{assign_exam_teacher_student_id}/{id}','TeacherController@addFeedback')->name('teacher.add_feedback');
    Route::any('teacher/assessment-store/{id}','TeacherController@assessmentStore')->name('teacher.assessment-store');
    Route::get('teacher/reports-analytics', 'TeacherController@reports_analytics')->name('teacher.reportsandanalytics');




