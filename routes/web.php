<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\QuestionnaireController;
use App\Http\Controllers\FacultyController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SubjectLoadController;
use App\Http\Controllers\StudEvalQuestController;
use App\Http\Controllers\EvaluationController;
use App\Http\Controllers\RestrictionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AddEvalController;
use App\Http\Controllers\StudEvalController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\EvalQuestController;
use App\Http\Controllers\BinController;
use App\Http\Controllers\SMSController;
use App\Http\Controllers\SentimentController;
use App\Http\Controllers\FacSideController;
use App\Http\Controllers\RegistrarController;
use App\Http\Controllers\GuidanceController;
use App\Http\Controllers\MisController;
use App\Http\Controllers\GBinController;
use App\Http\Controllers\RegBinController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::middleware(['auth', 'role:Guidance'])->group(function () {
    Route::get('/admin-dashboard', [DashboardController::class, 'adminDashboard'])->name('admin.dashboard');
    Route::get('/change_pass', [UserController::class, 'admin_pass'])->name('admin_pass');
    Route::put('/change_pass', [UserController::class, 'adminpass'])->name('adminpass');
    // Route::get('/admin-profile', [DashboardController::class ,'guidanceprofile'])->name('profileGuidance');

    Route::get('/guidance_profile', [GuidanceController::class, 'index'])->name('profile.guidance');
    Route::put('/guidance_profile',  [GuidanceController::class, 'update'])->name('guidanceprofile.update');
    //EVALUATION
    Route::get('/add', [AddEvalController::class, 'index'])->name('adds.index');
    Route::post('/add', [AddEvalController::class, 'store'])->name('adds.store');
    Route::get('/eval_quest/{schoolYear}/{semester}', [EvalQuestController::class, 'index'])->name('evalquest.index');
    Route::get('/evaluation', [EvaluationController::class, 'index'])->name('evaluations.index');
    Route::put('/evaluation/{evaluationId}', [EvaluationController::class, 'update'])->name('evaluations.update');
    Route::get('/getQuestions/{evaluationId}', [EvaluationController::class, 'getQuestions']);
    Route::get('/getFilename/{evaluationId}', [EvaluationController::class, 'getFilename']);
    Route::put('/updateStatus/{evaluationId}', [EvaluationController::class, 'updateStatus']);
    Route::put('/update-date/{evaluationId}', [EvaluationController::class, 'update_date']);
    // CRITERIA
    Route::get('/criteria', [CategoryController::class, 'index'])->name('criterias.index');
    Route::post('/criteria', [CategoryController::class, 'store'])->name('criterias.store');
    Route::put('/criteria/{criteria}', [CategoryController::class, 'update'])->name('criterias.update');
    Route::get('/criteria/{criteria}/archive', [CategoryController::class, 'archive'])->name('criterias.archive');
    Route::post('/store-recommendation', [CategoryController::class, 'recom'])->name('recom');
    //QUESTIONNAIRE
    Route::get('/question', [QuestionnaireController::class, 'index'])->name('questions.index');
    Route::post('/question', [QuestionnaireController::class, 'store'])->name('questions.store');
    Route::put('/questionnaire/{question}', [QuestionnaireController::class, 'update'])->name('questions.update');
    Route::get('/questions/{question}/archive', [QuestionnaireController::class, 'archive'])->name('questions.archive');

    Route::post('/store-questionnaire', [EvalQuestController::class, 'store'])->name('storeQuestionnaire');

    //RESTRICTION
    Route::get('/restriction', [RestrictionController::class, 'index'])->name('restrictions.index');
    Route::post('/restriction', [RestrictionController::class, 'store'])->name('restrictions.store');
    Route::get('/get-students', [RestrictionController::class, 'getStudents']);
    Route::get('/view_restrict/subjects/{faculty_id}', [RestrictionController::class, 'show'])->name('faculties.subject');
    //FACULTY
    Route::get('/faculty', [FacultyController::class, 'index'])->name('faculties.index');
    Route::get('/get-department-name/{department_id}', [FacultyController::class, 'getDepartmentName']);
    Route::post('/faculty', [FacultyController::class, 'store'])->name('faculties.store');
    Route::put('/faculty/{faculty}', [FacultyController::class, 'update'])->name('faculties.update');
    Route::get('/faculty/{faculty}/archive', [FacultyController::class, 'archive'])->name('faculties.archive');
    Route::get('/faculty/subjects/{faculty}/{program}', [FacultyController::class, 'showSubjects'])->name('faculty.subjects');
    Route::get('/report/{facultyName}/{subjectName}/{program}', [FacultyController::class, 'report'])->name('reports.report');
    Route::get('/transaction-list/{facultyName}/{subjectName}/{program}', [FacultyController::class, 'transaction'])->name('transactions');
    Route::get('/transaction/{transactionNum}/{evaluation}/{faculty}/{sub}', [FacultyController::class, 'transDetails'])->name('transaction.details');
    //STUDENT
    Route::get('/student', [StudentController::class, 'index'])->name('students.index');
    Route::put('/student/{stud_id}', [StudentController::class, 'update'])->name('students.update');
    //REPORT
    Route::get('/submitted', [ReportController::class, 'submitted'])->name('list');
    Route::get('/nonsubmitted', [ReportController::class, 'nonSubmitted'])->name('nonSubmitted');
    Route::get('/export/pdf', [ReportController::class, 'exportPdf'])->name('export-pdf');
    Route::get('/reports', [ReportController::class, 'report'])->name('reports');
    Route::get('/reportDetail/{sy}/{sem}', [ReportController::class, 'reportDetails'])->name('reportDetails');
    Route::get('/fac_list/{sy}/{sem}', [ReportController::class, 'fac_list'])->name('fac_list');
    Route::get('/student/list/{sy}/{sem}', [ReportController::class, 'student_list'])->name('student_list');
    Route::get('/fac_load/{faculty}/{sy}/{sem}', [ReportController::class, 'subject_list'])->name('subject_list');
    Route::get('/sub_detail/{facultyName}/{subjectName}/{sy}/{sem}/{program}', [ReportController::class, 'subDetails'])->name('subDetail');
    Route::get('/transaction/list/{facultyName}/{subjectName}/{program}/{sy}/{sem}', [ReportController::class, 'trans_list'])->name('trans_list');
    Route::get('/transaction/details/{transactionNum}/{evaluation}/{faculty}/{sub}/{sy}/{sem}/{program}', [ReportController::class, 'trans_list_details'])->name('trans_details');
    Route::get('/sub/non/list/{sy}/{sem}', [ReportController::class, 'lists'])->name('lists');
    Route::get('/sub/list/{sy}/{sem}', [ReportController::class, 'sublists'])->name('sublists');
    // Route::get('/generate-pdf/{facultyName}/{middle}/{lastname}/{subjectcode}/{subjectName}', [ReportController::class, 'generatePDF'])->name('generate-pdf');
    // USER
    // Route::get('/user', [UserController::class, 'index'])->name('usersindex');
    // Route::post('/user', [UserController::class, 'store'])->name('users.store');
    // Route::put('/user/{user}', [UserController::class, 'update'])->name('users.update');
    // Route::get('/user/{user}/archive', [UserController::class, 'archive'])->name('users.archive');
    // Route::post('/send-credentials/{id_number}', [UserController::class, 'sendUserCredentialsEmail']);
    Route::post('/send-all', [UserController::class, 'sendCredentialsToAll'])->name('send');
    Route::post('/selected', [UserController::class, 'sendCredentialsToSelected'])->name('selected.credentials');
    //Route::post('/send-sms/{id_number}', [SMSController::class, 'sendSmsToUser'])->name('send-sms');
    //SENTIMENT
    Route::get('/sentiment', [SentimentController::class, 'index'])->name('sentiment.index');
    Route::post('/sentiment', [SentimentController::class, 'store'])->name('sentiment.store');
    Route::post('/sentiment/{sentiment}', [SentimentController::class, 'editWord'])->name('sentiment.editWord');
    Route::post('/sentiment-update', [SentimentController::class, 'update'])->name('sentiment.update');
    //BIN
    Route::get('/gbin', [GBinController::class, 'criteria'])->name('gbincriteria');
    Route::post('/gbin/{criteriaId}/restore', [GBinController::class, 'restore'])->name('gbinrestore');
    Route::post('/gdelete/{criteriaId}/restore', [GBinController::class, 'criteria_delete'])->name('delete_criteria');
    Route::post('/gbin/{questionId}/question', [GBinController::class, 'question'])->name('gbinquestion');
    Route::post('/gdelete/{questionId}/question', [GBinController::class, 'question_delete'])->name('delete_quest');
    Route::post('/gbin/{evaluationId}/evaluation', [GBinController::class, 'evaluation'])->name('gbinevaluation');
    Route::post('/gdelete/{evaluationId}/evaluation', [GBinController::class, 'evaluation_delete'])->name('delete_eval');
    Route::post('/gbin/{userId}/user', [GBinController::class, 'user'])->name('gbinuser');
    Route::post('/gdelete/{userId}/user', [GBinController::class, 'user_delete'])->name('delete_user');
});

