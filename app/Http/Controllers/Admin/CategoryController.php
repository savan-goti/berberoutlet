<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Traits\ResponseTrait;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Yajra\DataTables\DataTables;

class CategoryController extends Controller
{
    use ResponseTrait;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.category.index');
    }

    /**
     * Display the specified resource.
     */
    public function ajaxData()
    {
        $result = Category::query();
        return DataTables::of($result)
            ->addIndexColumn()
            ->addColumn('image', function($row){
                return '<a href="'.$row->getCategoryImgAttribute($row['image']).'" target="_blank"><img src="'.$row->getCategoryImgAttribute($row['image']).'" width="50"></a>';
            })
            ->addColumn('action', function($row){
                $btn = '';
                $btn .= "<a href='javascript:void(0);' data-id='" .$row["id"]. "' data-name='" .$row["name"]. "' data-description='" .$row["description"]. "' data-image='".$row->getCategoryImgAttribute($row['image'])."' data-bs-toggle='modal' data-bs-target='#editCategoryFormModal' class='btn btn-primary btn-sm editCategoryBtn'><i class='bx bx-edit mr-1'></i></a>&nbsp;";
                $btn .= '<a href="javascript:void(0);" data-id=' .$row["id"]. ' class="btn btn-danger btn-sm delete-btn"><i class="bx bx-trash mr-1"></i></a>';
                return $btn;
            })
            ->rawColumns(['image','action'])
            ->make(true);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
        ]);

        if ($validator->fails()) {
            return $this->sendValidationError($validator->errors());
        }

        try {
            DB::beginTransaction();

            $saveData = [
                'name' => $request->name,
                'description' => $request->description,
                'slug' => Str::slug($request->name),
            ];
            if($request->hasFile('image')){
                $filename = uploadFile($request->image,CATEGORY_IMAGE_PATH);
                $saveData['image'] = $filename;
            }
            Category::create($saveData);
            DB::commit();
            return $this->sendSuccess('Category Added successfully!');

        } catch (\Exception $exception) {
            DB::rollBack();
            return $this->sendError($exception->getMessage());
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
        ]);

        if ($validator->fails()) {
            return $this->sendValidationError($validator->errors());
        }

        try {
            DB::beginTransaction();

            $rowData = Category::find($request->id);

            if(!$rowData){
                return $this->sendError('something was wrong!');
            }

            $saveData = [
                'name' => $request->name,
                'description' => $request->description,
                'slug' => Str::slug($request->name),
            ];
            if($request->hasFile('image')){
                $filename = uploadFile($request->image,CATEGORY_IMAGE_PATH);
                $saveData['image'] = $filename;
            }

            $rowData->update($saveData);
            DB::commit();
            return $this->sendSuccess('Category Updated successfully!');

        } catch (\Exception $exception) {
            DB::rollBack();
            return $this->sendError($exception->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        try {
            DB::beginTransaction();

            $rowData = Category::find($request->id);
            $rowData->delete();

            DB::commit();
            return $this->sendSuccess('Category Deleted successfully!');

        } catch (\Exception $exception) {
            DB::rollBack();
            return $this->sendError($exception->getMessage());
        }
    }
}
