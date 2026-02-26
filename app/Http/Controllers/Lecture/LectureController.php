<?php

namespace App\Http\Controllers\Lecture;

use App\Http\Controllers\Controller;
use App\Http\Requests\Lecture\LectureRequest;
use App\Models\Lecture\Lecture;
use App\Http\Resources\Lecture\LectureResource;



class LectureController extends Controller
{
    public function index()
    {
        return LectureResource::collection(
            Lecture::with(['storage', 'categories'])->get()
        );
    }
    public function store(LectureRequest $request)
    {
        $lecture = Lecture::create($request->except('category_ids'));

        if ($request->has('category_ids')) {
            info($request->category_ids);

            $lecture->categories()->sync($request->category_ids);
        }

        $lecture->load(['storage', 'categories']);

        return new LectureResource($lecture);
    }

    public function show($id)
    {
        $lecture = Lecture::with(['storage', 'categories'])->findOrFail($id);
        return new LectureResource($lecture);
    }



    public function update(LectureRequest $request, Lecture $lecture)
    {
        $lecture->update($request->except('category_ids'));

        if ($request->has('category_ids')) {
            $lecture->categories()->sync($request->category_ids);
        }

        $lecture->load(['storage', 'categories']);

        return new LectureResource($lecture);
    }

    public function destroy(Lecture $lecture)
    {
        $lecture->delete();
        return response()->json(['message' => 'Lecture deleted']);
    }
}
