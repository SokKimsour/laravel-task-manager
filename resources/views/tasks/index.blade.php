@extends('layouts.app')

@section('title', 'My Tasks - Task Manager')

@section('content')
<style>
    .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
    }

    h1 {
        font-size: 24px;
        margin: 0;
    }

    .task-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .task-card {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 16px;
    }

    .task-title {
        margin: 0 0 6px 0;
        font-size: 16px;
        font-weight: 600;
    }

    .task-desc {
        margin: 0 0 12px 0;
        color: #6b7280;
        font-size: 14px;
        line-height: 1.4;
    }

    .task-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .badge {
        font-size: 12px;
        padding: 3px 8px;
        border-radius: 12px;
        text-transform: capitalize;
    }

    .badge-pending {
        background-color: #fef3c7;
        color: #b45309;
    }

    .badge-completed {
        background-color: #dcfce7;
        color: #15803d;
    }

    .empty-state {
        text-align: center;
        color: #9ca3af;
        padding: 40px 0;
    }
</style>

{{-- Header: Page Title & Create Task Button --}}
<div class="header">
    <h1>My Task Manager</h1>
    <a href="{{ route('tasks.create') }}" class="btn">+ New Task</a>
</div>

{{-- Task List --}}
<div class="task-list">
    @forelse ($tasks as $task)
        <div class="task-card">
            <h3 class="task-title">{{ $task->title }}</h3>

            @if ($task->description)
                <p class="task-desc">{{ $task->description }}</p>
            @endif

            <div class="task-footer">
                {{-- Status Badge --}}
                <span class="badge badge-{{ $task->status }}">
                    {{ $task->status }}
                </span>

                {{-- Task Actions: Edit Link & Delete Form --}}
                <div class="actions" style="margin-top: 0;">
                    <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-sm btn-secondary">Edit</a>

                    <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this task?');" style="margin: 0;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="empty-state">
            <p>No tasks yet. Click "+ New Task" to create your first one!</p>
        </div>
    @endforelse
</div>

{{-- Numbered pagination: Previous, 1, 2, 3..., Next --}}
<div style="margin-top: 24px; text-align: center;">
    {{ $tasks->links('pagination::bootstrap-5') }}
</div>
@endsection
