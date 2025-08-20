<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\University\CreateUniversityRequest;
use App\Http\Requests\University\UpdateUniversityRequest;
use App\Models\University;
use App\Traits\SaveImageTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UniversityController extends Controller
{
    use SaveImageTrait;

    public function __construct()
    {
        // $this->middleware('permission:view_universities|add_universities', ['only' => ['index','store']]);
        // $this->middleware('permission:add_universities', ['only' => ['create','store']]);
        // $this->middleware('permission:edit_universities', ['only' => ['edit','update']]);
        // $this->middleware('permission:delete_universities', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('admin.universities.index');
    }

    public function datatable(Request $request) 
    {
        $items = University::query()->orderBy('id', 'DESC')->search($request); 
        return $this->filterDataTable($items, $request);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.universities.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(CreateUniversityRequest $request)
    {            
        $dataR = $request->only('status');
        $dataTrans = $request->only('name_ar', 'name_en');

        try {
            DB::beginTransaction();
                $university = University::create($dataR);
                $university->createTranslation($dataTrans);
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
        $data['university'] = University::findOrFail($id);
        return view('admin.universities.create', $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateUniversityRequest $request, $id)
    {
        $dataR = $request->only('status');
        $dataTrans = $request->only('name_ar', 'name_en');

        try {
            DB::beginTransaction();
                $university = University::findOrFail($id);
                $university->update($dataR);
                $university->createTranslation($dataTrans);
            DB::commit();

            return $this->response_api( true, __('admin.form.updated_successfully'), 200);
        } catch (\Exception $e) {
            DB::rollback();
            return $this->response_api(false, $this->exMessage($e));
        }
    }

    public function activate($id)
    {
        $item = University::findOrFail($id);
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
        University::destroy($id);
        return $this->response_api( true, __('admin.form.deleted_successfully'), 200);
    }
}
