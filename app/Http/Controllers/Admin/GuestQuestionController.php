<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\GuestQuestion\CreateGuestQuestionRequest;
use App\Http\Requests\GuestQuestion\UpdateGuestQuestionRequest;
use App\Models\Category;
use App\Models\GuestQuestion;
use App\Models\Instructor;
use App\Traits\SaveImageTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Vimeo\Laravel\Facades\Vimeo;

class GuestQuestionController extends Controller
{
    use SaveImageTrait;

    public function __construct()
    {
        $this->middleware('permission:view_guest_questions|add_guest_questions', ['only' => ['index','store']]);
        $this->middleware('permission:add_guest_questions', ['only' => ['create','store']]);
        $this->middleware('permission:edit_guest_questions', ['only' => ['edit','update']]);
        $this->middleware('permission:delete_guest_questions', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('admin.guest_questions.index');
    }

    public function datatable(Request $request) 
    {
        $items = GuestQuestion::query()->orderBy('id', 'DESC')->search($request); 
        return $this->filterDataTable($items, $request);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.guest_questions.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(CreateGuestQuestionRequest $request)
    {            
        $dataR = $request->only('status');
        $dataTrans = $request->only('question_ar', 'question_en', 'answer_ar', 'answer_en');

        try {
            DB::beginTransaction();
                $guest_question = GuestQuestion::create($dataR);
                $guest_question->createTranslation($dataTrans);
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
        $data['guest_question'] = GuestQuestion::findOrFail($id);
        return view('admin.guest_questions.create', $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateGuestQuestionRequest $request, $id)
    {
        $dataR = $request->only('status');
        $dataTrans = $request->only('question_ar', 'question_en', 'answer_ar', 'answer_en');

        try {
            DB::beginTransaction();
                $guest_question = GuestQuestion::findOrFail($id);
                $guest_question->update($dataR);
                $guest_question->createTranslation($dataTrans);
            DB::commit();

            return $this->response_api( true, __('admin.form.updated_successfully'), 200);
        } catch (\Exception $e) {
            DB::rollback();
            return $this->response_api(false, $this->exMessage($e));
        }
    }

    public function activate($id)
    {
        $item = GuestQuestion::findOrFail($id);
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
        GuestQuestion::destroy($id);
        return $this->response_api( true, __('admin.form.deleted_successfully'), 200);
    }


    public function bluckDestroy(Request $request) 
    {
        $ids = $request->id;
        foreach ($ids as $row) {
            $item = GuestQuestion::find($row);
            if(!$item) {
                return $this->response_api(false ,  __('admin.form.not_existed') , 404);
            }
            $item->delete();
        }
        return $this->response_api(true ,  __('admin.form.deleted_successfully') , 200);
    }
}
