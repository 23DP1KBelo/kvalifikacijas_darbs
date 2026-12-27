<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\UserResource;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\PasswordChangeRequest;
use App\Http\Requests\UserUpdateRequest;

use App\Http\Requests\UserRequest;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::with('danceGroupMembers')->get();

        return UserResource::collection($users);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserRequest $request)
    {
        $validated = $request->validated();

        $user = User::create($validated);

        return (new UserResource($user))->response()->setStatusCode(201);
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        return new UserResource($user);
    }

    // Update password
    public function updatePassword(PasswordChangeRequest $request) {

        $user = Auth::user();

        if(!Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'message' => 'Pašreizējā parole neatbilst'
            ], 422);
        }

        $user->update([
            'password' => Hash::make($request->password)
        ]);

        return response()->json([
            'message' => 'Parole veiksmīgi nomainīta.'
        ]);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UserUpdateRequest $request){

        $user = Auth::user();
        $validated = $request->validated();

        $user->update($validated);

        return new UserResource($user);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
         $user->delete();

        return response()->json([
            'message' => 'Lietotājs veiksmīgi izdzēsts.',
        ]);
    }
}
