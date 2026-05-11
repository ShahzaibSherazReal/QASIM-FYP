@extends('admin.layouts.app')

@section('page_title', __('User'))
@section('page_subtitle', $user->email)

@section('content')
    <div class="row g-4">
        <div class="col-lg-5">
            <div class="sn-card p-4 mb-4">
                <h2 class="h6 mb-3">{{ __('Account') }}</h2>
                <div class="small">
                    <div class="fw-semibold">{{ $user->name }}</div>
                    <div class="text-muted">{{ $user->email }}</div>
                    <div class="text-muted">{{ __('Verified') }}: {{ $user->email_verified_at ? __('Yes') : __('No') }}</div>
                </div>
                <hr>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="small text-muted">{{ __('Blocked') }}</span>
                    <span class="badge {{ $user->is_blocked ? 'text-bg-danger' : 'text-bg-success' }}">{{ $user->is_blocked ? __('Yes') : __('No') }}</span>
                </div>
                <form class="mt-3" method="POST" action="{{ route('admin.users.block', $user) }}">
                    @csrf
                    <input type="hidden" name="block" value="{{ $user->is_blocked ? 0 : 1 }}">
                    <button class="btn btn-sm {{ $user->is_blocked ? 'btn-outline-success' : 'btn-outline-danger' }} w-100" type="submit">
                        {{ $user->is_blocked ? __('Unblock user') : __('Block user') }}
                    </button>
                </form>
            </div>

            <div class="sn-card p-4">
                <h2 class="h6 mb-3">{{ __('Assign role') }}</h2>
                <form method="POST" action="{{ route('admin.users.role', $user) }}">
                    @csrf
                    <select name="role_id" class="form-select">
                        @foreach ($roles as $role)
                            <option value="{{ $role->id }}" @selected($user->role_id == $role->id)>{{ $role->name }}</option>
                        @endforeach
                    </select>
                    <button class="btn btn-primary mt-2 w-100">{{ __('Save role') }}</button>
                </form>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="sn-card p-4">
                <h2 class="h6 mb-3">{{ __('Recent activity') }}</h2>
                @forelse ($activities as $a)
                    <div class="border-bottom border-secondary-subtle pb-2 mb-2 small">
                        <div class="d-flex justify-content-between">
                            <span class="fw-semibold">{{ $a->type }}</span>
                            <span class="text-muted">{{ $a->created_at->diffForHumans() }}</span>
                        </div>
                        <div class="text-muted sn-mono">{{ $a->ip_address }}</div>
                        @if ($a->meta)
                            <pre class="small text-muted mb-0">{{ json_encode($a->meta, JSON_PRETTY_PRINT) }}</pre>
                        @endif
                    </div>
                @empty
                    <div class="small text-muted">{{ __('No activity recorded yet.') }}</div>
                @endforelse
            </div>
        </div>
    </div>
@endsection

