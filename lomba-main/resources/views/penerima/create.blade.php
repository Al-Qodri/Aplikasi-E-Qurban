@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Tambah Data Penerima</h3>
    <form action="{{ route('penerima.import') }}" method="POST" enctype="multipart/form-data" class="mb-4">
    @csrf
    <div class="row g-2">
        <div class="col-md-8">
            <input type="file" name="file" class="form-control" accept=".xlsx,.xls,.csv" required>
        </div>
        <div class="col-md-4">
            <button class="btn btn-secondary w-100">
                <i class="bi bi-file-earmark-excel"></i> Import dari Excel
            </button>
        </div>
    </div>
</form>
</div>
@endsection
