<x-layouts.app title="Login">
    <div class="flex min-h-[60vh] items-center justify-center">
        <div class="w-full max-w-md rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
            <h1 class="text-2xl font-bold text-gray-900">Login</h1>
            <p class="mb-6 mt-1 text-sm text-gray-500">Sign in to manage courses and students.</p>

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <x-form-input name="email" label="Email" type="email" />
                <x-form-input name="password" label="Password" type="password" />

                <button type="submit" class="inline-flex w-full cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Login</button>
            </form>

            <p class="mt-4 text-center text-sm text-gray-500">
                Don't have an account?
                <a href="{{ route('register') }}" class="font-medium text-blue-600 hover:underline">Create an account</a>
            </p>
        </div>
    </div>
</x-layouts.app>
