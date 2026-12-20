@extends('layouts.app')

@section('title', 'Edit ' . $event->title)
@section('page-title', 'Edit Event')
@section('page-subtitle', $event->title . ' (' . $event->event_code . ')')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="{{ route('events.index') }}" class="btn btn-vk-glass btn-sm">
            <i class="fa-solid fa-arrow-left me-1"></i> Back to Events
        </a>
        <a href="{{ route('events.show', $event) }}" class="btn btn-vk-glass btn-sm">
            <i class="fa-solid fa-eye me-1 text-info"></i> View Roster
        </a>
    </div>

    <form action="{{ route('events.update', $event) }}" method="POST" novalidate>
        @csrf
        @method('PUT')
        @include('events._form', ['event' => $event])
        <div class="d-flex justify-content-end gap-2 mt-4">
            <a href="{{ route('events.show', $event) }}" class="btn btn-vk-glass px-4">Cancel</a>
            <button type="submit" class="btn btn-vk-primary px-4">
                <i class="fa-solid fa-check me-2"></i>Update Event
            </button>
        </div>
    </form>
@endsection
