<?php

namespace App\Http\Resources\Lecture;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\Category\CategoryResource;
use App\Http\Resources\Storage\StorageResource;

class LectureResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'     => $this->id,
            'name'   => $this->name,
            'author' => $this->author,
            'storage' => new StorageResource($this->whenLoaded('storage')),
            'categories' => CategoryResource::collection(
                $this->whenLoaded('categories')
            ),
        ];
    }
}
