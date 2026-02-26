<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Http\Requests\Member\MemberRequest;
use App\Http\Resources\Member\MemberResource;
use App\Models\Member\Member;

class MemberController extends Controller
{
    public function index()
    {
        $members = Member::latest()->get();
        return MemberResource::collection($members);
    }

    public function store(MemberRequest $request)
    {
        $member = Member::create($request->all());
        return new MemberResource($member);
    }

    public function show(Member $member)
    {
        return new MemberResource($member);
    }

    public function update(MemberRequest $request, Member $member)
    {
        $member->update($request->all());
        return new MemberResource($member->fresh());
    }

    public function destroy(Member $member)
    {
        $member->delete();
        return response()->json(['message' => 'Member deleted']);
    }

    public function changeStatus(Member $member)
    {
        $member->update(['status' => !$member->status]);
        return new MemberResource($member->fresh());
    }

    public function trash()
    {
        $trashed = Member::onlyTrashed()->get();
        return MemberResource::collection($trashed);
    }

    public function restore($id)
    {
        $member = Member::onlyTrashed()->findOrFail($id);
        $member->restore();
        return new MemberResource($member);
    }

    public function forceDelete($id)
    {
        Member::onlyTrashed()->findOrFail($id)->forceDelete();
        return response()->json(['message' => 'Member removed permanently']);
    }
}
