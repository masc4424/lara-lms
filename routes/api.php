<?php



use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::prefix('edusmart')->group(function (){
	/* Authendication */
  Route::post('preLoginInfo', 'Api\Auth\LoginController@preLoginInfo');
	Route::post('login', 'Api\Auth\LoginController@login');
	Route::post('refresh', 'Api\Auth\LoginController@refresh');
	Route::post('forgotPassword', 'Api\Auth\LoginController@forgotApi');
	Route::post('validateOtp', 'Api\Auth\LoginController@verifyApi');
	Route::post('resetPassword', 'Api\Auth\LoginController@resetApi');
  Route::post('uploadClientLogo', 'Api\Auth\LoginController@uploadClientLogo');

	/* App Version */
	Route::post('getAppVersion','Api\Auth\LoginController@getAppVersion');

	/* Microsoft Authendication */
  Route::post('preMSLoginInfo', 'Api\Auth\MicrosoftAuthController@preMSLoginInfo');
	Route::post('mslogin', 'Api\Auth\MicrosoftAuthController@mslogin');

  /* Google Authendication */
  Route::post('preGoogleLoginInfo', 'Api\Auth\GoogleAuthController@preGoogleLoginInfo');
	Route::post('googlelogin', 'Api\Auth\GoogleAuthController@googlelogin');

  /* Apple Authendication */
  Route::post('preAppleLoginInfo', 'Api\Auth\AppleAuthController@preAppleLoginInfo');
	Route::post('applelogin', 'Api\Auth\AppleAuthController@applelogin');

	Route::group(['middleware' => ['oauth:api']], function (){
		/* Spash Screen */
		Route::get('validateAuthToken','Api\HomeController@validateAuthToken');

		/* Profile */
    Route::post('createUserAPI','Api\UserController@createUserAPI');
    Route::post('createBulkUserAPI','Api\UserController@createBulkUserAPI');
    Route::post('enrollStudentCourse','Api\UserController@enrollStudentInCourse');
		Route::post('updateProfileDetails','Api\UserController@updateProfileDetails');
		Route::post('updateProfileImage','Api\UserController@updateProfileImage');
		Route::post('changePassword','Api\UserController@changePassword');
    Route::post('matchFace','Api\UserController@matchFace');

		
		/* Home */
		Route::get('getProfileDetails','Api\HomeController@getProfileDetails');
		Route::get('getEnrolledProgramList','Api\HomeController@getEnrolledProgramList');
		Route::get('getScheduledClassDetails','Api\HomeController@getScheduledClassDetails');
		Route::get('getPendingTasks','Api\HomeController@getPendingTasks');
		Route::get('courseList','Api\HomeController@courseList');

    /* Routine */
    Route::get('getCalendarData','Api\RoutineController@getCalendarData'); // For Teacher & Student Both

		/* My Class */
		Route::get('getClassDetails','Api\RoutineController@getClassDetails'); // For Teacher & Student Both
    Route::get('getClassJoiningLink','Api\RoutineController@getClassJoiningLink');
    Route::get('getStudentListByClass','Api\RoutineController@getStudentListByClass'); // For Teacher Only

		/* My Course Details */
		Route::get('getCourseContentDetails','Api\CourseController@getCourseContentDetails');
		Route::get('CourseContentMaterialDetails','Api\CourseController@CourseContentMaterialDetails');
		Route::post('markCourseMaterialStatus','Api\CourseController@markCourseMaterialStatus');
		Route::post('updateCourseMaterialProgress','Api\CourseController@updateCourseMaterialProgress');
		Route::get('getCoursePages','Api\CourseController@getCoursePages');
    Route::get('getCourseStudents','Api\CourseController@getCourseStudents');
    Route::get('getUserCourses','Api\CourseController@getUserCourses');
    Route::post('updateCourseCompletion', 'Api\CourseController@updateCourseCompletion');
    Route::post('createCourseUserDetails', 'Api\CourseController@createCourseWithStudentAPI');

		/* Lesson Plan */
		Route::get('getAllLessonPlans','Api\LessonplanController@getAllLessonPlans');
    Route::get('getLessonPlansByClass','Api\LessonplanController@getLessonPlansByClass');
		Route::post('addLessonPlan','Api\LessonplanController@addLessonPlan');
		Route::post('removeLessonPlan','Api\LessonplanController@removeLessonPlan');
		Route::post('markCompleteLessonPlan','Api\LessonplanController@markCompleteLessonPlan');
		Route::post('markIncompleteLessonPlan','Api\LessonplanController@markIncompleteLessonPlan');
		Route::get('getLessonPlanExamDetails','Api\LessonplanController@getLessonPlanExamDetails');
    Route::post('startLessonQuizOrAssignment','Api\LessonplanController@startLessonQuizOrAssignment');
    Route::get('getLessonPlanExamStudents','Api\LessonplanController@getLessonPlanExamStudents');

    /* Poll & Servey */
    Route::get('getPoll','Api\PollController@getPoll');
    Route::post('savePollVote','Api\PollController@savePollVote');

		/* My Announcement */
		Route::get('getAnnouncements','Api\AnnouncementController@getAnnouncements');

		/* My Exam/Quiz/Assignment */
		Route::get('getExaminations','Api\ExaminationController@getExaminations');
		Route::post('initializeExamination','Api\ExaminationController@initializeExamination');
		Route::post('saveExamAnswered','Api\ExaminationController@saveExamAnswered');
		Route::post('saveExamAnsweredFile','Api\ExaminationController@saveExamAnsweredFile');
		Route::get('getExaminationResult','Api\ExaminationController@getExaminationResult');
    Route::get('getQuizQuestionAnswer','Api\ExaminationController@getQuizQuestionAnswer');

		/* Report API */
		Route::post('getExaminationReport','Api\ReportController@getExaminationReport');
		Route::post('getCourseReport','Api\ReportController@getCourseReport');
		Route::post('getExamLeaderboardReport','Api\ReportController@getExamLeaderboardReport');
		Route::post('getTermReport','Api\ReportController@getTermReport');
		Route::post('getAttendanceReport','Api\ReportController@getAttendanceReport');

		/* FAQ Teacher/Student */
		Route::get('faqcategory', 'Api\FaqController@faqCategory');
		Route::get('getFaqs', 'Api\FaqController@getFaqs');

		/* Support Teacher/Student */
		Route::get('getSupportData', 'Api\HomeController@getSupportData');

    /* Attendance (For Teacher Only) */
    Route::post('markAttendance', 'Api\AttendanceController@markAttendance');
    Route::post('getAttendaceByFace', 'Api\AttendanceController@getAttendaceByFace');	    

		/*Teacher */
		Route::get('getRoleList', 'Api\UserController@getRoleList');
		Route::post('submitRole', 'Api\UserController@submitRole');


		/*Teacher Porgrams & Semester*/
		Route::get('getAcademicsList', 'Api\HomeController@getAcademicsList');
		Route::get('getTeacherExam', 'Api\ExaminationController@getTeacherExam');


		/* FAQ Teacher */
		Route::get('getNotification', 'Api\NotificationController@getNotification');
		Route::any('getExamLeaderboard', 'Api\ExaminationController@getExamLeaderboard');
		Route::any('getStudentPerformance', 'Api\ExaminationController@getStudentPerformance');


		// Notification Status update //
		Route::any('changeNotificationStatus', 'Api\NotificationController@changeNotificationStatus');

		// Announcement Status update //
		Route::any('changeAnnouncementStatus', 'Api\AnnouncementController@changeAnnouncementStatus');


    /* Load Testing */
    Route::post('loadTest', 'Api\LoadTestController@index');
	});

});

