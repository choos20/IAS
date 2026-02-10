<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index()
    {
        $members = Member::orderByDesc('id')->get();
        return view('members', compact('members'));
    }

    public function create()
    {
        return view('members');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'first_name' => 'nullable|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'position' => 'nullable|string|max:255',
            'photo' => 'nullable|string|max:255',
        ]);

        Member::create($data);
        return redirect()->route('members.index')->with('status', 'Member added.');
    }

    public function edit(Member $member)
    {
        return view('edit_member', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        $data = $request->validate([
            'first_name' => 'nullable|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'position' => 'nullable|string|max:255',
            'photo' => 'nullable|string|max:255',
        ]);

        $member->update($data);
        return redirect()->route('members.index')->with('status', 'Member updated.');
    }

    public function destroy(Member $member)
    {
        $member->delete();
        return redirect()->route('members.index')->with('status', 'Member deleted.');
    }
}
