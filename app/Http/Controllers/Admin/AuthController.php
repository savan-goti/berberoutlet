<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Traits\ResponseTrait;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use PhpParser\Node\Scalar\String_;

class AuthController extends Controller
{
    use ResponseTrait;

    public function login()
    {
        return view('admin.pages.login');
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

        if (Auth::guard('admin')->attempt(['email' => $request->input('email'), 'password' => $request->input('password')],$rememberToken)) {
            return $this->sendSuccess('login successful');
        } else {
            return $this->sendError('Invalid email or password');
        }
    }

    public function logout()
    {
        Auth::guard('admin')->logout();
        return redirect()->route('admin.login');
    }

    public function profileUpdate(Request $request, String $id)
    {
        $validator = Validator::make($request->all(), [
            'profile_name' => 'required',
        ]);

        if ($validator->fails()) {
            return $this->sendValidationError($validator->errors());
        }

        try {
            DB::beginTransaction();
            $adminData = Admin::find($id);
            $savedata = array(
                'name' => $request->profile_name,
            );

            $imageName = $adminData->profile_img;
            if($request->hasFile('profile_image')){
                $filename = uploadFile($request->profile_image,ADMIN_PROFILE_IMAGE_PATH);
                $savedata['profile_img'] = $filename;
                $imageName = ADMIN_PROFILE_IMAGE_PATH.$filename;
            }
            $adminData->update($savedata);
            DB::commit();
            return $this->sendResponse('Profile Updated successfully!',['name'=>$request->profile_name,'imageName'=>$imageName]);
        } catch (\Exception $exception) {
            DB::rollBack();
            return $this->sendError($exception->getMessage());
        }
    }

    public function changePassword(Request $request, String $id)
    {
        $validator = Validator::make($request->all(), [
            'oldPassword' => 'required',
            'newPassword' => 'required',
            'confirmPassword' => 'required',
        ]);

        if ($validator->fails()) {
            return $this->sendValidationError($validator->errors());
        }

        try {
            DB::beginTransaction();
            $adminData = Admin::find($id);

            if (Hash::check($request->oldPassword, $adminData->password)) {
                if (Hash::check($request->newPassword, $adminData->password)) {
                    return $this->sendError('The new password matches the existing password.');
                }else{
                    $savedata = array(
                        'password' => $request->newPassword,
                    );
                    $adminData->update($savedata);
                    DB::commit();
                    return $this->sendSuccess('Password Updated successfully!');
                }
            }else{
                return $this->sendError('old password has been not matched with current password.');
            }

        } catch (\Exception $exception) {
            DB::rollBack();
            return $this->sendError($exception->getMessage());
        }
    }

}
