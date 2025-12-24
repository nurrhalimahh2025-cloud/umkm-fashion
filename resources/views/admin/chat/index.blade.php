@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <h3 class="fw-bold mb-4 text-pink-darker"><i class="fas fa-inbox me-2"></i>Kotak Masuk Admin</h3>
            
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="list-group list-group-flush">
                    @forelse($users as $user)
                        <a href="{{ route('admin.chat.show', $user->id) }}" class="list-group-item list-group-item-action p-4 d-flex justify-content-between align-items-center hover-bg-light transition">
                            <div class="d-flex align-items-center">
                                <div class="position-relative">
                                    <div class="rounded-circle bg-pink-soft text-pink-dark fw-bold d-flex align-items-center justify-content-center fs-4" style="width: 60px; height: 60px;">
                                        {{ substr($user->name, 0, 1) }}
                                    </div>
                                    @if($user->unread_count > 0)
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-white">
                                        {{ $user->unread_count }}
                                    </span>
                                    @endif
                                </div>
                                <div class="ms-3">
                                    <h5 class="fw-bold mb-1 {{ $user->unread_count > 0 ? 'text-dark' : 'text-muted' }}">{{ $user->name }}</h5>
                                    <small class="text-muted"><i class="fas fa-envelope me-1"></i> {{ $user->email }}</small>
                                </div>
                            </div>
                            <div class="text-end">
                                <span class="btn btn-sm btn-outline-primary rounded-pill px-3">Buka Chat <i class="fas fa-chevron-right ms-1"></i></span>
                            </div>
                        </a>
                    @empty
                        <div class="text-center py-5">
                            <i class="fas fa-inbox fa-4x text-muted opacity-25 mb-3"></i>
                            <h5 class="text-muted">Belum ada pesan masuk.</h5>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
