<x-app-layout>
    <x-slot>
        <div class="mx-auto h-full p-8 flex items-center">
            <div class="max-w-xs w-full mx-auto">
                <div class="bg-white rounded-lg overflow-hidden shadow-xl">
                    <div class="px-8 pb-20 pt-16">
                        <h1 class="inline-block w-full text-center mb-6 text-4xl font-black text-slate-600">GUARDIÃO</h1>
                        <form action="{{ route('app.authenticate') }}" method="post">
                            @csrf
                            <x-input-text id="cpf" type="text" name="cpf" placeholder="CPF" />
                            <x-input-text id="password" type="password" name="password" placeholder="SENHA" />

                            <button type="submit" class="inline-block mt-6 px-6 py-2 w-full font-medium leading-6 text-center text-white uppercase transition bg-orange-500 rounded-full shadow hover:shadow-lg hover:bg-orange-600 active:bg-orange-700 focus:outline-none disabled:bg-orange-500 disabled:opacity-65 disabled:hover:shadow-none disabled:cursor-not-allowed">
                                Login
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </x-slot>
</x-app-layout>