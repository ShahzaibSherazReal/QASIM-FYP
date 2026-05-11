@extends('admin.layouts.app')

@section('page_title', __('Support chats'))
@section('page_subtitle', __('Monitor and assign conversations.'))

@section('content')
    <div class="sn-card p-0 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>{{ __('Customer') }}</th>
                        <th>{{ __('Sender') }}</th>
                        <th>{{ __('Message') }}</th>
                        <th>{{ __('Assigned') }}</th>
                        <th class="text-end">{{ __('Assign') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($threads as $chat)
                        <tr>
                            <td class="small">{{ $chat->customer?->email }}</td>
                            <td class="small">{{ $chat->sender?->name }}</td>
                            <td class="small text-muted">{{ Str::limit($chat->body, 90) }}</td>
                            <td class="small">
                                @if ($chat->staff)
                                    <span class="badge text-bg-secondary">{{ $chat->staff->name }}</span>
                                @else
                                    <span class="badge text-bg-warning">{{ __('Unassigned') }}</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <form method="POST" action="{{ route('admin.support.chats.assign') }}" class="d-flex justify-content-end gap-2">
                                    @csrf
                                    <input type="hidden" name="chat_id" value="{{ $chat->id }}">
                                    <select name="staff_id" class="form-select form-select-sm" style="max-width: 220px;">
                                        <option value="">{{ __('Unassigned') }}</option>
                                        @foreach ($staff as $s)
                                            <option value="{{ $s->id }}" @selected($chat->staff_id == $s->id)>{{ $s->name }}</option>
                                        @endforeach
                                    </select>
                                    <button class="btn btn-sm btn-outline-primary">{{ __('Save') }}</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $threads->links() }}</div>
@endsection

