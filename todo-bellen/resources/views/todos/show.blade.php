@extends('layouts.app')

@section('title', 'Task Details - Aether Workspace')

@section('content')
<div class="max-w-2xl mx-auto">
    <!-- Navigation Back -->
    <div class="mb-8">
        <a href="{{ route('todos.index') }}" class="inline-flex items-center gap-2 text-sm text-slate-400 hover:text-indigo-400 transition-colors duration-300">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span>Back to Dashboard</span>
        </a>
    </div>

    <!-- Details Card -->
    <div class="glassmorphism rounded-3xl p-6 md:p-10 relative overflow-hidden">
        <!-- Glowing Accent Corner -->
        <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-bl from-indigo-500/10 via-purple-500/0 to-transparent pointer-events-none"></div>

        <div class="space-y-8">
            <!-- Header Info -->
            <div class="border-b border-white/5 pb-6">
                <div class="flex flex-wrap items-center gap-3 mb-4">
                    <!-- Status Badge -->
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold border 
                        {{ $todo->status === 'completed' 
                            ? 'border-teal-500/30 bg-teal-500/15 text-teal-400' 
                            : 'border-amber-500/30 bg-amber-500/15 text-amber-400' }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $todo->status === 'completed' ? 'bg-teal-400' : 'bg-amber-400 animate-pulse' }}"></span>
                        {{ ucfirst($todo->status) }}
                    </span>

                    <!-- Priority Badge -->
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold border 
                        {{ $todo->priority === 'high' ? 'border-rose-500/30 bg-rose-500/15 text-rose-400' : '' }}
                        {{ $todo->priority === 'medium' ? 'border-amber-500/30 bg-amber-500/15 text-amber-400' : '' }}
                        {{ $todo->priority === 'normal' ? 'border-slate-700 bg-slate-800/60 text-slate-400' : '' }}">
                        {{ ucfirst($todo->priority) }} Priority
                    </span>
                </div>

                <h1 class="text-2xl md:text-3xl font-extrabold text-white tracking-tight leading-snug">
                    {{ $todo->title }}
                </h1>
            </div>

            <!-- Meta Details Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
                <!-- Due Date -->
                <div class="flex items-start gap-3 p-4 rounded-2xl bg-white/[0.02] border border-white/5">
                    <div class="w-8 h-8 rounded-lg bg-indigo-500/10 flex items-center justify-center text-indigo-400 flex-shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div>
                        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider block">Due Date</span>
                        <span class="font-semibold mt-1 block {{ !$todo->status === 'completed' && $todo->due_date && $todo->due_date->isPast() ? 'text-rose-400' : 'text-slate-200' }}">
                            {{ $todo->due_date ? $todo->due_date->format('F d, Y') : 'No due date set' }}
                        </span>
                    </div>
                </div>

                <!-- Created Date -->
                <div class="flex items-start gap-3 p-4 rounded-2xl bg-white/[0.02] border border-white/5">
                    <div class="w-8 h-8 rounded-lg bg-purple-500/10 flex items-center justify-center text-purple-400 flex-shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider block">Created Date</span>
                        <span class="font-semibold text-slate-200 mt-1 block">
                            {{ $todo->created_date ? $todo->created_date->format('M d, Y \a\t g:i A') : 'N/A' }}
                        </span>
                    </div>
                </div>

                <!-- Last Modified Date -->
                <div class="flex items-start gap-3 p-4 rounded-2xl bg-white/[0.02] border border-white/5 md:col-span-2">
                    <div class="w-8 h-8 rounded-lg bg-teal-500/10 flex items-center justify-center text-teal-400 flex-shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 1121.21 7.89H18" />
                        </svg>
                    </div>
                    <div>
                        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider block">Last Modified</span>
                        <span class="font-semibold text-slate-200 mt-1 block">
                            {{ $todo->modified_date ? $todo->modified_date->format('M d, Y \a\t g:i A') : 'N/A' }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Footer Controls -->
            <div class="flex items-center justify-between gap-4 pt-6 border-t border-white/5">
                <!-- Delete -->
                <form action="{{ route('todos.destroy', $todo) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this task?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-5 py-3 rounded-xl border border-rose-500/20 hover:border-rose-500/40 bg-rose-500/5 hover:bg-rose-500/10 text-rose-400 font-semibold text-sm transition-all duration-300 cursor-pointer">
                        Delete Task
                    </button>
                </form>

                <!-- Edit and Toggle Quick Actions -->
                <div class="flex items-center gap-3">
                    <!-- Complete Quick Toggle -->
                    <form action="{{ route('todos.update', $todo) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="title" value="{{ $todo->title }}">
                        <input type="hidden" name="priority" value="{{ $todo->priority }}">
                        <input type="hidden" name="due_date" value="{{ $todo->due_date ? $todo->due_date->format('Y-m-d') : '' }}">
                        <input type="hidden" name="status" value="{{ $todo->status === 'completed' ? 'pending' : 'completed' }}">
                        
                        <button type="submit" class="px-5 py-3 rounded-xl border border-white/10 hover:border-indigo-500/30 hover:bg-indigo-500/10 text-slate-300 hover:text-indigo-400 font-semibold text-sm transition-all duration-300 cursor-pointer">
                            Mark as {{ $todo->status === 'completed' ? 'Pending' : 'Completed' }}
                        </button>
                    </form>

                    <!-- Edit -->
                    <a href="{{ route('todos.edit', $todo) }}" class="px-6 py-3 rounded-xl bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white font-semibold text-sm transition-all duration-300 shadow-lg shadow-indigo-600/20">
                        Edit Details
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
