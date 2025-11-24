<?php

namespace App\Http\Controllers;

use App\Helpers\CustomHelper;
use App\Http\Resources\IndexCategoriesResource;
use App\Models\Categorie;
use Illuminate\Http\Request;

class CategorieController extends Controller
{

    //instructor function

    public function store(Request $r){
        $validate=$r->validate(['name'=>'required|string']);
        $categories=Categorie::create($validate);
        return CustomHelper::success('Add category Success',$categories);
}

//for student and instructor
public function index(){
    $categories=Categorie::with('courses')->get();
    return CustomHelper::success('all categories',IndexCategoriesResource::collection($categories));
}

//for student and instructor
public function show($id){
    $category=Categorie::with('courses')->findOrFail($id);
    return CustomHelper::success('category for thid id',new IndexCategoriesResource($category));
}
public function update(Request $r,$id){
    $validate=$r->validate(['name'=>'required|string']);
    $categories=Categorie::find($id);
    $categories->update($validate);
    return CustomHelper::success('update category success',$categories);

}
public function destroy($id){
    $category=Categorie::findOrFail($id);
    $category->delete();
    return CustomHelper::success('delete category success');
}

//for student and instructor
public function getAllCoursesForCategory($categoryid){
    $category = Categorie::findOrFail($categoryid);
    $allCourses = $category->courses()->get();
    return CustomHelper::success("All courses for this category", $allCourses);
}






}
