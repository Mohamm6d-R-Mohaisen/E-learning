<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Subscription\CreateSubscriptionRequest;
use App\Http\Requests\Subscription\UpdateSubscriptionRequest;
use App\Models\Category;
use App\Models\Subscription;
use App\Models\Instructor;
use App\Traits\SaveImageTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Vimeo\Laravel\Facades\Vimeo;

class SubscriptionController extends Controller
{
    use SaveImageTrait;

    public function __construct()
    {
        // $this->middleware('permission:view_subscriptions|add_subscriptions', ['only' => ['index','store']]);
        // $this->middleware('permission:add_subscriptions', ['only' => ['create','store']]);
        // $this->middleware('permission:edit_subscriptions', ['only' => ['edit','update']]);
        // $this->middleware('permission:delete_subscriptions', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('admin.subscriptions.index');
    }

    public function datatable(Request $request) 
    {
        $items = Subscription::query()->orderBy('id', 'DESC')->search($request); 
        return $this->filterDataTable($items, $request);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.subscriptions.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(CreateSubscriptionRequest $request)
    {            
        $data = $request->validated();
        try {
            if (request()->has('tag_image')) {
                $data['tag_image'] = $this->uploadImage($request->tag_image, 'subscription_tag_images');
            }

            $subscription = Subscription::create($request->validated());
            $subscription->createTranslation([
                'name_ar' => $request->name_ar
            ]);
    
            return $this->response_api( true, __('admin.form.added_successfully'), 200);
        } catch (\Exception $e) {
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
        $data['subscription'] = Subscription::findOrFail($id);
        return view('admin.subscriptions.create', $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateSubscriptionRequest $request, $id)
    {
        $data = $request->validated();

        try {
            if (request()->has('tag_image')) {
                $data['tag_image'] = $this->uploadImage($request->tag_image, 'subscription_tag_images');
            }
            $subscription = Subscription::findOrFail($id);
            $subscription->update($data);
            $subscription->createTranslation([
                'name_ar' => $request->name_ar
            ]);
            return $this->response_api( true, __('admin.form.updated_successfully'), 200);
        } catch (\Exception $e) {
            return $this->response_api(false, $this->exMessage($e));
        }
    }

    public function activate($id)
    {
        $item = Subscription::findOrFail($id);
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
        Subscription::destroy($id);
        return $this->response_api( true, __('admin.form.deleted_successfully'), 200);
    }
}
