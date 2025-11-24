<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::controller(AuthController::class)->group(function () {
    Route::post('/register', 'register');
    Route::post('/login', 'login');
    Route::post('/verify', 'verifyEmail');
    Route::post('/resendVerificationCode', 'resendVerificationCode');
    Route::post('/sendResetPasswordCode', 'sendResetPasswordCode');
    Route::post('/resetPassword', 'resetPassword');
});
Route::middleware(['auth:sanctum'])->group(function () {
    Route::get("/profile",[UserController::class,'profile']);
    Route::put("/updateProfile",[UserController::class,'updateProfile']);
    Route::put("/changePassword",[UserController::class,'changePassword']);
});





Route::get("/course",[CourseController::class,'index']);
Route::get("/course/{id}",[CourseController::class,'show']);

Route::get("/lesson",[LessonController::class,'index']);
Route::get("/lesson/{id}",[LessonController::class,'show']);

Route::get("/category",[CategorieController::class,'index']);
Route::get("/category/{id}",[CategorieController::class,'show']);

Route::get("/getLessonsByCourse/{id}",[LessonController::class,'getLessonsByCourse']);
Route::get("/getPublishedLessons",[LessonController::class,'getPublishedLessons']);
Route::get("/getPublishedCourse",[CourseController::class,'getPublishedCourse']);
Route::get("/getAllCategoryForCourse/{courseid}",[CourseController::class,'getAllCategoryForCourse']);
Route::get("/getAllCoursesForCategory/{categoryid}",[CategorieController::class,'getAllCoursesForCategory']);





Route::middleware(['auth:sanctum', 'admin'])->group(function () {

});

Route::middleware(['auth:sanctum', 'instructor'])->group(function () {


//course
Route::post("/course",[CourseController::class,'store']);
Route::put("/course/{id}",[CourseController::class,'update']);
Route::delete("/course/{id}",[CourseController::class,'destroy']);
Route::put("/course/{id}/togglestatusc",[CourseController::class,'toggleStatus']);
Route::get("/getMyCourses",[CourseController::class,'getMyCourses']);


Route::post("/addToCategory/{courseid}",[CourseController::class,'addToCategory']);
Route::delete("/deleteCourseFromCategories/{courseid}",[CourseController::class,'deleteCourseFromCategories']);



//lessons
Route::post("/lesson",[LessonController::class,'store']);
Route::put("/lesson/{id}",[LessonController::class,'update']);
Route::delete("/lesson/{id}",[LessonController::class,'destroy']);
Route::put("/lesson/{id}/togglestatusl",[LessonController::class,'toggleStatus']);


//category
Route::post("/category",[CategorieController::class,'store']);
Route::put("/category/{id}",[CategorieController::class,'update']);
Route::delete("/category/{id}",[CategorieController::class,'destroy']);


//enrollment
Route::get("/getEnrolledCourses/{studentId}",[EnrollmentController::class,'getEnrolledCourses']);
Route::get("/getCoursesforstudent/{courseId}",[EnrollmentController::class,'getCoursesforstudent']);
Route::put("/removeStudent/{studentId}/FromCourse/{courseId}",[EnrollmentController::class,'removeStudentFromCourse']);




});

Route::middleware(['auth:sanctum', 'student'])->group(function () {
Route::post("/enrollInCourse/{courseId}",[EnrollmentController::class,'enrollInCourse']);
Route::put("/cancelEnrollment/{courseId}",[EnrollmentController::class,'cancelEnrollment']);
Route::get("/myEnrolledCourses",[EnrollmentController::class,'myEnrolledCourses']);
Route::put("/completeEnrollment/{courseId}",[EnrollmentController::class,'completeEnrollment']);
Route::get("/getLessonsForMyCourse/{courseId}",[EnrollmentController::class,'getLessonsForMyCourse']);



});
