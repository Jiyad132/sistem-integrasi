@extends('layouts.app')
@section('title', 'Chat')
@section('content')
<div class="row g-3">
    <div class="col-md-4">@include('chat.partials.contacts')</div>
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-semibold">{{ $contact->name }}</div>
            <div id="messages" class="card-body chat-box">
                @foreach($messages as $message)
                    <div class="mb-2 text-{{ $message->sender_id === auth()->id() ? 'end' : 'start' }}">
                        <span class="d-inline-block px-3 py-2 rounded {{ $message->sender_id === auth()->id() ? 'bg-primary text-white' : 'bg-light' }}">{{ $message->message }}</span>
                    </div>
                @endforeach
            </div>
            <div class="card-footer bg-white">
                <form method="post" action="{{ route('chat.store', $contact) }}" class="d-flex gap-2">@csrf
                    <input class="form-control" name="message" placeholder="Tulis pesan" required>
                    <button class="btn btn-dark">Kirim</button>
                </form>
            </div>
        </div>
    </div>
</div>
@push('scripts')
<script type="module">
    import Echo from 'https://cdn.jsdelivr.net/npm/laravel-echo@1.16.1/+esm';
    import Pusher from 'https://cdn.jsdelivr.net/npm/pusher-js@8.4.0/+esm';
    window.Pusher = Pusher;
    window.Echo = new Echo({
        broadcaster: 'reverb',
        key: '{{ config('reverb.apps.apps.0.key') }}',
        wsHost: '{{ parse_url(config('app.url'), PHP_URL_HOST) }}',
        wsPort: 80,
        forceTLS: false,
        enabledTransports: ['ws'],
        auth: { headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content } },
    });
    window.Echo.private('chat.{{ auth()->id() }}').listen('.message.sent', (event) => {
        const box = document.getElementById('messages');
        const wrapper = document.createElement('div');
        wrapper.className = 'mb-2 text-start';
        wrapper.innerHTML = `<span class="d-inline-block px-3 py-2 rounded bg-light">${event.chat.message}</span>`;
        box.appendChild(wrapper);
        box.scrollTop = box.scrollHeight;
    });
</script>
@endpush
@endsection
