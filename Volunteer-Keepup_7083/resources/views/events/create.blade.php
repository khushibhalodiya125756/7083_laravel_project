@extends('layouts.app')

@section('title', 'Create Event')
@section('page-title', 'Create Volunteer Event')
@section('page-subtitle', 'Define shift schedule, required skills, and staffing capacity')

@section('content')
    <div class="mb-3">
        <a href="{{ route('events.index') }}" class="btn btn-vk-glass btn-sm">
            <i class="fa-solid fa-arrow-left me-1"></i> Back to Events
        </a>
    </div>

    <form action="{{ route('events.store') }}" method="POST" novalidate>
        @csrf
        @include('events._form')
        <div class="d-flex justify-content-end gap-2 mt-4">
            <a href="{{ route('events.index') }}" class="btn btn-vk-glass px-4">Cancel</a>
            <button type="submit" class="btn btn-vk-primary px-4">
                <i class="fa-solid fa-floppy-disk me-2"></i>Create Event
            </button>
        </div>
    </form>
@endsection
