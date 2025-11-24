<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class IndexLessonsResource extends JsonResource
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
            "title"=>$this->title,
            "content"=>$this->content,
            "order"=>$this->order,
            "status"=>$this->status,
            "video_url"=>$this->video_url,
            "created_at"=>$this->created_at->format('Y-M-d'),
            "updated_at" => $this->updated_at->format('Y-M-d'),
            "course"=> new IndexCourseResource($this->whenLoaded("course")),
        ];
    }
}
