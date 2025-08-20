<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Page\CreatePageRequest;
use App\Http\Requests\Page\UpdatePageRequest;
use App\Models\Category;
use App\Models\Page;
use App\Models\Instructor;
use App\Traits\SaveImageTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Vimeo\Laravel\Facades\Vimeo;

class PageController extends Controller
{
    use SaveImageTrait;


    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('admin.pages.index');
    }

    public function datatable(Request $request) 
    {
        $items = Page::query()->orderBy('id', 'DESC'); 
        return $this->filterDataTable($items, $request);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.pages.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    // public function store(CreatePageRequest $request)
    // {            
    //     $dataR = $request->only('image');

    //     try {
    //         Page::create($dataR);
    //         return $this->response_api( true, __('admin.form.added_successfully'), 200);
    //     } catch (\Exception $e) {
    //         DB::rollback();
    //         return $this->response_api(false, $this->exMessage($e));
    //     }
    // }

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
        $data['page'] = Page::findOrFail($id);
        return view('admin.pages.create', $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdatePageRequest $request, $id)
    {
        try {
            $page = Page::findOrFail($id);
            $page->update($request->validated());
            return $this->response_api( true, __('admin.form.updated_successfully'), 200);
        } catch (\Exception $e) {
            return $this->response_api(false, $this->exMessage($e));
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    // public function destroy($id)
    // {
    //     Page::destroy($id);
    //     return $this->response_api( true, __('admin.form.deleted_successfully'), 200);
    // }
}
