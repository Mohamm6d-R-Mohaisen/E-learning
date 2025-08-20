<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Instructor;
use App\Models\Student;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class StudentController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        // $this->middleware('permission:student_profile', ['only' => ['profile']]);
        
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function profile()
    {
        $student = auth()->user();
        $data['student'] = Student::find($student->id);
        $data['courses'] = $data['student']->courses;
        return view('frontend.students.profile', $data);
    }

    public function changeUserName(Request $request)
    {
        $request->validate([
            'first_name' => 'required|max:255',
            'last_name' => 'required|max:255',
        ]);
        
        // if($validator->fails()) {
        //     return $this->response_api(false, $validator->errors()->first(),200);
        // }

        try {
            $student = Student::where('id', auth()->user()->id)->first();
            $student->update([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
            ]);
            return $this->response_api(true, "تم تعديل الإسم بنجاح", $student->full_name);
        } catch (\Throwable $th) {
            return $this->response_api(false, $th->getMessage());
        }
    }

    public function changeUserEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:students,email',
        ]);
        
        // if($validator->fails()) {
        //     return $this->response_api(false, $validator->errors()->first(),200);
        // }

        try {
            $student = Student::where('id', auth()->user()->id)->first();
            $student->update([
                'email' => $request->email,
            ]);
            return $this->response_api(true, "تم تعديل الإيميل بنجاح",$student->email);
        } catch (\Throwable $th) {
            return $this->response_api(false, $th->getMessage());
        }
    }

    public function changeUserPassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required',
            'confirm_password' => 'required|same:new_password',
        ]);
        
        // if($validator->fails()) {
        //     return $this->response_api(false, $validator->errors()->first(),200);
        // }

        try {
            $student = Student::where('id', auth()->user()->id)->first();
            if(Hash::check($request->current_password, $student->password)) {
                $new_password = Hash::make($request->new_password);
                $student->update([
                    'password' => $new_password,
                ]);
            }else{
                return $this->response_api(false, 'خطأ في كلمة المرور',400);
            }
            return $this->response_api(true, "تم تعديل كلمة المرور بنجاح");
        } catch (\Throwable $th) {
            return $this->response_api(false, $th->getMessage(),200);
        }
    }

    public function courses()
    {
        $student = auth()->user();
        $data['courses'] = $student->courses;
        return view('frontend.students.courses', $data);
    }
}