Route::middleware(['auth', 'role:Student'])->group(function () {
    Route::get('/student-dashboard', [DashboardController::class, 'studentDashboard'])->name('student.dashboard');
    Route::get('/eval', [StudEvalController::class, 'index'])->name('studeval.index');
    //Route::get('/faculty-details', [StudEvalController::class, 'facultyDetails'])->name('eval.faculty');

    Route::get('/eval_questionnaire/{evaluation}/{faculty}/{sub}/{sy}/{sem}', [StudEvalQuestController::class, 'index'])->name('eval.index');
    Route::get('/done-eval', [StudEvalQuestController::class, 'done'])->name('done');
    Route::post('/submit_evaluation', [StudEvalQuestController::class, 'submitEvaluation'])->name('submit_evaluation');
    Route::get('/evaluation-done/{evaluation}/{faculty}/{sub}/{sy}/{sem}', [StudEvalController::class, 'show'])->name('evaluation_done');
    //Route::get('/translate-comment', [StudEvalQuestController::class, 'translateComment'])->name('translate_comment');
    Route::post('/translate-comment', [StudEvalQuestController::class, 'translateComment'])->name('translate.comment');

    //PROFILE
    Route::get('/stud-profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/stud-profile', [UserController::class, 'changepass'])->name('profile.changepass');
    Route::get('/grades', [ProfileController::class, 'subGrade'])->name('subGrade');

    Route::get('/prospectus', [StudentController::class, 'prospectus'])->name('prospectus');
    Route::get('/enrollment-record', [StudentController::class, 'enrollment_record'])->name('enrollment_record');
    Route::get('/gradesheet', [StudentController::class, 'gradesheet'])->name('gradesheet');

    Route::get('/generate-qrcode', [StudentController::class, 'generate'])->name('generate.qrcode');
});

