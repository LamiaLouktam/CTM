<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Resources\UserResource;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\ResetPasswordMail;
use App\Mail\UserCreationMail;
use Illuminate\Support\Str;

class UserController extends Controller
{
    public function index() {

        return response()->json(UserResource::collection(User::all()));
    }

    public function store(StoreUserRequest $request) {

        // générer un mot de passe aléatoire
        $rawPassword = Str::random(10);

        // préparer les données validées
        $data = $request->validated();

        $data['username'] = strtolower(Str::slug($data['name']));
        // ajouter le password hashé
        $data['password'] = bcrypt($request->password);


        // créer l'utilisateur avec les données complètes
        $user = User::create($data);

        // affecter le rôle
        $user->assignRole($request->role);

        // envoyer un mail avec le mot de passe en clair
        Mail::to($user->email)->send(new UserCreationMail($user, $rawPassword));

        return response()->json(new UserResource($user), 201);
    }

    public function update(UpdateUserRequest $request, $id) {
        $user = User::find($id);
        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }
        \Log::info('UpdateUserRequest data:', $request->all());
        $user->update($request->validated());
        return response()->json(new UserResource($user), 200);
    }


    public function setIsActive($id) {

        $user = User::findOrFail($id);
        $user->is_active = !$user->is_active;
        $user->save();

        return response()->json([
            'message' => 'Statut d utilisateur mis à jour.',
            'user' => $user
        ]);
    }

    public function test()
    {
        $users = User::permission('store loans email')->get();

        return response()->json(['users' =>
        $users = User::permission('store loans email;')->get()]);
    }
}
