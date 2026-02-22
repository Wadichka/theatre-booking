<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ $performance->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <!-- Информация о спектакле с большими отступами -->
                    <div class="mb-8">
                        <p class="text-gray-600 dark:text-gray-400 text-lg mb-4">{{ $performance->description }}</p>
                        <div class="flex flex-wrap gap-4">
                            <span class="inline-flex items-center px-4 py-2 bg-indigo-100 text-indigo-800 dark:bg-indigo-900 dark:text-indigo-200 rounded-full text-sm">
                                {{ $performance->date->format('d.m.Y H:i') }}
                            </span>
                            <span class="inline-flex items-center px-4 py-2 bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200 rounded-full text-sm">
                                {{ $performance->price }} ₽
                            </span>
                        </div>
                    </div>

                    <h3 class="text-2xl font-semibold mb-6">Выберите места</h3>

                    @auth
                        <form method="POST" action="{{ route('bookings.store', $performance) }}" id="booking-form" class="mb-8">
                            @csrf
                            <div class="overflow-x-auto mb-6">
                                <table class="min-w-full bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg">
                                    @foreach($seatsByRow as $row => $seats)
                                        <tr>
                                            <td class="px-4 py-3 font-medium text-gray-700 dark:text-gray-300 border-b w-20">Ряд {{ $row }}</td>
                                            @foreach($seats as $seat)
                                                <td class="px-2 py-3 border-b text-center">
                                                    @if(in_array($seat->id, $occupiedSeatIds))
                                                        <span class="inline-block w-10 h-10 bg-gray-400 dark:bg-gray-600 text-white rounded-full leading-10 cursor-not-allowed" title="Занято">
                                                            {{ $seat->number }}
                                                        </span>
                                                    @else
                                                        <label class="inline-block w-10 h-10 bg-green-500 hover:bg-green-600 text-white rounded-full leading-10 cursor-pointer transition-colors">
                                                            <input type="checkbox" name="seats[]" value="{{ $seat->id }}" class="hidden peer">
                                                            <span class="block text-center peer-checked:bg-green-700 peer-checked:ring-2 peer-checked:ring-green-300">{{ $seat->number }}</span>
                                                        </label>
                                                    @endif
                                                </td>
                                            @endforeach
                                        </tr>
                                    @endforeach
                                </table>
                            </div>

                            <!-- Легенда -->
                            <div class="flex gap-6 mb-6">
                                <div class="flex items-center gap-2">
                                    <span class="inline-block w-5 h-5 bg-green-500 rounded-full"></span>
                                    <span>Свободно</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="inline-block w-5 h-5 bg-gray-400 rounded-full"></span>
                                    <span>Занято</span>
                                </div>
                            </div>

                            <!-- Кнопка отправки -->
                            <div class="mt-8">
                                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-8 rounded-lg text-lg transition-colors shadow-lg">
                                    Забронировать выбранные места
                                </button>
                            </div>
                        </form>
                    @else
                        <!-- Для гостей -->
                        <div class="bg-yellow-100 dark:bg-yellow-900 border-l-4 border-yellow-500 text-yellow-700 dark:text-yellow-200 p-6 mb-6 rounded">
                            <p class="text-lg">Чтобы забронировать места, <a href="{{ route('login') }}" class="underline font-bold">войдите</a> или <a href="{{ route('register') }}" class="underline font-bold">зарегистрируйтесь</a>.</p>
                        </div>
                        <div class="overflow-x-auto mb-6">
                            <table class="min-w-full bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg">
                                @foreach($seatsByRow as $row => $seats)
                                    <tr>
                                        <td class="px-4 py-3 font-medium border-b">Ряд {{ $row }}</td>
                                        @foreach($seats as $seat)
                                            <td class="px-2 py-3 border-b text-center">
                                                @if(in_array($seat->id, $occupiedSeatIds))
                                                    <span class="inline-block w-10 h-10 bg-gray-400 dark:bg-gray-600 text-white rounded-full leading-10" title="Занято">{{ $seat->number }}</span>
                                                @else
                                                    <span class="inline-block w-10 h-10 bg-green-500 text-white rounded-full leading-10" title="Свободно">{{ $seat->number }}</span>
                                                @endif
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </table>
                        </div>
                        <!-- Легенда для гостей -->
                        <div class="flex gap-6">
                            <div class="flex items-center gap-2">
                                <span class="inline-block w-5 h-5 bg-green-500 rounded-full"></span>
                                <span>Свободно</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="inline-block w-5 h-5 bg-gray-400 rounded-full"></span>
                                <span>Занято</span>
                            </div>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
