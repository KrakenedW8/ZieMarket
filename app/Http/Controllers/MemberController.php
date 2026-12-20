<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MemberController extends Controller
{
    public function index()
    {
        return view('members.index');
    }

    public function apiData()
    {
        $members = Member::latest()->get();

        return response()->json($members);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_code' => 'nullable|string|max:50|unique:members,member_code',
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'points' => 'nullable|integer|min:0',
        ]);

        if (empty($validated['member_code'])) {
            $nextNumber = (Member::max('id') ?? 0) + 1;
            $validated['member_code'] = 'MBR-' . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
        }

        $validated['points'] = $validated['points'] ?? 0;

        Member::create($validated);

        return redirect()->route('members.index')->with('success', 'Member created successfully.');
    }

    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'member_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('members', 'member_code')->ignore($member->id),
            ],
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'points' => 'nullable|integer|min:0',
        ]);

        $validated['points'] = $validated['points'] ?? 0;

        $member->update($validated);

        return redirect()->route('members.index')->with('success', 'Member updated successfully.');
    }

    public function destroy(Request $request, Member $member)
    {
        $member->delete();

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Member deleted successfully.']);
        }

        return redirect()->route('members.index')->with('success', 'Member deleted successfully.');
    }
}
