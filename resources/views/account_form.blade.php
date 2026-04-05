@extends('layout')

@section('content')

<h3 class="mb-4">➕ Account Entry</h3>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<form method="POST" action="{{ route('save') }}" class="card p-4 shadow">
    @csrf

    <div class="row">
        <div class="col-md-4 mb-3">
            <input type="number" name="mcode" class="form-control" placeholder="M Code" required>
        </div>

        <div class="col-md-4 mb-3">
            <input type="number" name="ccode" class="form-control" placeholder="C Code" required>
        </div>

        <div class="col-md-4 mb-3">
            <input type="number" name="acode" class="form-control" placeholder="A Code" required>
        </div>
    </div>

    <div class="mb-3">
        <input type="text" name="name" class="form-control" placeholder="Name" required>
    </div>

    <div class="mb-3">
        <input type="text" name="cnic" class="form-control" placeholder="CNIC">
    </div>

    <div class="mb-3">
        <input type="text" name="phno" class="form-control" placeholder="Phone">
    </div>

    <div class="mb-3">
        <input type="text" name="status" class="form-control" placeholder="Status">
    </div>

    <button class="btn btn-primary">💾 Save</button>
</form>

@endsection