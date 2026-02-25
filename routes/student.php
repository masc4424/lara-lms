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

  Route::group(['namespace' => 'Student', 'prefix' => 'student'], function() {
    Route::get('/exam-result/{id}', 'StudentExaminationController@exam_result')->name('myexams.result');
    Route::any('/view-exam-paper/{id}', 'StudentExaminationController@view_exam_paper')->name('myexams.view_exam_paper');
    Route::get('/print-view-exam-paper', 'StudentExaminationController@print_view_exam_paper')->name('myexams.print_view_exam_paper');
    Route::get('/view-question-paper/{id}/{type}/{question_set?}', 'StudentExaminationController@viewQuestionPaper')->name('myexams.viewQuestionPaper');
    Route::get('/attandance','AttandanceController@attandance')->name('student.attandance');
    Route::any('/getsemesterbyprogram','CourseController@getsemesterbyprogram')->name('student.course.getsemesterbyprogram');
    Route::any('/getcoursebysemester','CourseController@getcoursebysemester')->name('student.course.getcoursebysemester');
    Route::any('/get_semester_by_program','CourseController@get_semester_by_program')->name('student.course.get_semester_by_program');
    Route::any('/get_course_by_semester','CourseController@get_course_by_semester')->name('student.course.get_course_by_semester'); 
    
    Route::prefix('announcement')->group(function () {
      Route::any('/','AnnouncementsContoller@index')->name('student.announcement.index');
      Route::any('/view/{id}','AnnouncementsContoller@view')->name('student.announcement.view');
      Route::any('/download-file/{id}','AnnouncementsContoller@download_file')->name('student.announcement.download');
    });

    Route::prefix('forum')->group(function (){
      Route::any('/','DiscussionController@index')->name('student.discussion_forum.index');
      Route::any('/comment/{id}','DiscussionController@commentpage')->name('student.discussion_forum.commentpage');
      Route::any('/discussion/post/{id}', 'DiscussionController@showPostForm')->name('student.discussion_forum.post_comment');
      Route::any('/discussion/create', 'DiscussionController@create')->name('student.discussion_forum.create');
      Route::any('/discussion/edit/{id}', 'DiscussionController@edit')->name('student.discussion_forum.edit');
      Route::any('/discussion/comment/edit/{id}', 'DiscussionController@editComment')->name('student.discussion_forum.editComment');
      Route::any('/discussion/reply', 'DiscussionController@reply')->name('student.discussion_forum.reply');
      Route::any('/discussion/rename', 'DiscussionController@rename_title')->name('student.discussion_forum.rename');
      Route::any('/discussion/comment', 'DiscussionController@storeComment')->name('student.discussion_forum.comment');
      Route::any('/discussion/replyComment', 'DiscussionController@replyComment')->name('student.discussion_forum.replyComment');
      Route::any('/discussion/editComment', 'DiscussionController@editCommentPage')->name('student.discussion_forum.editCommentPage');
      Route::any('/discussion/forum/like', 'DiscussionController@likePost')->name('student.discussion_forum.like');
      Route::any('/discussion/forum/like-post', 'DiscussionController@likePostCommentPage')->name('student.discussion_forum.like_commentpage');
      Route::any('/discussion/forum/follow', 'DiscussionController@followPost')->name('student.discussion_forum.follow');
      Route::any('/discussion/pin-comment', 'DiscussionController@pinComment')->name('student.discussion_forum.pin_comment');
      Route::any('/discussion/forum/delete', 'DiscussionController@deletePost')->name('student.discussion_forum.delete');
      Route::post('/discussion/forum/comment/like', 'DiscussionController@likeComment')->name('student.discussion_forum.likeComment');
      Route::post('/discussion/comment/delete', 'DiscussionController@deleteComment')->name('student.discussion_forum.deleteComment');
    });

    /* Admmision for Program */
        Route::get('/admission_for_program','AdmissionFormController@index')->name('student.programadmission.index');
        Route::any('/admission_for_program/create','AdmissionFormController@admissionprogram')->name('student.programadmission.create');
        Route::any('/admission_for_program/edit/{program_existing_student_id}', 'AdmissionFormController@edit')->name('student.programadmission.edit');
        Route::post('admission_for_program/delete/{program_existing_student_id}', 'AdmissionFormController@delete')->name('student.programadmission.delete');

    Route::prefix('reports')->group(function (){
        Route::any('/exam','ReportsContoller@exam_report')->name('student.reports.exam');
        Route::any('/course','ReportsContoller@course_report')->name('student.reports.course');
        Route::any('/exam-leaderboard','ReportsContoller@exam_leaderboard_report')->name('student.reports.exam_leaderboard');
        Route::any('/term','ReportsContoller@term_report')->name('student.reports.term');
        Route::any('/attendance','ReportsContoller@attendance_report')->name('student.reports.attendance');
    });
    Route::prefix('course')->group(function () {
      Route::any('/','CourseController@index')->name('student.course.index');
      Route::prefix('contents')->group(function (){
        Route::any('/{id}','CourseContentController@content')->name('student.course.content')->where('id', '[0-9]+');
        Route::any('view/{id}/{content_session_id}','CourseContentController@view_content')->name('student.course.view_content');
        Route::get('survey_exam/{course_id}', 'CourseContentController@survey_exam')->name('student.course.survey_exam');
        Route::any('survey/{assign_exam_student_id}', 'CourseContentController@exit_survey')->name('student.course.exitsurvey');
        Route::get('survey_complete/{assign_exam_student_id}', 'CourseContentController@exit_survey_complete')->name('student.course.exit_survey_complete');
        Route::any('survey-complete/{assign_exam_student_id}', 'CourseContentController@survey')->name('student.course.survey');
        Route::post('/save-scorm-progress', 'CourseContentController@saveScormProgress')->name('student.course.save-scorm-progress');
        Route::post('/get-scorm-progress', 'CourseContentController@getScormProgress')->name('student.course.get-scorm-progress'); 
      });

      Route::any('/survey_exam/{id}','ExitSurveyController@survey_exam')->name('student.course.survey_exam');

      Route::any('/exit_survey/{id}','ExitSurveyController@exit_survey')->name('student.course.exit_survey');
      Route::any('/exit_survey_complete/{id}','ExitSurveyController@exit_survey_complete')->name('student.course.exit_survey_complete');

      Route::prefix('discussions')->group(function (){
        Route::any('/{id}','CourseDiscussionController@discussions')->name('student.course.discussions')->where('id', '[0-9]+');
        Route::any('/create/{id}','CourseDiscussionController@create_discussion')->name('student.course.create_discussion');
        Route::any('/edit/{cid}/{id}', 'CourseDiscussionController@edit_discussion')->name('student.course.edit_discussion');
        Route::any('/course/discussions/like', 'CourseDiscussionController@likePost')->name('student.course.like');
        Route::any('/course/discussion/follow', 'CourseDiscussionController@followPost')->name('student.course.follow');
        Route::any('/course/discussion/delete', 'CourseDiscussionController@deletePost')->name('student.course.delete');
        Route::any('/comment/{cid}/{id}','CourseDiscussionController@commentpage')->name('student.course.commentpage');
        Route::any('/comment/create', 'CourseDiscussionController@storeComment')->name('student.course.comment');
        Route::any('/comment/reply', 'CourseDiscussionController@replyComment')->name('student.course.replyComment');
        Route::any('/comment/delete', 'CourseDiscussionController@deleteComment')->name('student.course.deleteComment');
        Route::any('/comment/pin', 'CourseDiscussionController@pinComment')->name('student.course.pin_comment');
        Route::any('/comment/like-post', 'CourseDiscussionController@likePostCommentPage')->name('student.course.like_commentpage');
        Route::any('/comment/like', 'CourseDiscussionController@likeComment')->name('student.course.likeComment');
        Route::any('/discussion/comment/edit/{id}', 'CourseDiscussionController@editComment')->name('student.course.editComment');
        Route::any('/comment/editComment', 'CourseDiscussionController@editCommentPage')->name('student.course.editCommentPage');
      });
      Route::prefix('pages')->group(function (){
        Route::any('/{id}','CourseController@page')->name('student.course.page')->where('id', '[0-9]+');
        Route::any('/viewpage/{id}/{course_id}','CourseController@viewpage')->name('student.pages.viewpage');
      });
      Route::prefix('announcement')->group(function (){
        Route::any('/{id}','CourseAnnouncementController@index')->name('student.course.announcement')->where('id', '[0-9]+');
      });
      Route::prefix('outcomes')->group(function (){
        Route::any('/{id}','CourseOutcomesController@course_outcomes')->name('student.course.outcomes');
        Route::any('/outcomes_details/{id}','CourseOutcomesController@course_outcomes_details')->name('student.course.outcomes_details');
      });
      Route::prefix('quizzes')->group(function (){
        Route::any('/{id}','CourseQuizzesController@index')->name('student.course.quizzes');
      });
      Route::prefix('assignment')->group(function (){
        Route::any('/{id}','CourseAssignmentController@index')->name('student.course.assignment');  
      });
      Route::prefix('course_certificate')->group(function (){
          Route::any('/{id}','CourseCertificateController@index')->name('student.course_certificate.certificate');
      });

      Route::prefix('projects')->group(function (){
				Route::any('/{id}','CourseProjectController@index')->name('student.course.projects')->where('id', '[0-9]+');
				Route::any('/{id}/project_upload','CourseProjectController@project_upload')->name('student.course.projects.project_upload')->where('id', '[0-9]+');
        Route::any('/{id}/project_feedback','CourseProjectController@project_upload')->name('student.course.projects.project_feedback')->where('id', '[0-9]+');
				Route::any('/{id}/project_performance','CourseProjectController@project_performance')->name('student.course.projects.project_performance')->where('id', '[0-9]+');
			});

      Route::prefix('progress')->group(function (){
        Route::any('/{id}','CourseProgressController@index')->name('student.course.progress')->where('id', '[0-9]+');
        Route::any('fetch-student-progress','CourseProgressController@fetch_student_progress')->name('student.course.fetch_student_progress');
        Route::any('/{id}/view_question','CourseProgressController@view_question')->name('student.course.view_question');
      });
      


    });
    Route::any('/exam_review/{id}/{student_id}','StudentExaminationController@exam_review')->name('myexams.exam_review');
    Route::any('/examination','StudentExaminationController@index')->name('myexams.show');

    Route::any('/simple_online_exam','StudentExaminationController@simple_online_exam')->name('myexams.simple_online_exam');
    
    Route::any('/get_exam_meeting_details', 'StudentExaminationController@getExamMeetingDetails')->name('myexams.meet');
    Route::any('/examAuth', 'StudentExaminationController@examAuth')->name('myexams.examAuth');
    Route::post('/verify-webcam-image', 'StudentExaminationController@verifyWebcamImage')->name('verify.webcam.image');
    Route::get('/zoom_meeting','StudentExaminationController@showProcMeeting')->name('myexams.showProcMeeting');
    Route::any('/zoom_proctor_leave', 'StudentExaminationController@zoom_proctor_leave')->name('myexams.zoom_proctor_leave');
    Route::get('/clear-zoom-session', 'StudentExaminationController@clearZoomSession')->name('myexams.clearsession');
    Route::any('/examination-enrolment','ExamEnrolmentController@index')->name('examenrolment.show');
    Route::any('/examination-enrolment-form/{id?}','ExamEnrolmentController@examEnrolmentForm')->name('examenrolment.examEnrolmentForm');


    Route::any('/send_link_to_student/{exam_id}', 'SendEmailAnswerUploadController@send_link_to_student')->name('myexams.send_link_to_student');
    Route::any('/reupload_answersheet/{assign_exam_student_id}','StudentExaminationController@change_status')->name('answer_sheet.reupload_answersheet');


    /* Assignment */
    Route::prefix('assignments')->group(function () {
      Route::get('/','AssignmentExamController@index')->name('student.assignments');
      Route::get('/result/{id}', 'AssignmentExamController@assignment_result')->name('myassignment.result');
      Route::get('/download/file', 'AssignmentExamController@download')->name('download.file');
    });

    // =========Notification Panel=================
    Route::prefix('notification')->group(function () {
      Route::any('/inbox', 'NotificationPanelController@inbox')->name('student.notification.inbox');
      Route::get('/inbox_view/{id}', 'NotificationPanelController@inbox_view')->name('student.notification.inbox_view');
      Route::post('/change-status','NotificationPanelController@change_status')->name('student.notification.change_status');
    }); 
    Route::get('/holiday','HolidayContoller@index')->name('student.holiday.index');
    Route::prefix('routine')->group(function (){
      Route::any('/', 'RoutineContoller@index')->name('student.routine.index');
      Route::any('/fetch-events', 'RoutineContoller@fetch_events')->name('student.routine.fetch_events');
      Route::any('/join-online-class/{routine_id}', 'RoutineContoller@join_online_class')->name('student.routine.join_online_class');
    });
    /*//////////////////// Poll //////////////////////*/
    Route::prefix('poll')->group(function (){
        Route::any('/submit-poll-voting', 'PollController@savePollVote')->name('student.poll.submit');
    });
    /*//////////////////// Poll //////////////////////*/
    Route::get('/mytask','MytaskController@index')->name('student.mytask.index');
    Route::prefix('faq')->group(function (){        
        Route::any('/list','FaqController@faq_list')->name('student.faq.list');
        Route::any('/faq_search','FaqController@faq_search')->name('student.faq.faq_search');
        Route::any('/details/{faq_id}','FaqController@faq_details')->name('student.faq.details');
    });
    Route::get('/apply_course','ApplyCourseController@courseList')->name('student.apply_course.index');

    // ========= My Class =================
    Route::prefix('myclass')->group(function () {
      // schedule class
      Route::get('/scheduled', 'MyClassController@schedule_index')->name('student.myclass.scheduled.index');
      Route::get('/scheduled/view_location', 'MyClassController@schedule_form')->name('student.myclass.scheduled.view_location');
      // completed class
      Route::get('/completed', 'MyClassController@completed_index')->name('student.myclass.completed.index');
      Route::get('/completed/view_location/{routine_header_id}/{routine_id}', 'MyClassController@completed_form')->name('student.myclass.completed.view_location');
      Route::get('/completed/play_recording/{routine_id}', 'MyClassController@play_recording')->name('student.myclass.completed.play_recording');
    });

	  Route::prefix('myclass')->group(function () {

		// schedule class
		Route::get('/scheduled', 'MyClassController@schedule_index')->name('student.myclass.scheduled.index');
		Route::get('/scheduled/view_location', 'MyClassController@schedule_form')->name('student.myclass.scheduled.view_location');

		// completed class
		Route::get('/completed', 'MyClassController@completed_index')->name('student.myclass.completed.index');
		Route::get('/completed/view_location/{routine_header_id}/{routine_id}', 'MyClassController@completed_form')->name('student.myclass.completed.view_location');
    Route::get('/completed/play_recording/{routine_id}', 'MyClassController@play_recording')->name('student.myclass.completed.play_recording');
    Route::get('/zoom_meeting','MyClassController@showMeeting')->name('student.myclass.showMeeting');
    Route::get('/get-meeting-details','MyClassController@getMeetingDetails')->name('student.myclass.getMeetingDetails');
    Route::get('/clear-zoom-session', 'MyClassController@clearZoomSession')->name('student.myclass.zoom.session');

    Route::any('/live-lesson-plan/{routine_id}', 'MyClassController@live_lesson_plan')->name('student.routine.live_lesson_plan');
    Route::any('/pre-lesson-plan/{routine_id}', 'MyClassController@pre_lesson_plan')->name('student.routine.pre_lesson_plan');
    Route::any('/completed-lesson-plan/{routine_id}', 'MyClassController@completed_lesson_plan')->name('student.routine.completed_lesson_plan');
    Route::any('/view-leaderboard/{course_id}/{tlpcs_id}', 'MyClassController@view_leaderboard')->name('student.routine.view_leaderboard');
	});

  // ============== Marksheet =================
  Route::prefix('marksheet')->group(function () {
    Route::get('/','MarksheetController@index')->name('student.marksheet');
    Route::get('/view/{student_id}','MarksheetController@view')->name('student.marksheet.view');
    Route::get('/grade_details', 'MarksheetController@grade_details')->name('student.grading-certificate.marksheet.grade_details');
    Route::any('/marksheet_print/{student_id}','MarksheetController@marksheet_print')->name('student.student_marksheet_print.marksheet_print');
  });

  /*==== Exam Enrollment ===*/
  Route::prefix('exam-enrollment')->group(function () {
    Route::any('/', 'ExamEnrollmentController@index')->name('student.exam-enrollment.index');
    Route::any('/create/{examination_schedule_id}', 'ExamEnrollmentController@create')->name('student.exam-enrollment.create');
    Route::any('/dabs_create/{examination_schedule_id}/{program_id}/{university_program_id}', 'ExamEnrollmentController@dabs_create')->name('student.exam-enrollment.dabs_create');
    Route::any('/new/{examination_schedule_id}', 'ExamEnrollmentController@new_enrollment')->name('student.exam-enrollment.new_enrollment');
    Route::any('/dabs_new/{examination_schedule_id}', 'ExamEnrollmentController@dabs_new_enrollment')->name('student.exam-enrollment.dabs_new_enrollment');
    Route::any('/details', 'ExamEnrollmentController@student_details')->name('student.exam-enrollment.student_details');
    Route::post('/submit',  'ExamEnrollmentController@submitSelectedCourses')->name('student.exam-enrollment.submit');
    Route::post('/dabs_submit',  'ExamEnrollmentController@dabs_submitSelectedCourses')->name('student.exam-enrollment.dabs_submit');
    Route::any('/review/{examination_schedule_id}', 'ExamEnrollmentController@reviewSelectedCourses')->name('student.exam-enrollment.review');
    Route::any('/dabs-review/{examination_schedule_id}', 'ExamEnrollmentController@dabs_reviewSelectedCourses')->name('student.exam-enrollment.dabs_review');
    Route::any('/payment/{examination_schedule_id}', 'ExamEnrollmentController@payment')->name('student.exam-enrollment.payment');
    Route::any('/status/{application_id}', 'ExamEnrollmentController@status')->name('student.exam-enrollment.status');
    Route::any('/pay-now/{examination_schedule_id}/{program_id}', 'ExamEnrollmentController@pay_now')->name('student.exam-enrollment.pay_now');
    Route::any('/schedule-info/{examination_schedule_id}', 'ExamEnrollmentController@schedule_info')->name('student.exam-enrollment.schedule_info');
    Route::any('/rejection-reason/{examination_schedule_id}', 'ExamEnrollmentController@rejection_reason')->name('student.exam-enrollment.rejection_reason');
    Route::post('/final-submit',  'ExamEnrollmentController@finalSubmitApplication')->name('student.exam-enrollment.final_submit');
    Route::any('/delete/{id}','ExamEnrollmentController@delete')->name('student.exam-enrollment.delete');
    Route::any('/admit_card_print/{id}', 'ExamEnrollmentController@admit_card_print')->name('student.exam-enrollment.admit_card_print');
  });

  // Route::prefix('backlog-exam-enrollment')->group(function () {
  //   Route::any('/', 'BacklogExamEnrollmentController@index')->name('student.backlog-exam-enrollment.index');
  //   Route::any('/dabs_create/{examination_schedule_id}/{program_id}/{university_program_id}', 'BacklogExamEnrollmentController@dabs_create')->name('student.backlog-exam-enrollment.dabs_create');
  //   Route::any('/dabs_new/{examination_schedule_id}', 'BacklogExamEnrollmentController@dabs_new_enrollment')->name('student.backlog-exam-enrollment.dabs_new_enrollment');
  //   Route::any('/details', 'BacklogExamEnrollmentController@student_details')->name('student.backlog-exam-enrollment.student_details');
  //   Route::post('/dabs_submit',  'BacklogExamEnrollmentController@dabs_submitSelectedCourses')->name('student.backlog-exam-enrollment.dabs_submit');
  //   Route::any('/dabs-review/{examination_schedule_id}', 'BacklogExamEnrollmentController@dabs_reviewSelectedCourses')->name('student.backlog-exam-enrollment.dabs_review');
  //   Route::any('/pay-now/{examination_schedule_id}/{program_id}', 'BacklogExamEnrollmentController@pay_now')->name('student.backlog-exam-enrollment.pay_now');
  //   Route::any('/rejection-reason/{examination_schedule_id}', 'BacklogExamEnrollmentController@rejection_reason')->name('student.backlog-exam-enrollment.rejection_reason');
  //   Route::post('/final-submit',  'BacklogExamEnrollmentController@finalSubmitApplication')->name('student.backlog-exam-enrollment.final_submit');
  //   Route::any('/delete/{id}','BacklogExamEnrollmentController@delete')->name('student.backlog-exam-enrollment.delete');
  // });

    Route::prefix('backlog-exam-enrollment')->group(function () {
      Route::any('/', 'BacklogExamEnrollmentController@index')->name('student.backlog-exam-enrollment.index');
      Route::any('/dabs_create/{examination_schedule_id}/{program_id}/{university_program_id}', 'BacklogExamEnrollmentController@dabs_create')->name('student.backlog-exam-enrollment.dabs_create');
      Route::any('/dabs_new/{examination_schedule_id}/{program_id}', 'BacklogExamEnrollmentController@dabs_new_enrollment')->name('student.backlog-exam-enrollment.dabs_new_enrollment');
      Route::any('/details', 'BacklogExamEnrollmentController@student_details')->name('student.backlog-exam-enrollment.student_details');
      Route::post('/dabs_submit',  'BacklogExamEnrollmentController@dabs_submitSelectedCourses')->name('student.backlog-exam-enrollment.dabs_submit');
      Route::any('/dabs-review/{examination_schedule_id}/{program_id}', 'BacklogExamEnrollmentController@dabs_reviewSelectedCourses')->name('student.backlog-exam-enrollment.dabs_review');
      Route::any('/pay-now/{examination_schedule_id}/{program_id}', 'BacklogExamEnrollmentController@pay_now')->name('student.backlog-exam-enrollment.pay_now');
      Route::any('/rejection-reason/{examination_schedule_id}/{program_id}', 'BacklogExamEnrollmentController@rejection_reason')->name('student.backlog-exam-enrollment.rejection_reason');
      Route::post('/final-submit',  'BacklogExamEnrollmentController@finalSubmitApplication')->name('student.backlog-exam-enrollment.final_submit');
      Route::any('/delete/{id}','BacklogExamEnrollmentController@delete')->name('student.backlog-exam-enrollment.delete');
    });

    Route::prefix('time-table')->group(function (){
		Route::any('/', 'TimeTableController@index')->name('student.timetable.index');
		Route::any('/fetch-events', 'TimeTableController@fetchTimeTable')->name('student.timetable.fetch_events');
	});

    /*==== Review Exam Enrollment ===*/
    Route::prefix('review-exam-enrollment')->group(function () {
      Route::any('/', 'ExamReviewEnrollmentController@index')->name('student.review-exam-enrollment.index');
      Route::any('/create/{examination_schedule_review_id}', 'ExamReviewEnrollmentController@create')->name('student.review-exam-enrollment.create');
      Route::any('/new/{examination_schedule_review_id}', 'ExamReviewEnrollmentController@new_enrollment')->name('student.review-exam-enrollment.new_enrollment');
      Route::any('/details', 'ExamReviewEnrollmentController@student_details')->name('student.review-exam-enrollment.student_details');
      Route::post('/submit',  'ExamReviewEnrollmentController@submitSelectedCourses')->name('student.review-exam-enrollment.submit');
      Route::any('/review/{examination_schedule_review_id}', 'ExamReviewEnrollmentController@reviewSelectedCourses')->name('student.review-exam-enrollment.review');
      Route::any('/payment/{examination_schedule_review_id}', 'ExamReviewEnrollmentController@payment')->name('student.review-exam-enrollment.payment');
      Route::any('/pay-now/{examination_schedule_review_id}/{program_id}', 'ExamReviewEnrollmentController@pay_now')->name('student.review-exam-enrollment.pay_now');
      Route::any('/schedule-info/{examination_schedule_review_id}', 'ExamReviewEnrollmentController@schedule_info')->name('student.review-exam-enrollment.schedule_info');
      Route::any('/rejection-reason/{examination_schedule_review_id}', 'ExamReviewEnrollmentController@rejection_reason')->name('student.review-exam-enrollment.rejection_reason');
      Route::post('/final-submit',  'ExamReviewEnrollmentController@finalSubmitApplication')->name('student.review-exam-enrollment.final_submit');
      Route::any('/delete/{id}','ExamReviewEnrollmentController@delete')->name('student.review-exam-enrollment.delete');
    });

  Route::any('/exam-result-view', 'ExaminationResultViewController@result_view')->name('myexams.exam_result_view');
  Route::any('/getResultViewRow', 'ExaminationResultViewController@getResultViewRow')->name('ajax.getResultViewRow');

  Route::prefix('answer_sheet')->group(function () {
    Route::any('/answersheet_paper/{assign_exam_student_id}','AnswerSheetViewController@answersheet_paper')->name('studeanswer_sheet.answersheet_paper');
    Route::any('/answersheet/download/{assign_exam_student_id}/{section_id}', 'AnswerSheetViewController@download_answer_sheet')->name('answersheet.download');
  });

  /* ================== semester subject application ========================= */
  Route::prefix('semester_subject_application')->group(function () {
    Route::any('/','SemesterSubjectApplicationController@index')->name('student.semester_subject_application.index');
    // Route::any('/elective-form/{program_student_id}','SemesterSubjectApplicationController@form')->name('student.semester_subject_application.form');
    Route::any('/elective-form','SemesterSubjectApplicationController@form')->name('student.semester_subject_application.form');
    Route::any('/show','SemesterSubjectApplicationController@show')->name('student.semester_subject_application.show');
    Route::any('/apply-course','SemesterSubjectApplicationController@apply_course')->name('student.semester_subject_application.apply_course');
  });

  // Mentorship Logs
  Route::prefix('mentorship-logs')->group(function () {
    Route::any('/','MentorshipLogsController@index')->name('student.mentorship.index');
    Route::any('/ratings','MentorshipLogsController@rating')->name('student.mentorship.rating');
    Route::any('/student/mentorship/rating', 'MentorshipLogsController@storeRating')->name('student.mentorship.rating.store');
    Route::any('/reason','MentorshipLogsController@reason')->name('student.mentorship.reason');
    Route::any('/mentor-request','MentorshipLogsController@mentor_request')->name('student.mentorship.mentor_request');
  });

  /* Certificate */
  Route::prefix('certificate')->group(function () {
    Route::any('/','CertificateController@index')->name('student.certificate.index');
    Route::any('/view/{ind_student_certification_id}','CertificateController@view')->name('student.certificate.view');
    Route::any('/generate/{ind_student_certification_id}', 'CertificateController@course_certificate_preview')->name('student.certificate.course_certificate_preview');
  });

  Route::prefix('exam-routine')->group(function (){
    Route::any('/', 'ExamRoutineController@index')->name('student.exam_routine.index');
    Route::any('/fetch-events', 'ExamRoutineController@fetch_events')->name('student.exam_routine.fetch_events');
  });

});
});