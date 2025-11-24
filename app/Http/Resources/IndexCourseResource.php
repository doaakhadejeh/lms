<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class IndexCourseResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return
        [
            "id"=>$this->id,
            "instructor_id"=>$this->instructor_id,
            "title"=>$this->title,
            "description"=>$this->description,
            "price"=>$this->price,
            "status"=>$this->status,
            "image"=>$this->image? asset('storage/' . $this->image) : null,
            "created_at"=>$this->created_at->format('Y-M-d'),
            "updated_at" => $this->updated_at->format('Y-M-d'),
            "lessons"=> LessonsResource::collection($this->whenLoaded("lessons")),
            "categories"=> LessonsResource::collection($this->whenLoaded("categories")),

        ];
    }
}
