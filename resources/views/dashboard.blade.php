@extends('layouts.app')

@section('title', 'Dashboard - SiteWatch')

@section('page-heading', 'Dashboard')

@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-800">
        Welcome to SiteWatch
    </h1>

    <p class="mt-2 text-slate-500">
        Monitor your website uptime and performance.
    </p>
</div>

<!-- Statistics Cards -->
<div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">

    <div class="rounded-xl bg-white p-6 shadow-sm">
        <p class="text-sm text-slate-500">Total Sites</p>
        <h2 class="mt-2 text-3xl font-bold">0</h2>
    </div>

    <div class="rounded-xl bg-white p-6 shadow-sm">
        <p class="text-sm text-slate-500">Sites Up</p>
        <h2 class="mt-2 text-3xl font-bold text-green-600">0</h2>
    </div>

    <div class="rounded-xl bg-white p-6 shadow-sm">
        <p class="text-sm text-slate-500">Sites Down</p>
        <h2 class="mt-2 text-3xl font-bold text-red-600">0</h2>
    </div>

    <div class="rounded-xl bg-white p-6 shadow-sm">
        <p class="text-sm text-slate-500">Active Incidents</p>
        <h2 class="mt-2 text-3xl font-bold text-orange-500">0</h2>
    </div>

</div>

<!-- Monitoring Overview -->
<div class="mt-8 rounded-xl bg-white p-6 shadow-sm">

    <h2 class="text-lg font-semibold">
        Monitoring Overview
    </h2>

    <div class="py-12 text-center">

        <h3 class="text-lg font-medium text-slate-700">
            No websites added yet
        </h3>

        <p class="mt-2 text-sm text-slate-500">
            Add your first website to start monitoring.
        </p>

        <button class="mt-5 rounded-lg bg-blue-600 px-5 py-3
            text-white hover:bg-blue-700">
            Add Your First Site
        </button>

    </div>

</div>

@endsection