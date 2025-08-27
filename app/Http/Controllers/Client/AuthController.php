<?php

namespace App\Http\Controllers\Client;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Resources\Client\MeResource;
use App\Repositories\ClientRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    protected $clientRepository;

    public function __construct(ClientRepository $clientRepository)
    {
        Auth::shouldUse('client');
        $this->clientRepository = $clientRepository;
    }

    /**
     * Login client
     * @param LoginRequest $request
     * @return JsonResponse
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $token = $this->clientRepository->login($request->validated());
        if (!$token) {
            return ResponseHelper::error(
                'Login failed',
                Response::HTTP_UNAUTHORIZED,
            );
        }
        $dataClient = $this->respondWithToken($token);

        return ResponseHelper::success($dataClient, Response::HTTP_OK, 'Login successful');
    }

    /**
     * Logout client
     * @return JsonResponse
     */
    public function logout(): JsonResponse
    {
        JWTAuth::invalidate(JWTAuth::getToken());

        return ResponseHelper::success(true);
    }

    /**
     * Response with token
     * @param $token
     * @return \Illuminate\Http\JsonResponse
     */
    protected function respondWithToken($token)
    {
        $authorization = [
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => JWTAuth::factory()->getTTL() * 60
        ];
        $response = [
            'authorization' => $authorization,
            'user' => new MeResource($this->clientRepository->user())
        ];
        return $response;
    }
}
