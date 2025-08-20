<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Instructor\UpdateInstructorRequest;
use App\Http\Requests\Instructor\CreateInstructorRequest;
use App\Models\Category;
use App\Models\Instructor;
use App\Traits\SaveImageTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class InstructorController extends Controller
{
    use SaveImageTrait;

    public function __construct()
    {
        $this->middleware('permission:view_instructors|add_instructors', ['only' => ['index','store']]);
        $this->middleware('permission:add_instructors', ['only' => ['create','store']]);
        $this->middleware('permission:edit_instructors', ['only' => ['edit','update']]);
        $this->middleware('permission:delete_instructors', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('admin.instructors.index');
    }

    public function datatable(Request $request) 
    {
        $items = Instructor::query()->orderBy('id', 'DESC')->search($request);
        return $this->filterDataTable($items, $request);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data['categories'] = Category::active()->get();
        return view('admin.instructors.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(CreateInstructorRequest $request)
    {            
        $data = $request->only('category_id', 'image', 'description_ar', 'description_en', 'phone_code', 'phone', 'username', 'password', 'email', 'name');
        $data['password'] = Hash::make($data['password']);

        try {
            DB::beginTransaction();
                if (request()->has('image')) {
                    $data['image'] = $this->uploadImage($request->image, 'instructor_images');
                }

                $instructor = Instructor::create($data);
                $instructor->assignRole('instructor');
            DB::commit();
    
            return $this->response_api( true, __('admin.form.added_successfully'), 200);
        } catch (\Exception $e) {
            DB::rollback();
            return $this->response_api(false, $this->exMessage($e));
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data['instructor'] = Instructor::findOrFail($id);
        $data['categories'] = Category::active()->get();
        return view('admin.instructors.create', $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateInstructorRequest $request, $id)
    {
        $data = $request->only('category_id', 'image', 'description_ar', 'description_en', 'phone_code', 'phone', 'username', 'password', 'email', 'name');
        
        if($request->password){
            $data['password'] = Hash::make($request->password);
        }

        try {
            DB::beginTransaction();
                if (request()->has('image')) {
                    $data['image'] = $this->uploadImage($request->image, 'instructor_images');
                }
                $instructor = Instructor::findOrFail($id);
                $instructor->update($data);
            DB::commit();

            return $this->response_api( true, __('admin.form.updated_successfully'), 200);
        } catch (\Exception $e) {
            DB::rollback();
            return $this->response_api(false, $this->exMessage($e));
        }
    }

    public function activate($id)
    {
        $item = Instructor::findOrFail($id);
        if (empty($item)) {
            return $this->response_api(true, __('admin.form.not_existed'), 404);
        }
        $item->status = 1 - $item->status;
        $item->save();
        return $this->response_api(true,  __('admin.form.status_changed_successfully'), 200);
    }
 
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Instructor::destroy($id);
        return $this->response_api( true, __('admin.form.deleted_successfully'), 200);
    }


    public function bluckDestroy(Request $request) 
    {
        $ids = $request->id;
        foreach ($ids as $row) {
            $item = Instructor::find($row);
            if(!$item) {
                return $this->response_api(false ,  __('admin.form.not_existed') , 404);
            }
            $item->delete();
        }
        return $this->response_api(true ,  __('admin.form.deleted_successfully') , 200);
    }
}