Route::middleware(['auth', 'role:Program Head'])->group(function () {
    Route::get('/ph-dashboard', [DashboardController::class, 'departmentDashboard'])->name('ph.dashboard');
    //PROFILE
    Route::get('/profile', [DepartmentController::class, 'index'])->name('profile.department');
    Route::put('/profile',  [DepartmentController::class, 'update'])->name('profile.update');
    Route::get('/faculty_list',  [DepartmentController::class, 'facultyList'])->name('facultyList.faculty');
    Route::get('/faculty_sub/{faculty}/{program}',  [DepartmentController::class, 'subjects'])->name('subjects.faculty');
    Route::get('/faculty_result/{facultyName}/{subjectName}/{program}',  [DepartmentController::class, 'result'])->name('result.faculty');
    Route::put('/dep-profile', [UserController::class, 'depchangepass'])->name('profile.depchangepass');

    Route::get('/faculty-sy', [DepartmentController::class, 'fac_index'])->name('fac.list');
    Route::post('/faculty-list', [DepartmentController::class, 'faclist'])->name('listoffaculty');
    Route::get('/faculty-sub/{faculty}/{program}/{sy}/{sem}', [DepartmentController::class, 'fac_subject'])->name('listOfSubject');
    Route::get('/get-student-data/{faculty}/{program}/{sy}/{sem}/{code}/{subcode}/{subject}', [DepartmentController::class, 'getStudentData'])->name('getStudentData');

    Route::get('/dep_report/{sy}/{sem}',  [DepartmentController::class, 'dep_report'])->name('dep_report');
    Route::get('/faculty/list/report/{sy}/{sem}',  [DepartmentController::class, 'faculty_list'])->name('faculty_list');
    Route::get('/subject/list/report/{faculty}/{program}/{sy}/{sem}',  [DepartmentController::class, 'subject_load'])->name('subject_load');
    Route::get('/result/subject/report/{facultyName}/{subjectName}/{program}/{sy}/{sem}',  [DepartmentController::class, 'subject_report'])->name('subject_report');

    Route::get('/user_dash', [DepartmentController::class, 'userlist'])->name('userlist');

    Route::get('/enrollement', [DepartmentController::class, 'enroll_index'])->name('enrollement');
    Route::get('/enroll_students', [DepartmentController::class, 'enroll_students'])->name('enroll_students');
    Route::get('/enroll_record/{id}', [DepartmentController::class, 'enroll_record'])->name('enroll_record');
    Route::get('/subject', [DepartmentController::class, 'subject_list'])->name('subjects');
    Route::post('/store-pre-requisite', [DepartmentController::class, 'storePreRequisite'])->name('storePreRequisite');
    Route::put('/update-subject/{subject}', [DepartmentController::class, 'updateSubject'])->name('updateSubject');
    Route::get('/curriculum', [DepartmentController::class, 'curriculum_index'])->name('curriculum_index');
    Route::post('/curriculum_post', [DepartmentController::class, 'curriculum_store'])->name('curriculum_store');
    Route::get('/curriculum_subject/{name}', [DepartmentController::class, 'curriculum_sub'])->name('curriculum_sub');
    Route::post('/assign-subject', [DepartmentController::class, 'assign_subject'])->name('assign.subject');
    Route::get('/school_year', [DepartmentController::class, 'school_index'])->name('school_index');
    Route::post('/school_post', [DepartmentController::class, 'sy_store'])->name('sy_post');
    Route::put('/school_year/{evalId}', [DepartmentController::class, 'sy_update'])->name('sy_update.update');
    Route::get('/school_year/{eval}/archive', [DepartmentController::class, 'sy_archive'])->name('sy_archive.archive');
    Route::post('/school_year/classlist', [DepartmentController::class, 'ph_classlist'])->name('ph_classlist');

    Route::get('/student-list-department', [DepartmentController::class, 'studentlist'])->name('ph.studentlist');
    Route::get('/student-list-gradesheet/{idno}', [DepartmentController::class, 'studGrade'])->name('studGrade');

    Route::get('/request-change-grade', [DepartmentController::class, 'request'])->name('ph.request');
    Route::get('/get-request-details/{reqId}', [DepartmentController::class, 'getRequestDetails'])->name('get.request.details');
    Route::post('/update-request-status', [DepartmentController::class, 'updateStatus']);

    Route::post('/verify-grade', [DepartmentController::class, 'verifiedGrade']);
    Route::get('/message-verified', [DepartmentController::class, 'message_verified'])->name('ph.message');

    Route::get('/faculty-list-submission', [DepartmentController::class, 'faclistsub'])->name('faclistsub');
    Route::post('/submission-faculty-list', [DepartmentController::class, 'subfaclist'])->name('subfaclist');
    Route::get('/submission-details/{facid}', [DepartmentController::class, 'submissionDetails'])->name('submissionDetails');

    Route::get('/dean-lists', [DepartmentController::class, 'deanlistindex'])->name('deanlistindex');
    Route::get('/dean-list-sy', [DepartmentController::class, 'deanlist'])->name('deanlist');
    Route::get('/dean-details/{stud_id}', [DepartmentController::class, 'deanDetails'])->name('deanDetails');

    Route::get('/grade-submission', [DepartmentController::class, 'gradesub'])->name('gradesub');
    Route::get('/list-grade-submission', [DepartmentController::class, 'gradesubmissions'])->name('gradesubmissions');
    //Route::get('/sidebar', [DepartmentController::class, 'count']);
});

