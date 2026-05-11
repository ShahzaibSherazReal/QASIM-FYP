<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use App\Models\UserActivity;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserManageController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::query()->with('role')->latest();

        if ($request->filled('q')) {
            $q = $request->string('q')->toString();
            $query->where(function ($sub) use ($q) {
                $sub->where('email', 'like', '%'.$q.'%')
                    ->orWhere('name', 'like', '%'.$q.'%');
            });
        }

        $users = $query->paginate(20)->withQueryString();
        $roles = Role::query()->orderBy('name')->get();

        return view('admin.users.index', compact('users', 'roles'));
    }

    public function show(User $user): View
    {
        $user->load('role');
        $activities = UserActivity::query()->where('user_id', $user->id)->latest()->take(50)->get();
        $roles = Role::query()->orderBy('name')->get();

        return view('admin.users.show', compact('user', 'activities', 'roles'));
    }

    public function toggleBlock(Request $request, User $user): RedirectResponse
    {
        $request->validate(['block' => ['required', 'boolean']]);

        $block = (bool) $request->boolean('block');
        $user->update([
            'is_blocked' => $block,
            'blocked_at' => $block ? now() : null,
        ]);

        UserActivity::create([
            'user_id' => $request->user()->id,
            'type' => $block ? 'admin_block_user' : 'admin_unblock_user',
            'ip_address' => $request->ip(),
            'meta' => ['target_user_id' => $user->id],
        ]);

        return back()->with('status', $block ? __('User blocked.') : __('User unblocked.'));
    }

    public function assignRole(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'role_id' => ['required', 'exists:roles,id'],
        ]);

        $user->update(['role_id' => $data['role_id']]);

        UserActivity::create([
            'user_id' => $request->user()->id,
            'type' => 'admin_assign_role',
            'ip_address' => $request->ip(),
            'meta' => ['target_user_id' => $user->id, 'role_id' => $data['role_id']],
        ]);

        return back()->with('status', __('Role updated.'));
    }

    public function destroyAll(Request $request): RedirectResponse
    {
        $deleted = User::query()
            ->whereKeyNot($request->user()->id)
            ->delete();

        UserActivity::create([
            'user_id' => $request->user()->id,
            'type' => 'admin_delete_all_users',
            'ip_address' => $request->ip(),
            'meta' => ['deleted_count' => $deleted],
        ]);

        return back()->with('status', __('All users deleted except your account.'));
    }
}

