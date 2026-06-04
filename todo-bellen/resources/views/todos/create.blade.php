@extends('layouts.app')

@section('title', 'Create New Task - Aether Workspace')

@section('content')

    <style>
    .date-white-icon::-webkit-calendar-picker-indicator {
        filter: invert(1);
        cursor: pointer;
    }
    </style>

<div class="max-w-2xl mx-auto">
    <!-- Header -->
    <div class="mb-8">
        <a href="{{ route('todos.index') }}" class="inline-flex items-center gap-2 text-sm text-slate-400 hover:text-indigo-400 transition-colors duration-300">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span>Back to Dashboard</span>
        </a>
        <h1 class="text-3xl font-extrabold tracking-tight bg-gradient-to-r from-white via-slate-100 to-slate-300 bg-clip-text text-transparent mt-4">
            Create Task
        </h1>
        <p class="text-slate-400 mt-2 text-sm">Define a new landmark for your workflow.</p>
    </div>

    <!-- Form Container -->
    <div class="glassmorphism rounded-2xl p-6 md:p-8">
        <form action="{{ route('todos.store') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Title -->
            <div class="flex flex-col">
                <label for="title" class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Task Title</label>
                <input type="text" name="title" id="title" value="{{ old('title') }}" placeholder="e.g. Design app interface mockups"
                    class="px-4 py-3 rounded-xl border border-white/10 bg-slate-900/50 text-slate-100 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all duration-300 text-sm md:text-base @error('title') border-rose-500/50 focus:border-rose-500 focus:ring-rose-500/20 @enderror" required>
                @error('title')
                    <span class="text-xs text-rose-400 mt-1.5 flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        {{ $message }}
                    </span>
                @enderror
            </div>

            <!-- Double Grid (Priority & Status) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Priority -->
                <div class="flex flex-col">
                    <label for="priority" class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Priority Level</label>
                    <select name="priority" id="priority" 
                        class="px-4 py-3 rounded-xl border border-white/10 bg-slate-900/50 text-slate-100 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all duration-300 text-sm cursor-pointer @error('priority') border-rose-500/50 @enderror">
                        <option value="normal" {{ old('priority', 'normal') === 'normal' ? 'selected' : '' }}>Normal</option>
                        <option value="medium" {{ old('priority') === 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="high" {{ old('priority') === 'high' ? 'selected' : '' }}>High</option>
                    </select>
                    @error('priority')
                        <span class="text-xs text-rose-400 mt-1.5 flex items-center gap-1">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Status -->
                <div class="flex flex-col">
                    <label for="status" class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Initial Status</label>
                    <select name="status" id="status" 
                        class="px-4 py-3 rounded-xl border border-white/10 bg-slate-900/50 text-slate-100 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all duration-300 text-sm cursor-pointer @error('status') border-rose-500/50 @enderror">
                        <option value="pending" {{ old('status', 'pending') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="completed" {{ old('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                    </select>
                    @error('status')
                        <span class="text-xs text-rose-400 mt-1.5 flex items-center gap-1">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- Due Date -->
                <div class="flex flex-col">
                    <label for="due_date" class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">
                        Due Date (Optional)
                    </label>

                    <input
                        type="date"
                        name="due_date"
                        id="due_date"
                        value="{{ old('due_date') }}"
                        class="date-white-icon px-4 py-3 rounded-xl border border-white/10 bg-slate-900/50 text-slate-100 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 transition-all duration-300 text-sm @error('due_date') border-rose-500/50 focus:border-rose-500 focus:ring-rose-500/20 @enderror">

                    @error('due_date')
                        <span class="text-xs text-rose-400 mt-1.5 flex items-center gap-1">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

            <!-- Actions -->
            <div class="flex items-center justify-end gap-4 pt-4 border-t border-white/5">
                <a href="{{ route('todos.index') }}" class="px-5 py-3 rounded-xl border border-white/10 bg-transparent hover:bg-white/5 text-slate-300 font-semibold text-sm transition-all duration-300">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-3 rounded-xl bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white font-semibold text-sm transition-all duration-300 shadow-lg shadow-indigo-600/20 cursor-pointer">
                    Save Task
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