Route::middleware(['auth', 'role:Faculty'])->group(function () {
    Route::get('/faculty-dashboard', [DashboardController::class, 'faculty_dash'])->name('fac.dashboard');
    Route::get('/faculty/profile', [FacSideController::class, 'facultyprofile'])->name('profileFaculty');
    Route::put('/faculty-password', [FacSideController::class, 'facchangepass'])->name('profile.facultyPass');

    Route::get('/faculty/list', [FacSideController::class, 'index'])->name('listSy');
    Route::post('/getSections', [FacSideController::class, 'getSections'])->name('getSections');
    Route::post('/upload/grades/{schoolYear}/{semester}/{subcode}/{subject}/{class}', [FacSideController::class, 'uploadGrades'])->name('upload.grades');
    Route::get('/faculty/studentList/{schoolYear}/{semester}/{class}/{subcode}/{subject}', [FacSideController::class, 'getList'])->name('studentList');
    Route::post('/update-grades', [FacSideController::class, 'updateGrades'])->name('update.grades');
    Route::post('/deploy-grades', [FacSideController::class, 'deployGrades'])->name('deploy.grades');

    Route::post('/submit-request', [FacSideController::class, 'submitRequest'])->name('submit.request');
    Route::post('/update-grade-status', [FacSideController::class, 'submitGrade']);
    Route::get('/message', [FacSideController::class, 'message'])->name('message');

    Route::get('/faculty/studlist', [FacSideController::class, 'reg_index'])->name('reg_listSy');
    Route::post('/getstudent', [FacSideController::class, 'getStudent'])->name('getStudent');
    Route::get('/enrolled-student', [FacSideController::class, 'stud_list'])->name('enrolled_student');
    Route::get('/faculty/enrolledStudent/{schoolYear}/{semester}/{class}/{subcode}/{subject}', [FacSideController::class, 'studgetList'])->name('enrolledStudent');

    Route::get('/fac_students_record', [FacSideController::class, 'fac_record_students'])->name('fac_students_record');
    Route::get('/fac_enroll_record/{id}', [FacSideController::class, 'fac_student_record'])->name('fac_record');
    Route::get('/export-all-grade', [FacSideController::class, 'exportAllGrades'])->name('export.all.grd');
});

