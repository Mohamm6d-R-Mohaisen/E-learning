<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Student\UpdateStudentRequest;
use App\Http\Requests\Student\CreateStudentRequest;
use App\Models\Order;
use App\Models\Course;
use App\Models\Invoice;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view_students|add_students', ['only' => ['index','store']]);
        $this->middleware('permission:add_students', ['only' => ['create','store']]);
        $this->middleware('permission:edit_students', ['only' => ['edit','update']]);
        $this->middleware('permission:delete_students', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('admin.students.index');
    }

    
        public function datatable(Request $request) 
        {
            $items = Student::query()->orderBy('id', 'DESC')->search($request);
            return $this->filterDataTable($items, $request);
        }
    
    // public function showdatatable(Request $request) 
    // {
    //     $items = Student::with([
    //         'orders',
    //         'orders.course',
    //         'orders.invoices'
    //     ]) 
    //     ->orderBy('id', 'DESC')
    //     ->search($request)
    //     ->timeFilter($request->time_filter);
       
        
    //     return $this->filterDataTable($items, $request);
    // }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.students.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(CreateStudentRequest $request)
    {            
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);

        try {
                $student = Student::create($data);
                // $student->assignRole('student');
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
    public function show()
    {
        // return view('admin.students.show');

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        // $data['student'] = Student::findOrFail($id);
        // $data['orders'] = Order::where('student_id', $id)->get();
        // $data['courses'] = Course::whereIn('id', $data['orders']->pluck('course_id'))->get();
        // $data['invoices'] = Invoice::whereIn('order_id', $data['orders']->pluck('id'))->get();
        $data['student'] = Student::with([
            'orders' ,//سيجلب الطلبات الخاصة بالطالب
            'orders.invoices', // سيحمل الفواتير لكل طلبية
            'courses' // سيحمل الدروس عبر hasManyThrough
        ])->findOrFail($id);
        return view('admin.students.create', $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateStudentRequest $request, $id)
    {
        $data = $request->validated();
        $student = Student::findOrFail($id);
        if($request->password){
            $data['password'] = Hash::make($request->password);
        }
        try {
            // DB::beginTransaction();
                $student->update($data);
                // DB::table('model_has_roles')->where('model_id',$id)->delete();
                // $user->assignRole($request->role);

                // $student->syncRoles($request->role);
            // DB::commit();

            return $this->response_api( true, __('admin.form.updated_successfully'), 200);
        } catch (\Exception $e) {
            DB::rollback();
            return $this->response_api(false, $this->exMessage($e));
        }
    }

    public function activate($id)
    {
        $item = Student::findOrFail($id);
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
        Student::destroy($id);
        return $this->response_api( true, __('admin.form.deleted_successfully'), 200);
    }


    public function bluckDestroy(Request $request) 
    {
        $ids = $request->id;
        foreach ($ids as $row) {
            $item = Student::find($row);
            if(!$item) {
                return $this->response_api(false ,  __('admin.form.not_existed') , 404);
            }
            $item->delete();
        }
        return $this->response_api(true ,  __('admin.form.deleted_successfully') , 200);
    }
   
  

}
