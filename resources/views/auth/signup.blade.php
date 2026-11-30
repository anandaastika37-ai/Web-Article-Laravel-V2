<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Sign Up</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">
    @vite(['resources/css/app.css' , 'resources/js/app.js'])
</head>
<body>
    <div class="w-full h-screen flex items-center justify-center bg-gray-100 font-roboto">
        <form action="{{ route('register') }}" method="POST" autocomplete="off" class="bg-white w-100 h-150 py-5 px-4 shadow-md rounded-md flex items-center justify-between flex-col relative">
            @csrf
            <a href="/" class="absolute top-0 left-0 m-6 text-gray-600"><i class="fa-solid fa-arrow-left-long"></i></a>
            <header class="flex flex-col items-center text-center mt-15">
                <span class="font-montserrat font-bold text-2xl text-gray-900">Register Account</span>
                <span class="w-80 text-xs text-gray-700 mt-1">Enter your data below to register account</span>
            </header>
            <div class="w-[80%]">
                <div class="flex items-start justify-center flex-col">
                    <label for="username" class="font-semibold text-gray-600 text-sm mb-2">Username</label>
                    <input type="text" id="username" placeholder="Enter Username" name="username" required class="w-full border border-gray-400 rounded-md h-10 p-2 text-xs font-light">
                </div>
                <div class="flex items-start justify-center flex-col mt-4">
                    <label for="email" class="font-semibold text-gray-600 text-sm mb-2">Email*</label>
                    <input type="email" id="email" placeholder="Enter your current email" name="email" required class="w-full border border-gray-400 rounded-md h-10 p-2 text-xs font-light">
                </div>
                <div class="flex items-start justify-center flex-col mt-4">
                    <label for="password" class="font-semibold text-gray-600 text-sm mb-2">Password*</label>
                    <input type="password" id="password" placeholder="create your strong password" name="password" required  class="w-full border border-gray-400 rounded-md h-10 p-2 text-xs font-light">
                </div>
                <div class="flex items-start justify-center flex-col mt-4">
                    <label for="confirmPassword" class="font-semibold text-gray-600 text-sm mb-2">Confirm Password*</label>
                    <input type="password" id="confirmPassword" placeholder="confirm your password" name="password_confirmation" required  class="w-full border border-gray-400 rounded-md h-10 p-2 text-xs font-light">
                </div>
            </div>
            <div class="flex flex-col items-center w-[80%]">
                <button type="submit" class="bg-gray-900 text-white w-full text-sm font-bold py-2 rounded-md">Sign Up</button>
                <span class="text-xs mt-1.5 text-gray-600">
                    do you have account before?
                    <a href="" class="text-red-500 font-semibold">Login</a>
                </span>
            </div>
        </form>
    </div>
</body>
</html>