//Registrar

Route::middleware(['auth', 'role:Registrar'])->group(function () {
    Route::get('/registrar-dashboard', [DashboardController::class, 'registrar_dash'])->name('reg.dashboard');

    Route::get('/registrar_profile', [RegistrarController::class, 'registrar_index'])->name('profile.registrar');
    Route::put('/registrar_profile', [RegistrarController::class, 'registrar_update'])->name('registrarprofile.update');

    Route::get('/reg_change_pass', [UserController::class, 'reg_pass'])->name('reg_pass');
    Route::put('/reg_change_pass', [UserController::class, 'regpass'])->name('regpass');
    Route::get('/registrar-sy', [RegistrarController::class, 'reg_index'])->name('reg_index');
    Route::post('/registrar-sy', [RegistrarController::class, 'store'])->name('reg.store');
    Route::post('/registrar/class-list', [RegistrarController::class, 'classList'])->name('reg.classList');
    Route::put('/registrar/{schoolyearId}', [RegistrarController::class, 'update'])->name('reg.update');
    Route::get('/registrar/{evaluation}/archive', [RegistrarController::class, 'archive'])->name('reg.archive');
    Route::get('/registrar-getFilename/{evaluationId}', [RegistrarController::class, 'getFilename']);
    Route::put('/registrar-updateStatus/{evaluationId}', [RegistrarController::class, 'updateStatus']);
    Route::get('/grade-index', [RegistrarController::class, 'index'])->name('reg.index');
    Route::post('/grade-faculty-list', [RegistrarController::class, 'facultyList'])->name('reg.facultyList');
    Route::get('/faculty-sub-list/{faculty}/{schoolYr}/{sems}', [RegistrarController::class, 'fac_subject_list'])->name('fac_list_sub');
    Route::get('/student-grades/{faculty}/{sy}/{sem}/{clcode}/{subcode}/{subject}', [RegistrarController::class, 'getStudentGrade'])->name('getStudentGrade');
    Route::post('/deploy-grades', [RegistrarController::class, 'deployedGrade']);
    Route::get('/message-deploy', [RegistrarController::class, 'message'])->name('deploy.message');
    Route::put('/grade-date/{evaluationId}', [RegistrarController::class, 'update_date']);
    Route::put('/grade-reopen/{evalId}', [RegistrarController::class, 'reopen']);
    Route::get('/promotional', [RegistrarController::class, 'promotional'])->name('promotional');
    Route::post('/promotional-list', [RegistrarController::class, 'promotionalpost'])->name('promotionalpost');
    Route::get('/export/excel',  [RegistrarController::class, 'exportToExcel'])->name('export.excel');

    Route::get('/registrar-enrolled', [RegistrarController::class, 'stud_index'])->name('stud_index');
    Route::get('/reg_enroll_record/{id}', [RegistrarController::class, 'reg_enroll_record'])->name('reg_enroll_record');
    Route::get('/registrar-enrolled-students', [RegistrarController::class, 'listofenrolled'])->name('listofenrolled');

    Route::post('/registrar-enrolled-list', [RegistrarController::class, 'enroll_student'])->name('enroll_student');

    Route::get('/updateChange/{reqId}', [RegistrarController::class, 'openGrade'])->name('openGrade');

    Route::get('/change-grade-list', [RegistrarController::class, 'change_grade'])->name('change_grade');
    Route::put('/update-grade-dates', [RegistrarController::class, 'updateGradeDates'])->name('update.grade.dates');

    Route::get('/submitted-list-faculty', [RegistrarController::class, 'submittedFaculty'])->name('submittedFaculty');
    Route::get('/non-submitted-list-faculty', [RegistrarController::class, 'nonsubmittedFaculty'])->name('nonsubmittedFaculty');

    Route::get('/get-request-details-accepted/{reqId}', [DepartmentController::class, 'getRequestDetails'])->name('get.request.details.accepted');

    Route::get('/student-subject/{studentId}', [RegistrarController::class, 'getSubject'])->name('getSubject');
    Route::put('/subjects/{subjectId}', [RegistrarController::class, 'updateSubject'])->name('subjects.update');
    Route::delete('/subjects/delete/{subjectId}', [RegistrarController::class, 'deleteSubject'])->name('subjects.delete');

    Route::get('/dean', [RegistrarController::class, 'deanlistindexes'])->name('deanlistindexes');
    Route::get('/dean-list', [RegistrarController::class, 'deanslist'])->name('dean');
    Route::get('/dean-detail/{stud_id}', [RegistrarController::class, 'deanDetail'])->name('deanDetail');

    Route::get('/faculty-submission', [RegistrarController::class, 'faclistsub'])->name('reg.faclistsub');
    Route::post('/submission-faculty', [RegistrarController::class, 'subfaclist'])->name('reg.subfaclist');
    Route::get('/submission-faculty-details/{facid}', [RegistrarController::class, 'submissionDetails'])->name('reg.submissionDetails');

    Route::get('/grades-submissions', [RegistrarController::class, 'gradesubs'])->name('gradesubs');
    Route::get('/list-grades-submissions', [RegistrarController::class, 'gradesubmission'])->name('gradesubmission');


    //BIN
    Route::get('/gbin', [RegBinController::class, 'criteria'])->name('gbincriteria');
    Route::post('/gbin/{criteriaId}/restore', [RegBinController::class, 'restore'])->name('gbinrestore');
    Route::post('/gdelete/{criteriaId}/restore', [RegBinController::class, 'criteria_delete'])->name('delete_criteria');
    Route::post('/gbin/{questionId}/question', [RegBinController::class, 'question'])->name('gbinquestion');
    Route::post('/gdelete/{questionId}/question', [RegBinController::class, 'question_delete'])->name('delete_quest');
    Route::post('/gbin/{evaluationId}/evaluation', [RegBinController::class, 'evaluation'])->name('gbinevaluation');
    Route::post('/gdelete/{evaluationId}/evaluation', [RegBinController::class, 'evaluation_delete'])->name('delete_eval');
    Route::post('/gbin/{userId}/user', [RegBinController::class, 'user'])->name('gbinuser');
    Route::post('/gdelete/{userId}/user', [RegBinController::class, 'user_delete'])->name('delete_user');
});

