<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">
    @vite(['resources/css/app.css' , 'resources/js/app.js'])
</head>
<body>
    <div class="w-full h-screen flex items-center justify-center bg-gray-100 font-roboto">
        <form action="" method="POST" autocomplete="off" class="bg-white w-100 h-115 py-5 px-4 shadow-md rounded-md flex items-center justify-around flex-col relative">
            <a href="/" class="absolute top-0 left-0 m-6 text-gray-600"><i class="fa-solid fa-arrow-left-long"></i></a>
            <header class="flex flex-col items-center text-center mt-10">
                <span class="font-montserrat font-bold text-2xl text-gray-900">Welcome Back</span>
                <span class="w-80 text-xs text-gray-700 mt-1">Enter your email below to login to your account</span>
            </header>
            <div class="w-[80%]">
                <div class="flex items-start justify-center flex-col">
                    <label for="email" class="font-medium text-gray-800 text-sm mb-1">Email*</label>
                    <input type="email" required class="w-full border border-gray-400 rounded-md h-8 p-2">
                </div>
                <div class="flex items-start justify-center flex-col mt-4">
                    <label for="password" class="font-medium text-gray-800 text-sm mb-1">Password*</label>
                    <input type="password" required  class="w-full border border-gray-400 rounded-md h-8 p-2">
                </div>
            </div>
            <div class="flex flex-col items-center w-[80%]">
                <button type="submit" class="bg-gray-900 text-white w-full text-sm font-bold py-2 rounded-md">Login</button>
                <span class="text-xs mt-1.5 text-gray-600">
                    don't have an account yet ?
                    <a href="" class="text-red-500 font-semibold">Sign Up</a>
                </span>
            </div>
        </form>
    </div>
</body>
</html>
