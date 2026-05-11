<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Chat;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SupportChatManageController extends Controller
{
    public function index(): View
    {
        $threads = Chat::query()
            ->with(['customer', 'staff', 'sender'])
            ->latest()
            ->paginate(30);

        $staff = User::query()
            ->whereHas('role', fn ($q) => $q->where('slug', Role::SUPPORT))
            ->orderBy('name')
            ->get();

        return view('admin.support.chats', compact('threads', 'staff'));
    }

    public function assign(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'chat_id' => ['required', 'exists:chats,id'],
            'staff_id' => ['nullable', 'exists:users,id'],
        ]);

        $chat = Chat::query()->findOrFail($data['chat_id']);
        $chat->update(['staff_id' => $data['staff_id']]);

        return back()->with('status', __('Chat assigned.'));
    }
}

