@extends('admin.admin-layout')

@section('title', __('Academic Years'))

@section('content')
@php
    $success = session('success');
    $error = session('error');
@endphp

<!-- Success/Error Messages -->
@if($success || $error)
<div class="mb-4">
    @if($success)
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-md mb-3 animate-bounce">
            <p>{{ $success }}</p>
        </div>
    @endif
    @if($error)
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-md mb-3 animate-bounce">
            <p>{{ $error }}</p>
        </div>
    @endif
</div>
@endif

<!-- Page Header -->
<div class="mb-4">
    <h2 class="text-2xl font-bold text-slate-900">{{ __('Academic Years') }}</h2>
    <p class="text-slate-500">{{ __('Manage academic years for the center. Each year has a format like 2026/2027 where the second year is the first + 1.') }}</p>
</div>

<!-- Empty State -->
@if($academicYears->isEmpty())
<div class="bg-white rounded-2xl p-8 text-center border border-slate-200/70">
    <i class="fa-solid fa-calendar-days text-slate-400 text-4xl mb-4 display:block"></i>
    <h3 class="text-xl font-bold text-slate-600">{{ __('No academic years found') }}</h3>
    <p class="text-slate-500 mt-2">{{ __('Add the first academic year to get started.') }}</p>
    <a href="#create-form" class="inline-block mt-3 bg-brand-600 text-white px-4 py-2 rounded-lg hover:bg-brand-500 transition-colors">
        {{ __('Add Academic Year') }}
    </a>
</div>
@endif

<!-- Years Table -->
<div class="overflow-x-auto bg-white rounded-2xl p-6 border border-slate-200/70">
    <table class="w-full">
        <thead>
            <tr class="text-left text-slate-500 text-sm border-b border-slate-200/70">
                <th class="font-medium text-slate-700 w-32">{{ __('Name') }}</th>
                <th class="font-medium text-slate-700 w-20">{{ __('Current') }}</th>
                <th class="font-medium text-slate-700 w-28">{{ __('Actions') }}</th>
            </tr>
        </thead>
        <tbody>
        @foreach($academicYears as $year)
            <tr class="border-b border-slate-200/70 hover:bg-slate-50">
                <td class="font-medium text-slate-900">{{ $year->name }}</td>
                <td>
                    @if($year->is_current)
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-green-100 text-green-800 text-xs rounded-full">
                            <i class="fa-solid fa-check"></i> {{ __('Yes') }}
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-red-100 text-red-800 text-xs rounded-full">
                            <i class="fa-solid fa-times"></i> {{ __('No') }}
                        </span>
                    @endif
                </td>
                <td>
                    <!-- Edit Button -->
                    <button type="button"
                            onclick="let form = document.getElementById('editForm-{{ $year->id }}'); form.classList.toggle('hidden'); form.style.display = form.style.display === 'none' ? 'block' : 'none';"
                            class="inline-flex items-center gap-1 px-3 py-1 text-sm font-medium text-brand-600 rounded-lg hover:bg-brand-50 transition-colors"
                            title="Edit">
                        <i class="fa-solid fa-pen"></i>
                    </button>

                    <!-- Set Current Button (only if not current) -->
                    @if(!$year->is_current)
                        <form action="{{ route('admin.academic-years.set-current', $year->id) }}"
                              method="POST"
                              style="display:inline"
                              onsubmit="return confirm('Set {{ $year->name }} as the current academic year?')">
                            {{ csrf_field() }}
                            {{ method_field('PATCH') }}
                            <button type="submit"
                                    class="inline-flex items-center gap-1 px-3 py-1 text-sm font-medium text-emerald-600 rounded-lg hover:bg-emerald-50 transition-colors"
                                    title="Set as current">
                                <i class="fa-solid fa-star"></i>
                            </button>
                        </form>
                    @endif

                    <!-- Edit Form (inline, hidden) -->
                    <form action="{{ route('admin.academic-years.update', $year->id) }}"
                          method="POST"
                          class="mt-2 hidden"
                          style="display:none"
                          id="editForm-{{ $year->id}}">
                        {{ csrf_field() }}
                        {{ method_field('PUT') }}
                        <div class="flex gap-2 mt-1">
                            <input type="text"
                                   name="name"
                                   value="{{ $year->name }}"
                                   class="w-full px-3 py-1 text-sm border border-slate-200 rounded-md focus:outline-none focus:ring-2 focus:ring-brand-500"
                                   placeholder="{{ __('e.g., 2026/2027') }}">
                            <button type="submit" class="bg-brand-600 text-white px-2 py-1 rounded-md text-xs hover:bg-brand-500">
                                {{ __('Save') }}
                            </button>
                        </div>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

<!-- Create New Academic Year Form -->
<div id="create-form" class="mt-6 bg-white rounded-2xl p-6 border border-slate-200/70 max-w-md">
    <h3 class="font-bold text-slate-900 mb-3">{{ __('Add New Academic Year') }}</h3>

    <form method="POST" action="{{ route('admin.academic-years.store') }}">
        {{ csrf_field() }}

        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-slate-700 mb-1">{{ __('Academic Year Name') }}</label>
            <input type="text"
                   id="name"
                   name="name"
                   class="w-full px-3 py-2 border border-slate-200 rounded-md focus:outline-none focus:ring-2 focus:ring-brand-500"
                   placeholder="{{ __('Format: 2026/2027') }}"
                   required>
        </div>

        <button type="submit"
                class="w-full bg-brand-600 text-white px-4 py-2 rounded-lg hover:bg-brand-500 font-medium transition-colors">
            {{ __('Create Academic Year') }}
        </button>
    </form>
</div>
@endsection