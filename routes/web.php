<?php
  
use Illuminate\Support\Facades\Route;
  
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HealthController;
use App\Http\Controllers\LabelController;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\InstructionController;
use App\Http\Controllers\SubcategoryController;
use App\Http\Controllers\ExamController;
// use App\Http\Controllers\QuestionController;
use App\Http\Controllers\QuestionSetController;
// use App\Http\Controllers\QuestionBankController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\Auth\UserLoginController;
use App\Http\Controllers\Auth\TrainerController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\ActivityController;
use Laravel\Socialite\Facades\Socialite;
use App\Http\Controllers\TrainingCoordiantorController;
use App\Http\Controllers\SetTimerController;

Route::get('/user/login', [UserController::class, 'login']);
Auth::routes();

Route::get('/', [UserLoginController::class, 'showLoginForm'])->name('user.login');
Route::post('user/login', [UserLoginController::class, 'login'])->name('user.login.submit');
Route::get('searchLanguage', [UserLoginController::class, 'searchLanguage'])->name('user.searchLanguage');

Route::group(['middleware' => ['auth']], function() {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    /*Route::resource('roles', RoleController::class);
    Route::resource('users', UserController::class);
    Route::resource('questions', QuestionController::class);*/
});

/* admin permissions start*/
Route::middleware(['auth', 'admin'])->group(function () {
    Route::resource('roles', RoleController::class);
    Route::resource('users', UserController::class);
    Route::resource('questions', QuestionController::class);

    Route::prefix('category')->group(function () {
        route::get('/index', [CategoryController::class, 'index'])->name('category.index');
        route::get('/create', [CategoryController::class, 'create'])->name('category.create');
        route::post('/save', [CategoryController::class, 'save'])->name('category.save');
        route::get('/edit/{id}', [CategoryController::class, 'edit'])->name('category.edit');
        route::post('/update/{id}', [CategoryController::class, 'update'])->name('category.update');
    });
    Route::prefix('health')->group(function () {
        route::get('/index', [HealthController::class, 'index'])->name('health.index');
        route::get('/create', [HealthController::class, 'create'])->name('health.create');
        route::post('/save', [HealthController::class, 'save'])->name('health.save');
        route::get('/edit/{id}', [HealthController::class, 'edit'])->name('health.edit');
        route::post('/update/{id}', [HealthController::class, 'update'])->name('health.update');
    });
    Route::prefix('subcategory')->group(function () {
        route::get('/index', [SubcategoryController::class, 'index'])->name('subcategory.index');
        route::get('/create', [SubcategoryController::class, 'create'])->name('subcategory.create');
        route::post('/save', [SubcategoryController::class, 'save'])->name('subcategory.save');
        route::get('/edit/{id}', [SubcategoryController::class, 'edit'])->name('subcategory.edit');
        route::post('/update/{id}', [SubcategoryController::class, 'update'])->name('subcategory.update');
        Route::get('/subcategory/{id}/questions',[SubcategoryController::class, 'questions'])->name('subcategory.questions');
        Route::post('/questions/update-order/{id}', [SubcategoryController::class, 'updateOrder'])->name('questions.updateOrder');
    });
    Route::prefix('label')->group(function () {
        route::get('/index', [LabelController::class, 'index'])->name('label.index');
        route::get('/create', [LabelController::class, 'create'])->name('label.create');
        route::post('/save', [LabelController::class, 'save'])->name('label.save');
        route::get('/edit/{id}', [LabelController::class, 'edit'])->name('label.edit');
        route::post('/update/{id}', [LabelController::class, 'update'])->name('label.update');
    });

    Route::prefix('times')->group(function () {
        route::get('/index', [SetTimerController::class, 'index'])->name('times.index');
        route::get('/edit/{id}', [SetTimerController::class, 'edit'])->name('times.edit');
        route::post('/update/{id}', [SetTimerController::class, 'update'])->name('times.update');
    });

    Route::prefix('contract')->group(function () {
        route::get('/index', [ContractController::class, 'index'])->name('contract.index');
        route::get('/create', [ContractController::class, 'create'])->name('contract.create');
        route::post('/save', [ContractController::class, 'save'])->name('contract.save');
        route::get('/edit/{id}', [ContractController::class, 'edit'])->name('contract.edit');
        route::post('/update/{id}', [ContractController::class, 'update'])->name('contract.update');
    });
    Route::prefix('instruction')->group(function () {
        route::get('/index', [InstructionController::class, 'index'])->name('instruction.index');
        route::get('/create', [InstructionController::class, 'create'])->name('instruction.create');
        route::post('/save', [InstructionController::class, 'save'])->name('instruction.save');
        Route::get('/states/{id}', [InstructionController::class, 'getStatesByCountry']);
        route::get('/edit/{id}', [InstructionController::class, 'edit'])->name('instruction.edit');
        route::post('/update/{id}', [InstructionController::class, 'update'])->name('instruction.update');
    });
    // Route::prefix('questions')->group(function () {
    //     route::get('/create', [QuestionController::class, 'create'])->name('question.create');
    //     route::post('/save', [QuestionController::class, 'save'])->name('question.save');
    //     Route::get('/states/{id}', [QuestionController::class, 'getStatesByCountry']);
    // });
    Route::prefix('questionset')->group(function () {
        route::get('/index', [QuestionSetController::class, 'index'])->name('questionset.index');
        route::get('/create', [QuestionSetController::class, 'create'])->name('questionset.create');
        route::post('/save', [QuestionSetController::class, 'save'])->name('questionset.save');
        Route::get('/states/{id}', [QuestionSetController::class, 'getStatesByCountry']);
        route::get('/edit/{id}', [QuestionSetController::class, 'edit'])->name('questionset.edit');
        route::post('/update/{id}', [QuestionSetController::class, 'update'])->name('questionset.update');
        route::get('/managequestion/{id}', [QuestionSetController::class, 'managequestion'])->name('questionset.managequestion');
        route::post('/store', [QuestionSetController::class, 'store'])->name('questionset.store');
        route::get('/managequestioncreate/{id}', [QuestionSetController::class, 'managequestioncreate'])->name('questionset.managequestioncreate');
        route::post('/moduleupdate/{id}', [QuestionSetController::class, 'moduleupdate'])->name('questionset.moduleupdate');
    }); 
    // Route::prefix('questionbank')->group(function () {
    //     route::get('/create', [QuestionBankController::class, 'create'])->name('questionbank.create');
    //     Route::get('/get-subcategories/{category_id}', [QuestionBankController::class, 'getSubcategories']);
    // });   

    Route::prefix('task')->group(function () {
        Route::get('/', [TaskController::class, 'index'])->name('task.index');
        Route::get('/create', [TaskController::class, 'create'])->name('task.create');
        Route::post('/store', [TaskController::class, 'store'])->name('task.store');
        Route::get('/{task}/edit', [TaskController::class, 'edit'])->name('task.edit');
        Route::put('/{task}/update', [TaskController::class, 'update'])->name('task.update');
    });

    Route::prefix('activity')->group(function () {
        Route::get('/', [ActivityController::class, 'index'])->name('activity.index');
        Route::get('/create', [ActivityController::class, 'create'])->name('activity.create');
        Route::post('/store', [ActivityController::class, 'store'])->name('activity.store');
        Route::get('/{activity}/edit', [ActivityController::class, 'edit'])->name('activity.edit');
        Route::put('/{activity}/update', [ActivityController::class, 'update'])->name('activity.update');
        Route::get('/{activity}/module_maping', [ActivityController::class, 'moduleMaping'])->name('modulemaping');
        Route::post('/{activity}/module_maping_save', [ActivityController::class, 'moduleMapingSave'])->name('activity.moduleMapingSave');
        
        Route::get('/{activity}/module_maping_edit', [ActivityController::class, 'moduleMapingEdit'])->name('moduleMapingEdit');
        Route::get('/{task}/filter', [ActivityController::class, 'filter'])->name('activity.filter');
        Route::get('/modulemaster', [ActivityController::class, 'modulemaster'])->name('modulemaster');
        Route::get('/subcategory/{id}/activities',[ActivityController::class, 'activities'])->name('activitymodulemap');
        Route::post('/tasks/update-order', [ActivityController::class, 'updateOrder'])->name('tasks.updateOrder');
        Route::post('/activities/update-order-activity', [ActivityController::class, 'updateOrderActivity'])->name('activities.updateOrder');
    });


});

