<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'post_title' => $this->title,
            'post_body' => $this->body,
            'author_name' => $this->user->name, 
            'total_comments' => $this->comments_count, 
        ];
    }
}
