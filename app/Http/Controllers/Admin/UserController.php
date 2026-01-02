<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Traits\ResponseTrait;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\DataTables;

class UserController extends Controller
{
    use ResponseTrait;

    public function index()
    {
        return view('admin.user.index');
    }

    public function ajaxData()
    {
        $result = User::query();
        return DataTables::of($result)
            ->addIndexColumn()
            ->addColumn('name', function($row){
                return $row->first_name.' '.$row->last_name;
            })
            ->addColumn('image', function($row){
                return '<a href="'.$row->getUserImgAttribute($row['image']).'" target="_blank"><img src="'.$row->getUserImgAttribute($row['image']).'" width="50"></a>';
            })
            ->addColumn('action', function($row){
                $btn = '';
                $btn .= '<a href="javascript:void(0);" data-id=' .$row["id"]. ' data-first_name=' .$row["first_name"]. ' data-last_name=' .$row["last_name"]. ' data-email=' .$row["email"]. ' data-phone="' .$row["phone"]. '" data-image="' .$row->getUserImgAttribute($row['image']). '" data-bs-toggle="modal" data-bs-target="#editUserFormModal" class="btn btn-primary btn-sm editUserBtn"><i class="bx bx-edit mr-1"></i></a>&nbsp;';
                $btn .= '<a href="javascript:void(0);" data-id=' .$row["id"]. ' class="btn btn-danger btn-sm delete-btn"><i class="bx bx-trash mr-1"></i></a>';
                return $btn;
            })
            ->rawColumns(['name','image','action'])
            ->make(true);
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        $data = [];
        $data['rowData'] = $user;
        return view('admin.product.edit',$data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required',
            'phone' => 'required',
        ]);

        if ($validator->fails()) {
            return $this->sendValidationError($validator->errors());
        }

        $rowData = User::find($request->id);

        try {
            DB::beginTransaction();

            $saveData = [
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
//                'phone' => $request->phone,
            ];

            if($request->hasFile('image')){
                $filename = uploadFile($request->image,USER_PROFILE_IMAGE_PATH);
                $saveData['image'] = $filename;
            }
            $rowData->update($saveData);

            DB::commit();
            return $this->sendSuccess('User Updated successfully!');

        } catch (\Exception $exception) {
            DB::rollBack();
            return $this->sendError($exception->getMessage());
        }
    }

    public function destroy(Request $request)
    {
        try {
            DB::beginTransaction();

            $rowData = User::find($request->id);
            $rowData->delete();

            DB::commit();
            return $this->sendSuccess('User Deleted successfully!');

        } catch (\Exception $exception) {
            DB::rollBack();
            return $this->sendError($exception->getMessage());
        }
    }
}
