@extends('admin.layouts.app')

@section('page_title', __('Users'))
@section('page_subtitle', __('Roles, access, and account controls.'))

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <form class="row g-2 m-0 flex-grow-1" method="GET">
            <div class="col-md-6">
                <input name="q" value="{{ request('q') }}" class="form-control" placeholder="{{ __('Search name or email') }}">
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100">{{ __('Search') }}</button>
            </div>
        </form>
        <form method="POST" action="{{ route('admin.users.destroy-all') }}" onsubmit="return confirm('{{ __('Delete ALL users except your account?') }}');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger">{{ __('Delete All') }}</button>
        </form>
    </div>

    <div class="sn-card p-0 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>{{ __('Name') }}</th>
                        <th>{{ __('Email') }}</th>
                        <th>{{ __('Role') }}</th>
                        <th>{{ __('Blocked') }}</th>
                        <th class="text-end"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $u)
                        <tr>
                            <td>{{ $u->name }}</td>
                            <td class="small">{{ $u->email }}</td>
                            <td><span class="badge text-bg-secondary">{{ $u->role?->name ?? '-' }}</span></td>
                            <td>
                                <span class="badge {{ $u->is_blocked ? 'text-bg-danger' : 'text-bg-success' }}">{{ $u->is_blocked ? __('Yes') : __('No') }}</span>
                            </td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.users.show', $u) }}">{{ __('Open') }}</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $users->links() }}</div>
@endsection

