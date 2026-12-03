@extends('layouts.admin')

@section('title', 'MAGMA Dashboard - Students')
@section('header_title', 'Students Management')

@section('content')
<div class="content-body">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="form-section">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h3>List of Students</h3>
            <a href="{{ route('students.create') }}" class="btn-primary" style="text-decoration: none;">
                <svg style="width: 18px; height: 18px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M16 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/>
                    <circle cx="8.5" cy="7" r="4"/>
                    <line x1="20" y1="8" x2="20" y2="14"/>
                    <line x1="23" y1="11" x2="17" y2="11"/>
                </svg>
                Add New Student
            </a>
        </div>

        <div class="table-responsive">
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone Number</th>
                        <th>Address</th>
                        <th>Created At</th>
                        <th style="width: 180px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($students as $student)
                    <tr>
                        <td>{{ $student->id }}</td>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->email }}</td>
                        <td>{{ $student->phone_number }}</td>
                        <td>{{ $student->address }}</td>
                        <td>{{ $student->created_at->format('d M Y, H:i') }}</td>
                        <td>
                            <a href="{{ route('students.show', $student->id) }}" class="btn-secondary" style="text-decoration: none; padding: 0.5rem 1rem; font-size: 0.875rem;">
                                View
                            </a>
                            <a href="{{ route('students.edit', $student->id) }}" class="btn-secondary" style="text-decoration: none; padding: 0.5rem 1rem; font-size: 0.875rem;">
                                Edit
                            </a>
                            <form action="{{ route('students.destroy', $student->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-secondary" style="padding: 0.5rem 1rem; font-size: 0.875rem; border: none; cursor: pointer;" onclick="return confirm('Delete this student?')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach

                    @if($students->isEmpty())
                    <tr>
                        <td colspan="7" class="text-center" style="padding: 2rem; color: var(--gray-500);">No students available.</td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
