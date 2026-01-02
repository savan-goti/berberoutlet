<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Traits\ResponseTrait;
use App\Mail\ForgotPasswordMail;
use App\Models\PasswordResetToken;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    use ResponseTrait;

    public function login()
    {
        return view('user.pages.login');
    }

    public function loginAction(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required'
        ]);


        if ($validator->fails()) {
            return $this->sendValidationError($validator->errors());
        }

        $rememberToken = $request->has('remember_me') ? true : false;

        if (Auth::guard('web')->attempt(['email' => $request->input('email'), 'password' => $request->input('password')], $rememberToken)) {
            return $this->sendSuccess('login successful');
        } else {
            return $this->sendError('Invalid email or password');
        }
    }

    public function register()
    {
        return view('user.pages.register');
    }

    public function registerAction(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email|unique:users',
            'phone' => 'required',
            'password' => 'required'
        ]);


        if ($validator->fails()) {
            return $this->sendValidationError($validator->errors());
        }

        $saveData = [
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => $request->password,
        ];

        if($request->hasFile('image')){
            $filename = uploadFile($request->image,USER_PROFILE_IMAGE_PATH);
            $saveData['image'] = $filename;
        }

        User::create($saveData);

        $rememberToken = $request->has('remember_me') ? true : false;

        if (Auth::guard('web')->attempt(['email' => $request->input('email'), 'password' => $request->input('password')], $rememberToken)) {
            return $this->sendSuccess('register successful');
        } else {
            return $this->sendError('Invalid Register');
        }
    }

    public function logout()
    {
        Auth::guard('web')->logout();
        return redirect()->route('login');
    }

    public function forgotPassword()
    {
        return view('user.pages.forgot-password');
    }

    public function forgetPasswordAction(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => ['required', 'email', Rule::exists('users', 'email')->whereNull('deleted_at')]
        ]);

        if ($validator->fails()) {
            return $this->sendValidationError($validator->errors());
        }

        try {
            DB::beginTransaction();

            $password_reset_data = PasswordResetToken::where('email', $request->email)->first();
            if (!$password_reset_data) {
                $token = Str::random(64);
                $savetoken = [
                    'email' => $request->email,
                    'token' => $token,
                    'created_at' => Carbon::now()
                ];
                PasswordResetToken::insert($savetoken);
            } else {
                $token = $password_reset_data->token;
            }

            Mail::to($request->email)->send(new ForgotPasswordMail($token));

            DB::commit();
            return $this->sendSuccess('We have e-mailed your password reset link!');

        } catch (\Exception $exception) {
            DB::rollBack();
            return $this->sendError($exception->getMessage());
        }
    }

    public function resetPassword(string $token)
    {
        $rowData = PasswordResetToken::where('token', $token)->first();
        if (!$rowData) {
            return redirect('login');
        }
        return view('user.pages.reset-password', ['token' => $token]);
    }

    public function resetPasswordAction(Request $request, string $token)
    {
        $validator = Validator::make($request->all(), [
            'newPassword' => 'required',
            'confirmPassword' => 'required',
        ]);

        if ($validator->fails()) {
            return $this->sendValidationError($validator->errors());
        }
        try {
            DB::beginTransaction();

            $rowData = PasswordResetToken::where('token', $token)->first();
            $userData = User::where(['email' => $rowData->email])->first();

            if (Hash::check($request->newPassword, $userData->password)) {
                return $this->sendError('The new password matches the existing password.');
            }

            $userData->update(['password' => Hash::make($request->newPassword)]);
            PasswordResetToken::where(['email' => $rowData->email])->delete();
            DB::commit();
            return $this->sendSuccess('Password Reset successfully!');


        } catch (\Exception $exception) {
            DB::rollBack();
            return $this->sendError($exception->getMessage());
        }
    }
}
