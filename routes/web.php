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

Route::middleware(['auth', 'role:Admin'])->group(function () {
    Route::get('/admin-dashboard', [DashboardController::class, 'adminDashboard'])->name('admin.dashboard');
    Route::get('/change_pass', [UserController::class ,'admin_pass'])->name('admin_pass');
    Route::put('/change_pass', [UserController::class ,'adminpass'])->name('adminpass');
    //EVALUATION
    Route::get('/add', [AddEvalController::class, 'index'])->name('adds.index');
    Route::post('/add', [AddEvalController::class, 'store'])->name('adds.store');
    Route::get('/eval_quest/{schoolYear}/{semester}', [EvalQuestController::class, 'index'])->name('evalquest.index');
    Route::get('/evaluation', [EvaluationController::class, 'index'])->name('evaluations.index');
    Route::post('/evaluation', [EvaluationController::class, 'store'])->name('evaluations.store');
    Route::post('/evaluation/class-list', [EvaluationController::class, 'classList'])->name('evaluations.classList');
    Route::put('/evaluation/{evaluationId}', [EvaluationController::class, 'update'])->name('evaluations.update');
    //Route::get('/evaluation/grouped/{schoolYear}/{semester}', [EvaluationController::class, 'updateGrouped']);
    Route::get('/evaluation/{evaluation}/archive', [EvaluationController::class, 'archive'])->name('evaluations.archive');
    Route::get('/getQuestions/{evaluationId}', [EvaluationController::class, 'getQuestions']);
    Route::get('/getFilename/{evaluationId}', [EvaluationController::class, 'getFilename']);
    Route::put('/updateStatus/{evaluationId}', [EvaluationController::class, 'updateStatus']);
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
    Route::get('/get-department-name/{department_id}', [FacultyController::class,'getDepartmentName']);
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
    //BIN
    Route::get('/bin', [BinController::class, 'criteria'])->name('bin.criteria');
    Route::post('/bin/{criteriaId}/restore', [BinController::class, 'restore'])->name('bin.restore');
    Route::post('/delete/{criteriaId}/restore', [BinController::class, 'criteria_delete'])->name('del_criteria');
    Route::post('/bin/{questionId}/question', [BinController::class, 'question'])->name('bin.question');
    Route::post('/delete/{questionId}/question', [BinController::class, 'question_delete'])->name('del_quest');
    Route::post('/bin/{evaluationId}/evaluation', [BinController::class, 'evaluation'])->name('bin.evaluation');
    Route::post('/delete/{evaluationId}/evaluation', [BinController::class, 'evaluation_delete'])->name('del_eval');
    Route::post('/bin/{userId}/user', [BinController::class, 'user'])->name('bin.user');
    Route::post('/delete/{userId}/user', [BinController::class, 'user_delete'])->name('delete');
    // USER
    Route::get('/user', [UserController::class, 'index'])->name('users.index');
    Route::post('/user', [UserController::class, 'store'])->name('users.store');
    Route::put('/user/{user}', [UserController::class, 'update'])->name('users.update');
    Route::get('/user/{user}/archive', [UserController::class, 'archive'])->name('users.archive');
    Route::post('/send-credentials/{id_number}', [UserController::class, 'sendUserCredentialsEmail']);
    Route::post('/send-all', [UserController::class, 'sendCredentialsToAll'])->name('send');
    Route::post('/selected', [UserController::class, 'sendCredentialsToSelected'])->name('selected.credentials');
    //Route::post('/send-sms/{id_number}', [SMSController::class, 'sendSmsToUser'])->name('send-sms');
    //SENTIMENT
    Route::get('/sentiment', [SentimentController::class, 'index'])->name('sentiment.index');
    Route::post('/sentiment', [SentimentController::class, 'store'])->name('sentiment.store');
    Route::post('/sentiment/{sentiment}', [SentimentController::class, 'editWord'])->name('sentiment.editWord');
    Route::post('/sentiment-update', [SentimentController::class, 'update'])->name('sentiment.update');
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
    Route::get('/stud-profile', [ProfileController::class ,'index'])->name('profile.index');
    Route::put('/stud-profile', [UserController::class, 'changepass'])->name('profile.changepass');
});

Route::middleware(['auth', 'role:Program Head'])->group(function () {
    Route::get('/ph-dashboard', [DashboardController::class, 'departmentDashboard'])->name('ph.dashboard');
    //PROFILE
    Route::get('/profile', [DepartmentController::class ,'index'])->name('profile.department');
    Route::put('/profile',  [DepartmentController::class ,'update'])->name('profile.update');
    Route::get('/faculty_list',  [DepartmentController::class ,'facultyList'])->name('facultyList.faculty');
    Route::get('/faculty_sub/{faculty}/{program}',  [DepartmentController::class ,'subjects'])->name('subjects.faculty');
    Route::get('/faculty_result/{facultyName}/{subjectName}/{program}',  [DepartmentController::class ,'result'])->name('result.faculty');
    Route::put('/dep-profile', [UserController::class, 'depchangepass'])->name('profile.depchangepass');

    Route::get('/dep_report/{sy}/{sem}',  [DepartmentController::class ,'dep_report'])->name('dep_report');
    Route::get('/faculty/list/report/{sy}/{sem}',  [DepartmentController::class ,'faculty_list'])->name('faculty_list');
    Route::get('/subject/list/report/{faculty}/{program}/{sy}/{sem}',  [DepartmentController::class ,'subject_load'])->name('subject_load');
    Route::get('/result/subject/report/{facultyName}/{subjectName}/{program}/{sy}/{sem}',  [DepartmentController::class ,'subject_report'])->name('subject_report');

});

// Add more routes for other roles' dashboards.

Route::get('/login', [AuthController::class, 'login'])->name('login');

Route::post('/login', [AuthController::class, 'loginPost'])->name('login.post');

// Route::get('/registration', [AuthController::class, 'registration'])->name('registration');

// Route::post('/registration', [AuthController::class, 'registrationPost'])->name('registration.post');

Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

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