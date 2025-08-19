<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <!-- Tailwind CSS CDN for styling -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white shadow-md rounded-lg p-8 w-full max-w-md">

        <!-- Logo -->
    <div class="flex justify-center mb-6">
    <img src="https://upload.wikimedia.org/wikipedia/commons/9/9a/Laravel.svg" alt="Laravel Logo" class="w-16 h-16">
</div>

        <!-- Session Status -->
        <!-- Replace with server-side session messages if needed -->
        <div id="session-status" class="mb-4 text-green-600"></div>

        <!-- Validation Errors -->
        <div id="validation-errors" class="mb-4 text-red-600"></div>

        <!-- Login Form -->
        <form method="POST" action="/login">
            <!-- CSRF token for Laravel -->
            <input type="hidden" name="_token" value="{{ csrf_token() }}">

            <!-- Email -->
            <div class="mb-4">
                <label for="email" class="block text-gray-700">Email</label>
                <input id="email" type="email" name="email" required autofocus
                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            </div>

            <!-- Password -->
            <div class="mb-4">
                <label for="password" class="block text-gray-700">Password</label>
                <input id="password" type="password" name="password" required
                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
            </div>

            <!-- Remember Me -->
            <div class="mb-4 flex items-center">
                <input id="remember_me" type="checkbox" name="remember" class="h-4 w-4 text-indigo-600 border-gray-300 rounded">
                <label for="remember_me" class="ml-2 text-gray-600 text-sm">Remember me</label>
            </div>

            <!-- Buttons -->
            <div class="flex items-center justify-between">
                <a href="/password/reset" class="text-sm text-gray-600 underline hover:text-gray-900">Forgot your password?</a>
                <button type="submit"
                        class="ml-3 px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">Log in</button>
            </div>
        </form>

        <!-- Google Login -->
        <div class="flex items-center justify-center mt-6">
            <a href="{{route('google-auth')}}"
               class="flex items-center px-4 py-2 bg-white border rounded shadow hover:bg-gray-100">
                <img src="https://developers.google.com/identity/images/g-logo.png" alt="Google" class="w-5 h-5 mr-2">
                Continue with Google
            </a>
        </div>

    </div>
</body>
</html>
