@extends('layouts.app')

@section('title', 'Jurnal Umum')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="table-container">
            <div class="card-header bg-white py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-book me-2"></i>Jurnal Umum
                </h6>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    Fitur akuntansi sedang dalam pengembangan. Halaman ini akan segera tersedia.
                </div>
                
                <div class="text-center py-5">
                    <i class="fas fa-cogs fa-3x text-muted mb-3"></i>
                    <h4 class="text-muted">Under Development</h4>
                    <p class="text-muted">Fitur jurnal umum akan segera hadir</p>
                </div>
                
                <div class="d-flex justify-content-center">
                    <a href="{{ route('dashboard') }}" class="btn btn-primary">
                        <i class="fas fa-arrow-left me-1"></i>Kembali ke Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection