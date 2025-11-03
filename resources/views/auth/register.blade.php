@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="min-h-screen flex">
    <!-- Left Side - Register Form -->
    <div class="w-full md:w-1/3 bg-white flex items-center justify-center p-8">
        <div class="w-full max-w-md">
            <div class="mb-8">
                <h2 class="text-gray-900 text-sm mb-2">Register</h2>
                <h1 class="text-gray-900 text-2xl font-bold">Register your account</h1>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf
                
                <!-- Username -->
                <div class="mb-4">
                    <label class="block text-gray-900 text-sm mb-2">Username</label>
                    <div class="flex">
                        <input type="text" name="name" value="{{ old('name') }}" 
                               placeholder="QweryDesign"
                               class="flex-1 bg-gray-50 border border-gray-300 text-gray-900 px-4 py-3 rounded-l focus:outline-none focus:border-blue-500"
                               required>
                        <div class="bg-black text-white px-4 py-3 rounded-r flex items-center justify-center">
                            <i class="fas fa-user"></i>
                        </div>
                    </div>
                    @error('name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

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
                <div class="mb-4">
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

                <!-- Confirm Password -->
                <div class="mb-4">
                    <label class="block text-gray-900 text-sm mb-2">Confirm Password</label>
                    <div class="flex">
                        <input type="password" name="password_confirmation" 
                               placeholder="Enter your password"
                               class="flex-1 bg-gray-50 border border-gray-300 text-gray-900 px-4 py-3 rounded-l focus:outline-none focus:border-blue-500"
                               required>
                        <div class="bg-black text-white px-4 py-3 rounded-r flex items-center justify-center">
                            <i class="fas fa-lock"></i>
                        </div>
                    </div>
                </div>

                <p class="text-gray-500 text-xs mb-6">
                    By registering, you agree to our terms of service.
                </p>

                <button type="submit" class="w-full bg-black text-white py-3 rounded font-medium hover:bg-gray-800 transition">
                    Register
                </button>

                <div class="text-center mt-4">
                    <span class="text-gray-600 text-sm">Already have an account? </span>
                    <a href="{{ route('login') }}" class="text-black text-sm font-medium hover:underline">Login</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Right Side - Mountain Image -->
    <div class="hidden md:block md:w-2/3 bg-cover bg-center" 
         style="background-image: url('https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=1200');">
    </div>
</div>
@endsection