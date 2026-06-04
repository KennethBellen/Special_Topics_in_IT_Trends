@extends('layouts.app')

@section('title', 'My To-Dos - Aether Workspace')

@section('content')
@php
    $totalCount = $todos->count();
    $pendingCount = $todos->where('status', 'pending')->count();
    $completedCount = $todos->where('status', 'completed')->count();
    $highPriorityPending = $todos->where('priority', 'high')->where('status', 'pending')->count();
@endphp

<div class="space-y-10">
    <!-- Page Header & Welcome -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight bg-gradient-to-r from-white via-slate-100 to-slate-300 bg-clip-text text-transparent">
                Task Workspace
            </h1>
            <p class="text-slate-400 mt-2 text-sm md:text-base">
                Manage your projects, deadlines, and priorities in one fluid interface.
            </p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('todos.create') }}" class="px-5 py-3 rounded-xl bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white font-semibold text-sm transition-all duration-300 shadow-lg shadow-indigo-600/25 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                <span>Add Task</span>
            </a>
        </div>
    </div>

    <!-- Statistics Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
        <!-- Card 1 -->
        <div class="glassmorphism p-5 rounded-2xl relative overflow-hidden group">
            <div class="absolute -right-4 -bottom-4 text-white/5 group-hover:scale-110 transition-transform duration-500">
                <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 24 24"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-2 10H7v-2h10v2zm0-4H7V7h10v2zm0 8H7v-2h10v2z"/></svg>
            </div>
            <p class="text-xs font-semibold text-slate-400 tracking-wider uppercase">Total Tasks</p>
            <p class="text-3xl font-extrabold mt-2 text-white">{{ $totalCount }}</p>
        </div>
        <!-- Card 2 -->
        <div class="glassmorphism p-5 rounded-2xl relative overflow-hidden group border-l-2 border-l-amber-500/50">
            <div class="absolute -right-4 -bottom-4 text-amber-500/5 group-hover:scale-110 transition-transform duration-500">
                <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm-.5-13h1v6l5.25 3.15-.75 1.23L11.5 14V7z"/></svg>
            </div>
            <p class="text-xs font-semibold text-slate-400 tracking-wider uppercase">Pending</p>
            <p class="text-3xl font-extrabold mt-2 text-amber-400">{{ $pendingCount }}</p>
        </div>
        <!-- Card 3 -->
        <div class="glassmorphism p-5 rounded-2xl relative overflow-hidden group border-l-2 border-l-teal-500/50">
            <div class="absolute -right-4 -bottom-4 text-teal-500/5 group-hover:scale-110 transition-transform duration-500">
                <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
            </div>
            <p class="text-xs font-semibold text-slate-400 tracking-wider uppercase">Completed</p>
            <p class="text-3xl font-extrabold mt-2 text-teal-400">{{ $completedCount }}</p>
        </div>
        <!-- Card 4 -->
        <div class="glassmorphism p-5 rounded-2xl relative overflow-hidden group border-l-2 border-l-rose-500/50">
            <div class="absolute -right-4 -bottom-4 text-rose-500/5 group-hover:scale-110 transition-transform duration-500">
                <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
            </div>
            <p class="text-xs font-semibold text-slate-400 tracking-wider uppercase">High Priority</p>
            <p class="text-3xl font-extrabold mt-2 text-rose-400">{{ $highPriorityPending }}</p>
        </div>
    </div>

    <!-- To-Do List Container -->
    <div class="glassmorphism rounded-2xl p-6 md:p-8">
        <h2 class="text-xl font-bold text-slate-200 mb-6 flex items-center gap-2">
            <svg class="w-5 h-5 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h7" />
            </svg>
            Active Tasks
        </h2>

        @if($todos->isEmpty())
            <div class="text-center py-16 px-4">
                <div class="w-16 h-16 rounded-full bg-slate-900 border border-white/5 flex items-center justify-center mx-auto text-slate-500 mb-4">
                    <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2" />
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-slate-300">No tasks found</h3>
                <p class="text-sm text-slate-500 mt-1 max-w-sm mx-auto">Get started by creating a new task and keeping track of your milestones.</p>
                <a href="{{ route('todos.create') }}" class="mt-5 inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold rounded-xl transition-all duration-300">
                    Create First Task
                </a>
            </div>
        @else
            <div class="divide-y divide-white/5">
                @foreach($todos as $todo)
                    @php
                        $isCompleted = $todo->status === 'completed';
                        $isOverdue = $todo->due_date && $todo->due_date->isPast() && !$isCompleted;
                    @endphp
                    <div class="py-4 first:pt-0 last:pb-0 flex items-center justify-between gap-4 group/item">
                        <div class="flex items-center gap-4 min-w-0 flex-1">
                            <!-- Toggle Button Form -->
                            <form action="{{ route('todos.update', $todo) }}" method="POST" class="flex-shrink-0">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="title" value="{{ $todo->title }}">
                                <input type="hidden" name="priority" value="{{ $todo->priority }}">
                                <input type="hidden" name="due_date" value="{{ $todo->due_date ? $todo->due_date->format('Y-m-d') : '' }}">
                                <input type="hidden" name="status" value="{{ $isCompleted ? 'pending' : 'completed' }}">

                                <button type="submit" class="w-6 h-6 rounded-lg border flex items-center justify-center transition-all duration-300 cursor-pointer
                                    {{ $isCompleted
                                        ? 'bg-teal-500/20 border-teal-500 text-teal-400 hover:bg-teal-500/10'
                                        : 'border-slate-600 hover:border-indigo-500 bg-slate-900/50 hover:bg-indigo-500/10 text-transparent hover:text-indigo-400' }}">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                </button>
                            </form>

                            <!-- Text Content -->
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="text-sm md:text-base font-semibold truncate transition-colors duration-300
                                        {{ $isCompleted ? 'text-slate-500 line-through' : 'text-slate-100' }}">
                                        {{ $todo->title }}
                                    </h3>

                                    <!-- Priority Badge -->
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider border
                                        {{ $todo->priority === 'high' ? 'border-rose-500/20 bg-rose-500/10 text-rose-400' : '' }}
                                        {{ $todo->priority === 'medium' ? 'border-amber-500/20 bg-amber-500/10 text-amber-400' : '' }}
                                        {{ $todo->priority === 'normal' ? 'border-slate-700 bg-slate-800/50 text-slate-400' : '' }}">
                                        {{ $todo->priority }}
                                    </span>
                                </div>

                                <!-- Meta Details (Due Date, Created Date) -->
                                <div class="flex items-center gap-3 mt-1.5 text-xs text-slate-500 flex-wrap">
                                    @if($todo->due_date)
                                        <span class="flex items-center gap-1 {{ $isOverdue ? 'text-rose-400 font-medium' : '' }}">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                            Due {{ $todo->due_date->format('M d, Y') }}
                                            @if($isOverdue)
                                                (Overdue)
                                            @endif
                                        </span>
                                    @endif
                                    <span class="text-slate-600 hidden md:inline">&bull;</span>
                                    <span>Created {{ $todo->created_date ? $todo->created_date->diffForHumans() : 'recently' }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex items-center gap-2 opacity-90 lg:opacity-0 lg:group-hover/item:opacity-100 transition-opacity duration-300">
                            <!-- View -->
                            <a href="{{ route('todos.show', $todo) }}" class="p-1.5 rounded-lg border border-white/5 hover:border-indigo-500/30 hover:bg-indigo-500/10 text-slate-400 hover:text-indigo-400 transition-all duration-300" title="View details">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </a>
                            <!-- Edit -->
                            <a href="{{ route('todos.edit', $todo) }}" class="p-1.5 rounded-lg border border-white/5 hover:border-purple-500/30 hover:bg-purple-500/10 text-slate-400 hover:text-purple-400 transition-all duration-300" title="Edit task">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </a>
                            <!-- Delete — triggers modal, does NOT submit directly -->
                            <form action="{{ route('todos.destroy', $todo) }}" method="POST" class="inline delete-form">
                                @csrf
                                @method('DELETE')
                                <button type="button"
                                    class="delete-btn p-1.5 rounded-lg border border-white/5 hover:border-rose-500/30 hover:bg-rose-500/10 text-slate-400 hover:text-rose-400 transition-all duration-300 cursor-pointer"
                                    title="Delete task">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>{{-- END todo row --}}
                @endforeach
            </div>
        @endif
    </div>
</div>

{{-- ============================================================
     DELETE CONFIRMATION MODAL
     Placed OUTSIDE the loop and OUTSIDE the list container.
     One single modal is reused for every row via JS.
     ============================================================ --}}
<div id="delete-modal"
     class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-md hidden"
     aria-modal="true" role="dialog">

    <div id="delete-modal-card"
         class="relative w-full max-w-md glassmorphism rounded-2xl p-6 md:p-8 transform scale-95 opacity-0 transition-all duration-300">

        <!-- Close (X) -->
        <button type="button" id="close-modal-x"
                class="absolute top-4 right-4 text-slate-400 hover:text-slate-200 transition-colors">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>

        <div class="flex flex-col items-center text-center">
            <!-- Warning Icon -->
            <div class="w-14 h-14 rounded-full bg-rose-500/10 border border-rose-500/20 flex items-center justify-center text-rose-400 mb-5">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
            </div>

            <h3 class="text-xl font-bold text-white tracking-tight">Delete Task?</h3>
            <p class="text-slate-400 mt-2 text-sm leading-relaxed">
                Are you sure you want to permanently remove this task from your workspace? This action cannot be undone.
            </p>

            <!-- Actions -->
            <div class="flex items-center gap-3 mt-6 w-full">
                <button type="button" id="delete-modal-cancel"
                        class="flex-1 py-3 px-4 rounded-xl border border-white/5 bg-slate-900/50 hover:bg-slate-800/50 text-slate-300 hover:text-white font-semibold text-sm transition-all duration-300 cursor-pointer">
                    Cancel
                </button>
                <button type="button" id="delete-modal-confirm"
                        class="flex-1 py-3 px-4 rounded-xl bg-rose-600 hover:bg-rose-500 text-white font-semibold text-sm transition-all duration-300 shadow-lg shadow-rose-600/20 cursor-pointer">
                    Delete
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const deleteModal  = document.getElementById('delete-modal');
    const modalCard    = document.getElementById('delete-modal-card');
    const closeX       = document.getElementById('close-modal-x');
    const cancelBtn    = document.getElementById('delete-modal-cancel');
    const confirmBtn   = document.getElementById('delete-modal-confirm');
    let formToSubmit   = null;

    const showModal = (form) => {
        formToSubmit = form;
        deleteModal.classList.remove('hidden');
        // Force reflow so the transition fires from scale-95/opacity-0
        deleteModal.offsetHeight;
        modalCard.classList.remove('scale-95', 'opacity-0');
        modalCard.classList.add('scale-100', 'opacity-100');
        document.body.classList.add('overflow-hidden');
    };

    const hideModal = () => {
        modalCard.classList.remove('scale-100', 'opacity-100');
        modalCard.classList.add('scale-95', 'opacity-0');
        document.body.classList.remove('overflow-hidden');
        setTimeout(() => {
            deleteModal.classList.add('hidden');
            formToSubmit = null;
        }, 300);
    };

    // Attach click listeners to every delete button on the page
    document.querySelectorAll('.delete-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const form = btn.closest('.delete-form');
            if (form) showModal(form);
        });
    });

    cancelBtn.addEventListener('click', hideModal);
    closeX.addEventListener('click', hideModal);

    // Click outside the card to dismiss
    deleteModal.addEventListener('click', (e) => {
        if (e.target === deleteModal) hideModal();
    });

    // Confirm → actually submit the stored form
    confirmBtn.addEventListener('click', () => {
        if (formToSubmit) formToSubmit.submit();
    });

    // ESC key to dismiss
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !deleteModal.classList.contains('hidden')) hideModal();
    });
});
</script>
@endsection