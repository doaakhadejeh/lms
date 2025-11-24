<?php

namespace App\Http\Controllers;

use App\Helpers\CustomHelper;
use App\Http\Requests\StorecourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Http\Resources\IndexCourseResource;
use App\Models\Categorie;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;


class CourseController extends Controller
{
   //instructor function:
    private function getInstructorCourse($id)
    {
        return Course::where('id', $id)->where('instructor_id', Auth::id())->firstOrFail();
    }

    public function store(StorecourseRequest $r){
        $validated=$r->validated();
        $validated['instructor_id']=Auth::id();
        /** @var \Illuminate\Http\Request $r */
        if($r->hasFile("image")){
            $path=$r->file('image')->store('CourseImage','public');
            $validated['image']=$path;
        }
        $course=Course::create($validated);
        return CustomHelper::success("add course success",$course);
    }


    //for student and instructor
    public function index(){
        $course=Course::with(['lessons','categories'])->paginate(10);
        $courseCollection = IndexCourseResource::collection($course);
        return response()->json([
            'status' => true,
            'message' => "all course in our app",
            'data' => $courseCollection->items(),
            'meta' => [
                'current_page' => $course->currentPage(),
                'last_page' => $course->lastPage(),
                'per_page' => $course->perPage(),
                'total' =>$course->total(),
            ],
            'links' => [
                'next' =>$course->nextPageUrl(),
                'previous' =>$course->previousPageUrl(),
            ],
        ]);

    }

    //for student and instructor
    public function show($id){
        $course=Course::with(['lessons','categories'])->findOrFail($id);
        return CustomHelper::success("course fetch success",new IndexCourseResource($course));
    }

    public function update(UpdateCourseRequest $r,$id){
        $course = $this->getInstructorCourse($id);
        $validated=$r->validated();
        unset($validated['instructor_id']);
        /** @var \Illuminate\Http\Request $r */
        if($r->hasFile("image")){
            if ($course->image && Storage::disk('public')->exists($course->image)) {
                Storage::disk('public')->delete($course->image);
            }
            $path=$r->file('image')->store('CourseImage','public');
            $validated['image']=$path;
        }
        $course->update($validated);
        return CustomHelper::success("course update success",$course);
    }

    public function destroy($id){

        $course = $this->getInstructorCourse($id);
        $course->delete();
        return CustomHelper::success("course delete success");
    }



    public function addToCategory(Request $r,$courseid){
        $course = $this->getInstructorCourse($courseid);
                $category = Categorie::findOrFail($r->category_id);
        $course->categories()->syncWithoutDetaching($category->id);
        return CustomHelper::success("add course to categories success");
    }

    //for student and instructor
    public function getAllCategoryForCourse($courseid){
        $course = Course::findOrFail($courseid);
            $allcat=$course->categories()->get();
        return CustomHelper::success("all categories belongs this course",$allcat);
    }

    public function deleteCourseFromCategories(Request $r,$courseid){
        $course = $this->getInstructorCourse($courseid);
            $category = Categorie::findOrFail($r->category_id);
        $course->categories()->detach($category->id);
        return CustomHelper::success("delete course from categories success");
    }

    public function toggleStatus($id){
        $course = Course::findOrFail($id);
        $course->status = $course->status === 'published' ? 'draft' : 'published';
        $course->save();

        return CustomHelper::success('course status toggled', $course);
    }

    //for student and instructor
    public function getPublishedCourse(){
        $courses=Course::where('status', 'published')->get();
        return CustomHelper::success('the published courses', $courses);
    }

    public function getMyCourses()
{
    $courses = Course::where('instructor_id', Auth::id())->with(['categories', 'lessons'])->get();
    return CustomHelper::success('My Courses', $courses);
}


//student function

}
