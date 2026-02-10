<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index()
    {
        return response()->json(Member::all());
    }

    public function show($id)
    {
        return response()->json(Member::findOrFail($id));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'first_name' => 'nullable|string',
            'last_name' => 'nullable|string',
            'position' => 'nullable|string',
            'photo' => 'nullable|string',
        ]);

        $member = Member::create($data);
        return response()->json($member, 201);
    }

    public function update(Request $request, $id)
    {
        $member = Member::findOrFail($id);
        $member->update($request->all());
        return response()->json($member);
    }

    public function destroy($id)
    {
        Member::findOrFail($id)->delete();
        return response()->noContent();
    }
}