//MIS
Route::middleware(['auth', 'role:MIS'])->group(function () {
    Route::get('/mis-dashboard', [DashboardController::class, 'mis_dash'])->name('mis.dashboard');
    Route::get('/mis_profile', [MisController::class, 'mis_index'])->name('profile.mis');
    Route::put('/mis_profile', [MisController::class, 'update'])->name('misprofile.update');
    Route::get('/mis-user', [MisController::class, 'index'])->name('users.index');
    Route::post('/user', [MisController::class, 'store'])->name('users.store');
    Route::put('/user/{user}', [MisController::class, 'update'])->name('users.update');
    Route::get('/user/{user}/archive', [MisController::class, 'archive'])->name('users.archive');
    Route::get('/mis_change_pass', [UserController::class, 'mis_pass'])->name('mis_pass');
    Route::put('/mis_change_pass', [UserController::class, 'mispass'])->name('mispass');

    Route::get('/mis_student', [MisController::class, 'studList'])->name('mis_student');
    Route::post('/mis_student-list', [MisController::class, 'studListpost'])->name('studListpost');
    Route::put('/student/{stud_id}', [MisController::class, 'mis_update'])->name('students.update');
    Route::delete('/delete-student', [MisController::class, 'delete'])->name('delete.student');
    Route::post('/send-credentials/{id_number}', [MisController::class, 'sendUserCredentialsEmail']);

    Route::get('/mis_faculty', [MisController::class, 'facList'])->name('mis_faculty');
    Route::put('/faculty/update/{fac_id}', [MisController::class, 'fac_update'])->name('faculty.update');

    //BIN
    Route::get('/bin', [BinController::class, 'criteria'])->name('bin.criteria');
    Route::post('/bin/{criteriaId}/restore', [BinController::class, 'restore'])->name('bin.restore');
    Route::post('/delete/{criteriaId}/restore', [BinController::class, 'criteria_delete'])->name('del_criteria');
    Route::post('/bin/{questionId}/question', [BinController::class, 'question'])->name('bin.question');
    Route::post('/delete/{questionId}/question', [BinController::class, 'question_delete'])->name('del_quest');
    Route::post('/bin/{evaluationId}/evaluation', [BinController::class, 'evaluation'])->name('bin.evaluation');
    Route::post('/delete/{evaluationId}/evaluation', [BinController::class, 'evaluation_delete'])->name('del_eval');
});

