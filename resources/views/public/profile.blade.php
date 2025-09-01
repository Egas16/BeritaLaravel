@extends('layouts.app') 
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body text-center p-5">

                    <img src="{{ asset('images/profile.png') }}" 
                         class="rounded-circle mb-3 shadow-sm" 
                         style="width: 150px; height: 150px; object-fit: cover;">

                    <h3 class="fw-bold mb-1">Muhammad Bregas Arifin Ilham</h3>

                    <p class="text-muted mb-3">Bregas971@gmail.com</p>

                    <div class="d-flex justify-content-center gap-3">
                        <a href="https://wa.me/6285977271956" target="_blank" class="btn btn-success rounded-pill px-3">
                            <i class="bi bi-whatsapp"></i> WhatsApp
                        </a>
                        <a href="https://instagram.com/egaas__" target="_blank" class="btn btn-danger rounded-pill px-3">
                            <i class="bi bi-instagram"></i> Instagram
                        </a>
                        <a href="mailto:bregas971@gmail.com" class="btn btn-primary rounded-pill px-3">
                            <i class="bi bi-envelope"></i> Email
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
