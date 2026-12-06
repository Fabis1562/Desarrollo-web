@extends('layouts.app')

@section('title', 'Acceso Denegado')
@section('page_title', 'Acceso Denegado (403)')

@section('content')
    <div class="card" style="max-width:580px; margin:40px auto;">
        <div class="card-body" style="text-align:center; padding:44px 28px;">
            <div style="width:72px; height:72px; border-radius:20px; background:var(--danger-soft); color:var(--danger-text); display:flex; align-items:center; justify-content:center; margin:0 auto 18px; font-size:26px; font-weight:800;">
                403
            </div>
            <h2 style="font-size:22px; font-weight:800; margin-bottom:8px;">Acceso restringido</h2>
            <p style="color:var(--text-muted); margin-bottom:24px;">
                {{ $exception->getMessage() ?: 'Solo puedes acceder a proyectos donde seas encargado o colaborador.' }}
            </p>
            <div style="display:flex; justify-content:center; gap:10px; flex-wrap:wrap;">
                <a href="{{ route('projects.index') }}" class="btn btn-primary">Volver a mis proyectos</a>
                <a href="{{ route('dashboard') }}" class="btn btn-secondary">Ir al inicio</a>
            </div>
        </div>
    </div>
@endsection
