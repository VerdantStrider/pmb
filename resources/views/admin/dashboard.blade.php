@extends('admin.layout.layout')
@section('title', 'Admin Dashboard')
@section('container')
    <div class="flex-grow-1 p-4 bg-light">
        <!-- Header Admin -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3>Welcome, admin</h3>
            <button class="btn btn-warning">Logout</button>
        </div>

        <!-- Statistik Cards (Row untuk kolom statistik) -->
        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="card bg-dark text-white p-4 rounded-4 text-center">
                    <h1 class="display-3"></h1>
                    <p>Pengguna</p>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="card bg-warning text-white p-4 rounded-4 text-center">
                    <h1 class="display-3">15</h1>
                    <p>Pendaftar</p>
                </div>
            </div>
        </div>
    </div>
@endsection
