@extends('layouts.app')

@section('content')
<div class="container-sm my-5">
    <h4>My Profile</h4>
    <hr>
    <div class="mb-3">
        <label class="form-label fw-bold">Nama</label>
        <p>{{ Auth::user()->name }}</p>
    </div>
    <div class="mb-3">
        <label class="form-label fw-bold">Email</label>
        <p>{{ Auth::user()->email }}</p>
    </div>
</div>
@endsection
