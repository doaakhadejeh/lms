<?php

namespace App\Http\Controllers;

use App\Helpers\CustomHelper;
use App\Http\Requests\StoreLessonRequest;
use App\Http\Requests\UpdateLessonRequest;
use App\Http\Resources\IndexLessonsResource;
use App\Models\Lesson;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;


class LessonController extends Controller
{

    //instructor function
    public function store(StoreLessonRequest $r){
            $validated=$r->validated();
            /** @var \Illuminate\Http\Request $r */
            if($r->hasFile("video_url")){
            $path=$r->file('video_url')->store('lessonsvideo','public');
            $validated['video_url']=$path;
        }
            $lesson=Lesson::create($validated);
            return CustomHelper::success('Add Lesson Success',$lesson);
    }
    //for student and instructor
    public function index(){
        $lessons=Lesson::with('course')->get();
        return CustomHelper::success('all lessons',IndexLessonsResource::collection($lessons));
    }
    //for student and instructor
    public function show($id){
        $lessons=Lesson::with('course')->findOrFail($id);
        return CustomHelper::success('Lesson for thid id',new IndexLessonsResource($lessons));
    }
    public function update(UpdateLessonRequest $r,$id){
        $validated=$r->validated();
        $lesson=Lesson::find($id);
        if ($lesson->course->instructor_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }
        /** @var \Illuminate\Http\Request $r */
        if($r->hasFile("video_url")){
            if ($lesson->video_url && Storage::disk('public')->exists($lesson->video_url)) {
                Storage::disk('public')->delete($lesson->video_url);
            }
            $path=$r->file('video_url')->store('lessonsvideo','public');
            $validated['video_url']=$path;
        }
        $lesson->update($validated);
        return CustomHelper::success('update lesson success',$lesson);

    }
    public function destroy($id){
        $lesson=Lesson::findOrFail($id);
        if ($lesson->course->instructor_id !== Auth::id()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }
        if ($lesson->video_url && Storage::disk('public')->exists($lesson->video_url)) {
            Storage::disk('public')->delete($lesson->video_url);
        }
        $lesson->delete();
        return CustomHelper::success('delete lesson success');
    }

    public function toggleStatus($id){
        $lesson = Lesson::findOrFail($id);
        $lesson->status = $lesson->status === 'published' ? 'draft' : 'published';
        $lesson->save();
        return CustomHelper::success('Lesson status toggled', $lesson);
    }

    //for student and instructor
    public function getLessonsByCourse($courseId)
    {
        $lessons = Lesson::where("course_id", $courseId)->get();
        return CustomHelper::success('Lessons for this course', $lessons);
    }

    //for student and instructor
    public function getPublishedLessons(){
        $lessons = Lesson::where('status', 'published')->get();
        return CustomHelper::success('the published lessons', $lessons);
    }




}
