<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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
            'photo_file' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:4096',
        ]);

        if ($request->hasFile('photo_file')) {
            $data['photo'] = $request->file('photo_file')->store('members', 'public');
        } elseif (!empty($data['photo'])) {
            $data['photo'] = trim($data['photo']);
        }

        unset($data['photo_file']);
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
            'photo_file' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:4096',
        ]);

        if ($request->hasFile('photo_file')) {
            if (!empty($member->photo) && $this->isPublicUploadPath($member->photo)) {
                Storage::disk('public')->delete($member->photo);
            }
            $data['photo'] = $request->file('photo_file')->store('members', 'public');
        } elseif (!empty($data['photo'])) {
            $data['photo'] = trim($data['photo']);
        }

        unset($data['photo_file']);
        $member->update($data);
        return redirect()->route('members.index')->with('status', 'Member updated.');
    }

    public function destroy(Member $member)
    {
        if (!empty($member->photo) && $this->isPublicUploadPath($member->photo)) {
            Storage::disk('public')->delete($member->photo);
        }
        $member->delete();
        return redirect()->route('members.index')->with('status', 'Member deleted.');
    }

    private function isPublicUploadPath(string $path): bool
    {
        return !preg_match('/^(https?:)?\/\//i', $path)
            && !str_starts_with($path, '/')
            && !str_starts_with($path, 'storage/');
    }
}