Route::prefix('arivoo-ai')->group(function () {
	Route::post('proctoringResponse', 'Api\Auth\ProctoringController@proctoringResponse');
});

Route::prefix('v1')->group(function () {
    Route::get('/courses', [App\Http\Controllers\Api\CourseListController::class, 'index']);
    Route::post('/mark-complete', [App\Http\Controllers\Api\MarkCourseCompleteController::class, 'markComplete']);
    Route::post('/reset-course', [App\Http\Controllers\Api\ResetCourseController::class, 'resetCourse']);
    Route::post('/reactivate-course', [App\Http\Controllers\Api\ReactivateCourseController::class, 'reactivate']);

    Route::get('/course-reactivation-demo-data', [App\Http\Controllers\Api\ReactivateCourseController::class, 'demoData']);
});

Route::prefix('arivoo-testguard')->group(function (){
  /* Authendication */
	Route::post('login', 'TestGuardApi\Auth\LoginController@login');
  Route::group(['middleware' => ['oauth:api']], function (){
    /* Dashboard Schedules */
    Route::get('getSchedules', 'TestGuardApi\HomeController@getSchedules');

    /* Get Schedule By Exam Id */
    Route::get('getSchedule', 'TestGuardApi\ExaminationController@getSchedule');
    
    /* Get assigned Students By Exam Id */
    Route::get('getAssignedStudents', 'TestGuardApi\ExaminationController@getAssignedStudents');

    /* Get Question Paper By Exam Id */
    Route::get('getQuestionPaper', 'TestGuardApi\ExaminationController@getQuestionPaper');

    /* Submit Result and Save */
    Route::post('saveExamAnswered','TestGuardApi\ExaminationController@saveExamAnswered');
    
  });
});

