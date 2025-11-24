<?php

namespace App\Http\Controllers;

use App\Helpers\CustomHelper;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnrollmentController extends Controller
{

//instructor function


    // get all course for student
public function getEnrolledCourses($studentId)
{
    $user = User::findOrFail($studentId);
    $courses=$user->enrolledCourses()->get();
    return CustomHelper::success('student enrolled courses', $courses);
}

// get all student for course
public function getCoursesforstudent($courseId)
{

    $course=Course::where('id', $courseId)->where('instructor_id', Auth::id())->firstOrFail();
    $student=$course->students()->get();
    return CustomHelper::success('student for this courses', $student);
}

//delete student from course
public function removeStudentFromCourse($courseId, $studentId)
{
    $course = Course::where('id', $courseId)
                    ->where('instructor_id', Auth::id())
                    ->firstOrFail();

    $course->students()->updateExistingPivot($studentId, ['status' => 'cancelled']);
    return CustomHelper::success('Student removed from course');
}










//function student:




public function enrollInCourse($courseId)
{
    $user = Auth::user();

    $course = Course::where('id', $courseId)->where('status', 'active')->firstOrFail();


    if ($course->students()->where('user_id', $user->id)->exists()) {
        return CustomHelper::error('You are already enrolled in this course.', 409);
    }

    $course->students()->attach($user->id, [
        'enrolled_at' => now(),
        'status' => 'active',
    ]);

    return CustomHelper::success('Enrolled successfully');
}

public function cancelEnrollment($courseId)
{
    $user = Auth::user();
    $course = Course::findOrFail($courseId);

    if ($course->students()->where('user_id', $user->id)->exists()) {
        $course->students()->updateExistingPivot($user->id, ['status' => 'cancelled']);
        return CustomHelper::success('Your enrollment has been cancelled');
    }

    return CustomHelper::error('You are not enrolled in this course.', 404);
}

// get all course for student
public function myEnrolledCourses()
{
    $user = Auth::user();
    $courses=$user->enrolledCourses()->get();
    return CustomHelper::success('Your enrolled courses', $courses);
}

//complete student course
public function completeEnrollment($courseId)
{
    $user = Auth::user();
    $course = Course::findOrFail($courseId);

    if ($course->students()->where('user_id', $user->id)->exists()) {
        $course->students()->updateExistingPivot($user->id, ['status' => 'completed']);
        return CustomHelper::success('Course marked as completed');
    }

    return CustomHelper::error('You are not enrolled in this course.', 404);
}

public function getLessonsForMyCourse($courseId)
{
    $user = auth()->user();

    $course = $user->enrolledCourses()->where('course_id', $courseId)->firstOrFail();
    $lessons = $course->lessons()->where('status', 'published')->get();

    return CustomHelper::success("Lessons for your course", $lessons);
}




}
