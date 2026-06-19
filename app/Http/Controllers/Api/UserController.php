<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\User\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Image;

class UserController extends Controller
{
    public function index()
{
    $users = User::all();

    return response()->json([
        'data' => UserResource::collection($users)
    ]);
}
    public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'nullable|email',
        'phone' => 'required|digits:10',
    ]);

    $user = User::create([
        'name' => $validated['name'],
        'email' => $validated['email'] ?? null,
        'phone' => $validated['phone'],
        'password' => bcrypt('123456')
    ]);

    $user->image()->create([
        'url' => 'https://picsum.photos/400?random=' . $user->id
    ]);

    return response()->json([
        'message' => 'Usuario creado correctamente',
        'data' => new UserResource($user)
    ], 201);
}

    public function show(User $user)
    {
        return response()->json([
            'message' => 'Usuario encontrado correctamente',
            'data' => new UserResource($user)
        ], 200);
    }

    public function update(Request $request, $id)
{
    $user = User::findOrFail($id);

    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'nullable|email',
        'phone' => 'required|digits:10',
    ]);

    $user->update([
        'name' => $validated['name'],
        'email' => $validated['email'] ?? null,
        'phone' => $validated['phone'],
    ]);

    return response()->json([
        'message' => 'Usuario actualizado correctamente',
        'data' => new UserResource($user)
    ], 200);
}

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return response()->json([
            'message' => 'Usuario eliminado correctamente'
        ], 200);
    }
}