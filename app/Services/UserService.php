<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\Interfaces\EnrollmentRepositoryInterface;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Tymon\JWTAuth\Facades\JWTAuth;

class UserService
{
    protected $userRepository;

    protected $enrollmentRepository;

    public function __construct(UserRepositoryInterface $userRepository, EnrollmentRepositoryInterface $enrollmentRepository)
    {
        $this->userRepository = $userRepository;
        $this->enrollmentRepository = $enrollmentRepository;
    }

    public function register(array $data): array
    {
        return \DB::transaction(function () use ($data) {
            $user = $this->userRepository->create($data);
            $token = JWTAuth::fromUser($user);

            return [
                'user' => $user,
                'token' => $token,
            ];
        });
    }

    public function login(array $credentials): ?array
    {
        if (! $token = auth('api')->attempt($credentials)) {
            return null;
        }

        $user = auth('api')->user();

        return [
            'user' => $user,
            'token' => $token,
        ];
    }

    public function logout(): void
    {
        auth('api')->logout();
    }

    public function refresh(): string
    {
        return auth('api')->refresh();
    }

    public function getAuthenticatedUser(): ?User
    {
        return auth('api')->user();
    }

    public function findByEmail(string $email): ?User
    {
        return $this->userRepository->findByEmail($email);
    }

    public function findById(int $id): ?User
    {
        return $this->userRepository->findById($id);
    }

    public function update(User $user, array $data): User
    {
        return \DB::transaction(function () use ($user, $data) {
            return $this->userRepository->update($user, $data);
        });
    }

    public function delete(User $user): bool
    {
        return \DB::transaction(function () use ($user) {
            return $this->userRepository->delete($user);
        });
    }

    public function getUserCourses($userId)
    {
        return $this->enrollmentRepository->getUserCourses($userId);
    }
}
