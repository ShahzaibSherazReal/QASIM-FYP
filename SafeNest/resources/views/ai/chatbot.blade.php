@extends('layouts.storefront')

@section('title', __('AI Chatbot — SafeNest'))

@section('content')
    <div class="row justify-content-center">
        <div class="col-xl-9">
            <div class="sn-card p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h1 class="h5 mb-0">{{ __('SafeNest AI Assistant') }}</h1>
                    <span class="badge text-bg-info">{{ __('Product guidance + FAQs + setup help') }}</span>
                </div>
                <div id="chatWindow" class="border rounded p-3 mb-3" style="height: 420px; overflow-y: auto;">
                    @foreach ($messages as $m)
                        <div class="mb-3 {{ $m->role === 'assistant' ? '' : 'text-end' }}">
                            <div class="small text-muted">{{ ucfirst($m->role) }}</div>
                            <div class="d-inline-block px-3 py-2 rounded {{ $m->role === 'assistant' ? 'bg-body-secondary' : 'bg-primary text-white' }}">
                                {{ $m->message }}
                            </div>
                        </div>
                    @endforeach
                </div>

                <form id="chatForm">
                    @csrf
                    <div class="row g-2">
                        <div class="col-md-3">
                            <input class="form-control" type="number" name="home_size" min="300" max="15000" placeholder="{{ __('Home size (optional)') }}">
                        </div>
                        <div class="col-md-9">
                            <div class="input-group">
                                <input class="form-control" name="question" placeholder="{{ __('Ask about products, setup, compatibility...') }}" required>
                                <button class="btn btn-primary" type="submit">{{ __('Send') }}</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        const chatWindow = document.getElementById('chatWindow');
        const appendMsg = (role, message) => {
            const wrap = document.createElement('div');
            wrap.className = `mb-3 ${role === 'assistant' ? '' : 'text-end'}`;
            wrap.innerHTML = `
                <div class="small text-muted">${role[0].toUpperCase() + role.slice(1)}</div>
                <div class="d-inline-block px-3 py-2 rounded ${role === 'assistant' ? 'bg-body-secondary' : 'bg-primary text-white'}">${message}</div>`;
            chatWindow.appendChild(wrap);
            chatWindow.scrollTop = chatWindow.scrollHeight;
        };

        document.getElementById('chatForm')?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const form = e.currentTarget;
            const fd = new FormData(form);
            const question = String(fd.get('question') || '').trim();
            if (!question) return;

            appendMsg('user', question);
            form.reset();

            const payload = {
                question,
                home_size: fd.get('home_size') ? Number(fd.get('home_size')) : null
            };
            const res = await fetch(`{{ route('ai.chatbot.ask') }}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': fd.get('_token'),
                },
                body: JSON.stringify(payload),
            });
            const json = await res.json();
            appendMsg('assistant', json.answer ?? 'Sorry, I could not process that request.');
        });
    </script>
@endsection

