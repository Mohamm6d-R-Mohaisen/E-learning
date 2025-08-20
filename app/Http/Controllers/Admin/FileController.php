<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\File;
use Illuminate\Http\Request;

class FileController extends Controller
{
    //for dropzone media upload
    public function storeMedia(Request $request)
    {
        if ($request->has('file')) {
            $file_path = $this->uploadFile($request->file, null, $request->owner_id, $request->owner);
            return response()->json(['data' => $file_path]);
        } else {
            return $this->response_api(false, __('client.failed'));
        }
    }

    //for dropzone media destroy
    public function destroyMedia(Request $request)
    {
        $media = File::where(function ($query) use ($request) {
            $query->where('file_name', $request->filename)->orWhere('display_name', $request->filename);
        })->first();

        File::destroy($media->id);
        return $this->response_api(true, __('client.success'));
    }
}
