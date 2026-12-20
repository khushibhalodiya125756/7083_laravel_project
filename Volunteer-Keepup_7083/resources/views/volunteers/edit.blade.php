@extends('layouts.app')

@section('title', 'Edit ' . $volunteer->full_name)
@section('page-title', 'Edit Volunteer')
@section('page-subtitle', $volunteer->full_name . ' (' . $volunteer->volunteer_code . ')')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <a href="{{ route('volunteers.index') }}" class="btn btn-vk-glass btn-sm">
            <i class="fa-solid fa-arrow-left me-1"></i> Back to Volunteers
        </a>
        <a href="{{ route('volunteers.show', $volunteer) }}" class="btn btn-vk-glass btn-sm">
            <i class="fa-solid fa-eye me-1 text-info"></i> View Profile
        </a>
    </div>

    <form action="{{ route('volunteers.update', $volunteer) }}" method="POST" enctype="multipart/form-data" novalidate>
        @csrf
        @method('PUT')

        @include('volunteers._form', ['volunteer' => $volunteer])

        <div class="d-flex justify-content-end gap-2 mt-4">
            <a href="{{ route('volunteers.show', $volunteer) }}" class="btn btn-vk-glass px-4">Cancel</a>
            <button type="submit" class="btn btn-vk-primary px-4">
                <i class="fa-solid fa-check me-2"></i>Update Volunteer
            </button>
        </div>
    </form>
@endsection
