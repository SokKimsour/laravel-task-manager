<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Task Manager')</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background-color: #f7f9fa;
            color: #333;
            margin: 0;
        }

        /* Guest Layout (Login / Register) */
        .guest-wrapper {
            max-width: 600px;
            margin: 40px auto;
            padding: 0 16px;
        }

        /* Authenticated App Shell with Sidebar */
        .app-shell {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 240px;
            height: 100vh;
            position: sticky;
            top: 0;
            overflow-y: auto;
            background: white;
            border-right: 1px solid #e5e7eb;
            padding: 24px 16px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-sizing: border-box;
            flex-shrink: 0;
        }

        .sidebar-brand {
            display: block;
            font-size: 18px;
            font-weight: 700;
            color: #111827;
            text-decoration: none;
            margin-bottom: 20px;
            padding: 0 8px;
        }

        .sidebar-new-btn {
            display: block;
            width: 100%;
            text-align: center;
            margin-bottom: 20px;
        }

        .sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .sidebar-link {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 9px 12px;
            border-radius: 6px;
            color: #4b5563;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .sidebar-link:hover {
            background-color: #f3f4f6;
            color: #111827;
        }

        .sidebar-link.active {
            background-color: #eff6ff;
            color: #2563eb;
            font-weight: 600;
        }

        .sidebar-count {
            font-size: 12px;
            background: #f3f4f6;
            color: #6b7280;
            padding: 2px 8px;
            border-radius: 12px;
        }

        .sidebar-link.active .sidebar-count {
            background: #dbeafe;
            color: #2563eb;
        }

        .sidebar-footer {
            border-top: 1px solid #e5e7eb;
            padding-top: 16px;
            margin-top: 24px;
        }

        .sidebar-user {
            font-size: 13px;
            color: #6b7280;
            margin-bottom: 10px;
            padding: 0 4px;
        }

        .sidebar-user strong {
            display: block;
            color: #111827;
            font-size: 14px;
            margin-top: 2px;
        }

        .main-content {
            flex: 1;
            padding: 36px 24px;
        }

        .main-container {
            max-width: 680px;
            margin: 0 auto;
        }

        @media (max-width: 768px) {
            .app-shell {
                flex-direction: column;
            }
            .sidebar {
                width: 100%;
                height: auto;
                position: static;
                border-right: none;
                border-bottom: 1px solid #e5e7eb;
            }
        }

        .user-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 16px;
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            margin-bottom: 24px;
            font-size: 14px;
        }

        .user-bar .user-info {
            color: #4b5563;
        }

        .user-bar .user-name {
            font-weight: 600;
            color: #111827;
        }

        .btn-logout {
            padding: 6px 12px;
            background-color: transparent;
            color: #ef4444;
            border: 1px solid #fecaca;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .btn-logout:hover {
            background-color: #fee2e2;
            color: #dc2626;
        }

        .alert-success {
            padding: 10px 14px;
            background-color: #dcfce7;
            color: #15803d;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .btn {
            display: inline-block;
            padding: 8px 14px;
            background-color: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            border: none;
            cursor: pointer;
            box-sizing: border-box;
            transition: background-color 0.15s ease;
        }

        .btn:hover {
            background-color: #1d4ed8;
        }

        .btn-sm {
            padding: 4px 10px;
            font-size: 13px;
        }

        .btn-secondary {
            background-color: #e5e7eb;
            color: #374151;
        }

        .btn-secondary:hover {
            background-color: #d1d5db;
        }

        .btn-danger {
            background-color: #fee2e2;
            color: #dc2626;
        }

        .btn-danger:hover {
            background-color: #fecaca;
        }

        .btn-link {
            color: #6b7280;
            text-decoration: none;
            font-size: 14px;
        }

        .btn-link:hover {
            color: #111827;
        }

        .card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 24px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 6px;
            color: #374151;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        textarea,
        select {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 14px;
            box-sizing: border-box;
            font-family: inherit;
            color: #111827;
            background-color: #fff;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        input:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        textarea {
            resize: vertical;
            height: 90px;
        }

        .error,
        .error-msg {
            color: #dc2626;
            font-size: 13px;
            margin-top: 4px;
            margin-bottom: 0;
        }

        .actions {
            display: flex;
            gap: 10px;
            align-items: center;
            margin-top: 20px;
        }

        .footer-link {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
            color: #6b7280;
        }

        .footer-link a {
            color: #2563eb;
            text-decoration: none;
            font-weight: 500;
        }

        .footer-link a:hover {
            text-decoration: underline;
        }

        /* Pagination with Numbers */
        .pagination {
            display: inline-flex;
            gap: 6px;
            list-style: none;
            padding: 0;
            margin: 0;
            justify-content: center;
            align-items: center;
        }

        .pagination .page-item a,
        .pagination .page-item span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 34px;
            height: 34px;
            padding: 0 10px;
            border-radius: 6px;
            border: 1px solid #d1d5db;
            background: white;
            color: #374151;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            box-sizing: border-box;
            transition: all 0.15s ease;
        }

        .pagination .page-item a:hover {
            background-color: #f3f4f6;
            border-color: #9ca3af;
            color: #111827;
        }

        /* Active / Current Page Number */
        .pagination .page-item.active span,
        .pagination .page-item.active a {
            background-color: #2563eb;
            border-color: #2563eb;
            color: white;
            font-weight: 600;
        }

        /* Disabled (e.g. Previous when on page 1) */
        .pagination .page-item.disabled span {
            color: #9ca3af;
            border-color: #e5e7eb;
            background: #f9fafb;
            cursor: not-allowed;
        }

        /* "Showing 1 to 10 of 25 results" spacing */
        nav .small.text-muted {
            margin: 12px 0;
            font-size: 13px;
            color: #6b7280;
        }
    </style>
