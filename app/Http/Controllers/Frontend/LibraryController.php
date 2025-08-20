<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use App\Models\File;
use App\Models\Lesson;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class LibraryController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        // $this->middleware('permission:view_courses', ['only' => ['show']]);        
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $data['categories'] = Category::active()->get();
        return view('frontend.libraries.index', $data);
    }

    public function showCourses($slug)
    {
        try {
            $data['category'] = Category::where('slug', $slug)->firstOrFail();
            $data['courses'] = Course::where('category_id', $data['category']->id)->active()->get();
            return view('frontend.libraries.show_courses', $data);
        } catch (ModelNotFoundException $e) {
            return view('frontend.errors.not_found');
        }
    }

    public function showCourseFiles($slug)
    {
        try {
            $data['course'] = Course::where('slug', $slug)->firstOrFail();
            $lesson_ids = Lesson::where('course_id', $data['course']->id)->get()->pluck('id');
            $data['course_files'] = File::where('owner_type', Lesson::class)->whereIn('owner_id', $lesson_ids)->get();
            return view('frontend.libraries.show_course_files', $data);
        } catch (ModelNotFoundException $e) {
            return view('frontend.errors.not_found');
        }
    }
}
