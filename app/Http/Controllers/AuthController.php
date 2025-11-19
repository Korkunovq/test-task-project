<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
	public function login(Request $request)
	{
		$validator = Validator::make($request->all(), [
			'email' => ['required','email'],
			'password' => ['required','string'],
		]);

		if ($validator->fails()) {
			return response()->json([
				'message' => 'Validation failed.',
				'errors' => $validator->errors(),
			], 422);
		}

		$validated = $validator->validated();

		$user = User::where('email', $validated['email'])->first();
		if (!$user || !Hash::check($validated['password'], $user->password)) {
			return response()->json([
				'message' => 'Invalid credentials.',
			], 422);
		}

		if (!method_exists($user, 'createToken')) {
			return response()->json([
				'message' => 'Token issuing is not configured. Please install and configure Laravel Sanctum.',
			], 500);
		}

		$token = $user->createToken('api')->plainTextToken;

		return response()->json([
			'token' => $token,
			'user' => [
				'id' => $user->id,
				'name' => $user->name,
				'email' => $user->email,
			],
		], 200);
	}

	public function logout(Request $request)
	{
		if ($request->user() && method_exists($request->user(), 'currentAccessToken')) {
			$request->user()->currentAccessToken()?->delete();
		}
		return response()->json(['message' => 'Logged out'], 200);
	}
}



