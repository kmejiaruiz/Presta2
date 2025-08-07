<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\MediaRequest;
use Illuminate\Http\Request;

class MediaController extends Controller
{
    public function store(MediaRequest $request)
    {
        $model = resolve('App\Models\\'.$request->get('model_type'));

        $item = $model::findOrFail($request->get('model_id'));
        $item->addMediaFromRequest('file')->toMediaCollection($request->get('collection', 'documents'));

        return redirect()->back();
    }

    public function destroy(Request $request, int $media)
    {
        $model = resolve('App\Models\\'.$request->get('model_type'));

        $item = $model::findOrFail($request->get('model_id'));
        $item->deleteMedia($media);

        return back();
    }
}
