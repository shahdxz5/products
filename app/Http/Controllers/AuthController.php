<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\ForgotPasswordRequest;
use App\Http\Requests\ResetPasswordRequest;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Password;

class AuthController extends Controller
{
  protected AuthService $authService;

  public function __construct(AuthService $authService){
    $this->authService = $authService;
  }
  public function register(RegisterRequest $request): JsonResponse{
    $data =$this->authService->register($request->validated());

    return response()->json([
     'message' => 'registered!',
     'data' =>[ 'user' =>$data['user'],
     'token'=>$data['token']
     ],

    ],201);  
    }
    public function login(LoginRequest $request): JsonResponse{
        $data = $this->authService->login($request->validated());
        if(!$data){
            return response()->json([
                'message' =>'Invalid Credentials',
            ],401);
        }
        return response()->json([
            'message' => 'Login successful',
            'data' => ['token'=> $data['token'],
            ],
        ]);
    }
    public function logout(): JsonResponse{
        $this->authService->logout();
        return response()->json([
            'message' =>'logged out',
        ]);
    }
      public function forgotPassword(ForgotPasswordRequest $request): JsonResponse{
        $this->authService->forgotPassword($request->validated()['email']);

        return response()->json([
            'message' => 'If the email exists, a reset link has been sent.',
        ]);
    }

    public function resetPassword(ResetPasswordRequest $request): JsonResponse{
        $status = $this->authService->resetPassword($request->validated());

        if ($status !== Password::PASSWORD_RESET){
            return response()->json([
                'message' => __($status),
            ], 400);
        }

        return response()->json([
            'message' => 'Password reset successfully.',
        ]);
    }



}