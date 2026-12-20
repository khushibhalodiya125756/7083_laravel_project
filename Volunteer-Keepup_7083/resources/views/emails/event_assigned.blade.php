@extends('emails.layout')

@section('content')
    <p>Hello <strong>{{ $volunteer->full_name }}</strong>,</p>
    <p>You have been assigned to an upcoming volunteer shift:</p>
    <p style="background:#0f172a;padding:12px 16px;border-radius:8px;border:1px solid #1e293b;">
        <strong>Event:</strong> {{ $event->title }} ({{ $event->event_code }})<br>
        <strong>Role:</strong> {{ $assignment->role }}<br>
        <strong>Date:</strong> {{ $event->event_date->format('F d, Y') }}<br>
        <strong>Time:</strong> {{ substr($event->start_time, 0, 5) }} &ndash; {{ substr($event->end_time, 0, 5) }}<br>
        <strong>Location:</strong> {{ $event->location }}, {{ $event->city }}
    </p>
    <p>Thank you for supporting the community!</p>
@endsection
