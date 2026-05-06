<?php

namespace App\Modules\User\Services;

use App\Core\Enums\PaymentStatus;
use App\Modules\User\Events\LoginEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Modules\User\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Core\Enums\RoleEnum;



class AuthService
{

    private function issueToken(array $param)
    {
        $baseParam = [
            'client_id' => config('services.passport.client_id'),
            'client_secret' => config('services.passport.client_secret'),
            'scope' => '',
        ];
        $tokenRequest = Request::create(
            'oauth/token',
            'POST',
            array_merge($baseParam, $param)
        );
        $response = app()->handle($tokenRequest);
        return json_decode($response->getContent(), true);
    }

    public function register(array $data)
    {
        try {
            $passwordBeforHash = $data['password'];
            $data['password'] = Hash::make($data['password']);
            if (isset($data['profile_image'])) {
                $data['profile_image'] = $data['profile_image']->store('avatars', 'public');
            }
            $user = User::create($data);
            $user->assignRole(RoleEnum::STUDENT->value);
            $tokenData = $this->issueToken([
                'grant_type' => 'password' ,
                'username' => $user->email,
                'password' => $passwordBeforHash
                ]);
            $tokenData['user'] = $user;
            return $tokenData;
        } catch (\Exception $e) {
            throw $e;
        }
    }

    public function login(array $credentials)
    {

        try {
            $data = $this->issueToken([
                'grant_type' => 'password' ,
                'username' => $credentials['name'],
                'password' => $credentials['password']
                ]);
            $data['user'] = (new UserService())->getUserByName($credentials['username']);
            event(new LoginEvent($data['user']));
            return $data;
        } catch (\Exception $e) {
            throw $e;
        }
    }

    public function refresh(string $refreshToken)
    {
      try {
        $data = $this->issueToken([
          'grant_type' => 'refresh_token' ,
          'refresh_token' => $refreshToken,
        ]);
        return $data;
      } catch (\Exception $e) {
        throw $e;
      }
    }

    public function sendResetCode(string $email)
    {
      $code = rand(1000 , 9999);
      DB::table('password_reset_tokens')->updateOrInsert(
        ['email' => $email],
        ['token' => Hash::make($code),
        'created_at' => now()],
        );
      Log::info("Reset code for {$email} is: {$code}");
      return true;
    }

    public function resetPassword(array $data)
    {
      $record = DB::table('password_reset_tokens')->where('email' , $data['email'])->first();
      if(!$record || !Hash::check($data['code'] , $record->token))
        return false;
      $user = User::where('email' , $data['email'])->first();
      $user->update([
        'password' => Hash::make($data['password'])
      ]);
      DB::table('password_reset_tokens')->where('email' , $data['email'])->delete();
      return true;
    }

  public function resendCode(string $email)
  {
    $record = DB::table('password_reset_tokens')
                ->where('email', $email)
                ->first();

    if ($record && now()->parse($record->created_at)->addMinutes(1)->isFuture()) {
      $remainingSeconds = now()->diffInSeconds(now()->parse($record->created_at)->addMinutes(1));

      throw new \Exception("Please wait {$remainingSeconds} seconds before requesting a new code.");
    }

    return $this->sendResetCode($email);
  }

    public function me()
    {
        return auth('api')->user();
    }
}
