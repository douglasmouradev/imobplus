<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TokenController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'token_name' => ['required', 'string', 'max:80'],
        ]);

        $user = $request->user();

        abort_unless($user->imobiliaria_id, 403, 'Apenas usuários de imobiliária podem gerar tokens de API.');

        $token = $user->createToken(
            $request->string('token_name')->toString(),
            ['api:read', 'api:write'],
        );

        return response()->json([
            'token' => $token->plainTextToken,
            'abilities' => ['api:read', 'api:write'],
        ], 201);
    }

    public function destroy(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json(['ok' => true]);
    }
}
