@extends('layouts.app')

@section('title', 'Join Room - TempChat')

@section('content')
<div class="flex-1 flex items-center justify-center p-6">
    <div class="w-full max-w-md">
        <h1 class="font-mono text-[1.75rem] font-medium text-center mb-2">
            Join Room
        </h1>
        <p class="text-secondary text-center font-mono text-[0.72rem] mb-8">
            Room: {{ $room->code }}
        </p>

        <div class="bg-surface rounded-lg p-6">
            <form action="{{ route('room.join', $room->code) }}" method="POST">
                @csrf
                <label for="name" class="font-mono text-[0.72rem] text-secondary uppercase tracking-wider block mb-2">
                    Enter your name to join
                </label>
                <input
                    type="text"
                    name="name"
                    id="name"
                    maxlength="30"
                    required
                    placeholder="Your name"
                    class="w-full bg-bg border border-secondary/30 rounded-md px-4 py-3 text-primary font-sans text-sm focus:outline-none focus:border-accent transition-colors placeholder:text-secondary/50"
                >
                @error('name')
                    <p class="text-accent text-xs mt-1">{{ $message }}</p>
                @enderror
                <button
                    type="submit"
                    class="w-full mt-4 bg-accent text-on-primary font-mono text-sm font-medium rounded-md px-5 py-3 hover:brightness-110 transition-all"
                >
                    Join Room
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
