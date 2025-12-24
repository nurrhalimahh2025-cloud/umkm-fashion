@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card card-custom shadow-lg" style="height: 80vh;">
                <div class="card-header bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0 text-pink-darker"><i class="fas fa-comments me-2"></i>Pesan dengan Admin</h5>
                    <a href="{{ url('/') }}" class="btn btn-sm btn-light rounded-pill"><i class="fas fa-times"></i></a>
                </div>
                
                <div class="card-body p-4 overflow-auto d-flex flex-column" id="chatContainer" style="background-color: #f8f9fa;">
                    @forelse($chats as $chat)
                        <div class="d-flex mb-3 {{ $chat->is_from_admin ? 'justify-content-start' : 'justify-content-end' }}">
                            @if($chat->is_from_admin)
                                <div class="me-2 align-self-end">
                                    <div class="rounded-circle bg-white shadow-sm d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                        <i class="fas fa-user-shield text-pink-primary"></i>
                                    </div>
                                </div>
                            @endif
                            
                            <div class="p-3 shadow-sm" style="max-width: 75%; border-radius: 20px; 
                                {{ $chat->is_from_admin 
                                    ? 'background-color: white; border-bottom-left-radius: 5px;' 
                                    : 'background-color: #ffb7c5; color: #5a4a4e; border-bottom-right-radius: 5px;' }}">
                                
                                @if($chat->product)
                                    <div class="mb-2 p-2 rounded bg-light border text-dark small d-flex align-items-center gap-2">
                                        @if($chat->product->image)
                                            <img src="{{ Str::startsWith($chat->product->image, 'http') ? $chat->product->image : asset('storage/' . $chat->product->image) }}" 
                                                 alt="img" style="width: 40px; height: 40px; object-fit: cover;" class="rounded">
                                        @else
                                            <i class="fas fa-tag text-muted"></i>
                                        @endif
                                        <div>
                                            <span class="d-block text-muted" style="font-size: 0.8em;">Menanyakan Produk:</span>
                                            <strong>{{ $chat->product->name }}</strong>
                                        </div>
                                    </div>
                                @endif
                                
                                <p class="mb-1">{{ $chat->message }}</p>
                                <small class="d-block text-end {{ $chat->is_from_admin ? 'text-muted' : 'text-muted' }}" style="font-size: 0.7em; opacity: 0.7;">
                                    {{ $chat->created_at->format('H:i') }}
                                </small>
                            </div>
                        </div>
                    @empty
                        <div class="text-center my-auto text-muted">
                            <i class="fas fa-paper-plane fa-3x mb-3 opacity-50"></i>
                            <p>Belum ada pesan. Mulai chat sekarang!</p>
                        </div>
                    @endforelse
                </div>

                <div class="card-footer bg-white p-3 border-top">
                    <form action="{{ route('chat.store') }}" method="POST" class="d-flex gap-2">
                        @csrf
                        <input type="text" name="message" class="form-control rounded-pill border-pink-light px-3" placeholder="Tulis pesan..." required>
                        <button type="submit" class="btn btn-pink rounded-circle shadow-sm" style="width: 45px; height: 45px;">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Auto scroll to bottom
    window.onload = function() {
        var objDiv = document.getElementById("chatContainer");
        objDiv.scrollTop = objDiv.scrollHeight;
    }
</script>
@endsection
