<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponseTrait;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Events\Verified;
use Illuminate\Support\Facades\Password;
use Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class AuthController extends Controller
{
    use ApiResponseTrait;

    public function register(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'name'      => 'required',
            'email'     => 'required|email',
            'password'  => 'required|min:8',
            'confirm_password' => 'required|same:password',

        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation Error.', $validator->errors(), 400);
        }

        $input   = $request->all();
        $exists = User::where('email', $request->email)->count();

        if($exists > 0){
            return $this->sendError('This email is already registered. Try logging in or resetting your password', [], 409);
        }

        $input['password'] = bcrypt($input['password']);
        $user              = User::create($input);
        $success['token']  = $user->createToken('MyApp')->plainTextToken;
        $success['name']   = $user->name;
        event(new Registered($user));

        return $this->sendResponse($success, 'User Registered Successfully');
    }

    public function verify(Request $request, $id, $hash)
    {
        $user = User::findOrFail($id);

        if (! hash_equals((string) $hash, sha1($user->getEmailForVerification()))) {
            return $this->sendError('Invalid verification link', [], 403);
        }

        if (! $user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
            event(new Verified($user));
        }
        return $this->sendResponse('', 'Email verified successfully');
    }

    public function resend(Request $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            return $this->sendError('Email already verified', [], 400);
        }

        $request->user()->sendEmailVerificationNotification();
        return $this->sendResponse('', 'Verification link sent');
    }


    public function login(Request $request)
    {
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $user             = Auth::user();
            $success['token'] = $user->createToken('MyApp')->plainTextToken;
            $success['name']  = $user->name;

            return $this->sendResponse($success, 'User Logged Successfully');
        } else {
            return $this->sendError('Invalid username or password', [], 401);
        }
    }

    public function logout(Request $request)
    {
        // Revoke all tokens for the authenticated user
        $request->user()?->tokens()?->delete();
        return $this->sendResponse(true, 'Logged out successfully');
    }

    public function forgot(Request $request)
    {
        $request->validate(['email' => 'required|email']);
        $status = Password::sendResetLink($request->only('email'));

        return $status === Password::RESET_LINK_SENT
            ? $this->sendResponse('', __($status))
            : $this->sendError(__($status), [], 400);
    }

    public function reset(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => bcrypt($password)
                ])->save();
            }
        );

        return $status === Password::PASSWORD_RESET
            ? $this->sendResponse('', __($status))
            : $this->sendError(__($status), [], 400);
    }

}
