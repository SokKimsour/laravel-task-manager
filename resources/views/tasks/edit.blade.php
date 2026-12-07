@extends('layouts.app')

@section('title', 'Edit Task - Task Manager')

@section('content')
<div class="card">
    <h1 style="font-size: 20px; margin: 0 0 20px 0;">Edit Task</h1>

    <form action="{{ route('tasks.update', $task->id) }}" method="POST">
        {{-- CSRF Token for security --}}
        @csrf

        {{-- HTML forms only support GET and POST. @method('PUT') simulates a PUT request in Laravel --}}
        @method('PUT')

        {{-- Task Title --}}
        <div class="form-group">
            <label for="title">Task Title</label>
            <input
                type="text"
                id="title"
                name="title"
                value="{{ old('title', $task->title) }}"
            >
            @error('title')
                <div class="error-msg">{{ $message }}</div>
            @enderror
        </div>

        {{-- Task Description --}}
        <div class="form-group">
            <label for="description">Description</label>
            <textarea
                id="description"
                name="description"
            >{{ old('description', $task->description) }}</textarea>
            @error('description')
                <div class="error-msg">{{ $message }}</div>
            @enderror
        </div>

        {{-- Task Status --}}
        <div class="form-group">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="pending" {{ old('status', $task->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="completed" {{ old('status', $task->status) == 'completed' ? 'selected' : '' }}>Completed</option>
            </select>
            @error('status')
                <div class="error-msg">{{ $message }}</div>
            @enderror
        </div>

        {{-- Action Buttons --}}
        <div class="actions">
            <button type="submit" class="btn">Update Task</button>
            <a href="{{ route('tasks.index') }}" class="btn-link">Cancel</a>
        </div>
    </form>
</div>
@endsection
