@extends('layouts.app')

@section('title', 'TempChat')

@section('content')
<div class="flex-1 flex items-center justify-center p-6">
    <div class="w-full max-w-md">
        <h1 class="font-mono text-[3.2rem] font-medium tracking-[-0.02em] text-center mb-2">
            TempChat
        </h1>
        <p class="text-secondary text-center font-mono text-[0.72rem] mb-8">
            anonymous · temporary · no login
        </p>

        @if (session('error'))
            <div class="bg-surface border border-accent/30 rounded-md px-4 py-3 mb-6 text-sm text-primary">
                {{ session('error') }}
            </div>
        @endif

        <div class="bg-surface rounded-lg p-6">
            <form action="{{ route('room.create') }}" method="POST">
                @csrf
                <label for="name" class="font-mono text-[0.72rem] text-secondary uppercase tracking-wider block mb-2">
                    Your Name
                </label>
                <input
                    type="text"
                    name="name"
                    id="name"
                    maxlength="30"
                    required
                    placeholder="Enter your name"
                    class="w-full bg-bg border border-secondary/30 rounded-md px-4 py-3 text-primary font-sans text-sm focus:outline-none focus:border-accent transition-colors placeholder:text-secondary/50"
                    value="{{ session('room_user_name') }}"
                >
                @error('name')
                    <p class="text-accent text-xs mt-1">{{ $message }}</p>
                @enderror
                <button
                    type="submit"
                    class="w-full mt-4 bg-accent text-on-primary font-mono text-sm font-medium rounded-md px-5 py-3 hover:brightness-110 transition-all"
                >
                    Create Room
                </button>
            </form>
        </div>

        <p class="text-center text-secondary font-mono text-[0.72rem] mt-6">
            Rooms expire after 24 hours.
        </p>
    </div>
</div>
@endsection
