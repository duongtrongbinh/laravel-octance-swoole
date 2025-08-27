<?php

namespace App\Repositories\User;

use App\Constants\UserConstants;
use App\Models\User;
use App\QueryModifiers\Shared\DateRangeFilter;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;
use App\Repositories\BaseRepository;

class UserRepository extends BaseRepository implements UserRepositoryInterface
{
    public function __construct(User $model)
    {
        parent::__construct($model);
    }

    public function applyRelations(Builder $query): Builder
    {
        return $query->with(['roles', 'creator', 'updater']);
    }

    public function applyFilters(Builder $query, array $filters): Builder
    {
        $query->tap(new DateRangeFilter(Arr::get($filters, 'created_at'), Arr::get($filters, 'updated_at')));

        return $query;
    }

    /**
     * Show user by ID
     *
     * @param int $id
     * @return User
     */
    public function show(int $id): User
    {
        return $this->model->findOrFail($id);
    }

    /**
     * Register a new user
     *
     * @param array $data
     * @return User
     */
    public function register(array $data): User
    {
        return $this->model->create($data);
    }

    /**
     * Find user by email
     *
     * @param string $email
     * @return User|null
     */
    public function findByEmail(string $email): ?User
    {
        return $this->model->where('email', $email)->first();
    }

    /**
     * Update user password
     *
     * @param int $userId
     * @param array $data
     * @return bool
     */
    public function updatePassword(int $userId, array $data): bool
    {
        $user = $this->model->findOrFail($userId);
        return $user->update(['password' => $data['password']]);
    }

    /**
     * Authenticate user and return JWT token
     *
     * @param array $credentials
     * @return string|null
     */
    public function login(array $credentials): string|null
    {
        try {
            if (!$token = JWTAuth::attempt($credentials)) {
                return null;
            }
            return $token;
        } catch (JWTException $e) {
            throw new \Exception('Could not create token');
        }
    }

    /**
     * Logout current user
     *
     * @return void
     */
    public function logout(): void
    {
        JWTAuth::invalidate(JWTAuth::getToken());
    }

    /**
     * Get current authenticated user
     *
     * @return User|null
     */
    public function user(): User|null
    {
        return $this->guard()->user();
    }

    /**
     * Get the authentication guard
     *
     * @return \Illuminate\Contracts\Auth\Guard
     */
    public function guard(): \Illuminate\Contracts\Auth\Guard
    {
        return Auth::guard();
    }

    /**
     * Update user profile
     *
     * @param int $userId
     * @param array $data
     * @return User
     */
    public function updateProfile(int $userId, array $data): User
    {
        $user = $this->model->findOrFail($userId);
        $user->update($data);
        return $user->fresh();
    }

    public function searchMembers(array $data = []): Collection
    {
        $query = $this->getQuery($data);
        $query->whereHas('roles', function ($q) {
            $q->where('code', UserConstants::ROLE_USER);
        });

        return $query->get();
    }
}
