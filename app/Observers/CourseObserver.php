<?php

namespace App\Observers;

use App\Models\Course;
use Illuminate\Support\Facades\Storage;

class CourseObserver
{
    /**
     * Handle the Course "created" event.
     */
    public function created(Course $course): void
    {
        //
    }

    /**
     * Handle the Course "updated" event.
     */
    public function updated(Course $course): void
    {
        //
    }

    /**
     * Handle the Course "deleted" event.
     */
    public function deleted(Course $course): void
    {
        //
    }

    /**
     * Handle the Course "restored" event.
     */
    public function restored(Course $course): void
    {
        //
    }

    /**
     * Handle the Course "force deleted" event.
     */
    public function forceDeleted(Course $course): void
    {
        //
    }

    /**
 * Handle the Course "deleting" event.
 */
public function deleting(Course $course): void
{
    // حذف الصورة
    if ($course->image && Storage::disk('public')->exists($course->image)) {
    Storage::disk('public')->delete($course->image);
    }

    // حذف الدروس المرتبطة
    $course->lessons()->each(function ($lesson) {
        if ($lesson->video_url && Storage::disk('public')->exists($lesson->video_url)) {
            Storage::disk('public')->delete($lesson->video_url);
        }
        $lesson->delete();
    });
}

}
