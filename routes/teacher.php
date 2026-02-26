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

		Route::any('/create','QuestionController@create')->name('teacher.question.create');

		Route::any('/store','QuestionController@store')->name('teacher.question.store');

		Route::any('/previous_contain','QuestionController@previousContain')->name('teacher.question.previous_contain');

		Route::any('/containAjax','QuestionController@containAjax')->name('teacher.question.containAjax');

		Route::get('/getCourseProgramNew/{university_program_id}','QuestionController@getCourseProgramNew')->name('teacher.question.getCourseProgramNew');


		Route::any('/ajaxgetCourseByProgramNewforquestion','QuestionController@ajaxgetCourseByProgramNewforquestion')->name('teacher.question.ajaxgetCourseByProgramNewforquestion');



		Route::any('/edit/{id}','QuestionController@edit')->name('teacher.question.edit');

		Route::any('/move/{id}','QuestionController@move')->name('teacher.question.move');

		Route::any('/updatestore/{id}/{sourse_from_id?}','QuestionController@updatestore')->name('teacher.question.updatestore');



		Route::any('/export','QuestionController@export')->name('teacher.question.export');

		Route::any('/delete/{id}','QuestionController@delete')->name('teacher.question.delete');
	});

	Route::prefix('forum')->group(function (){
		Route::any('/','DiscussionController@index')->name('teacher.discussion_forum.index');
		Route::any('/comment/{id}','DiscussionController@commentpage')->name('teacher.discussion_forum.commentpage');
		Route::any('/discussion/post/{id}', 'DiscussionController@showPostForm')->name('teacher.discussion_forum.post_comment');
		Route::any('/discussion/create', 'DiscussionController@create')->name('teacher.discussion_forum.create');
		Route::any('/discussion/edit/{id}', 'DiscussionController@edit')->name('teacher.discussion_forum.edit');
		Route::any('/discussion/comment/edit/{id}', 'DiscussionController@editComment')->name('teacher.discussion_forum.editComment');
		Route::any('/discussion/reply', 'DiscussionController@reply')->name('teacher.discussion_forum.reply');
		Route::any('/discussion/rename', 'DiscussionController@rename_title')->name('teacher.discussion_forum.rename');
		Route::any('/discussion/comment', 'DiscussionController@storeComment')->name('teacher.discussion_forum.comment');
		Route::any('/discussion/replyComment', 'DiscussionController@replyComment')->name('teacher.discussion_forum.replyComment');
		Route::any('/discussion/editComment', 'DiscussionController@editCommentPage')->name('teacher.discussion_forum.editCommentPage');
		Route::any('/discussion/forum/like', 'DiscussionController@likePost')->name('teacher.discussion_forum.like');
		Route::any('/discussion/forum/like-post', 'DiscussionController@likePostCommentPage')->name('teacher.discussion_forum.like_commentpage');
		Route::any('/discussion/forum/follow', 'DiscussionController@followPost')->name('teacher.discussion_forum.follow');
    Route::any('/discussion/pin-comment', 'DiscussionController@pinComment')->name('teacher.discussion_forum.pin_comment');
		Route::any('/discussion/forum/delete', 'DiscussionController@deletePost')->name('teacher.discussion_forum.delete');
		Route::post('/discussion/forum/comment/like', 'DiscussionController@likeComment')->name('teacher.discussion_forum.likeComment');
		Route::post('/discussion/comment/delete', 'DiscussionController@deleteComment')->name('teacher.discussion_forum.deleteComment');
	});

	Route::any('/attandance/{routine_id}','AttandanceController@attandance')->name('teacher.attandance');
	Route::any('/attandance_clear/{routine_id}','AttandanceController@attandance_clear')->name('teacher.attandance_clear');

	Route::get('/announcement','AnnouncementsContoller@index')->name('teacher.announcement.index');
	Route::any('/announcement/view/{id}','AnnouncementsContoller@view')->name('teacher.announcement.view');

	Route::any('/get_all_course_teacher','CourseController@get_all_course_teacher')->name('teacher.get_all_course_teacher');


	//Route::prefix('mytask')->group(function (){
		Route::get('/mytask','MytaskController@index')->name('teacher.mytask.index');
	//});


	/* Course Management */
	Route::prefix('course-mgt')->group(function (){
		Route::any('/','CourseController@index')->name('teacher.course.index');
		Route::any('/create','CourseController@create')->name('teacher.course.create');
		Route::post('/store','CourseController@store')->name('teacher.course.store');
		Route::any('/settings/{id}','CourseController@edit')->name('teacher.course.edit');

		Route::any('/{id}','ExitSurveyController@create')->name('teacher.course.exit_survey_create')->where('id', '[0-9]+');
		Route::any('/exit-survey-question/{id}','ExitSurveyController@addQuestion')->name('teacher.course.exit_survey_add_question')->where('id', '[0-9]+');
		Route::any('/exit-survey-settings/{id}', 'ExitSurveyController@settings')->name('teacher.course.exit_survey_settings')->where('id', '[0-9]+');	
		Route::any('/hide-response','ExitSurveyController@hide_response')->name('teacher.course.exit_survey_hide_response');
		Route::any('/view_response/{id}','ExitSurveyController@view_response')->name('teacher.course.exit_survey_view_response');
		Route::any('/preview/{id}', 'ExitSurveyController@preview')->name('teacher.course.exit_survey_preview')->where('id', '[0-9]+');
		Route::any('/exit-survey/question-row', 'ExitSurveyController@getQuestionRow')->name('teacher.course.exit_survey_question.row');




		Route::prefix('contents')->group(function (){
				Route::any('/{id}','CourseContentController@content')->name('teacher.course.content')->where('id', '[0-9]+');
				Route::any('/structure/{id}/{sid?}','CourseContentController@content_structure')->name('teacher.course.content_structure');
				Route::any('delete-structure/{id}/{sid}','CourseContentController@delete_structure')->name('teacher.course.delete_structure');
				Route::any('/data/{id}/{sid}/{cid?}','CourseContentController@content_data')->name('teacher.course.content_data');
				Route::any('view/{id}/{content_session_id}','CourseContentController@view_content')->name('teacher.course.view_content');
				Route::any('delete/{id}/{content_session_id}','CourseContentController@delete_content')->name('teacher.course.delete_content');
				Route::any('get-course-structure','CourseContentController@get_course_structure')->name('teacher.course.get_course_structure');
                Route::any('copy-content','CourseContentController@copy_content')->name('teacher.course.copy_content');
                Route::any('move-content','CourseContentController@move_content')->name('teacher.course.move_content');
                Route::any('paste-content','CourseContentController@paste_content')->name('teacher.course.paste_content');
                Route::any('undo-content','CourseContentController@undo_content')->name('teacher.course.undo_content');
				Route::post('/change-content-status','CourseContentController@change_content_status')->name('teacher.course.content_change_status');
				Route::post('/change-structure-status','CourseContentController@change_structure_status')->name('teacher.course.structure_change_status');
				Route::post('/course/save-scorm-progress', 'CourseContentController@saveScormProgress')->name('teacher.course.save-scorm-progress');
             	Route::post('/course/get-scorm-progress', 'CourseContentController@getScormProgress')->name('teacher.course.get-scorm-progress'); 
		});

		// Route::prefix('students')->group(function (){
		// 		Route::any('/{id}','CourseController@student')->name('teacher.course.student')->where('id', '[0-9]+');
		// 		Route::any('/{id}/section/{sid}','CourseController@section_student')->name('teacher.course.section_student');
		// });
		Route::prefix('discussions')->group(function (){
			Route::any('/{id}','CourseDiscussionController@discussions')->name('teacher.course.discussions')->where('id', '[0-9]+');
			Route::any('/create/{id}','CourseDiscussionController@create_discussion')->name('teacher.course.create_discussion');
			Route::any('/edit/{cid}/{id}', 'CourseDiscussionController@edit_discussion')->name('teacher.course.edit_discussion');
			Route::any('/course/discussions/like', 'CourseDiscussionController@likePost')->name('teacher.course.like');
			Route::any('/course/discussion/follow', 'CourseDiscussionController@followPost')->name('teacher.course.follow');
			Route::any('/course/discussion/delete', 'CourseDiscussionController@deletePost')->name('teacher.course.delete');
			Route::any('/comment/{cid}/{id}','CourseDiscussionController@commentpage')->name('teacher.course.commentpage');
			Route::any('/comment/create', 'CourseDiscussionController@storeComment')->name('teacher.course.comment');
			Route::any('/comment/reply', 'CourseDiscussionController@replyComment')->name('teacher.course.replyComment');
			Route::any('/comment/delete', 'CourseDiscussionController@deleteComment')->name('teacher.course.deleteComment');
			Route::any('/comment/pin', 'CourseDiscussionController@pinComment')->name('teacher.course.pin_comment');
			Route::any('/comment/like-post', 'CourseDiscussionController@likePostCommentPage')->name('teacher.course.like_commentpage');
			Route::any('/comment/like', 'CourseDiscussionController@likeComment')->name('teacher.course.likeComment');
			Route::any('/discussion/comment/edit/{id}', 'CourseDiscussionController@editComment')->name('teacher.course.editComment');
			Route::any('/comment/editComment', 'CourseDiscussionController@editCommentPage')->name('teacher.course.editCommentPage');
		});

	    Route::prefix('students')->group(function (){
	        Route::any('/{id}','CourseController@student')->name('teacher.course.student')->where('id', '[0-9]+');
	        Route::any('/{id}/assign-student/{sid}','CourseController@assign_students_by_section')->name('teacher.course.assign_students_by_section');
	        Route::any('/{id}/remove-student/{sid}','CourseController@remove_students_by_section')->name('teacher.course.remove_students_by_section');
	        Route::any('/{id}/section/{sid}/{up_id?}','CourseController@section_student')->name('teacher.course.section_student');
	    });
			Route::prefix('lesson-plan')->group(function (){
				Route::any('/{id}','CourseLessonPlanController@lessonPlan')->name('teacher.course.lesson_plan')->where('id', '[0-9]+');
				Route::any('/view-details-info', 'CourseLessonPlanController@showSideModal')->name('teacher.course.showModal');

				
			});

			Route::any('student-progress/{cid}/{student_id}/{section_id}','CourseProgressController@index')->name('teacher.course.student_progress');
			Route::any('fetch-student-progress','CourseProgressController@fetch_student_progress')->name('teacher.course.fetch_student_progress');
      Route::any('/{id}/view_question','CourseProgressController@view_question')->name('teacher.course.view_question');
			Route::post('/get-students-by-section', 'CourseProgressController@getStudentsBySection')->name('get.students.by.section');




		Route::prefix('pages')->group(function (){
				Route::any('/{id}','CourseController@page')->name('teacher.course.page')->where('id', '[0-9]+');
				Route::any('/create/{id}','CourseController@create_page')->name('teacher.course.create_page');
				Route::any('/update/{id}/{pid}','CourseController@update_page')->name('teacher.course.update_page');
				Route::any('/delete/{id}/{pid}','CourseController@delete_page')->name('teacher.course.delete_page');
				Route::post('/change-status','CourseController@page_change_status')->name('teacher.course.page_change_status');
		});

		Route::prefix('announcement')->group(function (){
				Route::any('/{id}','CourseAnnouncementController@index')->name('teacher.course.announcement')->where('id', '[0-9]+');
				Route::any('/create/{id}','CourseAnnouncementController@create')->name('teacher.course.create_page1');
				Route::any('/update/{id}/{pid}','CourseAnnouncementController@update_page')->name('teacher.course.update_page2');
				Route::any('/delete/{id}/{pid}','CourseAnnouncementController@delete_page')->name('teacher.course.delete_page3');
				Route::post('/change-status','CourseAnnouncementController@page_change_status')->name('teacher.course.page_change_status4');
				Route::post('/change_status_active','CourseAnnouncementController@change_status_active')->name('teacher.course.change_status_active');
				Route::post('/delete/{id}/{pid}', 'CourseAnnouncementController@delete')->name('teacher.course.delete_announcement');

		});


		Route::prefix('evaluation_marking_scheme')->group(function (){
			Route::any('/{id}','CourseMarkingSchemeController@evaluation_marking')->name('teacher.course.evaluation_marking');
			Route::any('/create-rubric/{id}/{tran_gc_marking_scheme_id}','CourseMarkingSchemeController@create_rubric')->name('teacher.course.create_rubric');
			Route::any('/getRubricRowTemplate/{id}','CourseMarkingSchemeController@getRubricRowTemplate')->name('teacher.course.getRubricRowTemplate'); 
			Route::any('/scheme-rubric-details-info/{msc_id}', 'CourseMarkingSchemeController@rubricDetailsInfo')->name('teacher.grading-certificate.marking-scheme.scheme-rubric-details-info');    
			Route::any('/scheme-details-info/{id?}', 'CourseMarkingSchemeController@schemeDetailsInfo')->name('teacher.grading-certificate.marking-scheme.scheme-details-info');     

			Route::any('/create-rubrics/{gc_marking_scheme_course_id}/{tran_gc_marking_scheme_id}','CourseMarkingSchemeController@create_rubric_marks')->name('teacher.course.create_rubrics');
			Route::get('/rubric/add-evaluation-criteria-row/{gc_marking_scheme_course_id}/{tran_gc_marking_scheme_id}', 'CourseMarkingSchemeController@addPerformanceRow')->name('teacher.course.add_performance_row');
			Route::any('/rubric-performance-indicators/{gc_marking_scheme_course_id}/{tran_gc_marking_scheme_id}','CourseMarkingSchemeController@rubric_performance_indicators')->name('teacher.course.rubric_performance_indicators');
			Route::get('/rubric/add-indicator-row/{gc_marking_scheme_course_id}/{tran_gc_marking_scheme_id}', 'CourseMarkingSchemeController@addIndicatorRow')->name('teacher.course.add_indicator_row');
			Route::any('/rubric-score-mapping/{gc_marking_scheme_course_id}/{tran_gc_marking_scheme_id}','CourseMarkingSchemeController@rubric_score_mapping')->name('teacher.course.rubric_score_mapping');
			Route::any('/rubric-review-save/{gc_marking_scheme_course_id}/{tran_gc_marking_scheme_id}','CourseMarkingSchemeController@rubric_review_save')->name('teacher.course.rubric_review_save');
			Route::any('/fetch-cos/{cid}/{msid}','CourseMarkingSchemeController@fetch_co')->name('teacher.course.marking_scheme.fetch_co');

    });

		Route::prefix('evaluation')->group(function (){
			Route::get('check-bulk-papers/{exam_type}/{examination_id}/{top_sheet_id}','ExaminationEvaluationController@checkBulkPapers')->name('teacher.examination.segregate_details');
			Route::get('/marks-edit/{student_id?}', 'ExaminationEvaluationController@marksEdit')->name('teacher.examination.marks_edit');
			Route::any('/save-marks','ExaminationEvaluationController@save_marks_edit')->name('teacher.examination.save_marks');
			Route::post('/save-role-marks', 'ExaminationEvaluationController@saveRoleMarks')->name('teacher.examination.saveRoleMarks');
		});

        Route::prefix('gradebook')->group(function () {
            Route::any('/{id}/{type?}', 'GradeBookController@index')->name('teacher.gradebook.index');
            //Route::any('/edit/{id}', 'GradeBookController@edit_gradebook')->name('teacher.gradebook.edit');
            Route::any('/edit/{cid}/{msh_id}', 'GradeBookController@edit_gradebook')->name('teacher.gradebook.edit');
            Route::any('/updatebook/{id}', 'GradeBookController@updatebook')->name('teacher.gradebook.updatebook');
						Route::get('/scheme-details-info/{header_id}/{course_id}', 'GradeBookController@schemeDetailsInfo')
						->where('header_id', '[0-9]+')  
						->name('teacher.grading-certificate.gradebook.scheme-details-info');
					});

        

		Route::prefix('co_po')->group(function (){
			Route::any('/{id}','CourseCoPoController@index')->name('teacher.course.copo');
			Route::any('/co_po_edit/{id}/{university_program_id}','CourseCoPoController@co_po_edit')->name('teacher.course.co_po_edit');


			Route::any('/active_course_copo_add/{id}','CourseCoPoController@active_course_copo_add')->name('teacher.course.active_course_copo_add')->where('id', '[0-9]+');
      Route::any('/active_course_copo_edit/{id}/{course_id}','CourseCoPoController@active_course_copo_edit')->name('teacher.course.active_course_copo_edit')->where('id', '[0-9]+');

			
			

			


		});
		Route::any('/getCoRow','CourseCoPoController@getCoRow')->name('teacher.course.getCoRow');
		Route::any('/delete_co/{id}/{mst_courses_id}','CourseCoPoController@delete_co')->name('teacher.course.delete_co');
		Route::any('/getCoOnLoad','CourseCoPoController@getCoOnLoad')->name('teacher.course.getCoOnLoad');
		Route::prefix('quizzes')->group(function (){
	        Route::any('/{id}','CourseQuizzesController@index')->name('teacher.course.quizzes');
	        
	    });

	    Route::prefix('assignment')->group(function (){
	        Route::any('/{id}','CourseAssignmentController@index')->name('teacher.course.assignment');
	        
	    });
		
		Route::prefix('sections')->group(function (){
				Route::any('/{id}','CourseController@section')->name('teacher.course.section');
				Route::any('/create/{id}','CourseController@create_section')->name('teacher.course.create_section');
		});
		
		Route::post('/update/{id}','CourseController@update')->name('teacher.course.update');
		Route::any('/destroy/{id}','CourseController@destroy')->name('teacher.course.destroy');
		Route::post('/change-status','CourseController@change_status')->name('teacher.course.change_status');
		Route::get('/get-courses/{term_id}','CourseController@getcoursesbyterm')->name('teacher.coursesbyterm');



		Route::any('/settings_course_import_export/{id}','CourseController@settings_course_import_export')->name('teacher.settings_course_import_export');


		

        

        

		Route::any('/image_upload','CourseController@image_upload')->name('teacher.course.image_upload');
		Route::any('/image_upload_save/{course_id}','CourseController@image_upload_save')->name('teacher.course.image_upload_save');



		Route::prefix('projects')->group(function (){
				Route::any('/{id}','CourseProjectController@index')->name('teacher.course.projects')->where('id', '[0-9]+');
				Route::any('/{id}/create','CourseProjectController@create')->name('teacher.course.projects.create')->where('id', '[0-9]+');
				Route::any('/{id}/student_group_create','CourseProjectController@student_group_create')->name('teacher.course.projects.student_group_create')->where('id', '[0-9]+');

				Route::any('/{id}/student_group_list','CourseProjectController@student_group_list')->name('teacher.course.projects.student_group_list')->where('id', '[0-9]+');

				//Route::any('/project_submissions','CourseProjectController@project_submissions')->name('teacher.course.project_submissions');
				Route::any('{id}/project_submissions','CourseProjectController@project_submissions')->name('teacher.course.project_submissions')->where('id', '[0-9]+');
				Route::any('{id}/project_submissions_mentor','CourseProjectController@project_submissions')->name('teacher.course.project_submissions_mentor')->where('id', '[0-9]+');


        	Route::any('/evaluation/{id}/{v?}','CourseProjectController@evaluation')->name('teacher.course.projects.evaluation');
        	Route::any('/evaluation_submit','CourseProjectController@evaluation_submit')->name('teacher.course.projects.evaluation_submit');
		});

		
	});

  Route::get('check-individual-paper/{exam_type}/{id}/{elps_id?}','StudentSummaryController@checkIndividualPaper')->name('teacher.checkIndividualPaper');
  Route::get('check-individual-paper-live/{exam_type}/{id}/{slot_invigilator_id}','StudentSummaryInvigilatorController@checkIndividualPaper')->name('teacher.checkIndividualPaper.live');

  Route::any('update-escalation-status','StudentSummaryController@updateEscalationStatus')->name('teacher.update_escalation_status');
  Route::any('update-escalation-status-live','StudentSummaryInvigilatorController@updateEscalationStatus')->name('teacher.update_escalation_status.live');

  Route::get('check-bulk-papers/{exam_type}/{id}','StudentSummaryController@checkBulkPapers')->name('teacher.checkBulkPapers');
  Route::get('check-bulk-papers-live/{exam_type}/{id}','StudentSummaryInvigilatorController@checkBulkPapers')->name('teacher.checkBulkPapers.live');

  Route::get('check-edit-bulk-papers/{exam_type}/{id}','StudentSummaryController@checkEditBulkPapers')->name('teacher.checkEditBulkPapers');
  Route::get('check-edit-bulk-papers-live/{exam_type}/{id}','StudentSummaryInvigilatorController@checkEditBulkPapers')->name('teacher.checkEditBulkPapers.live');

  Route::post('save-bulk-papers/{exam_type}/{id}','StudentSummaryController@saveBulkPapers')->name('teacher.saveBulkPapers');
  Route::post('save-bulk-papers-live/{exam_type}/{id}','StudentSummaryInvigilatorController@saveBulkPapers')->name('teacher.saveBulkPapers.live');

  Route::get('proctoring-exam/{id}','ProctoringExamController@join_online_class')->name('teacher.proctoring.exam');
  Route::post('/photo-verification-status', 'StudentSummaryController@change_photo_verification_status')->name('teacher.change_photo_verification_status');
  Route::post('/photo-verification-status-live', 'StudentSummaryInvigilatorController@change_photo_verification_status')->name('teacher.change_photo_verification_status.live');

  Route::post('/live-streaming-status', 'StudentSummaryController@change_live_streaming_status')->name('teacher.change_live_streaming_status');
  Route::post('/live-streaming-status-live', 'StudentSummaryInvigilatorController@change_live_streaming_status')->name('teacher.change_live_streaming_status.live');

  Route::any('/reupload_answersheet_approve/{assign_exam_student_id}','StudentSummaryController@change_status')->name('answer_sheet.reupload_answersheet_approve');
  Route::any('/reupload_answersheet_approve_live/{assign_exam_student_id}','StudentSummaryInvigilatorController@change_status')->name('answer_sheet.reupload_answersheet_approve.live');

	// Route::any('/marks-edit','StudentSummaryController@marksEdit')->name('teacher.marks_edit');
	Route::get('/marks-edit/{student_id?}', 'StudentSummaryController@marksEdit')->name('teacher.marks_edit');
	Route::any('/save-marks-edit','StudentSummaryController@save_marks_edit')->name('examination.save_marks_edit');


  /* Assignment */
  Route::prefix('assignments')->group(function () {
    Route::get('/','AssignmentExamController@index')->name('teacher.assignments');
	  Route::get('/student_summary/{id}','AssignmentExamController@studentSummary')->name('teacher.assignments.student_summary');
		Route::get('/student_summary_list/{id}','AssignmentExamController@studentSummarylist')->name('teacher.assignments.student_summary_list');
		Route::any('/question_view','AssignmentExamController@question_view')->name('teacher.assignments.question_view');
    Route::post('/publish-result','AssignmentExamController@publishResult')->name('teacher.assignments.publish_result');
		Route::get('/edit_student_summary/{id}','AssignmentExamController@edit_studentSummary')->name('teacher.assignments.edit_student_summary');
		Route::get('/edit_student_summary_list/{id}','AssignmentExamController@editstudentSummarylist')->name('teacher.assignments.editstudentSummarylist');
  });

	Route::any('/settings_get_course_by_terms_id','CourseController@settings_get_course_by_terms_id')->name('teacher.settings_get_course_by_terms_id');

	Route::any('/get_section_course_id','CourseController@get_section_course_id_with_separation')->name('teacher.get_section_course_id');

	Route::any('/settings_get_term_by_program','CourseController@settings_get_term_by_program')->name('teacher.settings_get_term_by_program');

	Route::prefix('examination')->group(function (){
		Route::get('/','ExaminationContoller@index')->name('teacher.examination.index');
		Route::get('/evaluation','ExaminationEvaluationController@index')->name('teacher.examination.evaluation');
		Route::get('/evaluation-details/{id}','ExaminationEvaluationController@evaluation_details')->name('teacher.examination.evaluation_details');

		Route::any('/live-exam','LiveExamController@indexLiveExam')->name('teacher.examination.index.live.exam');
    Route::get('/confirm-paper-checked/{id}','ExaminationContoller@confirm_paper_checked')->name('teacher.examination.confirm_paper_checked');
	Route::get('/confirm-paper-checked-live/{id}','LiveExamController@confirm_paper_checked')->name('teacher.examination.confirm_paper_checked.live');
	Route::any('/exam_infornation_side','LiveExamController@exam_information')->name('teacher.examination.exam_information');
    Route::post('/result-process/{id}/{elp_schedule_id?}','ExaminationContoller@result_process')->name('teacher.examination.result_process');
	Route::post('/result-process-live/{id}/{elp_schedule_id?}','LiveExamController@result_process')->name('teacher.examination.result_process.live');

		Route::get('/upcoming','UpcomingExamController@index')->name('teacher.upcoming.index');
		Route::get('/completed','ExamReportController@index')->name('teacher.completed.index');
		Route::get('/exam_report','ExamSeriesController@exam_report')->name('teacher.student_exam_report');
    Route::get('/student_summary/{id}/{course_id?}','ExaminationContoller@studentSummary')->name('teacher.examination.student_summary');
	Route::get('/student_summary_live/{id}','LiveExamController@studentSummary')->name('teacher.examination.student_summary.live');

	Route::any('/create-zoom-meeting', 'LiveExamController@createZoomMeeting')->name('teacher.create.zoom.meeting');
	Route::get('/teacher/check-zoom-meeting', 'LiveExamController@checkZoomMeeting')->name('teacher.check.zoom.meeting');
	Route::any('/exam/meeting-details/invigilator', 'LiveExamController@getExamMeetingDetailsByInvigilator')->name('myexams.meet.invigilator.get');

		//Route::get('/student_summary/{id}','AssignmentExamController@studentSummary')->name('teacher.assignments.student_summary');
	});


	Route::get('/student_summary_from_mytask/{id}','ExaminationContoller@studentSummary_from_mytask')->name('teacher.examination.student_summary_from_mytask');
	Route::get('/student_summary_from_mytask_live/{id}','LiveExamController@studentSummary_from_mytask')->name('teacher.examination.student_summary_from_mytask.live');



	Route::get('/holiday','HolidayContoller@index')->name('teacher.holiday.index');


	       /* Routine Management */
        Route::prefix('routine')->group(function (){
            Route::any('/', 'RoutineController@index')->name('teacher.routine.index');
            Route::any('/fetch-events', 'RoutineController@fetch_events')->name('teacher.routine.fetch_events');


            Route::any('/attandance/{routine_id}','TeacherRoutineAttandanceController@attandance')->name('teacher.routine.attandance');

            Route::any('/attandance_clear/{routine_id}','TeacherRoutineAttandanceController@attandance_clear')->name('routine.attandance_clear');
            
            Route::any('/join-online-class/{routine_id}', 'RoutineController@join_online_class')->name('teacher.routine.join_online_class');
        });

	Route::get('/reports','ReportsContoller@index')->name('teacher.reports.index');



	/* Report Management */
	Route::prefix('report')->group(function (){
		Route::any('/course-activity','ReportsContoller@course_activity')->name('teacher.reports.course_activity');
		Route::any('/course-progress','ReportsContoller@course_progress')->name('teacher.reports.course_progress');
		Route::any('/course-examination','ReportsContoller@examination_report')->name('teacher.reports.examination');
		Route::any('/term','ReportsContoller@term_report')->name('teacher.reports.term');
		Route::any('/attendance','ReportsContoller@attendance_report')->name('teacher.reports.attendance');
		Route::any('/class-allotment','ReportsContoller@class_allotment_report')->name('teacher.reports.class_allotment');
		Route::any('/lesson-plan','ReportsContoller@lesson_plan')->name('teacher.reports.lesson_plan');

		Route::prefix('exam')->group(function (){
				Route::any('/running-exam','ReportsContoller@running_exam')->name('teacher.reports.exam.running');
				Route::any('/todays-exam','ReportsContoller@todays_exam')->name('teacher.reports.exam.todays');
				Route::any('/upcoming-exam','ReportsContoller@upcoming_exam')->name('teacher.reports.exam.upcoming');

				Route::any('/completed-exam','ReportsContoller@completed_exam')->name('teacher.reports.exam.completed');
				Route::any('/list-exam','ReportsContoller@list_exam')->name('teacher.reports.exam.list');

				Route::any('/list-exam-attence','ReportsContoller@list_attence')->name('teacher.reports.exam.list_attence');
				Route::any('/list-exam-marks','ReportsContoller@list_marks')->name('teacher.reports.exam.list_marks');

				Route::any('/attendence-exam/{examination_id}','ReportsContoller@attendence_exam')->name('teacher.reports.exam.attendence');

				Route::any('/marks_exam/{examination_id}','ReportsContoller@marks_exam')->name('teacher.reports.exam.marks_exam');

				Route::any('/exam_report/{examination_id}/{student}','ReportsContoller@exam_report')->name('teacher.reports.exam.exam_report');

				Route::any('/student_deatils/{examination_id}/{student_id}','ReportsContoller@student_deatils')->name('teacher.reports.exam.student_deatils');

		});

		Route::prefix('course')->group(function (){
			
				Route::any('/todays-course','ReportsContoller@todays_course')->name('teacher.reports.course.todays');
				Route::any('/student-course','ReportsContoller@student_course')->name('teacher.reports.course.student');

				Route::any('/student-course-list/{course_id}','ReportsContoller@student_course_list')->name('teacher.reports.course.student.list');

				Route::any('/instractor-course','ReportsContoller@instractor_course')->name('teacher.reports.course.instractor');
				
				Route::any('/attendence-course-list','ReportsContoller@attendence_course_list')->name('teacher.reports.course.attendance_list');
				Route::any('/attendence-course/{course_id}','ReportsContoller@attendence_course')->name('teacher.reports.course.attendance');


				Route::any('/attendence-routine-course/{routine_id}','ReportsContoller@attendence_routine_course')->name('teacher.reports.course.routine_attendance');

		});

		/*
		Route::prefix('attendance')->group(function (){
				Route::any('/running-exam','ReportsContoller@running_exam_attendance')->name('reports.attendance.running_exam');
		});
		*/
		/* Question analysis Routies */
		Route::any('/question-analysis','QuestionAnalysisController@index')->name('teacher.reports.qa.index');
		Route::any('/question-details','QuestionAnalysisController@question_details')->name('teacher.reports.qa.question_details');
		Route::any('/question-forms','QuestionAnalysisController@question_forms')->name('teacher.reports.qa.question_forms');
		Route::get('/individual-questions', 'QuestionAnalysisController@getIndividualQuestionReport')->name('teacher.reports.qa.getIndividualQuestionReport');
		Route::get('/get-chart-summary-data', 'QuestionAnalysisController@getChartSummaryData')->name('teacher.reports.qa.getChartSummaryData');
		Route::get('/chart-data', 'QuestionAnalysisController@getChartData')->name('teacher.reports.qa.getChartData');
		Route::get('/get-exam-by-course', 'QuestionAnalysisController@getExamByCourseandExamtype')->name('teacher.reports.qa.getExamByCourseandExamType');
	});



	Route::prefix('course_contain_exam_setup')->group(function (){
		Route::get('/','CourseContainExamSetupController@index')->name('teacher.course_contain_exam_setup');
		Route::get('/getAjax','CourseContainExamSetupController@getAjax')->name('teacher.course_contain_exam_setup.getAjax');

		Route::any('/create/{type}/{cid?}/{lid?}','CourseContainExamSetupController@create')->name('teacher.course_contain_exam_setup.create');

			Route::any('/create-assignment/{type}/{cid?}/{lid?}','CourseContainExamSetupController@createAssignment')->name('teacher.course_contain_exam_setup.createAssignment');

		Route::any('/template','CourseContainExamSetupController@template')->name('teacher.course_contain_exam_setup.template');
		
		Route::any('/edit/{id}/{cid?}/{lid?}','CourseContainExamSetupController@edit')->name('teacher.course_contain_exam_setup.edit');
		Route::any('/schedule/{id}/{cid?}/{lid?}','CourseContainExamSetupController@scheduleQuizAssignment')->name('teacher.course_contain_exam_setup.scheduleQuizAssignment');

		Route::any('/edit-assignment/{id}/{cid?}/{lid?}','CourseContainExamSetupController@assignmentEdit')->name('teacher.course_contain_exam_setup.assignmentEdit');
		
		Route::get('/exam-configuration','CourseContainExamSetupController@examConfiguationAjax')->name('teacher.course_contain_exam_setup.examConfiguationAjax');

		Route::any('/assign-questionSelection/{id}/{cid?}/{lid?}/{cofig_dtail_id?}/{type?}','CourseContainExamSetupController@assignQuestionSelection')->name('teacher.course_contain_exam_setup.assignQuestionSelection');

		Route::any('/add-questionSelection/{id}','CourseContainExamSetupController@addQuestionSelection')->name('teacher.course_contain_exam_setup.addQuestionSelection');


		Route::get('/getAjaxQuestion/{id}','CourseContainExamSetupController@getAjaxQuestion')->name('teacher.course_contain_exam_setup.getAjaxQuestion');

		Route::any('/remove_exam_question/{id}','CourseContainExamSetupController@removeExamQuestion')->name('teacher.course_contain_exam_setup.removeExamQuestion');

		
		

		Route::any('/delete/{id}','CourseContainExamSetupController@delete')->name('teacher.course_contain_exam_setup.delete');
		
		Route::any('/assign_student_exam/{id}','CourseContainExamSetupController@assignStudentExam')->name('teacher.course_contain_exam_setup.assignStudentExam');

		//Route::any('/delete_assign_student_exam/{id}','CourseContainExamSetupController@DeleteAssignStudentExam')->name('course_contain_exam_setup.deleteAssignStudentExam');

		Route::any('/getSssignStudentExamAjax/{id}','CourseContainExamSetupController@getSssignStudentExamAjax')->name('teacher.course_contain_exam_setup.getSssignStudentExamAjax');

		Route::any('/newSssignStudentExamAjax/{id}','CourseContainExamSetupController@newSssignStudentExamAjax')->name('teacher.course_contain_exam_setup.newSssignStudentExamAjax');


		

		Route::any('/assign_teacher_exam/{id}','CourseContainExamSetupController@assignTeacherExam')->name('teacher.course_contain_exam_setup.assignTeacherExam');

		Route::any('/assign_teacher_exam_delete/{id}','CourseContainExamSetupController@assignTeacherExamDelete')->name('teacher.course_contain_exam_setup.assignTeacherExamDelete');


		Route::any('/assign_teacher_exam_delete_details/{id}','CourseContainExamSetupController@assignTeacherExamDetails')->name('teacher.course_contain_exam_setup.assignTeacherExamDetails');

		

		Route::any('/assignTeacherExamDetailsAjax/{id}','CourseContainExamSetupController@assignTeacherExamDetailsAjax')->name('teacher.course_contain_exam_setup.assignTeacherExamDetailsAjax');
		Route::any('/newassignTeacherExamDetailsAjax/{id}','CourseContainExamSetupController@newassignTeacherExamDetailsAjax')->name('teacher.course_contain_exam_setup.newassignTeacherExamDetailsAjax');

		


		Route::any('/getSssignTeacherExamAjax/{id}','CourseContainExamSetupController@getSssignTeacherExamAjax')->name('teacher.course_contain_exam_setup.getSssignTeacherExamAjax');

		Route::any('/newSssignTeacherExamAjax/{id}','CourseContainExamSetupController@newSssignTeacherExamAjax')->name('teacher.course_contain_exam_setup.newSssignTeacherExamAjax');

		Route::prefix('schedule-exam')->group(function (){
			Route::any('/','CourseContainExamSetupController@schedule_exam')->name('teacher.course_contain_exam_setup.schedule_exam');
			Route::any('/update','CourseContainExamSetupController@schedule_exam_update')->name('teacher.course_contain_exam_setup.schedule_exam.update');
		});

		Route::any('/result-process/{examination_id}','CourseContainExamSetupController@resultProcess')->name('teacher.course_contain_exam_setup.resultProcess');
		
		//Route::any('/publish-exam','CourseContainExamSetupController@publishExamAjax')->name('course_contain_exam_setup.publishExam');
		Route::prefix('publish-exam')->group(function (){
			Route::any('/','CourseContainExamSetupController@publish_exam')->name('teacher.course_contain_exam_setup.publish_exam');
			Route::any('/update','CourseContainExamSetupController@publishExamAjax')->name('teacher.course_contain_exam_setup.publishExam');
		});

		Route::any('/assign_exam_teacher_student/{id}','CourseContainExamSetupController@assignExamTeacherStudent')->name('teacher.course_contain_exam_setup.assignExamTeacherStudent');
		Route::any('/demo_exam/{id}','CourseContainExamSetupController@demoExam')->name('teacher.course_contain_exam_setup.demoExam');

		Route::any('/re-allocate-student-exam/{id}/{cid}/{lid}','CourseContainExamSetupController@reAllocateStudentExam')->name('teacher.course_contain_exam_setup.reAllocateStudentExam');
	});

	/*//////////////////// Poll //////////////////////*/
	Route::prefix('poll')->group(function (){
			Route::any('/create/{cid?}/{sid?}', 'PollController@create')->name('teacher.poll.create');
			Route::any('/update/{pid}/{cid?}/{sid?}/{ccid?}', 'PollController@update')->name('teacher.poll.update');
			Route::any('/settings/{pid}/{cid?}/{sid?}/{ccid?}', 'PollController@settings')->name('teacher.poll.settings');
			Route::post('/delete', 'PollController@delete')->name('teacher.poll.delete');
			Route::post('/delete-question', 'PollController@delete_question')->name('teacher.poll.delete_question');
			Route::post('/delete-question-option', 'PollController@delete_question_option')->name('teacher.poll.delete_question_option');
	});
	/*//////////////////// Survey //////////////////////*/
	Route::prefix('survey')->group(function (){
			Route::any('/create/{cid}/{sid}', 'SurveyController@create')->name('teacher.survey.survey_create');
			Route::any('/add-question/{id}/{cid}/{sid}', 'SurveyController@addQuestion')->name('teacher.survey.survey_add_question');
			Route::any('/settings/{id}/{cid}/{sid}', 'SurveyController@settings')->name('teacher.survey.survey_settings');
			Route::any('/view_response/{id}/{cid}/{sid}','SurveyController@view_response')->name('teacher.survey.survey_view_response');
			Route::any('/preview/{id}/{cid}/{sid}','SurveyController@preview')->name('teacher.survey.survey_preview');
			Route::get('/survey/question-row', 'SurveyController@getQuestionRow')->name('teacher.survey.question.row');	
			Route::any('/survey_comment/{id}/{cid}/{sid}','SurveyController@surveyContentSideModal')->name('teacher.survey_comment_side_modal');
	
	});


	Route::prefix('answer_sheet')->group(function () {
		Route::any('/answer-sheet_login/{exam_id}', 'AnswerSheetUploadTeacherController@answersheet_login')->name('teacher.answer_sheet.login');
		Route::any('/answersheet_view_teacher/{assign_exam_student_id}','AnswerSheetUploadTeacherController@answersheet_view')->name('teacher.answer_sheet.answersheet_view');
		Route::any('/getResultViewRow_new', 'AnswerSheetUploadTeacherController@getResultViewRow')->name('teacher.answer_sheet.answersheetGetResultViewRow');
		Route::post('/answer_sheet_timer_save/{assign_exam_student_id}', 'AnswerSheetUploadTeacherController@answerSheetTimerSave')->name('teacher.answer_sheet.answerSheetTimerSave');


		Route::any('/answer_sheet_final_view/{assign_exam_student_id}','AnswerSheetUploadTeacherController@answersheet_final_view')->name('teacher.answer_sheet.answersheet_final_view');

		Route::any('/answer_sheet_final_submit','AnswerSheetUploadTeacherController@answersheet_final_submit')->name('teacher.answer_sheet.answersheet_final_submit');

		Route::any('/process-image-To-pdf_','AnswerSheetUploadTeacherController@process_image_to_pdf')->name('teacher.answer_sheet.process_image_to_pdf');
		Route::any('/answer_sheet_paper/{assign_exam_student_id}','AnswerSheetTeacherViewController@answersheet_paper')->name('teacher.answer_sheet.answersheet_paper');
    	Route::any('/answer_sheet/download/{assign_exam_student_id}/{section_id}', 'AnswerSheetTeacherViewController@download_answer_sheet')->name('teacher.answersheet.download');

	});
	 

	/* Bulk import */
	Route::prefix('bulk-import')->group(function (){
		Route::any('/','BulkImportContoller@index')->name('teacher.bulkimport.index');
			Route::any('/blukImportForm/{type?}','BulkImportContoller@blukImportForm')->name('teacher.bulkimport.blukImportForm');
			Route::any('/blukImporStaff/{slug?}','BulkImportContoller@blukImporStaff')->name('teacher.bulkimport.blukImporStaff');
			Route::any('/blukImportShowimportfiles/{type}','BulkImportContoller@showimportfiles')->name('teacher.bulkimport.showimportfiles');
			Route::any('/blukImportShowimportdata/{type}/{id}','BulkImportContoller@showimportdata')->name('teacher.bulkimport.showimportdata');

			Route::any('/blukImportShowimportLogdata/{type}/{id}','BulkImportContoller@showimportlogdata')->name('teacher.bulkimport.showimportlogdata');

			Route::any('/blukImportIndividualData','BulkImportContoller@blukImportIndividualData')->name('teacher.bulkimport.blukImportIndividualData');

			Route::any('/question-bulk-import/{course_id?}','BulkImportContoller@bulkImportQuestionFromCourse')->name('teacher.bulkimport.bulkImportQuestionFromCourse');

			//Route::any('/bulkimport', ['BulkImportContoller@bulkimport'])->name('teacher.bulkimport.import');


			Route::any('/bulkedit_staff/{id}', 'BulkImportContoller@bulkEdit_staff')->name('teacher.bulkimport.bulkedit_staff');
			Route::any('/bulkedit_teacher/{id}', 'BulkImportContoller@bulkEdit_teacher')->name('teacher.bulkimport.bulkedit_teacher');
			Route::any('/bulkedit_student/{id}', 'BulkImportContoller@bulkEdit_student')->name('teacher.bulkimport.bulkEdit_student');
			Route::any('/bulkEdit_program/{id}', 'BulkImportContoller@bulkEdit_program')->name('teacher.bulkimport.bulkEdit_program');

			Route::any('/bulkEdit_question/{id}', 'BulkImportContoller@bulkEdit_question')->name('teacher.bulkimport.bulkEdit_question');

			Route::any('/bulkEdit_course_master/{id}', 'BulkImportContoller@bulkEdit_course_master')->name('teacher.bulkimport.bulkEdit_course_master');

			Route::any('/bulkEdit_active_course/{id}', 'BulkImportContoller@bulkEdit_active_course')->name('teacher.bulkimport.bulkEdit_active_course');

			Route::any('/blukImporTeacher','BulkImportContoller@blukImporTeacher')->name('teacher.bulkimport.blukImporTeacher');

			Route::any('/blukImportConfiguration/{slug?}','BulkImportContoller@blukImportConfiguration')->name('teacher.bulkimport.blukImportConfiguration');

			Route::any('/getBulkImportRow','BulkImportContoller@getBulkImportRow')->name('teacher.bulkimport.getBulkImportRow');

			Route::any('/getBulkImportSubmit','BulkImportContoller@getBulkImportSubmit')->name('teacher.bulkimport.getBulkImportSubmit');

			Route::any('/getBulkImportDeleteRow/{slug}/{fieldvalidation_id}','BulkImportContoller@getBulkImportDeleteRow')->name('teacher.bulkimport.getBulkImportDeleteRow');


			Route::any('/blukImportConfiguration_ONE/{slug?}','BulkImportContoller@blukImportConfiguration_ONE')->name('teacher.bulkimport.blukImportConfiguration_ONE');
			Route::any('/getBulkImportSubmit_ONE','BulkImportContoller@getBulkImportSubmit_ONE')->name('teacher.bulkimport.getBulkImportSubmit_ONE');

			Route::any('/blukexport/exporturl','BulkImportContoller@getexporturl')->name('teacher.blukexport.getexporturl');
			Route::any('/blukexport/{slug}/{role?}','BulkImportContoller@export')->name('teacher.blukexport.export');
			// Route::any('/blukexport/{slug}/{role?}','BulkImportContoller@export')->name('teacher.bulkimport.export');

			Route::any('/bulk_academic_structure/level/{id}','BulkImportContoller@bulk_level_list')->name('teacher.bulk_academic_structure.level.index')->where('id', '[0-9]+');

			Route::any('/bulkEdit_holiday/{id}', 'BulkImportContoller@bulkEdit_holiday')->name('teacher.bulkimport.bulkEdit_holiday');

	});

	Route::prefix('faq')->group(function (){        
        Route::any('/list','FaqController@faq_list')->name('teacher.faq.list');
        Route::any('/faq_search','FaqController@faq_search')->name('teacher.faq.faq_search');
        Route::any('/details/{faq_id}','FaqController@faq_details')->name('teacher.faq.details');
    });


	// Notification
	/*Route::prefix('notification')->group(function (){
		Route::get('/inbox','NotificationPanelController@inbox')->name('teacher.NotificationPanelController.inbox');
		Route::get('/inbox_view','NotificationPanelController@inbox_view')->name('teacher.NotificationPanelController.inbox_view');
		Route::get('/sent','NotificationPanelController@sent')->name('teacher.NotificationPanelController.sent');
		Route::get('/create_notification','NotificationPanelController@create_notification')->name('teacher.NotificationPanelController.create_notification');
		Route::get('/addCourse', 'NotificationPanelController@addCourse')->name('notification.addCourse');
	});   */

	// =========Notification Panel=================
    Route::prefix('notification')->group(function () {
        Route::any('/inbox', 'NotificationPanelController@inbox')->name('teacher.notification.inbox');
        Route::get('/inbox_view/{id}', 'NotificationPanelController@inbox_view')->name('teacher.notification.inbox_view');
        Route::any('/create_notification', 'NotificationPanelController@create_notification')->name('teacher.notification.create_notification');
        Route::any('/sent', 'NotificationPanelController@sent')->name('teacher.notification.sent');
        Route::get('/default', 'NotificationPanelController@default')->name('teacher.notification.default');
        Route::get('/getCourseForm', 'NotificationPanelController@getCourseForm')->name('teacher.notification.getCourseForm');
        Route::get('/getProgramForm', 'NotificationPanelController@getProgramForm')->name('teacher.notification.getProgramForm');
        Route::get('/getAccountForm', 'NotificationPanelController@getAccountForm')->name('teacher.notification.getAccountForm');

        Route::post('/change-status','NotificationPanelController@change_status')->name('teacher.notification.change_status');


    }); 

	/* Admmision for Program */
	Route::get('/admission_for_program','AdmissionFormController@index')->name('teacher.programadmission.index');
	Route::any('/admission_for_program/create','AdmissionFormController@admissionprogram')->name('teacher.programadmission.create');
	Route::any('/admission_for_program/edit/{program_existing_student_id}', 'AdmissionFormController@edit')->name('teacher.programadmission.edit');
	Route::post('admission_for_program/delete/{program_existing_student_id}', 'AdmissionFormController@delete')->name('teacher.programadmission.delete');
	

	// ========= My Class =================

	Route::prefix('myclass')->group(function () {

		// schedule class
		Route::get('/scheduled', 'MyClassController@schedule_index')->name('teacher.myclass.scheduled.index');
		Route::get('/scheduled/view_location/{header_id}/{routine_id}', 'MyClassController@schedule_form')->name('teacher.myclass.scheduled.view_location');

		// completed class
		Route::get('/completed', 'MyClassController@completed_index')->name('teacher.myclass.completed.index');
		Route::get('/completed/view_location', 'MyClassController@completed_form')->name('teacher.myclass.completed.view_location');
		Route::get('/completed/play_recording/{routine_id}/{omp_transaction_id?}', 'MyClassController@play_recording')->name('teacher.myclass.completed.play_recording');
		Route::any('/completed/upload_recording/{routine_id}', 'MyClassController@upload_recording')->name('teacher.myclass.completed.upload_recording');
		Route::any('/completed/attendance_log/{routine_id}', 'MyClassController@attendanceLog')->name('teacher.myclass.completed.attendance_log');
		Route::any('/completed/lesson-plan/{routine_id}', 'MyClassController@completed_lesson_plan')->name('teacher.routine.completed_lesson_plan');
		Route::any('/completed/view_submissions', 'MyClassController@view_submissions')->name('teacher.routine.view_submissions');
		Route::any('/completed/view_results/{routine_lesson_plan_session_id}/{examination_lesson_plan_id}', 'MyClassController@view_results')->name('teacher.routine.view_results');
		Route::any('/completed/post_quiz_review/{routine_lesson_plan_session_id}/{examination_lesson_plan_id}', 'MyClassController@post_quiz_review')->name('teacher.routine.post_quiz_review');
		Route::any('/completed/assignment_result/{id}/{routine_id}', 'MyClassController@assignment_result')->name('teacher.myclass.completed.assignment_result');

		//Lesson Plan
		Route::prefix('lesson-plan')->group(function () {
			Route::any('/{routine_id}', 'MyClassController@myclass_lessonPlan')->name('teacher.myclass.lessonplan');
			Route::any('/add/{routine_id}', 'MyClassController@myclass_addlessonPlan')->name('teacher.lesson_plan.add_lesson');
			Route::post('/delete/{id}', 'MyClassController@deleteroutinelessonplan')->name('teacher.lesson_plan.delete');
			Route::any('/view-lesson-plan/{routine_id}/{examination_id}', 'MyClassController@myclass_showModalLessonPlan_view')->name('teacher.lesson_plan.add_lesson_modal_view');
			Route::any('/lesson-plan-live/{routine_id}', 'MyClassController@myclass_lessonPlan_live')->name('teacher.myclass.lessonplan_live');
			Route::any('/start-quiz/{examination_id}/{routine_id}', 'MyClassController@startQuiz')->name('teacher.myclass.lesson_plan.startQuiz');
			Route::any('/end-quiz/{routine_id}', 'MyClassController@endQuiz')->name('teacher.myclass.lesson_plan.end_quiz');
			Route::any('/view-response', 'MyClassController@viewResponse')->name('teacher.course.view_response');
			Route::any('/view-quiz-review/{routine_id}', 'MyClassController@view_quiz_review')->name('teacher.myclass.lesson_plan.view_quiz_review');
			Route::any('/quiz-response/{routine_id}', 'MyClassController@quiz_response')->name('teacher.quiz_response');
			Route::any('/routine-incomplete/{routine_id}', 'MyClassController@routine_incomplete')->name('teacher.myclass.lesson_plan.routine_incomplete');
			Route::post('/mark-complete/{routine_id}', 'MyClassController@markComplete')->name('teacher.myclass.lesson_plan.mark_complete');
			Route::any('/lesson-plan-view/{routine_id?}', 'MyClassController@lessonplan_view')->name('teacher.myclass.lessonplan_view');
			Route::any('/allocate_assignment/{routine_id}', 'MyClassController@allocate_assignment')->name('teacher.myclass.lesson_plan.allocate_assignment');
			Route::post('/publish-leaderboard/{routine_id}', 'MyClassController@publish_leaderboard')->name('teacher.myclass.lesson_plan.publish_leaderboard');
			// Route::any('/startQuiz/{routine_id}', 'MyClassController@startQuiz')->name('teacher.myclass.lesson_plan.startQuiz');
			// Route::any('/startQuiz/{routine_id}', 'MyClassController@startQuiz')->name('teacher.myclass.lesson_plan.startQuiz');
		});
		

		
		//Route::any('/attendance', 'MyClassController@attendance')->name('teacher.myclass.scheduled.attendance');
		Route::get('/zoom-meeting', 'MyClassController@showMeeting')->name('teacher.myclass.showMeeting');
		Route::get('/clear-zoom-session', 'MyClassController@clearZoomSession')->name('teacher.myclass.zoom.session');
		Route::any('/customClassJoin/{routine_id}', 'MyClassController@joinClassCustomLink')->name('teacher.myclass.joinClassCustomLink');
	});

	Route::prefix('custom-marks')->group(function () {
		Route::any('/', 'CustomMarksController@index')->name('teacher.custom-marks.index');
		Route::any('/assesment_student/{cid}/{mshid}/{msid}/{sid}/{up_id?}', 'CustomMarksController@assessment_student')->name('teacher.custom-marks.assesment_student');
		Route::any('/assesment_student_view/{cid}/{mshid}/{msid}/{sid}/{up_id?}', 'CustomMarksController@assesment_student_view')->name('teacher.custom-marks.assesment_student_view');

		Route::any('/rubric-assessment-student/{cid}/{mshid}/{msid}/{sid}/{up_id?}', 'CustomMarksController@rubric_assessment_student')->name('teacher.custom-marks.rubric_assessment_student');
		Route::any('/submit-rubric-assessment/{cid}/{mshid}/{msid}/{sid}/{up_id?}', 'CustomMarksController@submit_rubric_assessment')->name('teacher.custom-marks.submit_rubric_assessment');
		Route::any('/fetch-data/{cid}/{mshid}/{msid}/{sid}/{up_id?}', 'CustomMarksController@after_submit_fetch_data')->name('teacher.custom-marks.after_submit_fetch_data');

		Route::any('/rubric-details/{cid}/{mshid}/{msid}','CustomMarksController@rubric_indicator_details')->name('teacher.rubric_details');
		Route::any('/fetch-cos/{cid}/{mshid}/{msid}','CustomMarksController@fetch_co')->name('teacher.fetch_co');

		Route::any('/assesment/{cid}/{mshid}/{sid}/{up_id?}', 'CustomMarksController@assessment')->name('teacher.custom-marks.assessment');
		Route::any('/individual-marks-update', 'CustomMarksController@individualMarksUpdate')->name('teacher.custom-marks.individualMarksUpdate');
		Route::any('/marks/submit', 'CustomMarksController@submitMarks')->name('teacher.custom-marks.submit_marks');
		Route::any('/marks/final_submit', 'CustomMarksController@submitFinalMarks')->name('teacher.custom-marks.submit');

	});

	Route::prefix('marksheet')->group(function () {
		Route::any('/', 'MarksheetController@index')->name('teacher.grading-certificate.marksheet.index');
		Route::any('/student_list_new_marksheet', 'MarksheetController@student_list_new_marksheet')->name('teacher.grading-certificate.marksheet.student_list_for_marksheet');
		Route::any('/student_marksheet_profile/{student_id}', 'MarksheetController@student_marksheet_profile')->name('teacher.grading-certificate.marksheet.student_marksheet_profile');
		Route::any('/marksheet_print/{student_id}','MarksheetController@marksheet_print')->name('teacher.student_marksheet_print.marksheet_print');
		
		Route::any('/grade_details', 'MarksheetController@grade_details')->name('teacher.grading-certificate.marksheet.grade_details');
});

	// Lesson Plan 
	Route::prefix('lesson-plan')->group(function () {
		Route::any('/', 'LessonPlanController@index')->name('teacher.lesson_plan.index');
		Route::any('/course', 'LessonPlanController@course_select')->name('teacher.lesson_plan.course_selection');
		Route::any('/index/{tlpc_id}', 'LessonPlanController@lesson_plan_index')->name('teacher.lesson_plan.lesson_plan_index');
		Route::any('/lesson-plan-create/{tlpc_id}', 'LessonPlanController@create_lesson_plan')->name('teacher.lesson_plan.create_lesson_plan');
		Route::any('/lesson-plan-edit/{tlpc_id}/{id}', 'LessonPlanController@edit_lesson_plan')->name('teacher.lesson_plan.edit_lesson_plan');
		Route::post('/lesson-plan-delete/{id}', 'LessonPlanController@delete_lesson_plan')->name('teacher.lesson_plan.delete_lesson_plan');

		Route::post('/course-lesson-plan-delete/{teacher_lesson_plan_course_id}', 'LessonPlanController@delete_course_lesson_plan')->name('teacher.lesson_plan.delete_course_lesson_plan');

		Route::get('/get-unit-box', 'LessonPlanController@getUnitBox')->name('teacher.lesson_plan.get_unit_box');
		Route::any('/interactive_activity/{tlpc_id}/{lesson_plan_id}/{tab?}', 'LessonPlanController@interactive_activity')->name('teacher.lesson_plan.interactive_activity');
    	Route::any('/pop-quiz/{tlpc_id}/{lesson_plan_id}', 'LessonPlanController@interactive_activity')->name('teacher.lesson_plan.pop_quiz');

    	Route::post('/pop-quiz-lesson-plan-delete/{examination_lesson_plan_id}', 'LessonPlanController@delete_pop_quiz_lesson_plan')->name('teacher.lesson_plan.delete_pop_quiz_lesson_plan');	


    	Route::any('/assignment/{tlpc_id}/{lesson_plan_id}', 'LessonPlanController@interactive_activity')->name('teacher.lesson_plan.assignment');


    	Route::post('/assignment-lesson-plan-delete/{examination_lesson_plan_id}', 'LessonPlanController@delete_assignment_lesson_plan')->name('teacher.lesson_plan.delete_assignment_lesson_plan');



		Route::any('/assignQuestionSelection/{tlpc_id}/{lesson_plan_id}/{exam_id?}/{type?}','LessonPlanController@assignQuestionSelection')->name('teacher.lesson_plan.assignQuestionSelection');
		Route::any('/add-questionSelection/{id}','LessonPlanController@addQuestionSelection')->name('teacher.lesson_plan.addQuestionSelection');
		Route::get('/getAjaxQuestion/{id}','LessonPlanController@getAjaxQuestion')->name('teacher.lesson_plan.getAjaxQuestion');
		Route::any('/remove_exam_question/{id}','LessonPlanController@removeExamQuestion')->name('teacher.lesson_plan.removeExamQuestion');
		Route::any('/view-lesson-plan/{tlpc_id}/{lesson_plan_id}', 'LessonPlanController@viewdetailsLessonPlan')->name('teacher.course.add_lesson_modal');
		Route::any('/view-unit-lesson-plan/{tlpc_id}/{lesson_plan_id}/{routine_id}', 'LessonPlanController@viewunitdetailsLessonPlan')->name('teacher.course.add_unit_lesson_modal');

		Route::any('/assignment-edit/{tlpc_id}/{lesson_plan_id}/{examination_id}','LessonPlanController@assignment_edit')->name('teacher.lesson_plan.assignment_edit');

		Route::any('/assignment-create/{tlpc_id}/{lesson_plan_id}','LessonPlanController@assignment_create')->name('teacher.lesson_plan.assignment_create');


		Route::get('/exam-configuration','LessonPlanController@examConfiguationAjax')->name('teacher.lesson_plan.examConfiguationAjax');

		Route::get('/createPOPQuiz/{tlpc_id}/{lesson_plan_id}','LessonPlanController@createPOPQuiz')->name('teacher.lesson_plan.createPOPQuiz');

		Route::any('/assignQuestionSelectionAssesment/{tlpc_id}/{lesson_plan_id}/{exam_id?}/{type?}','LessonPlanController@assignQuestionSelectionAssesment')->name('teacher.lesson_plan.assignQuestionSelectionAssesment');
		Route::any('/add-questionSelection-assesment/{id}','LessonPlanController@addQuestionSelectionAssesment')->name('teacher.lesson_plan.addQuestionSelectionAssesment');

		Route::any('/getCoDesc', 'LessonPlanController@getCoDesc')->name('ajax.getCoDesc');
	});

	// Mentorship Diary
	Route::prefix('mentorship-diary')->group(function () {
    Route::prefix('mentorship-session')->group(function () {
      Route::any('/','MentorshipController@mentorship_session')->name('teacher.mentorship_session.index');
			Route::any('/all-session-list','MentorshipController@allSessionAjax')->name('teacher.mentors.allSessionAjax');
      Route::any('/running-session-list','MentorshipController@runningSessionAjax')->name('teacher.mentors.runningSessionAjax');
			Route::any('/upcoming-session-list','MentorshipController@upcomingSessionAjax')->name('teacher.mentors.upcomingSessionAjax');
      Route::any('/completed-session-list','MentorshipController@completedSessionAjax')->name('teacher.mentors.completedSessionAjax');
			Route::any('/session-list/{routine_id}','MentorshipController@session_index')->name('teacher.mentors.session_index');
			Route::any('/comppleted-session-list/{routine_id}','MentorshipController@completed_session')->name('teacher.mentors.completed_session');
			Route::any('/all-student-session-list/{routine_id}','MentorshipController@allStudentSessionAjax')->name('teacher.mentors.allStudentSessionAjax');
      Route::any('/not-started-student-session-list/{routine_id}','MentorshipController@NotstartedStudentSessionAjax')->name('teacher.mentors.NotstartedStudentSessionAjax');
      Route::any('/completed-student-session-list/{routine_id}','MentorshipController@completedStudentSessionAjax')->name('teacher.mentors.completedStudentSessionAjax');
			Route::any('/mentee-details/{student_id}/{routine_id}','MentorshipController@student_details')->name('teacher.mentors.student_details');
			Route::any('/add-medical-incident-row', 'MentorshipController@addMedicalIncidentRow')->name('teacher.mentors.medical_incident_row');
			Route::any('/add-session', 'MentorshipController@addSession')->name('teacher.mentors.addSession');
			Route::any('/mentee-details/save/{student_id}/{routine_id}', 'MentorshipController@save_session_details')->name('teacher.mentors.save_session_details');
			Route::any('/add-repetition-row', 'MentorshipController@addRepetitionRow')->name('teacher.mentors.addRepetitionRow');
    });
 
    Route::prefix('mentorship-report')->group(function () {
      Route::any('/','MentorshipController@mentorship_report')->name('teacher.mentorship_report.index');
    });
 
		Route::prefix('parent-teacher-meeting')->group(function () {
      Route::any('/','MentorshipController@parent_teacher_meeting')->name('mentorship.parent_teacher_meeting');
    });
	});

	Route::prefix('time-table')->group(function (){
		Route::any('/', 'TimeTableController@index')->name('teacher.timetable.index');
		Route::any('/fetch-events', 'TimeTableController@fetchTimeTable')->name('teacher.timetable.fetch_events');
	});
	

});
Route::get('teacher/dashboard', 'TeacherController@index')->name('teacher.dashboard');
Route::any('teacher/getExamAjax', 'TeacherController@getExamAjax')->name('teacher.getExamAjax');
Route::post('teacher/search-papers','TeacherController@search_papers')->name('teacher.searchpapers');
Route::get('teacher/assessment/{id}','TeacherController@assessment')->name('teacher.assessment');
Route::any('teacher/assessment/add_feedback/{assign_exam_teacher_student_id}/{id}','TeacherController@addFeedback')->name('teacher.add_feedback');
Route::any('teacher/assessment-store/{id}','TeacherController@assessmentStore')->name('teacher.assessment-store');
Route::get('teacher/reports-analytics', 'TeacherController@reports_analytics')->name('teacher.reportsandanalytics');




