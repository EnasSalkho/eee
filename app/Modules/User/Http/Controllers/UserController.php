<?php

namespace App\Modules\User\Http\Controllers;

use App\Core\Http\Controllers\Controller;
use App\Modules\User\Http\Requests\AssignRoleRequest;
use App\Modules\User\Http\Requests\ForgotPasswordRequest;
use App\Modules\User\Http\Requests\RefreshRequest;
use App\Modules\User\Http\Requests\ResetPasswordRequest;
use App\Modules\User\Http\Requests\StoreUserRequest;
use App\Modules\User\Http\Requests\UpdateUserRequest;
use App\Modules\User\Http\Resources\AuthResource;
use App\Modules\User\Http\Resources\UserResource;
use App\Modules\User\Models\User;
use App\Modules\User\Services\UserService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct(
        private UserService $userService
    ) {}

    public function index(Request $request)
    {
        $filters = $request->only([
            'role', 'status', 'search', 'city', 'gender'
        ]);

        try {
            $users = $this->userService->getAll($filters);
        } catch (QueryException $e) {
            return $this->errorResponse(null, 'Database error occurred', 500);
        } catch (\Exception $e) {
            return $this->errorResponse(null, $e->getMessage(), 422);
        }

        return $this->successResponse(
            UserResource::collection($users),
            'Users retrieved successfully'
        );
    }

    public function show(string $id)
    {
        try {
            $user = $this->userService->getById($id);
        } catch (ModelNotFoundException $e) {
            return $this->errorResponse(null, 'User not found', 404);
        } catch (\Exception $e) {
            return $this->errorResponse(null, $e->getMessage(), 500);
        }

        return $this->successResponse(
            new UserResource($user),
            'User retrieved successfully'
        );
    }

  public function refresh(RefreshRequest $request)
  {
    $validated = $request->validated();
    try {
      $data = $this->auth->refresh($validated['refresh_token']);
    } catch (\Exception $e) {
      return $this->errorResponse(
        null,
        $e->getMessage(),
        422,
      );
    }
    return $this->successResponse(
      new AuthResource($data),
      'Token refreshed successfully',
    );
  }
  public function forgotPassword(ForgotPasswordRequest $request)
  {
    $validated = $request->validated();
    try {
      $data = $this->auth->sendResetCode($validated['email']);
    } catch (\Exception $e) {
      return $this->errorResponse(
        null,
        $e->getMessage(),
        422,
      );
    }
    return $this->successResponse(null, 'Reset code sent to your email');
  }

  public function resetPassword(ResetPasswordRequest $request){
    $validated = $request->validated();
    try {
      $data = $this->auth->resetPassword($validated);
    } catch (\Exception $e) {
      return $this->errorResponse(
        null,
        $e->getMessage(),
        422,
      );
    }
    return $this->successResponse(null, 'Password has been reset successfully. You can login now.');
  }

  public function resendCode(ForgotPasswordRequest $request){
    $validated = $request->validated();
    try {
      $data = $this->auth->resendCode($validated['email']);
    } catch (\Exception $e) {
      return $this->errorResponse(
        null,
        $e->getMessage(),
        422,
      );
    }
    return $this->successResponse(null, 'A new verification code has been sent to your email.');
  }

  public function me()
  {
    return auth('api')->user();
  }
}
