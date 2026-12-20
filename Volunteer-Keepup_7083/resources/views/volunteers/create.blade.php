@extends('layouts.app')

@section('title', 'Register Volunteer')
@section('page-title', 'Register New Volunteer')
@section('page-subtitle', 'Enroll a new volunteer profile into the operational directory')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <a href="{{ route('volunteers.index') }}" class="btn btn-vk-glass btn-sm">
            <i class="fa-solid fa-arrow-left me-1"></i> Back to Volunteers
        </a>
    </div>

    <form action="{{ route('volunteers.store') }}" method="POST" enctype="multipart/form-data" novalidate>
        @csrf

        @include('volunteers._form')

        <div class="d-flex justify-content-end gap-2 mt-4">
            <a href="{{ route('volunteers.index') }}" class="btn btn-vk-glass px-4">Cancel</a>
            <button type="submit" class="btn btn-vk-primary px-4">
                <i class="fa-solid fa-floppy-disk me-2"></i>Save Volunteer
            </button>
        </div>
    </form>
@endsection
