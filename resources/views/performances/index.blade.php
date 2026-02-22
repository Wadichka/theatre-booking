<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Афиша') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Панель поиска и сортировки -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <form method="GET" action="{{ route('home') }}" class="flex flex-wrap gap-4 items-end">
                        <!-- Поле поиска -->
                        <div class="flex-1 min-w-[200px]">
                            <label for="search" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Поиск</label>
                            <input type="text" name="search" id="search" value="{{ request('search') }}"
                                   placeholder="Название или описание..."
                                   class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <!-- Сортировка по полю -->
                        <div class="w-40">
                            <label for="sort_by" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Сортировать по</label>
                            <select name="sort_by" id="sort_by" class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="date" {{ request('sort_by') == 'date' ? 'selected' : '' }}>Дате</option>
                                <option value="price" {{ request('sort_by') == 'price' ? 'selected' : '' }}>Цене</option>
                            </select>
                        </div>

                        <!-- Порядок сортировки -->
                        <div class="w-40">
                            <label for="order" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Порядок</label>
                            <select name="order" id="order" class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="asc" {{ request('order') == 'asc' ? 'selected' : '' }}>По возрастанию</option>
                                <option value="desc" {{ request('order') == 'desc' ? 'selected' : '' }}>По убыванию</option>
                            </select>
                        </div>

                        <!-- Кнопка применения фильтров -->
                        <div class="flex gap-2">
                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors">
                                Применить
                            </button>
                            @if(request()->anyFilled(['search', 'sort_by', 'order']))
                                <a href="{{ route('home') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-semibold py-2 px-4 rounded-lg transition-colors">
                                    Сбросить
                                </a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            <!-- Список спектаклей -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($performances as $performance)
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-lg rounded-lg hover:shadow-xl transition-shadow duration-300">
                        @if($performance->image ?? false)
                            <img src="{{ $performance->image }}" alt="{{ $performance->title }}" class="w-full h-48 object-cover">
                        @else
                            <div class="w-full h-48 bg-gradient-to-r from-purple-400 to-pink-500 flex items-center justify-center text-white text-2xl font-bold">
                                {{ strtoupper(substr($performance->title, 0, 2)) }}
                            </div>
                        @endif
                        <div class="p-6">
                            <h3 class="text-xl font-semibold text-gray-900 dark:text-gray-100 mb-2">{{ $performance->title }}</h3>
                            <p class="text-gray-600 dark:text-gray-400 text-sm mb-4 line-clamp-3">{{ $performance->description }}</p>
                            <div class="flex justify-between items-center text-sm text-gray-500 dark:text-gray-400 mb-4">
                                <span>{{ $performance->date->format('d.m.Y H:i') }}</span>
                                <span class="font-bold text-indigo-600 dark:text-indigo-400">{{ $performance->price }} ₽</span>
                            </div>
                            <a href="{{ route('performances.show', $performance) }}" class="inline-block w-full text-center bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors">
                                Подробнее
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12">
                        <p class="text-gray-500 dark:text-gray-400 text-lg">Спектаклей не найдено.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
