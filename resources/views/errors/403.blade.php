<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NYASAR BRE?!</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Bungee&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #000; }
        .bungee { font-family: 'Bungee', cursive; }
    </style>
</head>
<body class="h-screen flex flex-col items-center justify-center text-white overflow-hidden">
    
    <div class="relative z-10 text-center px-4">
        <!-- Gambar Meme dari Ris -->
        <div class="mb-6 transform hover:scale-105 transition-transform duration-300">
            <img src="{{ asset('images/bg.jpg') }}" 
     alt="LAU SAPE MPRUY?" 
     class="mx-auto w-80 md:w-96 rounded-xl shadow-2xl shadow-yellow-500/20">
        </div>

        <h1 class="bungee text-4xl md:text-6xl text-yellow-500 mb-2">404</h1>
        <p class="text-xl md:text-2xl font-bold mb-8 italic">
            "Link-nya gak ada, mending balik ke jalan yang benar!"
        </p>

        <div class="pt-4">
            <a href="{{ url('/') }}" 
               class="inline-block bg-yellow-500 text-black px-10 py-4 font-black uppercase tracking-widest hover:bg-white transition-all transform hover:-translate-y-1 active:scale-95 rounded-full shadow-lg">
                KABURR!
            </a>
        </div>
    </div>

    <!-- Background Decoration -->
    <div class="absolute top-0 left-0 w-full h-full opacity-10 pointer-events-none">
        <div class="absolute top-1/4 left-1/4 w-64 h-64 bg-yellow-500 rounded-full filter blur-[100px] animate-pulse"></div>
        <div class="absolute bottom-1/4 right-1/4 w-64 h-64 bg-red-500 rounded-full filter blur-[100px] animate-pulse delay-700"></div>
    </div>

</body>
</html>