/* admin permissions  end*/ 

    Route::prefix('quiz')->group(function () {
        route::get('/create', [ExamController::class, 'create'])->name('quiz.create');
        route::post('/quit', [ExamController::class, 'quit'])->name('quiz.quit');
        route::post('/quit_post', [ExamController::class, 'quit_post'])->name('quiz.quit_post');
        route::get('/post_assessment', [ExamController::class, 'postAssessment'])->name('quiz.postAssessment');
    });

    Route::post('/storePhoto', [ExamController::class, 'storePhoto'])->name('storePhoto');
    Route::post('/storeForm', [ExamController::class, 'storeForm'])->name('storeForm');
    Route::post('/storecontract', [ExamController::class, 'storecontract'])->name('storecontract');
    Route::post('/storeInstructions', [ExamController::class, 'storeInstructions'])->name('storeInstructions');
    Route::post('/storeQuestion', [ExamController::class, 'storeQuestion'])->name('storeQuestion');
    Route::post('/submit', [ExamController::class, 'submit'])->name('submit');
    route::post('/post_assessment_save', [ExamController::class, 'postAssessmentSave'])->name('postAssessmentSave');
    Route::get('/feedback-form', [ExamController::class, 'feedbackForm'])->name('exam.feedback');
    Route::post('/storefeedback', [ExamController::class, 'storefeedback'])->name('storefeedback');
    Route::get('/checkanswer/{index?}', [ExamController::class, 'checkanswer'])->name('exam.checkanswer');
    Route::get('/thanks', [ExamController::class, 'thanks'])->name('exam.thanks');

    Route::post('/submit-form', [ExamController::class, 'store']);
    Route::get('/quiz/start', [QuizController::class, 'startQuiz'])->name('quiz.start');
    Route::post('/quiz/submit/{quizAttemptId}/{questionId}', [QuizController::class, 'submitAnswer'])->name('quiz.submit');
    Route::get('/quiz/result/{quizAttemptId}', [QuizController::class, 'result'])->name('quiz.result'); 

    /* Practical Assessment trainer routes start*/ 
    // Route::get('showLoginForm', [TrainerController::class, 'showLoginForm'])->name('showLoginForm');
    // Route::post('loginpost', [TrainerController::class, 'loginpost'])->name('loginpost');

    // Route::post('participants_find', [TrainerController::class, 'participants_find'])->name('participants_find');
    Route::post('participants_list', [TrainerController::class, 'participants_list'])->name('participants_list');
    Route::get('kots_list', [TrainerController::class, 'kots_list'])->name('kots_list');
    
    Route::get('participants_task/{id?}/{tid?}/{direction?}', [TrainerController::class, 'participants_task'])->name('participants_task');
    route::get('showParticipant/{id?}', [TrainerController::class, 'showParticipant'])->name('showParticipants');
    route::post('bookParticipant/{id?}', [TrainerController::class, 'bookParticipant'])->name('bookParticipant');
    route::get('removeParticipant/{id?}', [TrainerController::class, 'removeParticipant'])->name('removeParticipant');
    route::get('addParticipant/{id?}', [TrainerController::class, 'addParticipant'])->name('addParticipant');
    route::post('storeActivities/{id}', [TrainerController::class, 'storeActivities'])->name('storeActivities');
    route::post('participants_photo', [TrainerController::class, 'participants_photo'])->name('participants_photo');
    route::get('thankouy/{id}', [TrainerController::class, 'thankouy'])->name('thankouy');
    route::get('show_result/{id?}', [TrainerController::class, 'showResult'])->name('showResult');
    Route::post('/participant/next-task', [TrainerController::class, 'getNextTask'])->name('participant.nextTask');
    Route::get('/assigned-tasks/{id}/{pid}', [TrainerController::class, 'assignedTask'])->name('participant.assignedTask');
    Route::post('/participant_exit/{id}/{pid}', [TrainerController::class, 'participantExit'])->name('participant.participantExit');



    /* Practical Assessment trainer routes end*/ 

    /* Practical Assessment trainer routes end*/ 
     Route::middleware(['auth'])->group(function() {
        Route::get('/coordinator', [TrainingCoordiantorController::class, 'index'])->name('coordinator.index');
        Route::post('/assign-moderator', [TrainingCoordiantorController::class, 'assignModerator'])->name('assign.moderator');
        Route::get('/coordinator/participants/{kots_id}', [TrainingCoordiantorController::class, 'showParticipants'])->name('participants.show');
        Route::get('/coordinator/participant/details/{participant_id}', [TrainingCoordiantorController::class, 'showParticipantDetails'])->name('participant.details');
        Route::post('/coordinator/participant/details/{event_id?}/{participant_id?}', [TrainingCoordiantorController::class, 'moderationReport'])->name('participant.moderationReport');

    });

