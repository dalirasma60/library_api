<?php

namespace App\Http\Controllers\Storage;

use App\Http\Controllers\Controller;
use App\Http\Requests\Storage\StorageRequest;
use App\Http\Resources\Storage\StorageResource;
use App\Models\Storage\Storage;

class StorageController extends Controller
{
    public function index()
    {
        $storages = Storage::latest()->get();

        return StorageResource::collection($storages);
    }

    public function store(StorageRequest $request)
    {
        $storage = Storage::create($request->all());

        return new StorageResource($storage);
    }

    public function show(Storage $storage)
    {
        return new StorageResource($storage);
    }

    public function update(StorageRequest $request, Storage $storage)
    {
        $storage->update($request->all());

        return new StorageResource($storage->fresh());
    }

    public function destroy(Storage $storage)
    {
        $storage->delete();

        return response()->json([
            'message' => 'Storage deleted successfully'
        ]);
    }

    public function changeStatus(Storage $storage)
    {
        $storage->update([
            'status' => !$storage->status
        ]);

        return new StorageResource($storage->fresh());
    }

    public function trash()
    {
        $storages = Storage::onlyTrashed()->get();

        return StorageResource::collection($storages);
    }

    public function restore($id)
    {
        $storage = Storage::onlyTrashed()->findOrFail($id);
        $storage->restore();

        return new StorageResource($storage);
    }

    public function forceDelete($id)
    {
        Storage::onlyTrashed()
            ->findOrFail($id)
            ->forceDelete();

        return response()->json([
            'message' => 'Storage removed permanently'
        ]);
    }
}
