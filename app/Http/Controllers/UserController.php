<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {

        $credentials = $request->only(['email', 'password']);

        if (! auth()->attempt($credentials)) {
            return response()->json(
                [
                    'message' => 'Invalid credentials',
                ],
                404
            );
        }

        $token = auth()->user()->createToken('personalToken')->plainTextToken;


        return response()->json(
            [
                'token' => $token,
            ]
        );
    }
}
