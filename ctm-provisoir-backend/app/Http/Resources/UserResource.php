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
        $role = '';
        $permission = [];

        if ($this->roles->isNotEmpty()) {
            $role = $this->roles->first()->name; //appeller le role d'un user
            $permission = $this->getPermissionsViaRoles()->pluck('name'); //appeler la liste des permissions
        }

        return [
            "id" => $this->id,
            "name" => $this->name,
            "email" => $this->email,
            "username" => $this->username,
            "matricule" => $this->matricule,
            "profile" => $this->profile(),
            "is_active" => $this->is_active,
            "role" => $role,
            "permission" => $permission,
        ];
    }
}
