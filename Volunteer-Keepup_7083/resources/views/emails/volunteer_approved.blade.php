@extends('emails.layout')

@section('content')
    <p>Hello <strong>{{ $volunteer->full_name }}</strong>,</p>
    <p>Great news! Your volunteer profile has been approved and is now <strong>Active</strong> on Volunteer Keepup.</p>
    <p style="background:#0f172a;padding:12px 16px;border-radius:8px;border:1px solid #1e293b;">
        <strong>Volunteer ID:</strong> {{ $volunteer->volunteer_code }}<br>
        <strong>Skills:</strong> {{ $volunteer->skills }}<br>
        <strong>Availability:</strong> {{ $volunteer->availability }}
    </p>
    <p>Coordinators can now assign you to upcoming community events and shifts matching your skills.</p>
@endsection
