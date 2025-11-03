@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="min-h-screen flex">
    <!-- Left Side - Login Form -->
    <div class="w-full md:w-1/3 bg-white flex items-center justify-center p-8">
        <div class="w-full max-w-md">
            <div class="mb-8">
                <h2 class="text-gray-900 text-sm mb-2">Login</h2>
                <h1 class="text-gray-900 text-2xl font-bold">Login into your account</h1>
            </div>

            <form method="POST" action="{{ route('login.post') }}">
                @csrf
                
                <!-- Email -->
                <div class="mb-4">
                    <label class="block text-gray-900 text-sm mb-2">Email Address</label>
                    <div class="flex">
                        <input type="email" name="email" value="{{ old('email') }}" 
                               placeholder="alex@email.com"
                               class="flex-1 bg-gray-50 border border-gray-300 text-gray-900 px-4 py-3 rounded-l focus:outline-none focus:border-blue-500"
                               required>
                        <div class="bg-black text-white px-4 py-3 rounded-r flex items-center justify-center">
                            <i class="fas fa-envelope"></i>
                        </div>
                    </div>
                    @error('email')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div class="mb-2">
                    <label class="block text-gray-900 text-sm mb-2">Password</label>
                    <div class="flex">
                        <input type="password" name="password" 
                               placeholder="Enter your password"
                               class="flex-1 bg-gray-50 border border-gray-300 text-gray-900 px-4 py-3 rounded-l focus:outline-none focus:border-blue-500"
                               required>
                        <div class="bg-black text-white px-4 py-3 rounded-r flex items-center justify-center">
                            <i class="fas fa-lock"></i>
                        </div>
                    </div>
                    @error('password')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between mb-6">
                    <label class="flex items-center text-gray-900 text-sm">
                        <input type="checkbox" name="remember" class="mr-2">
                        Remember me?
                    </label>
                    <a href="#" class="text-gray-900 text-sm hover:underline">Forgot Password?</a>
                </div>

                <button type="submit" class="w-full bg-black text-white py-3 rounded font-medium hover:bg-gray-800 transition mb-4">
                    Login Now
                </button>

                <div class="text-center text-gray-400 mb-4">OR</div>

                <a href="{{ route('register') }}" class="block w-full bg-white border-2 border-black text-black text-center py-3 rounded font-medium hover:bg-gray-50 transition">
                    Signup Now
                </a>
            </form>
        </div>
    </div>

    <!-- Right Side - Mountain Image -->
    <div class="hidden md:block md:w-2/3 bg-cover bg-center" 
         style="background-image: url('https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=1200');">
    </div>
</div>
@endsection