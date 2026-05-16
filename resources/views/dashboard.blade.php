<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Batch Processing Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <div class="bg-white p-6 rounded-xl shadow">
                    <h3 class="text-lg font-bold">Total Jobs</h3>
                    <p class="text-3xl text-indigo-600">12</p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow">
                    <h3 class="text-lg font-bold">Running</h3>
                    <p class="text-3xl text-yellow-500">3</p>
                </div>

                <div class="bg-white p-6 rounded-xl shadow">
                    <h3 class="text-lg font-bold">Completed</h3>
                    <p class="text-3xl text-green-500">9</p>
                </div>

            </div>

        </div>
    </div>
    @extends('layouts.admin')

@section('content')

<div class="card">
    <h1> Dashboard</h1>
    <p>Welcome to Batch Processing System Admin Panel</p>
</div>

<div class="card">
    <h3>System Stats</h3>
    <p>✔ Total Batches: 10</p>
    <p>✔ Running: 2</p>
    <p>✔ Completed: 8</p>
</div>

@endsection
</x-app-layout>
