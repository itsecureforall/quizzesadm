<?php

use Illuminate\Support\Facades\Route;

Route::group(
    [
        'prefix'=>'keepitsafe',
        //'as'=>'admin.',
        'middleware' =>
            [
                'auth',
                //'authorisedBrowser',
                //'tracker'
            ]

    ]
    ,function(){
    Route::get('/',\App\Livewire\Admin\HomePage::class)->name('home');


    //Vendors
    Route::group(
        [
            'prefix'=>'vendors',
            'as'=>'vendors.',
        ],function(){

        Route::get('/',\App\Livewire\Admin\Vendors\IndexPage::class)->name('index');
        Route::get('/LoadCreate',\App\Livewire\Admin\Vendors\AddPage::class)->name('add');
        Route::get('/LoadShow/{vendor}',\App\Livewire\Admin\Vendors\ShowPage::class)->name('show');
        Route::get('/LoadEdit/{vendor}',\App\Livewire\Admin\Vendors\EditPage::class)->name('edit');
    });


    //Quizzez
    Route::group(
        [
            'prefix'=>'quizzes',
            'as'=>'quizzes.',
        ],function(){
        Route::get('/',\App\Livewire\Admin\Quizzes\IndexPage::class)->name('index');
        Route::get('/LoadShowQuiz/{uuid?}',\App\Livewire\Admin\Quizzes\ShowQuizPage::class)->name('show.quiz');
        Route::get('/LoadCreateQuiz',\App\Livewire\Admin\Quizzes\AddQuizPage::class)->name('add.quiz');

        Route::get('/LoadManageQuestions/{uuid}',\App\Livewire\Admin\Quizzes\ManageQuestionsPage::class)->name('manage.questions');
        Route::get('/LoadAddQuestion/{uuid}',\App\Livewire\Admin\Quizzes\AddQuestionPage::class)->name('add.question');
        Route::get('/LoadEditQuestion/{uuid}',\App\Livewire\Admin\Quizzes\EditQuestionPage::class)->name('edit.question');
        Route::get('/LoadBasicSettings/{uuid}',\App\Livewire\Admin\Quizzes\LoadBasicSettingsPage::class)->name('basic.settings');
        Route::get('/LoadVariants/{uuid}',\App\Livewire\Admin\Quizzes\LoadVariantsPage::class)->name('variants');
        Route::get('/LoadVariantsEditor/{uuid}',\App\Livewire\Admin\Quizzes\LoadVariantsEditorPage::class)->name('variants.edit');
        Route::get('/LoadResults/{uuid}',\App\Livewire\Admin\Quizzes\LoadResultsPage::class)->name('results');
        Route::get('/LoadTestInfo/{uuid}',\App\Livewire\Admin\Quizzes\LoadTestInfoPage::class)->name('info');
    });


    //Courses
    Route::group(
        [
            'prefix'=>'courses',
            'as'=>'courses.',
        ],function(){
        Route::get('/',\App\Livewire\Admin\Courses\IndexPage::class)->name('index');
        Route::get('/LoadCreateCourse',\App\Livewire\Admin\Courses\AddCoursePage::class)->name('add.course');
        Route::get('/LoadEditCourse/{uuid}',\App\Livewire\Admin\Courses\EditCoursePage::class)->name('edit.course');
        Route::get('/LoadShowCourse/{uuid}',\App\Livewire\Admin\Courses\ShowCoursePage::class)->name('show.course');

        Route::get('/LoadCreateCourse/{uuid}',\App\Livewire\Admin\Courses\AddCourseLessonPage::class)->name('add.lesson');
    });


    //Learners
    Route::group(
        [
            'prefix'=>'learners',
            'as'=>'learners.',
        ],function(){
        Route::get('/',\App\Livewire\Admin\Learners\LoadStudentsRegisteredPage::class)->name('index');
        Route::get('/LoadManageCodes',\App\Livewire\Admin\Learners\LoadAccessCodePage::class)->name('manage.codes');
        Route::get('/LoadAddCode',\App\Livewire\Admin\Learners\AddAccessCodePage::class)->name('add.code');
        Route::get('/LoadEditCode/{uuid}',\App\Livewire\Admin\Learners\EditAccessCodePage::class)->name('edit.code');
        Route::get('/EnrollStudent/',\App\Livewire\Admin\Learners\EnrollStudentPage::class)->name('enroll.student');
    });

    Route::get('/profile',\App\Livewire\Admin\Profile\IndexPage::class)->name('profile.settings');

    Route::get('/users',\App\Livewire\Admin\UsersPage::class)->name('manage.users.index');
    Route::get('/roles',\App\Livewire\Admin\RolesPage::class)->name('manage.roles.index');


});