// Add more routes for other roles' dashboards.

Route::get('/', [AuthController::class, 'login'])->name('login');

Route::post('/', [AuthController::class, 'loginPost'])->name('login.post');

// Route::get('/registration', [AuthController::class, 'registration'])->name('registration');

// Route::post('/registration', [AuthController::class, 'registrationPost'])->name('registration.post');

Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/forgot-password', [AuthController::class, 'forgot'])->name('forgot');

Route::post('/password/update', [AuthController::class, 'updatePassword'])->name('password.update');


// Route::put('/students/{id}', [StudentController::class, 'update'])->name('students.update');


//INSTRUCTOR LOAD

Route::get('/loads/{faculty_id?}', [SubjectLoadController::class, 'index'])->name('loads.index');

Route::get('/get-subjects/{yearId}/{semId}', [SubjectLoadController::class, 'getSubjects']);

// Route::get('/get-assigned-subjects/{instructorId}', [SubjectLoadController::class, 'getAssignedSubjects']);

Route::post('/instructor_load', [SubjectLoadController::class, 'store'])->name('loads.store');


// Route::get('/subload', function () {
//     return view('components.faculty.subload');
// });

Route::get('/course', [CourseController::class, 'index'])->name('courses.index');
// Route::post('/course', [CourseController::class, 'store'])->name('courses.store');
// Route::put('/course/{course}', [CourseController::class, 'update'])->name('courses.update');
// Route::get('/course/{course}/archive', [CourseController::class, 'archive'])->name('courses.archive');
// Route::get('/show-subjects/{course_id}', [CourseController::class, 'showSubjects'])->name('showSubjects');
// // SEMESTER
// Route::get('/semester', [SemesterController::class, 'index'])->name('semester.index');
// Route::post('/semester', [SemesterController::class, 'store'])->name('semester.store');
// Route::put('/semester/{semester}', [SemesterController::class, 'update'])->name('semesters.update');
// Route::get('/semester/{semester}/archive', [SemesterController::class, 'archive'])->name('semesters.archive');
// // SCHOOL YEAR
// Route::get('/schoolyear', [SchoolYearController::class, 'index'])->name('schoolyear.index');
// Route::post('/schoolyear', [SchoolYearController::class, 'store'])->name('schoolyear.store');
// Route::put('/schoolyear/{schoolyear}', [SchoolYearController::class, 'update'])->name('schoolyear.update');
// Route::get('/schoolyear/{schoolyear}/archive', [SchoolYearController::class, 'archive'])->name('schoolyear.archive');
// // YEAR LEVEL
// Route::get('/yearlevel', [YearLevelController::class, 'index'])->name('yearlevel.index');
// Route::post('/yearlevel', [YearLevelController::class, 'store'])->name('yearlevel.store');
// Route::put('/yearlevel/{year}', [YearLevelController::class, 'update'])->name('yearlevel.update');
// Route::get('/yearlevel/{year}/archive', [YearLevelController::class, 'archive'])->name('yearlevel.archive');
// // SUBJECT
// Route::get('/subject', [SubjectController::class, 'index'])->name('subject.index');
// Route::post('/subject', [SubjectController::class, 'store'])->name('subject.store');
// Route::put('/subject/{subject}', [SubjectController::class, 'update'])->name('subject.update');
// Route::get('/subject/{subject}/archive', [SubjectController::class, 'archive'])->name('subject.archive');
// Route::get('/subjects/{course_id}', [SubjectController::class, 'showSubjects'])->name('subject.show');
// Route::get('/getSubjectsByCourse/{course}', [SubjectController::class, 'getSubjectsByCourse']);
// //CURRICULUM
// Route::get('/curriculum', [CurriculumController::class, 'index'])->name('curriculums.index');
// Route::post('/curriculum', [CurriculumController::class, 'store'])->name('curriculums.store');
// Route::put('/curriculum/{curriculum}', [CurriculumController::class, 'update'])->name('curriculums.update');
// Route::get('/curriculum/{curriculum}/archive', [CurriculumController::class, 'archive'])->name('curriculums.archive');

// Route::post('/evaluation/{evaluation}', [EvaluationController::class, 'updateStatus'])->name('evaluation.updateStatus');
//Route::post('/update-status-for-school-year', [EvaluationController::class, 'updateStatus']);
//DEPARTMENT
// Route::get('/department', [DepartmentController::class, 'index'])->name('departments.index');
// Route::post('/department', [DepartmentController::class, 'store'])->name('departments.store');
// Route::put('/department/{department}', [DepartmentController::class, 'update'])->name('departments.update');
// Route::get('/department/{department}/archive', [DepartmentController::class, 'archive'])->name('departments.archive');

//REgistar
Route::get('/registrar-stud-list', [RegistrarController::class, 'studList'])->name('studList');
Route::get('/reg_student_record/{id}', [RegistrarController::class, 'reg_student_record'])->name('reg_student_record');

//Program Head

Route::get('/ph_students_record', [DepartmentController::class, 'record_students'])->name('ph_students_record');
Route::get('/ph_enroll_record/{id}', [DepartmentController::class, 'ph_student_record'])->name('ph_record');
Route::get('/export-all-grades', [DepartmentController::class, 'exportAllDepartmentGrades'])->name('export.all.grades');
