<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Slider\CreateSliderRequest;
use App\Http\Requests\Slider\UpdateSliderRequest;
use App\Models\Category;
use App\Models\Slider;
use App\Models\Instructor;
use App\Traits\SaveImageTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Vimeo\Laravel\Facades\Vimeo;

class SliderController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view_sliders|add_sliders', ['only' => ['index','store']]);
        $this->middleware('permission:add_sliders', ['only' => ['create','store']]);
        $this->middleware('permission:edit_sliders', ['only' => ['edit','update']]);
        $this->middleware('permission:delete_sliders', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('admin.sliders.index');
    }

    public function datatable(Request $request) 
    {
        $items = Slider::query()->orderBy('id', 'DESC') ; 
        return $this->filterDataTable($items, $request);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.sliders.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(CreateSliderRequest $request)
    {            
        $dataR = $request->only('video');
        $dataTrans = $request->only('first_text_ar', 'first_text_en', 'second_text_ar', 'second_text_en');

        try {
            DB::beginTransaction();
                $slider = Slider::create($dataR);
                $slider->createTranslation($dataTrans);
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
        $data['slider'] = Slider::findOrFail($id);
        return view('admin.sliders.create', $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateSliderRequest $request, $id)
    {
        $dataR = $request->only('video');
        $dataTrans = $request->only('first_text_ar', 'first_text_en', 'second_text_ar', 'second_text_en');

        try {
            $slider = Slider::findOrFail($id);
            
            DB::beginTransaction();
                $slider->update($dataR);
                $slider->createTranslation($dataTrans);
            DB::commit();

            return $this->response_api( true, __('admin.form.updated_successfully'), 200);
        } catch (\Exception $e) {
            DB::rollback();
            return $this->response_api(false, $this->exMessage($e));
        }
    }
 
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Slider::destroy($id);
        return $this->response_api( true, __('admin.form.deleted_successfully'), 200);
    }
}
