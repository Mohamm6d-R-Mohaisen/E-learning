<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Review\CreateReviewRequest;
use App\Http\Requests\Review\UpdateReviewRequest;
use App\Models\Category;
use App\Models\Review;
use App\Models\Instructor;
use App\Traits\SaveImageTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Vimeo\Laravel\Facades\Vimeo;

class ReviewController extends Controller
{
    use SaveImageTrait;

    public function __construct()
    {
        $this->middleware('permission:view_reviews|add_reviews', ['only' => ['index','store']]);
        $this->middleware('permission:add_reviews', ['only' => ['create','store']]);
        $this->middleware('permission:edit_reviews', ['only' => ['edit','update']]);
        $this->middleware('permission:delete_reviews', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('admin.reviews.index');
    }

    public function datatable(Request $request) 
    {
        $items = Review::query()->orderBy('id', 'DESC'); 
        return $this->filterDataTable($items, $request);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.reviews.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(CreateReviewRequest $request)
    {            
        $dataR = $request->only('image');

        try {
            DB::beginTransaction();
                if (request()->has('image')) {
                    $dataR['image'] = $this->uploadImage($request->image, 'review_images');
                }
                
                $review = Review::create($dataR);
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
        $data['review'] = Review::findOrFail($id);
        return view('admin.reviews.create', $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateReviewRequest $request, $id)
    {
        $dataR = $request->only('image');
        try {
            DB::beginTransaction();
                if (request()->has('image')) {
                    $dataR['image'] = $this->uploadImage($request->image, 'review_images');
                }
            
                $review = Review::findOrFail($id);
                $review->update($dataR);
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
        Review::destroy($id);
        return $this->response_api( true, __('admin.form.deleted_successfully'), 200);
    }


    public function bluckDestroy(Request $request) 
    {
        $ids = $request->id;
        foreach ($ids as $row) {
            $item = Review::find($row);
            if(!$item) {
                return $this->response_api(false ,  __('admin.form.not_existed') , 404);
            }
            $item->delete();
        }
        return $this->response_api(true ,  __('admin.form.deleted_successfully') , 200);
    }
}
