@extends('layouts.admin')

@section('title', 'MAGMA Dashboard')
@section('header_title', 'Dashboard')

@section('content')
<div class="content-body">
    @if (session('status'))
        <div class="alert alert-success">
            {{ session('status') }}
        </div>
    @endif

    <div class="form-section">
        <h3>Welcome to MAGMA Dashboard</h3>
        <p class="description">You are successfully logged in to the administrative workspace.</p>
    </div>
</div>
@endsection
