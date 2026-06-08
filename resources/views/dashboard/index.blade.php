@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')

<div class="space-y-6">
    <x-navbar
        title="Dashboard"
        subtitle="Monitor your personal finances"
    />

    @include('dashboard.partials.balance-card')
    @include('dashboard.partials.statistics')
    @include('dashboard.partials.chart')
    @include('dashboard.partials.recent-transactions')
</div>
@endsection