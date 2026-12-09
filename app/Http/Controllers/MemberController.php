<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class MemberController extends Controller
{
    /**
     * Display a listing of the members.
     */
    public function index(): Response
    {
        $members = DB::table('members')
            ->orderBy('member_code')
            ->get();

        return Inertia::render('Members/Index', [
            'members' => $members,
        ]);
    }

    /**
     * Store a newly registered member.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:150'],
            'gender' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string'],
            'status' => ['required', 'in:active,inactive'],
            'membership_status' => ['required', 'in:active,inactive'],
            'profile_picture' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $profilePicture = null;

        if ($request->hasFile('profile_picture')) {
            $profilePicture = $request->file('profile_picture')->store('members', 'public');
        }

        // Generate the next member code: MEM-0001, MEM-0002, ...
        $latestCode = DB::table('members')
            ->orderByDesc('member_code')
            ->value('member_code');

        $nextNumber = $latestCode ? ((int) substr($latestCode, 4)) + 1 : 1;

        $memberCode = 'MEM-'.str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);

        DB::table('members')->insert([
            'member_code' => $memberCode,
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'] ?? null,
            'gender' => $validated['gender'] ?? null,
            'address' => $validated['address'] ?? null,
            'profile_picture' => $profilePicture,
            'status' => $validated['status'],
            'membership_status' => $validated['membership_status'],
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->route('members.index');
    }

    /**
     * Update an existing member.
     */
    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:150'],
            'gender' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string'],
            'status' => ['required', 'in:active,inactive'],
            'membership_status' => ['required', 'in:active,inactive'],
            'profile_picture' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $data = [
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'] ?? null,
            'gender' => $validated['gender'] ?? null,
            'address' => $validated['address'] ?? null,
            'status' => $validated['status'],
            'membership_status' => $validated['membership_status'],
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        // Only replace the photo when a new file is uploaded.
        if ($request->hasFile('profile_picture')) {
            $data['profile_picture'] = $request->file('profile_picture')->store('members', 'public');
        }

        DB::table('members')->where('id', $id)->update($data);

        return redirect()->route('members.index');
    }

    /**
     * Delete a member.
     */
    public function destroy(int $id)
    {
        DB::table('members')->where('id', $id)->delete();

        return redirect()->route('members.index');
    }
}
