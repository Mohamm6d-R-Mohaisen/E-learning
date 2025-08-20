<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Lesson\CreateLessonRequest;
use App\Http\Requests\Lesson\UpdateLessonRequest;
use App\Models\Category;
use App\Models\Course;
use App\Models\File;
use App\Models\Lesson;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Vimeo\Laravel\Facades\Vimeo;

class LessonController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view_lessons|add_lessons', ['only' => ['index','store']]);
        $this->middleware('permission:add_lessons', ['only' => ['create','store']]);
        $this->middleware('permission:edit_lessons', ['only' => ['edit','update']]);
        $this->middleware('permission:delete_lessons', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('admin.lessons.index');
    }

    public function datatable(Request $request) 
    {
        $items = Lesson::query()
            ->when($request->has('course_id'), function($query) use ($request) {
                $query->where('course_id', $request->course_id);
            })
            ->orderBy('id', 'DESC')
            ->guard()
            ->search($request);
        
        return $this->filterDataTable($items, $request);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $data['courses'] = Course::active()->get();
        return view('admin.lessons.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(CreateLessonRequest $request)
    {            
        $dataR = $request->only('chapter', 'video', 'course_id', 'is_free', 'status');
        $dataTrans = $request->only('name_ar');

        try {
            DB::beginTransaction();
                // if (request()->has('video')) {
                //     Vimeo::upload($request->video);
                // }

                $slug_exist = Lesson::whereTranslation('name', $request->name_ar)->first();
                if(!isset($slug_exist)){
                    if(isset($request->name_ar)){
                        $dataR['slug'] = $this->makeArabicSlug($request->name_ar);
                    }else{
                        $dataR['slug'] = $this->makeEnglishSlug($request->name_en);
                    }
                }else{
                    $dataR['slug'] = $request->name_ar . '-' . rand(100000,999999);
                }

                $lesson = Lesson::create($dataR);
                $lesson->update(['position' => $lesson->id]);
                $lesson->createTranslation($dataTrans);

                if(request()->has('file')){
                    foreach($request->file as $file)
                    {
                        $db_row = File::where('file_name', $file)->first();
                        $db_row->update([
                            'owner_id' => $lesson->id, 
                            'owner_type' => Lesson::class
                        ]);
                    }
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
        $data['lesson'] = Lesson::findOrFail($id);
        $data['courses'] = Course::active()->get();

        if (Auth::guard()->name == 'instructor') {
            if($data['lesson']->course->instructor_id !== auth()->user()->id){
                abort(403);
            }
        }
        
        return view('admin.lessons.create', $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateLessonRequest $request, $id)
    {
        $dataR = $request->only('chapter', 'video', 'course_id', 'is_free', 'position', 'status');
        $dataTrans = $request->only('name_ar');

        try {
            $lesson = Lesson::findOrFail($id);

            if (Auth::guard()->name == 'instructor') {
                if($lesson->course->instructor_id !== auth()->user()->id){
                    abort(403);
                }
            }

            DB::beginTransaction();
                // if (request()->has('video')) {
                //     Vimeo::upload($request->video);
                // }

                $slug_exist = Lesson::whereTranslation('name', $request->name_ar)->first();
                if(!isset($slug_exist)){
                    if(isset($request->name_ar)){
                        $dataR['slug'] = $this->makeArabicSlug($request->name_ar);
                    }else{
                        $dataR['slug'] = $this->makeEnglishSlug($request->name_en);
                    }
                }else{
                    $dataR['slug'] = $request->name_ar . '-' . rand(100000,999999);
                }

                $lesson->update($dataR);
                $lesson->createTranslation($dataTrans);

                if(request()->has('file')){
                    foreach($request->file as $file)
                    {
                        $db_row = File::where('file_name', $file)->first();
                        $db_row->update([
                            'owner_id' => $lesson->id, 
                            'owner_type' => Lesson::class
                        ]);
                    }
                }
                
            DB::commit();

            return $this->response_api( true, __('admin.form.updated_successfully'), 200);
        } catch (\Exception $e) {
            DB::rollback();
            return $this->response_api(false, $this->exMessage($e));
        }
    }

    public function activate($id)
    {
        $item = Lesson::findOrFail($id);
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
        Lesson::destroy($id);
        return $this->response_api( true, __('admin.form.deleted_successfully'), 200);
    }


    public function bluckDestroy(Request $request) 
    {
        $ids = $request->id;
        foreach ($ids as $row) {
            $item = Lesson::find($row);
            if(!$item) {
                return $this->response_api(false ,  __('admin.form.not_existed') , 404);
            }
            $item->delete();
        }
        return $this->response_api(true ,  __('admin.form.deleted_successfully') , 200);
    }
}
