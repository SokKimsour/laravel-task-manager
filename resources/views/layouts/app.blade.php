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
            max-width: 600px;
            margin: 40px auto;
            padding: 0 16px;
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
    {{-- Top navigation bar shown when logged in --}}
    @auth
        <div class="user-bar">
            <span class="user-info">
                Welcome, <span class="user-name">{{ auth()->user()->name }}</span>
            </span>

            <div style="display: flex; gap: 12px; align-items: center;">
                <a href="{{ route('tasks.index') }}" style="color: #2563eb; text-decoration: none; font-size: 14px;">My Tasks</a>

                <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" class="btn-logout">Logout</button>
                </form>
            </div>
        </div>
    @endauth

    {{-- Flash Success Message --}}
    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Child View Content injected here --}}
    <main>
        @yield('content')
    </main>
</body>
</html>
