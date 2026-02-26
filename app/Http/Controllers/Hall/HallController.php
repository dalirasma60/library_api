<?php

namespace App\Http\Controllers\Hall;

use App\Http\Controllers\Controller;
use App\Http\Requests\Hall\HallRequest;
use App\Http\Resources\Hall\HallResource;
use App\Models\Hall\Hall;

class HallController extends Controller
{
    public function index()
    {
        $halls = Hall::latest()->get();

        return HallResource::collection($halls);
    }

    public function store(HallRequest $request)
    {
        $hall = Hall::create($request->all());

        return new HallResource($hall);
    }

    public function show(Hall $hall)
    {
        return new HallResource($hall);
    }

    public function update(HallRequest $request, Hall $hall)
    {
        $hall->update($request->all());

        return new HallResource($hall->fresh());
    }

    public function destroy(Hall $hall)
    {
        $hall->delete();

        return response()->json([
            'message' => 'Hall deleted successfully'
        ]);
    }

    public function changeStatus(Hall $hall)
    {
        $hall->update([
            'status' => !$hall->status
        ]);

        return new HallResource($hall->fresh());
    }

    public function trash()
    {
        $halls = Hall::onlyTrashed()->get();

        return HallResource::collection($halls);
    }

    public function restore($id)
    {
        $hall = Hall::onlyTrashed()->findOrFail($id);
        $hall->restore();

        return new HallResource($hall);
    }

    public function forceDelete($id)
    {
        Hall::onlyTrashed()
            ->findOrFail($id)
            ->forceDelete();

        return response()->json([
            'message' => 'Hall removed permanently'
        ]);
    }
}
