@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0 rounded-4" style="height: 80vh;">
                <div class="card-header bg-primary text-white p-3 d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <a href="{{ route('admin.chat.index') }}" class="btn btn-sm btn-light rounded-circle me-3"><i class="fas fa-arrow-left text-primary"></i></a>
                        <div>
                            <h5 class="fw-bold mb-0">{{ $user->name }}</h5>
                            <small class="opacity-75">{{ $user->email }}</small>
                        </div>
                    </div>
                </div>
                
                <div class="card-body p-4 overflow-auto d-flex flex-column" id="chatContainer" style="background-color: #f0f2f5;">
                    @foreach($chats as $chat)
                        <div class="d-flex mb-3 {{ $chat->is_from_admin ? 'justify-content-end' : 'justify-content-start' }}">
                            @if(!$chat->is_from_admin)
                                <div class="me-2 align-self-end">
                                    <div class="rounded-circle bg-white shadow-sm d-flex align-items-center justify-content-center fw-bold text-primary" style="width: 35px; height: 35px;">
                                        {{ substr($user->name, 0, 1) }}
                                    </div>
                                </div>
                            @endif
                            
                            <div class="p-3 shadow-sm" style="max-width: 75%; border-radius: 20px; 
                                {{ $chat->is_from_admin 
                                    ? 'background-color: #0d6efd; color: white; border-bottom-right-radius: 5px;' 
                                    : 'background-color: #e3f2fd; border-bottom-left-radius: 5px;' }}">
                                
                                @if($chat->product)
                                    <div class="mb-2 p-2 rounded bg-opacity-10 border small d-flex align-items-center gap-2 {{ $chat->is_from_admin ? 'bg-white text-dark border-white' : 'bg-light text-dark' }}">
                                        @if($chat->product->image)
                                            <img src="{{ Str::startsWith($chat->product->image, 'http') ? $chat->product->image : asset('storage/' . $chat->product->image) }}" 
                                                 alt="img" style="width: 40px; height: 40px; object-fit: cover;" class="rounded">
                                        @else
                                            <i class="fas fa-tag"></i>
                                        @endif
                                        <div>
                                            <span class="d-block opacity-75" style="font-size: 0.8em;">Produk:</span>
                                            <strong>{{ $chat->product->name }}</strong>
                                        </div>
                                    </div>
                                @endif
                                
                                <p class="mb-1">{{ $chat->message }}</p>
                                <small class="d-block text-end {{ $chat->is_from_admin ? 'text-white-50' : 'text-muted' }}" style="font-size: 0.7em;">
                                    {{ $chat->created_at->format('H:i') }}
                                </small>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="card-footer bg-white p-3 border-top">
                    <form action="{{ route('admin.chat.reply') }}" method="POST" class="d-flex gap-2">
                        @csrf
                        <input type="hidden" name="user_id" value="{{ $user->id }}">
                        <input type="text" name="message" class="form-control rounded-pill px-3" placeholder="Balas pesan..." required>
                        <button type="submit" class="btn btn-primary rounded-circle shadow-sm" style="width: 45px; height: 45px;">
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
