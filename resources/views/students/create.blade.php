@extends('layouts.admin')

@section('title', 'MAGMA Dashboard - Add Student')
@section('header_title', 'Add New Student')

@section('content')
<div class="content-body">
    @if ($errors->any())
    <div class="alert alert-danger">
        <strong>Please fix the following errors:</strong>
        <ul>
            @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="form-section">
        <h3>Add New Student</h3>
        <p class="description">Enter the student details below to create a new record.</p>

        <form action="{{ route('students.store') }}" method="POST" class="registration-form">
            @csrf
            
            <div class="form-grid">
                <div class="form-group">
                    <label for="name">Student Name</label>
                    <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" placeholder="Enter student name" required>
                    @error('name')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="Enter email" required>
                    @error('email')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="phone_number">Phone Number</label>
                    <input type="tel" id="phone_number" name="phone_number" class="form-control" value="{{ old('phone_number') }}" placeholder="Enter phone number">
                    @error('phone_number')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group full-width">
                    <label for="address">Home Address</label>
                    <textarea id="address" name="address" class="form-control" placeholder="Enter home address" rows="3">{{ old('address') }}</textarea>
                    @error('address')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">Save Student</button>
                <a href="{{ route('students.index') }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
