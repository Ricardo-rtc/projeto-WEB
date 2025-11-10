<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Cadastro') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="/cadastrar" method="post">
                        @csrf <!-- Proteção contra CSRF -->
                        <div>
                            <x-input-label for="linha" :value="__('Texto curto (até 50 caracteres)')" />
                            <x-text-input id="linha" class="block mt-1 w-full" type="text" name="linha" :value="old('linha')" maxlength="50" required autofocus autocomplete="linha" />
                            <x-input-error :messages="$errors->get('linha')" class="mt-2" />
                        </div>
                        <div class="mt-4">
                            <x-input-label for="data" :value="__('Data')" />
                            <x-text-input id="data" class="block mt-1 w-full" type="date" name="data" :value="old('data')" required autofocus autocomplete="data" />
                            <x-input-error :messages="$errors->get('data')" class="mt-2" />
                        </div>
                        <div class="mt-4">
                            <x-input-label for="booleano" :value="__('Booleano')" class="block text-gray-700 font-medium mb-1" />

                            <div class="flex items-center gap-6">
                                <label for="booleanoTrue" class="flex items-center gap-2 cursor-pointer">
                                    <input
                                        id="booleanoTrue"
                                        type="radio"
                                        name="booleano"
                                        value="1"
                                        class="w-4 h-4 text-blue-600 border-gray-300 focus:ring-blue-500"
                                        {{ old('booleano') == 1 ? 'checked' : '' }} />
                                    <span class="text-gray-800 text-sm">Verdadeiro</span>
                                </label>

                                <label for="booleanoFalse" class="flex items-center gap-2 cursor-pointer">
                                    <input
                                        id="booleanoFalse"
                                        type="radio"
                                        name="booleano"
                                        value="0"
                                        class="w-4 h-4 text-blue-600 border-gray-300 focus:ring-blue-500"
                                        {{ old('booleano') == 0 ? 'checked' : '' }} />
                                    <span class="text-gray-800 text-sm">Falso</span>
                                </label>
                            </div>

                            <x-input-error :messages="$errors->get('booleano')" class="mt-1 text-sm text-red-600" />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="decimal" :value="__('Decimal')" />
                            <x-text-input id="decimal" class="block mt-1 w-full" type="number" name="decimal" :value="old('decimal')" step="0.01" required autofocus autocomplete="decimal" />
                            <x-input-error :messages="$errors->get('decimal')" class="mt-2" />
                        </div>
                        <div class="mt-4">
                            <x-input-label for="inteiro" :value="__('Inteiro')" />
                            <x-text-input id="inteiro" class="block mt-1 w-full" type="number" name="inteiro" :value="old('inteiro')" required autofocus autocomplete="inteiro" />
                            <x-input-error :messages="$errors->get('inteiro')" class="mt-2" />
                        </div>
                        <div class="flex items-center justify-end mt-4">
                            <x-primary-button class="ml-4">
                                {{ __('Cadastrar') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>