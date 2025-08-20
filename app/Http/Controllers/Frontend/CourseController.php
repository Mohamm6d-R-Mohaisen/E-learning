<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use App\Models\Instructor;
use App\Models\Invoice;
use App\Models\Lesson;
use App\Models\Order;
use App\Models\Student;
use App\Models\Subscription;
use App\Models\University;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;

class CourseController extends Controller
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
        $data['courses'] = Course::active()->get();
        $data['instructors'] = Instructor::active()->get();
        $data['spaecialization_categories'] = Category::active()->with('childrens')->get();
        $data['universities'] = University::active()->get();

        return view('frontend.courses.index', $data);
    }

    public function show($slug)
    {
        try {
            $data['course'] = Course::where('slug', $slug)->firstOrFail();
            $data['subscriptions'] = Subscription::active()->get();
            $data['lessons'] = $data['course']->lessons;
            if(auth()->guard('student')->check() || auth()->guard()->check()){
                $data['student'] = Student::find(auth()->guard('student')->user()->id);
            }

            return view('frontend.courses.show', $data);
        } catch (ModelNotFoundException $e) {
            abort(404);
        }
    }

    public function lessonVideo($id)
    {
        $data['lesson'] = Lesson::findOrFail($id);
        if(auth()->guard('student')->check()){
            if($data['lesson']->is_free !== 1){
                $student = Student::find(auth()->guard('student')->user()->id);
                $course_id = $data['lesson']->course->id;
                $order = $student->order($course_id); 
                if($order == null || $order->status == 'pending' || $order->status == 'refused'){
                    return $this->response_api(false, 'اشتر الآن أولاً لتتمكن من حضور الدورة');
                }
                // elseif($order !== null && $order->status == 'partial_paided'){
                    // $invoice_times = Invoice::where('order_id', $order->id)->get()->count();
                    // // if the student paid one time and have a remaing money
                    // if($invoice_times == 1 && $order->remain !== 0){
                    //     // take the first 15 lessons
                    //     $active_lessons = Lesson::query()->where('course_id', $course_id)->take(20)->pluck('id')->toArray();
                    // }elseif($invoice_times == 2 && $order->remain !== 0){ // else if the student paid two times and have a remaing money
                    //     // take the first 25 lessons
                    //     $active_lessons = Lesson::query()->where('course_id', $course_id)->take(25)->pluck('id')->toArray();
                    // }else{
                    //     return $this->response_api(false, 'لم يتبق الكثير، أكمل ما تبقى من سعر الدورة لتتمكن من رؤية باقي الدورة');
                    // }
                    
                    // // if the requested lesson id doesn't belong to these lessons throw an error
                    // if(!in_array($id, $active_lessons)){
                    //     return $this->response_api(false, 'أكمل الدفع أولاً لتتمكن من إكمال الدورة');
                    // }
                // }
            }
        }else{
            if($data['lesson']->is_free !== 1){
                return $this->response_api(false, 'هذا الدرس غير مجاني');
            }
        }


        $data['render'] = view('frontend.courses.modal.lesson_video', $data)->render();
        return $this->response_api(true, "success", $data);
    }

    public function guestLessonVideo($id)
    {
        $data['lesson'] = Lesson::findOrFail($id);
        if($data['lesson']->is_free !== 1){
            return $this->response_api(false, 'هذا الدرس غير مجاني');
        }

        $data['render'] = view('frontend.courses.modal.lesson_video', $data)->render();
        return $this->response_api(true, "success", $data);
    }

    public function search(Request $request)
    {
        $query = Course::query();

        // تطبيق الفلاتر
        if ($request->filled('search')) {
            $query->whereTranslationLike('name' , '%' . $request->search . '%');
        }
    
        if ($request->filled('instructor_id')) {
            $query->where('instructor_id', $request->instructor_id);
        }
    
        if ($request->filled('university_id')) {
            $query->whereHas('university', function($q) use ($request) {
                $q->where('id', $request->university_id);
            });
        }
    
        if ($request->filled('specialization_id')) {
            $query->whereRelation('category', 'id', $request->specialization_id);
        }
    
        $courses = $query->active()->get();
        $html = view('frontend.courses.partials.courses_list', compact('courses'))->render();
    
        return response()->json(['html' => $html]);
    }
}
