@extends('layouts.app')

@section('title', 'Create Task - Task Manager')

@section('content')
<div class="card">
    <h1 style="font-size: 20px; margin: 0 0 20px 0;">Create New Task</h1>

    <form action="{{ route('tasks.store') }}" method="POST">
        {{-- CSRF Token: Protects against cross-site request forgery attacks --}}
        @csrf

        {{-- Task Title Field --}}
        <div class="form-group">
            <label for="title">Task Title</label>
            <input
                type="text"
                id="title"
                name="title"
                value="{{ old('title') }}"
                placeholder="e.g. Finish reading Laravel documentation"
            >
            @error('title')
                <div class="error-msg">{{ $message }}</div>
            @enderror
        </div>

        {{-- Task Description Field --}}
        <div class="form-group">
            <label for="description">Description (Optional)</label>
            <textarea
                id="description"
                name="description"
                placeholder="Add more details about the task..."
            >{{ old('description') }}</textarea>
            @error('description')
                <div class="error-msg">{{ $message }}</div>
            @enderror
        </div>

        {{-- Task Status Dropdown --}}
        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>Completed</option>
            </select>
            @error('status')
                <div class="error-msg">{{ $message }}</div>
            @enderror
        </div>

        {{-- Action Buttons --}}
        <div class="actions">
            <button type="submit" class="btn">Save Task</button>
            <a href="{{ route('tasks.index') }}" class="btn-link">Cancel</a>
        </div>
    </form>
</div>
@endsection
