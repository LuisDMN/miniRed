<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
       public function toArray(Request $request): array
    {
        // Campos que viajan al frontend. Usamos los nombres que piden
        // las guías del frontend: name y avatar_url (UserAvatar, NavBar).
        return [
            'id'         => $this->id,
            'name'       => $this->name,
            'bio'        => $this->bio,
            'avatar_url' => $this->avatar_url, // accessor de la Guía 04 del backend
        ];
    }
}
