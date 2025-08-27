<?php

namespace App\Http\Controllers\Client;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Client\ChangePasswordRequest;
use App\Http\Requests\Client\UpdateProfileRequest;
use App\Http\Resources\Client\ClientResource;
use App\Repositories\ClientRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class ClientController extends Controller
{
    /**
     * @var ClientRepositoryInterface
     */
    protected $clientRepository;

    /**
     * ClientController constructor.
     *
     * @param ClientRepositoryInterface $clientRepository
     */
    public function __construct(ClientRepositoryInterface $clientRepository)
    {
        Auth::shouldUse('client');
        $this->clientRepository = $clientRepository;
    }

    /**
     * Get current authenticated client profile.
     *
     * @return JsonResponse
     */
    public function profile(): JsonResponse
    {
        $client = $this->clientRepository->show(Auth::user()->id);

        return ResponseHelper::success(new ClientResource($client));
    }

    /**
     * Update current authenticated client profile.
     *
     * @param UpdateProfileRequest $request
     * @return JsonResponse
     */
    public function updateProfile(UpdateProfileRequest $request): JsonResponse
    {
        $client = Auth::user();
        $this->clientRepository->updateProfile($client->id, $request->validated());

        return ResponseHelper::success(true);
    }

    /**
     * Change current authenticated client password.
     *
     * @param ChangePasswordRequest $request
     * @return JsonResponse
     */
    public function changePassword(ChangePasswordRequest $request): JsonResponse
    {
        $client = Auth::user();
        $this->clientRepository->updatePassword($client->id, $request->validated());

        return ResponseHelper::success(true);
    }
}
