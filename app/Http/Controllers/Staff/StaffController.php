<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\Staff\StaffRequest;
use App\Http\Resources\Staff\StaffResource;
use App\Models\Staff\Staff;

class StaffController extends Controller
{
    public function index()
    {
        $staffs = Staff::select(['id', 'first_name', 'last_name', 'user_name', 'mobile', 'address'])
            ->get();

        return StaffResource::collection($staffs);
    }

    public function store(StaffRequest $request)
    {
        $staff = Staff::create($request->all());

        return new StaffResource($staff);
    }

    public function show(Staff $staff)
    {
        return new StaffResource($staff);
    }

    public function update(StaffRequest $request, Staff $staff)
    {
        $staff->update($request->all());

        return new StaffResource($staff->fresh());
    }

    public function destroy(Staff $staff)
    {
        $staff->delete();

        return response()->json([
            'message' => 'Staff deleted successfully'
        ]);
    }

    public function changeStatus(Staff $staff)
    {
        $staff->update([
            'status' => !$staff->status
        ]);

        return new StaffResource($staff->fresh());
    }

    public function trash()
    {
        $staffs = Staff::onlyTrashed()->get();

        return StaffResource::collection($staffs);
    }

    public function restore($id)
    {
        $staff = Staff::onlyTrashed()->findOrFail($id);
        $staff->restore();

        return new StaffResource($staff);
    }

    public function forceDelete($id)
    {
        Staff::onlyTrashed()
            ->findOrFail($id)
            ->forceDelete();

        return response()->json([
            'message' => 'Staff removed permanently'
        ]);
    }
}
