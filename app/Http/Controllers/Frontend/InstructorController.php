<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Instructor;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class InstructorController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        // $this->middleware('permission:view_home,student', ['only' => ['index']]);
        
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $data['instructors'] = Instructor::get();
        return view('frontend.instructors.index', $data);
    }

    public function show($username)
    {
        try {
            $data['instructor'] = Instructor::where('username', $username)->firstOrFail();
            $data['courses'] = $data['instructor']->courses;
            return view('frontend.instructors.show', $data);
        } catch (ModelNotFoundException $e) {
            return view('frontend.errors.not_found');
        }
    }
}
