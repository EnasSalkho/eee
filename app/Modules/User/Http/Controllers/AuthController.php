<?php
namespace App\Modules\User\Http\Controllers;

use App\Core\Http\Controllers\Controller;
use App\Modules\User\Http\Requests\LoginRequest;
use App\Modules\User\Http\Requests\RegisterRequest;
use App\Modules\User\Http\Resources\AuthResource;
use App\Modules\User\Models\User;
use App\Modules\User\Services\AuthService;
use App\Modules\User\Http\Requests\RefreshRequest;
use App\Modules\User\Http\Requests\ForgotPasswordRequest;
use App\Modules\User\Http\Requests\RequestPasswordRequest;

class AuthController extends Controller
{
  public function __construct(private AuthService $auth)
  {
  }

  public function register(RegisterRequest $request)
  {
    $validated = $request->validated();
    try {
      $data = $this->auth->register($validated);
    } catch (\Exception $e) {
      return $this->errorResponse(
        $e->getMessage(),
        422,
      );
    }
    return $this->successResponse(
      new AuthResource($data),
      'Register successful',
    );
  }

  public function login(LoginRequest $request)
  {
    $validated = $request->validated();
    try {
      $data = $this->auth->login($validated);
    } catch (\Exception $e) {
      return $this->errorResponse(
        null,
        $e->getMessage(),
        422,
      );
    }
    return $this->successResponse(
      new AuthResource($data),
      'Login successful',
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

  public function resetPassword(RequestPasswordRequest $request){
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
