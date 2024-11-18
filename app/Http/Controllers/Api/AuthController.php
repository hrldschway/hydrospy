<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
  public function register(Request $request)
  {
    $validator = Validator::make($request->all(), [
      'name' => ['bail', 'required', 'string', 'max:255'],
      'email' => ['bail', 'required', 'email', 'unique:users,email'],
      'password' => ['bail', 'required', '']
    ]);

    if ($validator->fails()) {
      return response()->json($validator->errors(), 422);
    }

    $credentials = request(['email', 'password']);

    if (!Auth::attempt($credentials))
      return response()->json([
        'message' => 'Unauthorized'
      ], 401);

    $user = User::where('email', $request->email)->first();

    $token = $user->createToken('auth_token')->plainTextToken;

    return response()->json([
      'access_token' => $token,
      'token_type' => 'Bearer',
      'user' => new UserResource($user),
    ]);
  }

  public function login(Request $request)
  {
    $validator = Validator::make($request->all(), [
      'email' => ['bail', 'required', 'email'],
      'password' => ['bail', 'required', 'string'],
    ], [
      'email.required' => 'Provide your email address.',
      'email.email' => 'Provide a valid email address.',
      'password.required' => 'Provide your password.',
    ]);

    if ($validator->fails()) {
      return response()->json($validator->errors(), 422);
    }

    $credentials = request(['email', 'password']);

    if (!Auth::attempt($credentials))
      return response()->json([
        'message' => 'Unauthorized'
      ], 401);

    $user = User::where('email', $request->email)->first();

    $token = $user->createToken('auth_token')->plainTextToken;

    return response()->json([
      'access_token' => $token,
      'token_type' => 'Bearer',
      'user' => new UserResource($user),
    ]);
  }

  public function logout(Request $request)
  {
    $request->user()->currentAccessToken()->delete();

    return response()->json([
      'message' => 'Successfully logged out.'
    ]);
  }

  public function user(Request $request)
  {
    return response()->json([
      'data' => new UserResource($request->user())
    ]);
  }

  public function profilePhoto(Request $request)
  {
    $validator = Validator::make($request->all(), [
      'photo' => ['bail', 'required', 'string', 'regex:/^data:image\/(\w+);base64,/'],
    ], [
      'photo.required' => 'Provide your profile photo.',
      'photo.regex' => 'Provide a valid image.',
    ]);

    if ($validator->fails()) {
      return response()->json($validator->errors(), 422);
    }

    try {
      $user = $request->user();
      $user->profile_photo = $request->photo;
      $user->save();

      return response()->json([
        'message' => 'Profile photo updated successfully.'
      ]);
    } catch (\Throwable $th) {
      return response()->json([
        'message' => 'Failed to update profile photo.',
        'error' => $th->getMessage()
      ], 500);
    }
  }
}
