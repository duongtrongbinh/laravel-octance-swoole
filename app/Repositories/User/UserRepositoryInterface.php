<?php

namespace App\Repositories\User;

use App\Models\User;
use Illuminate\Support\Collection;
use App\Repositories\BaseRepositoryInterface;

interface UserRepositoryInterface extends BaseRepositoryInterface
{
    /**
     * Show user by ID
     *
     * @param int $id
     * @return User
     */
    public function show(int $id): User;

    /**
     * Register a new user
     *
     * @param array $data
     * @return User
     */
    public function register(array $data): User;

    /**
     * Find user by email
     *
     * @param string $email
     * @return User|null
     */
    public function findByEmail(string $email): ?User;

    /**
     * Update user password
     *
     * @param int $userId
     * @param array $data
     * @return bool
     */
    public function updatePassword(int $userId, array $data): bool;

    /**
     * Authenticate user and return JWT token
     *
     * @param array $credentials
     * @return string|null
     */
    public function login(array $credentials): string|null;

    /**
     * Logout current user
     *
     * @return void
     */
    public function logout(): void;

    /**
     * Get current authenticated user
     *
     * @return User|null
     */
    public function user(): User|null;

    /**
     * Get the authentication guard
     *
     * @return \Illuminate\Contracts\Auth\Guard
     */
    public function guard(): \Illuminate\Contracts\Auth\Guard;

    /**
     * Update user profile
     *
     * @param int $userId
     * @param array $data
     * @return User
     */
    public function updateProfile(int $userId, array $data): User;

    public function searchMembers(array $data = []): Collection;
}
