<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - TamuKu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap');
        
        body {
            font-family: 'Plus+Jakarta+Sans', sans-serif;
        }

        /* Warna Custom sesuai foto TamuKu */
        .bg-pastel-pink { background-color: #C68E91; }
        .bg-ivory { background-color: #F7EFE5; }
        .bg-footer-cream { background-color: #EBD3C1; }
        .bg-moss-green { background-color: #7A8464; }
        .text-pastel-pink { color: #C68E91; }
    </style>
</head>
<body class="bg-ivory overflow-hidden">

    <div class="flex min-h-screen w-full">
        
        <div class="hidden lg:flex lg:w-[25%] bg-pastel-pink flex-col justify-between p-16 text-white relative">
            <div class="mt-12 pt-12">
                <h2 class="text-4xl font-semibold mb-4">Hello, Welcome!</h2>
                <p class="text-base font-normal italic leading-relaxed opacity-90">
                    “Every signature is a memory we will cherish.”
                </p>
            </div>
            
            <div class="absolute bottom-0 left-0 w-full bg-footer-cream p-4 flex items-center gap-4">
                <div class="ml-12 items-center gap-4">
                    <img src="{{ asset('assets/logo_teks.png') }}" class="h-14 w-auto" alt="TamuKu">
                </div>
            </div>
        </div>

        <div class="w-full lg:w-[75%] bg-ivory flex items-center justify-center p-8 pt-2">
            <div class="max-w-md w-full">
                
                <div class="text-center mb-12">
                    <h1 class="text-7xl font-extrabold text-pastel-pink tracking-tight">Login</h1>
                </div>

                @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl mb-6 text-sm">
                    {{ session('error') }}
                </div>
                @endif

                <form method="POST" action="{{ route('login.post') }}" class="space-y-6">
                    @csrf

                    <div class="relative">
                        <input id="email" type="email" name="email" required autofocus 
                            placeholder="Email"
                            class="text-lg font-medium w-full bg-gray-200 border-none rounded-2xl py-5 px-8 text-[#485D36] focus:ring-2 focus:ring-pastel-pink transition duration-300 outline-none">
                        <div class="absolute right-8 top-1/2 -translate-y-1/2 text-pastel-pink">
                            <i class="fa-solid fa-envelope text-xl"></i>
                        </div>
                    </div>

                    <div class="relative">
                        <input id="password" type="password" name="password" required 
                            placeholder="Password"
                            class="text-lg font-medium w-full bg-gray-200 border-none rounded-2xl py-5 px-8 text-[#485D36] focus:ring-2 focus:ring-pastel-pink transition duration-300 outline-none">
                        <div class="absolute right-8 top-1/2 -translate-y-1/2">
                            <div class="bg-pastel-pink/20  rounded-lg absolute right-0 top-1/2 -translate-y-1/2 text-pastel-pink">
                                <i class="fa-solid fa-lock text-pastel-pink"></i>
                            </div>
                        </div>
                    </div>

                    <div class="pt-6">
                        <button type="submit" class="pt-3 pb-3 w-full bg-moss-green text-white font-extrabold py-4 rounded-full text-2xl tracking-[0.3em] hover:bg-[#485D36] transition duration-300 shadow-lg uppercase">
                            LOGIN
                        </button>
                    </div>

                </form>
            </div>
        </div>

    </div>

</body>
</html>