Route::prefix('edusmart-app')->group(function () {
  Route::post('external-sso-login', 'RestApi\ExternalSsoController@login');
  Route::post('external-sso-logout', 'RestApi\ExternalSsoController@logout');
  Route::group(['middleware' => ['check.client.secret:api']], function (){
    Route::get('checkAppConfiguration', 'RestApi\BaseController@checkAppConfiguration');
		//SSO Login
		Route::get('lmsssoTokenValidation', 'RestApi\SsoLoginRestController@lmsssoTokenValidation');

    //Internal Calling API
    Route::post('syncUserDataToCentralDomain', 'RestApi\UserController@syncUserDataToCentralDomain');
		Route::post('user/createStudentAPI', 'RestApi\StudentController@createStudentAPI');

    Route::post('user/createTeachers', 'RestApi\UserController@createTeachers');
    Route::post('user/createStaff', 'RestApi\UserController@createStaff');

    /*Update Program Semster Course for students*/
    Route::post('student/updateAcademicInfo', 'RestApi\StudentAcademicInfoController@updateStudentAcademicInfo');

    /*Program Couse Semester*/
    Route::prefix('programcoursesemester')->group(function () {
      Route::get('get/{erp_id?}', 'RestApi\ProgramCourseSemesterController@getTerms');
      Route::post('program-course-semester-mapping', 'RestApi\ProgramCourseSemesterController@programCourseSemesterMapping');
    });

    /*Program Couse Semester*/
    Route::prefix('courseteacher')->group(function () {
      //Route::get('get/{erp_id?}', 'RestApi\ProgramCourseSemesterController@getTerms');
      Route::post('courseteacher-mapping', 'RestApi\CourseTeacherController@courseteacherMapping');
    });

    /*Couse Section Student*/
    Route::prefix('course-section-student')->group(function () {
      Route::get('get/{erp_id?}', 'RestApi\CourseSectionStudentController@getCourseSectionStudent');
      Route::post('course-section-student-mapping', 'RestApi\CourseSectionStudentController@upsertCourseSectionStudent');
    });

    /*Term*/
    Route::prefix('terms')->group(function () {
      Route::get('get/{erp_id?}', 'RestApi\TermController@getTerms');
      Route::post('upsert', 'RestApi\TermController@upsertTerms');
      Route::post('delete', 'RestApi\TermController@deleteTerm');
    });

    /*Gender*/
    Route::prefix('genders')->group(function () {
      Route::get('get/{erp_id?}', 'RestApi\GenderController@getGenders');
      Route::post('upsert', 'RestApi\GenderController@upsertGenders');
    });

    /*Program*/
    Route::prefix('programs')->group(function () {
      Route::get('get/{erp_id?}', 'RestApi\ProgramController@getPrograms');
      Route::post('upsert', 'RestApi\ProgramController@upsertPrograms');
      Route::post('delete', 'RestApi\ProgramController@deleteProgram');
    });

    /*Course*/
    Route::prefix('courses')->group(function () {
      Route::get('get/{erp_id?}', 'RestApi\CourseController@getCourses');
      Route::post('upsert', 'RestApi\CourseController@upsertCourses');
      Route::post('delete', 'RestApi\CourseController@deleteCourse');
    });

    /*Routine Category*/
    Route::prefix('routine-categories')->group(function () {
      Route::get('get/{erp_id?}', 'RestApi\RoutineCategoryController@getRoutineCategories');
      Route::post('upsert', 'RestApi\RoutineCategoryController@upsertRoutineCategories');
    });

    /*Routine*/
    Route::prefix('routine')->group(function () {
      Route::post('create', 'RestApi\RoutineController@createRoutine');
      Route::post('update', 'RestApi\RoutineController@updateRoutine');
      Route::post('delete', 'RestApi\RoutineController@deleteRoutine');
      Route::get('get-students', 'RestApi\RoutineController@getStudentListByClass');
    });

		/*Exam Type*/
    Route::prefix('examType')->group(function () {
      Route::get('get/{erp_id?}', 'RestApi\ExamTypeController@getExamTypes');
      Route::post('upsert', 'RestApi\ExamTypeController@upsertExamtype');
    });

		/*Question Difficulty*/
    Route::prefix('question-difficulty')->group(function () {
      Route::get('get/{erp_id?}', 'RestApi\QuestionDifficultyController@getQuestionDifficulty');
      Route::post('upsert', 'RestApi\QuestionDifficultyController@upsertQuestionDifficulty');
    });

		/*Question Category*/
    Route::prefix('question_categories')->group(function () {
      Route::get('get/{erp_id?}', 'RestApi\QuestionCategoryController@getQuestionCategory');
      Route::post('upsert', 'RestApi\QuestionCategoryController@upsertQuestionCategory');
    });

		/* Partial Mark Rules*/
    Route::prefix('partial_mark_rules')->group(function () {
      Route::get('get/{erp_id?}', 'RestApi\PartialMarkRulesController@getPartialMarkRules');
      Route::post('upsert', 'RestApi\PartialMarkRulesController@upsertPartialMarkRules');
    });

		/* Grading Scheme*/
    Route::prefix('grading_scheme')->group(function () {
      Route::get('get/{erp_id?}', 'RestApi\GradingSchemeController@getGradingScheme');
      Route::post('upsert', 'RestApi\GradingSchemeController@upsertGradingScheme');
    });

		/* Degree Type*/
    Route::prefix('degree_type')->group(function () {
      Route::get('get/{erp_id?}', 'RestApi\DegreeTypeController@getDegreeType');
      Route::post('upsert', 'RestApi\DegreeTypeController@upsertDegreeType');
    });

		/* Course Type*/
    Route::prefix('course_type')->group(function () {
      Route::get('get/{erp_id?}', 'RestApi\CourseTypeController@getCourseType');
      Route::post('upsert', 'RestApi\CourseTypeController@upsertCourseType');
    });

		/* Course Categories*/
		Route::prefix('course_categories')->group(function () {
      Route::get('get/{erp_id?}', 'RestApi\CourseCategoriesController@getCourseCategories');
      Route::post('upsert', 'RestApi\CourseCategoriesController@upsertCourseCategories');
    });

    /* Level of Study*/
		Route::prefix('level_of_study')->group(function () {
      Route::get('get/{erp_id?}', 'RestApi\LevelOfStudyController@getLevelOfStudy');
      Route::post('upsert', 'RestApi\LevelOfStudyController@upsertLevelOfStudy');
    });

    /* Term Nature */
		Route::prefix('term_nature')->group(function () {
      Route::get('get/{erp_id?}', 'RestApi\TermNatureController@getTermNature');
      Route::post('upsert', 'RestApi\TermNatureController@upsertTermNature');
    });

    /* Term Type */
		Route::prefix('term_type')->group(function () {
      Route::get('get/{erp_id?}', 'RestApi\TermTypeController@getTermType');
      Route::post('upsert', 'RestApi\TermTypeController@upsertTermType');
    });

    /* PO */
		Route::prefix('po')->group(function () {
      Route::get('get/{erp_id?}', 'RestApi\POController@getPO');
      Route::post('upsert', 'RestApi\POController@upsertPO');
    });

    /* Holiday Type */
		Route::prefix('holiday_type')->group(function () {
      Route::get('get/{erp_id?}', 'RestApi\HolidayTypeController@getHolidayType');
      Route::post('upsert', 'RestApi\HolidayTypeController@upsertHolidayType');
    });
    
    /* Section */
		Route::prefix('section')->group(function () {
      Route::get('get/{erp_id?}', 'RestApi\SectionController@getSection');
      Route::post('upsert', 'RestApi\SectionController@upsertSection');
    });

    /* Camera */
		Route::prefix('camera')->group(function () {
      Route::get('get/{erp_id?}', 'RestApi\CameraController@getCamera');
      Route::post('upsert', 'RestApi\CameraController@upsertCamera');
    });

    /* RFID */
		Route::prefix('rfid')->group(function () {
      Route::get('get/{erp_id?}', 'RestApi\RFIDController@getRFID');
      Route::post('upsert', 'RestApi\RFIDController@upsertRFID');
    });

    /* Question Type */
		Route::prefix('question_type')->group(function () {
      Route::get('get/{erp_id?}', 'RestApi\QuestionTypeController@getQuestionType');
      Route::post('upsert', 'RestApi\QuestionTypeController@upsertQuestionType');
    });

    /* FAQ */
		Route::prefix('faq')->group(function () {
      Route::get('get/{erp_id?}', 'RestApi\FaqController@getFaq');
      Route::post('upsert', 'RestApi\FaqController@upsertFaq');
    });

    /* External Link */
		Route::prefix('external_link')->group(function () {
      Route::get('get/{erp_id?}', 'RestApi\ExternalLinkController@getExternalLink');
      Route::post('upsert', 'RestApi\ExternalLinkController@upsertExternalLink');
    });

    Route::prefix('term_category')->group(function () {
      Route::get('get/{erp_id?}', 'RestApi\TermCategoryController@getTermCategory');
      Route::post('upsert', 'RestApi\TermCategoryController@upsertTermCategory');
      Route::post('delete', 'RestApi\TermCategoryController@deleteTermCategory');
    });

    Route::prefix('venue')->group(function () {
      Route::get('get/{erp_id?}', 'RestApi\VenueController@getVenue');
      Route::post('upsert', 'RestApi\VenueController@upsertVenue');
    });

    Route::prefix('profile_image')->group(function () {
      Route::get('get/{erp_id?}', 'RestApi\ProfileImageController@getVenue');
      Route::post('upsert', 'RestApi\ProfileImageController@upsertUserProfileImage');
    });

    Route::prefix('holiday')->group(function () {
      Route::get('get/{erp_id?}', 'RestApi\HolidayController@getHoliday');
      Route::post('upsert', 'RestApi\HolidayController@upsertHoliday');
    });


    /*Routine Time Table*/
    Route::prefix('timetable')->group(function () {
      Route::post('create', 'RestApi\TimeTableController@createTimeTable');
      Route::post('update', 'RestApi\TimeTableController@updateRoutine');
      Route::post('delete', 'RestApi\TimeTableController@deleteRoutine');
    });
    
  });
});











