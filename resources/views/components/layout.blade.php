<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title ?? "Inkwell Blog"}}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="overflow-x-hidden bg-stone-50 w-full min-h-dvh">
    <header class="w-full px-2 py-4 flex justify-between items-center">
        <a href="{{ route('index') }}" class="font-bold text-2xl uppercase text-stone-800">Inkwell</a>
        <nav class="flex items-center gap-4">
            @auth
                <p class="font-black text-lg text-stone-700 capitalize">{{Auth::user()->name}}</p>
                @if(Auth::user()->hasRole('admin'))
                    <a href="{{ route('posts.create') }}">Create a post</a>
                @endif
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="border border-stone-800 py-0.5 px-2 rounded-sm bg-indigo-900 text-stone-50" type="submit">Logout</button>
                </form>
            @else
                <a class="border border-stone-800 p-0.5 px-4 rounded-4xl hover:bg-stone-800 hover:text-stone-100 duration-100 ease-in transition-all" href="{{ route('login') }}">Login</a>
                <a class="border border-stone-800 bg-stone-800 text-stone-50 p-0.5 px-4 rounded-4xl hover:bg-stone-100 hover:text-stone-800 duration-100 ease-in transition-all" href="{{ route('register') }}">Register</a>
            @endauth
        </nav>
    </header>
    <main class="max-w-7xl w-full mx-auto h-[calc(100dvh-(--spacing(14))-(--spacing(14)))] p-4">
        {{ $slot }}
    </main>
    <footer class="w-full px-2 py-5 fixed bottom-0 flex items-center justify-between">
        <h1 class="text-stone-500 font-semibold ">
            AlexGioffre©{{ now()->year }}
        </h1>

        <div>
            <a class="text-stone-500 font-semibold cursor-pointer" target="_blank" href="https://github.com/AlexGioffDev">Github</a>
        </div>
    </footer>
</body>
</html>
