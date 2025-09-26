@extends('admin.layouts.adminLayout')
{{-- @section('title', 'Maintenance') --}}
@section('styles')
<style>
    .maintenance-container {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 80vh;
        flex-direction: column;
        background-color: #f8f9fa;
        padding: 40px 20px;
        text-align: center;
    }
    .maintenance-container h1 {
        font-size: 40px;
        margin-bottom: 20px;
        color: #343a40;
        font-weight: 600;
    }
    .maintenance-container p {
        font-size: 18px;
        color: #6c757d;
        max-width: 600px;
        line-height: 1.6;
    }
    .maintenance-container .subtext {
        font-size: 16px;
        color: #868e96;
        margin-top: 10px;
    }
</style>
@endsection

@section('content')
<div class="maintenance-container">
    <h1>Scheduled Maintenance</h1>
    <p>We are currently performing scheduled maintenance to improve our services and ensure better performance. We apologize for any inconvenience caused.</p>
    <p class="subtext">Please check back later. Thank you for your patience and understanding.</p>
</div>
@endsection

@section('scripts')
@endsection
