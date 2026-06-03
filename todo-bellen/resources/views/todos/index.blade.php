<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>todos — the collections</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-color: #0c0c0e;
            --card-color: #121214;
            --border-color: rgba(255, 255, 255, 0.05);
            --border-active: rgba(255, 255, 255, 0.12);
            --text-primary: #f5f5f7;
            --text-secondary: #8e8e93;
            --accent-sand: #c7b39b;
            --sage-green: #89a894;
            --clay-red: #cc7878;
            --ochre-gold: #cca56e;
            --slate-gray: #7d8c99;
            --transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-primary);
            font-family: 'Outfit', sans-serif;
            -webkit-font-smoothing: antialiased;
            min-height: 100vh;
            display: flex;
            justify-content: center;
        }

        /* Custom Scrollbar */
        html {
            scrollbar-width: thin;
            scrollbar-color: rgba(255, 255, 255, 0.1) var(--bg-color);
        }
        
        html::-webkit-scrollbar,
        body::-webkit-scrollbar {
            width: 4px;
            height: 4px;
        }
        html::-webkit-scrollbar-track,
        body::-webkit-scrollbar-track {
            background: var(--bg-color);
        }
        html::-webkit-scrollbar-thumb,
        body::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.08);
            border-radius: 2px;
            transition: var(--transition);
        }
        html::-webkit-scrollbar-thumb:hover,
        body::-webkit-scrollbar-thumb:hover {
            background: var(--accent-sand);
        }

        .dashboard {
            display: grid;
            grid-template-columns: 320px 1fr;
            width: 100%;
            max-width: 1200px;
            min-height: 100vh;
            border-left: 1px solid var(--border-color);
            border-right: 1px solid var(--border-color);
        }

        .sidebar {
            padding: 3.5rem 2.5rem;
            border-right: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: sticky;
            top: 0;
            height: 100vh;
        }

        .brand {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            font-style: italic;
            font-weight: 600;
            color: var(--accent-sand);
            margin-bottom: 2.5rem;
            letter-spacing: -0.02em;
        }

        .date-display {
            margin-bottom: 3.5rem;
        }

        .date-display .day {
            font-size: 2.4rem;
            font-weight: 300;
            line-height: 1.1;
        }

        .date-display .month {
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.18em;
            color: var(--text-secondary);
            margin-top: 0.35rem;
            font-weight: 400;
        }

        .stats-section {
            margin-bottom: 3.5rem;
        }

        .stats-title {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            color: var(--text-secondary);
            margin-bottom: 1.2rem;
            font-weight: 500;
        }

        .stat-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.8rem;
            margin-bottom: 0.8rem;
        }

        .stat-item {
            background-color: var(--card-color);
            border: 1px solid var(--border-color);
            padding: 1.2rem 1rem;
            border-radius: 4px;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }

        .stat-val {
            font-size: 1.6rem;
            font-weight: 400;
            color: var(--text-primary);
            line-height: 1.1;
        }

        .stat-lbl {
            font-size: 0.7rem;
            color: var(--text-secondary);
            margin-top: 0.4rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .filter-group {
            margin-bottom: 2.2rem;
        }

        .filter-label {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            color: var(--text-secondary);
            margin-bottom: 0.8rem;
            display: block;
            font-weight: 500;
        }

        .filter-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 0.4rem;
        }

        .filter-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: var(--text-secondary);
            text-decoration: none;
            font-size: 0.95rem;
            padding: 0.35rem 0;
            transition: var(--transition);
            border-bottom: 1px solid transparent;
        }

        .filter-link:hover {
            color: var(--text-primary);
        }

        .filter-link.active {
            color: var(--text-primary);
            border-bottom: 1px solid var(--accent-sand);
            font-weight: 500;
        }

        .filter-count {
            font-size: 0.75rem;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid var(--border-color);
            padding: 2px 7px;
            border-radius: 12px;
            color: var(--text-secondary);
        }

        .sidebar-footer {
            font-size: 0.7rem;
            color: var(--text-secondary);
            opacity: 0.5;
            margin-top: auto;
            letter-spacing: 0.05em;
        }

        .main-content {
            padding: 3.5rem 4.5rem;
        }

        .content-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 3.5rem;
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 1.8rem;
        }

        .content-title {
            font-family: 'Playfair Display', serif;
            font-size: 2.8rem;
            font-weight: 400;
            letter-spacing: -0.01em;
            line-height: 1.1;
        }

        .content-subtitle {
            font-size: 0.9rem;
            color: var(--text-secondary);
            margin-top: 0.5rem;
        }

        .todo-list-meta {
            font-size: 0.85rem;
            color: var(--text-secondary);
            font-weight: 400;
            letter-spacing: 0.05em;
        }

        .todo-list {
            display: flex;
            flex-direction: column;
            gap: 0.8rem;
        }

        .todo-item {
            background-color: var(--card-color);
            border: 1px solid var(--border-color);
            border-radius: 4px;
            padding: 1.4rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: relative;
            transition: var(--transition);
        }

        .todo-item:hover {
            border-color: var(--border-active);
            transform: translateY(-2px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        }

        .todo-left {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            flex: 1;
        }

        .status-indicator {
            width: 18px;
            height: 18px;
            border-radius: 50%;
            border: 1.5px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
            flex-shrink: 0;
        }

        .todo-item.completed .status-indicator {
            border-color: var(--sage-green);
            background-color: rgba(137, 168, 148, 0.08);
        }

        .status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background-color: transparent;
            transition: var(--transition);
        }

        .todo-item.completed .status-dot {
            background-color: var(--sage-green);
        }

        .todo-info {
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
        }

        .todo-title {
            font-size: 1.1rem;
            font-weight: 400;
            color: var(--text-primary);
            transition: var(--transition);
            letter-spacing: 0.01em;
        }

        .todo-item.completed .todo-title {
            text-decoration: line-through;
            color: var(--text-secondary);
            opacity: 0.55;
        }

        .todo-meta {
            display: flex;
            align-items: center;
            gap: 0.9rem;
            font-size: 0.8rem;
            color: var(--text-secondary);
        }

        .badge {
            display: inline-flex;
            align-items: center;
            padding: 2px 7px;
            border-radius: 2px;
            font-size: 0.72rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }

        .badge-priority-high {
            background-color: rgba(204, 120, 120, 0.07);
            color: var(--clay-red);
            border: 1px solid rgba(204, 120, 120, 0.15);
        }

        .badge-priority-medium {
            background-color: rgba(204, 165, 110, 0.07);
            color: var(--ochre-gold);
            border: 1px solid rgba(204, 165, 110, 0.15);
        }

        .badge-priority-normal {
            background-color: rgba(125, 140, 153, 0.07);
            color: var(--slate-gray);
            border: 1px solid rgba(125, 140, 153, 0.15);
        }

        .due-date {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            color: var(--text-secondary);
            font-size: 0.8rem;
        }

        .due-icon {
            opacity: 0.4;
            font-size: 0.6rem;
        }

        .todo-right {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .status-text {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--text-secondary);
            font-weight: 500;
        }

        .todo-item.completed .status-text {
            color: var(--sage-green);
        }

        .empty-state {
            text-align: center;
            padding: 5rem 2rem;
            border: 1px dashed var(--border-color);
            border-radius: 4px;
            color: var(--text-secondary);
        }

        .empty-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.6rem;
            color: var(--text-primary);
            margin-bottom: 0.8rem;
            font-style: italic;
        }

        @media (max-width: 900px) {
            .dashboard {
                grid-template-columns: 1fr;
                border: none;
            }

            .sidebar {
                border-right: none;
                border-bottom: 1px solid var(--border-color);
                padding: 2.5rem 2rem;
            }

            .main-content {
                padding: 3rem 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div>
                <div class="date-display">
                    <div class="day">{{ now()->format('l, d') }}</div>
                    <div class="month">{{ now()->format('F Y') }}</div>
                </div>

                <!-- Statistics -->
                <div class="stats-section">
                    <h3 class="stats-title">Overview</h3>
                    <div class="stat-row">
                        <div class="stat-item">
                            <div class="stat-val">{{ $stats['total'] }}</div>
                            <div class="stat-lbl">Total</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-val" style="color: var(--sage-green);">{{ $stats['completed'] }}</div>
                            <div class="stat-lbl">Done</div>
                        </div>
                    </div>
                    <div class="stat-row">
                        <div class="stat-item">
                            <div class="stat-val" style="color: var(--ochre-gold);">{{ $stats['pending'] }}</div>
                            <div class="stat-lbl">Pending</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-val" style="color: var(--clay-red);">{{ $stats['high_priority'] }}</div>
                            <div class="stat-lbl">Urgent</div>
                        </div>
                    </div>
                </div>

                <!-- Filters -->
                <nav class="filter-group">
                    <span class="filter-label">Filter Status</span>
                    <ul class="filter-list">
                        <li>
                            <a href="{{ route('todos.index', ['status' => '', 'priority' => $currentPriority]) }}" 
                               class="filter-link {{ empty($currentStatus) ? 'active' : '' }}">
                                <span>All Tasks</span>
                                <span class="filter-count">{{ $stats['total'] }}</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('todos.index', ['status' => 'pending', 'priority' => $currentPriority]) }}" 
                               class="filter-link {{ $currentStatus === 'pending' ? 'active' : '' }}">
                                <span>Pending</span>
                                <span class="filter-count">{{ $stats['pending'] }}</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('todos.index', ['status' => 'completed', 'priority' => $currentPriority]) }}" 
                               class="filter-link {{ $currentStatus === 'completed' ? 'active' : '' }}">
                                <span>Completed</span>
                                <span class="filter-count">{{ $stats['completed'] }}</span>
                            </a>
                        </li>
                    </ul>
                </nav>

                <nav class="filter-group">
                    <span class="filter-label">Filter Priority</span>
                    <ul class="filter-list">
                        <li>
                            <a href="{{ route('todos.index', ['priority' => '', 'status' => $currentStatus]) }}" 
                               class="filter-link {{ empty($currentPriority) ? 'active' : '' }}">
                                <span>All Levels</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('todos.index', ['priority' => 'high', 'status' => $currentStatus]) }}" 
                               class="filter-link {{ $currentPriority === 'high' ? 'active' : '' }}">
                                <span>High</span>
                                <span class="filter-count" style="color: var(--clay-red); border-color: rgba(204, 120, 120, 0.15);">{{ $stats['high_priority'] }}</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('todos.index', ['priority' => 'medium', 'status' => $currentStatus]) }}" 
                               class="filter-link {{ $currentPriority === 'medium' ? 'active' : '' }}">
                                <span>Medium</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('todos.index', ['priority' => 'normal', 'status' => $currentStatus]) }}" 
                               class="filter-link {{ $currentPriority === 'normal' ? 'active' : '' }}">
                                <span>Normal</span>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>

            <div class="sidebar-footer">
                &copy; {{ now()->format('Y') }} bellen.
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header class="content-header">
                <div>
                    <h1 class="content-title">Tasks</h1>
                    <p class="content-subtitle">A curation of daily commitments and schedules.</p>
                </div>
                <div class="todo-list-meta">
                    Showing {{ $todos->count() }} of {{ $stats['total'] }} items
                </div>
            </header>

            <div class="todo-list">
                @forelse($todos as $todo)
                    <div class="todo-item {{ $todo->status === 'completed' ? 'completed' : '' }}">
                        <div class="todo-left">
                            <div class="status-indicator">
                                <div class="status-dot"></div>
                            </div>
                            <div class="todo-info">
                                <div class="todo-title">{{ $todo->title }}</div>
                                <div class="todo-meta">
                                    <span class="badge badge-priority-{{ $todo->priority }}">
                                        {{ $todo->priority }}
                                    </span>
                                    
                                    @if($todo->due_date)
                                        <span class="due-date">
                                            <span class="due-icon">&bull;</span>
                                            Due {{ \Carbon\Carbon::parse($todo->due_date)->format('M d, Y') }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="todo-right">
                            <span class="status-text">{{ $todo->status }}</span>
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        <h3 class="empty-title">No Commitments Found</h3>
                        <p>There are no items that match your current filter settings.</p>
                    </div>
                @endforelse
            </div>
        </main>
    </div>
</body>
</html>
