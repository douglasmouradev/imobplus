<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Response;

class OpenApiController extends Controller
{
    public function __invoke(): Response
    {
        $path = resource_path('openapi.yaml');

        abort_unless(is_file($path), 404);

        return response(file_get_contents($path), 200, [
            'Content-Type' => 'application/yaml; charset=utf-8',
        ]);
    }

    public function docs(): Response
    {
        return response()->view('api.docs');
    }
}
