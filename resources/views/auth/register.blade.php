<x-layout>
    <div class="w-full h-full flex flex-col justify-center items-center gap-2">
        <p class="font-semibold text-2xl uppercase">Create your account</p>
        <form class="space-y-2" action="{{ route('register') }}" method="POST">
            @csrf
            <div class="space-x-2 flex flex-col ">
                <label class="text-stone-700 font-semibold uppercase" for="name">Name</label>
                <input
                    class="py-1 px-2 text-stone-900 border border-stone-500 rounded-2xl outline-0 focus:outline-0 text-sm"
                    type="text" name="name" id="name" value="{{ old('name') }}" required>
            </div>
            <div class="space-x-2 flex flex-col">
                <label class="text-stone-700 font-semibold uppercase" for="email">Email</label>
                <input
                    class="py-1 px-2 text-stone-900 border border-stone-500 rounded-2xl outline-0 focus:outline-0 text-sm"
                    type="email" name="email" id="email" value="{{ old('email') }}" required>
            </div>
            <div class="space-x-2 flex flex-col">
                <label class="text-stone-700 font-semibold uppercase" for="password">Password</label>
                <input
                    class="py-1 px-2 text-stone-900 border border-stone-500 rounded-2xl outline-0 focus:outline-0 text-sm"
                    type="password" name="password" id="password" value="{{ old('password') }}" required>
            </div>
            <div class="space-x-2 flex flex-col">
                <label class="text-stone-700 font-semibold uppercase" for="passwordConfirmation">Confirmed
                    Password</label>
                <input
                    class="py-1 px-2 text-stone-900 border border-stone-500 rounded-2xl outline-0 focus:outline-0 text-sm"
                    type="password" name="password_confirmation" id="passwordConfirmation" required>
            </div>
            <button
                class="mt-3 w-full bg-indigo-600 text-stone-50 cursor-pointer font-black text-xl uppercase py-1 px-2 border border-indigo-600 rounded-xl  hover:bg-stone-50 hover:text-indigo-500"
                type="submit">Register</button>
            @if ($errors->any())
                <p>Errors on the value you put! check again</p>
            @enderror
        </form>
    </div>
</x-layout>
