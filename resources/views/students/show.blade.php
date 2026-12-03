@extends('layouts.admin')

@section('title', 'MAGMA Dashboard - Student Details')
@section('header_title', 'Student Details')

@section('content')
<div class="content-body">
    <div class="form-section">
        <h3>Student Details</h3>
        <p class="description">View detailed information about this student.</p>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem; margin-top: 1.5rem;">
            <div>
                <strong style="color: var(--gray-700);">Name:</strong>
                <p style="margin: 0.25rem 0; color: var(--gray-900);">{{ $student->name }}</p>
            </div>
            <div>
                <strong style="color: var(--gray-700);">Email:</strong>
                <p style="margin: 0.25rem 0; color: var(--gray-900);">{{ $student->email }}</p>
            </div>
            <div>
                <strong style="color: var(--gray-700);">Phone Number:</strong>
                <p style="margin: 0.25rem 0; color: var(--gray-900);">{{ $student->phone_number }}</p>
            </div>
            <div>
                <strong style="color: var(--gray-700);">Address:</strong>
                <p style="margin: 0.25rem 0; color: var(--gray-900);">{{ $student->address }}</p>
            </div>
            <div>
                <strong style="color: var(--gray-700);">Created At:</strong>
                <p style="margin: 0.25rem 0; color: var(--gray-900);">{{ $student->created_at->format('d M Y, H:i') }}</p>
            </div>
        </div>

        <div class="form-actions" style="margin-top: 2rem;">
            <a href="{{ route('students.edit', $student->id) }}" class="btn-primary" style="text-decoration: none;">
                Edit Student
            </a>
            <a href="{{ route('students.index') }}" class="btn-secondary" style="text-decoration: none;">
                Back to List
            </a>
        </div>
    </div>
</div>
@endsection