</head>
<body>
    @auth
        @php
            $userTasks = auth()->user()->tasks();
            $totalCount = (clone $userTasks)->count();
            $pendingCount = (clone $userTasks)->where('status', 'pending')->count();
            $completedCount = (clone $userTasks)->where('status', 'completed')->count();
        @endphp

        <div class="app-shell">
            {{-- Left Sidebar --}}
            <aside class="sidebar">
                <div>
                    <a href="{{ route('tasks.index') }}" class="sidebar-brand">Task Manager</a>

                    <a href="{{ route('tasks.create') }}" class="btn sidebar-new-btn">+ New Task</a>

                    <nav class="sidebar-nav">
                        <a href="{{ route('tasks.index') }}"
                           class="sidebar-link {{ request()->routeIs('tasks.index') && !request('status') ? 'active' : '' }}">
                            <span>All Tasks</span>
                            <span class="sidebar-count">{{ $totalCount }}</span>
                        </a>

                        <a href="{{ route('tasks.index', ['status' => 'pending']) }}"
                           class="sidebar-link {{ request('status') === 'pending' ? 'active' : '' }}">
                            <span>Pending</span>
                            <span class="sidebar-count">{{ $pendingCount }}</span>
                        </a>

                        <a href="{{ route('tasks.index', ['status' => 'completed']) }}"
                           class="sidebar-link {{ request('status') === 'completed' ? 'active' : '' }}">
                            <span>Completed</span>
                            <span class="sidebar-count">{{ $completedCount }}</span>
                        </a>
                    </nav>
                </div>

                {{-- User Info & Logout at Bottom --}}
                <div class="sidebar-footer">
                    <div class="sidebar-user">
                        Signed in as
                        <strong>{{ auth()->user()->name }}</strong>
                    </div>

                    <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                        @csrf
                        <button type="submit" class="btn-logout" style="width: 100%;">Logout</button>
                    </form>
                </div>
            </aside>

            {{-- Main Page Content --}}
            <main class="main-content">
                <div class="main-container">
                    @if (session('success'))
                        <div class="alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>
        </div>
    @else
        {{-- Guest Layout (Login / Register) --}}
        <main class="guest-wrapper">
            @if (session('success'))
                <div class="alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')
        </main>
    @endauth
</body>
</html>
