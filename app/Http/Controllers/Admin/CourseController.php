<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Course\CreateCourseRequest;
use App\Http\Requests\Course\UpdateCourseRequest;
use App\Models\Category;
use App\Models\Course;
use App\Models\CourseSubscription;
use App\Models\CourseSubscriptionTranslation;
use App\Models\Instructor;
use App\Models\Subscription;
use App\Models\University;
use App\Traits\SaveImageTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Vimeo\Laravel\Facades\Vimeo;

class CourseController extends Controller
{
    use SaveImageTrait;

    public function __construct()
    {
        $this->middleware('permission:view_courses|add_courses', ['only' => ['index','store']]);
        $this->middleware('permission:add_courses', ['only' => ['create','store']]);
        $this->middleware('permission:edit_courses', ['only' => ['edit','update']]);
        $this->middleware('permission:delete_courses', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('admin.courses.index');
    }

    public function datatable(Request $request) 
    {
        $items = Course::query()->orderBy('id', 'DESC')->guard()->search($request); 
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
        $data['instructors'] = Instructor::active()->get();
        $data['subscriptions'] = Subscription::active()->get();
        $data['universities'] = University::active()->get();

        return view('admin.courses.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(CreateCourseRequest $request)
    {            
        $dataR = $request->only('image', 'introduction_video', 'status', 'category_id', 'instructor_id', 'duration', 'university_id');
        $dataTrans = $request->only('name_ar', 'description_ar', 'course_result_desc_ar');

        try {
            DB::beginTransaction();
                if (request()->has('image')) {
                    $dataR['image'] = $this->uploadImage($request->image, 'course_images');
                }

                $slug_exist = Course::whereTranslation('name', $request->name_ar)->first();
                if(!isset($slug_exist)){
                    $dataR['slug'] = $this->makeArabicSlug($request->name_ar);
                }else{
                    $dataR['slug'] = $request->name_ar . '-' . rand(100000,999999);
                }

                $course = Course::create($dataR);
                $course->createTranslation($dataTrans);

                foreach ($request->subscriptions as $key => $subscription) {
                    $course_subscription = CourseSubscription::create([
                        'subscription_id' => $key,
                        'course_id' => $course->id,
                        'price' => $subscription['price'],
                    ]);
                    CourseSubscriptionTranslation::create([
                        'course_subscription_id' => $course_subscription->id,
                        'locale' => 'ar',
                        'description' => $subscription['description']
                    ]);
                }
                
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
        $data['course'] = Course::findOrFail($id);
        $data['categories'] = Category::active()->get();
        $data['instructors'] = Instructor::active()->get();
        $data['subscriptions'] = Subscription::active()->get();
        $data['universities'] = University::active()->get();

        if (Auth::guard()->name == 'instructor') {
            if($data['course']->instructor_id !== auth()->user()->id){
                abort(403);
            }
        }

        return view('admin.courses.create', $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateCourseRequest $request, $id)
    {
        $dataR = $request->only('image', 'introduction_video', 'status', 'category_id', 'instructor_id', 'duration', 'university_id');
        $dataTrans = $request->only('name_ar', 'description_ar', 'course_result_desc_ar');

        try {
            $course = Course::findOrFail($id);

            if (Auth::guard()->name == 'instructor') {
                if($course->instructor_id !== auth()->user()->id){
                    abort(403);
                }
            }
            
            DB::beginTransaction();
                if (request()->has('image')) {
                    $dataR['image'] = $this->uploadImage($request->image, 'course_images');
                }
                
                // $slug_exist = Course::whereTranslation('name', $request->name_ar)->first();
                // if(!isset($slug_exist)){
                //     $dataR['slug'] = $this->makeArabicSlug($request->name_ar);
                // }else{
                //     $dataR['slug'] = $request->name_ar . '-' . rand(100000,999999);
                // }
                
                $course->update($dataR);
                $course->createTranslation($dataTrans);

                // -------
                foreach ($request->subscriptions as $key => $subscription) {
                    $course_subscription = CourseSubscription::where('course_id', $course->id)->where('subscription_id', $key)->first();
                    
                    if ($course_subscription) {
                        $course_subscription->update([
                            'price' => $subscription['price'],
                        ]);
                    } else {
                        $course_subscription = CourseSubscription::create([
                            'subscription_id' => $key,
                            'course_id' => $course->id,
                            'price' => $subscription['price'],
                        ]);
                        CourseSubscriptionTranslation::create([
                            'course_subscription_id' => $course_subscription->id,
                            'description' => $subscription['description'],
                            'locale' => 'ar',
                        ]);
                    }
            
                    $course_subscription_translation = CourseSubscriptionTranslation::where('course_subscription_id', $course_subscription->id)->where('locale', 'ar')->first();
                    if($course_subscription_translation){
                        $course_subscription_translation->update([
                            'description' => $subscription['description'],
                        ]);
                    }
                }
                // -----            
            DB::commit();

            return $this->response_api( true, __('admin.form.updated_successfully'), 200);
        } catch (\Exception $e) {
            DB::rollback();
            return $this->response_api(false, $this->exMessage($e));
        }
    }

    public function activate($id)
    {
        $item = Course::findOrFail($id);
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
        Course::destroy($id);
        return $this->response_api( true, __('admin.form.deleted_successfully'), 200);
    }


    public function bluckDestroy(Request $request) 
    {
        $ids = $request->id;
        foreach ($ids as $row) {
            $item = Course::find($row);
            if(!$item) {
                return $this->response_api(false ,  __('admin.form.not_existed') , 404);
            }
            $item->delete();
        }
        return $this->response_api(true ,  __('admin.form.deleted_successfully') , 200);
    }
}
