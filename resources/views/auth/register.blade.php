@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <div class="grid min-h-[calc(100vh-220px)] place-items-center py-4 sm:py-8">
        <section class="w-full max-w-md rounded-xl border border-gray-200 bg-white p-5 shadow-md sm:p-8">
            <h1 class="text-2xl font-bold text-gray-900">Create account</h1>
            <p class="mb-6 mt-1 text-sm text-gray-500">Register for access to the Training Institute system.</p>

            @if ($errors->any())
                <div class="mb-5 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form class="grid gap-5" method="POST" action="{{ route('register') }}">
                @csrf
                <div class="grid gap-2">
                    <label for="name" class="text-sm font-semibold text-gray-800">Name</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required maxlength="255" autocomplete="name" class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('name')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="grid gap-2">
                    <label for="email" class="text-sm font-semibold text-gray-800">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required maxlength="255" autocomplete="email" class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('email')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="grid gap-2">
                    <label for="password" class="text-sm font-semibold text-gray-800">Password</label>
                    <input id="password" name="password" type="password" required autocomplete="new-password" class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('password')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="grid gap-2">
                    <label for="password_confirmation" class="text-sm font-semibold text-gray-800">Confirm password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <button class="inline-flex min-h-11 w-full cursor-pointer items-center justify-center rounded-md border border-blue-600 bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600" type="submit">Register</button>
            </form>

            <p class="mt-5 text-center text-sm text-gray-600">Already have an account? <a class="font-semibold text-blue-700 no-underline hover:text-blue-900 hover:underline" href="{{ route('login') }}">Login</a></p>
        </section>
    </div>
@endsection
