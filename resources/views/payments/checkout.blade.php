@extends('layouts.app')

@section('content')
<div class="max-w-lg mx-auto py-12 px-4">
    <div class="bg-white rounded-xl shadow p-8">

        <h1 class="text-2xl font-bold text-gray-800 mb-2">💳 Paiement</h1>
        <p class="text-gray-500 mb-6">Finalisez votre inscription au cours</p>

        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
            <h2 class="font-bold text-blue-800">{{ $course->title }}</h2>
            <p class="text-blue-600 text-sm mt-1">{{ $course->description }}</p>
            <div class="mt-3 text-2xl font-bold text-blue-700">
                {{ number_format($course->price, 0, ',', ' ') }} FCFA
            </div>
        </div>

        @if(session('error'))
            <div class="bg-red-100 border border-red-300 text-red-700 px-4 py-3 rounded-lg mb-4">
                ❌ {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('payments.process', $course) }}">
            @csrf
            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">
                    📱 Numéro Mobile Money
                </label>
                <input type="tel"
                       name="phone"
                       placeholder="Ex: 97000000"
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:border-blue-500"
                       required>
                <p class="text-sm text-gray-400 mt-1">MTN, Moov, ou tout autre réseau Mobile Money</p>
            </div>

            <button type="submit"
                class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 font-semibold text-lg">
                Payer {{ number_format($course->price, 0, ',', ' ') }} FCFA 🔒
            </button>
        </form>

        <p class="text-center text-sm text-gray-400 mt-4">
            🔒 Paiement sécurisé par FedaPay
        </p>
    </div>
</div>
@endsection