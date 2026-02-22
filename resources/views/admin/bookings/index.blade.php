<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Все бронирования') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <!-- Фильтры -->
                    <form method="GET" class="mb-6 grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <select name="status" class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Все статусы</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Активные</option>
                                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Отменённые</option>
                            </select>
                        </div>
                        <div>
                            <select name="performance_id" class="w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Все спектакли</option>
                                @foreach($performances as $performance)
                                    <option value="{{ $performance->id }}" {{ request('performance_id') == $performance->id ? 'selected' : '' }}>
                                        {{ $performance->title }} ({{ $performance->date->format('d.m.Y') }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-lg transition-colors">
                                Фильтровать
                            </button>
                        </div>
                    </form>

                    @if(session('success'))
                        <div class="bg-green-100 dark:bg-green-900 border border-green-400 dark:border-green-700 text-green-700 dark:text-green-200 px-4 py-3 rounded mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Пользователь</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Спектакль</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Дата брони</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Места</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Стоимость</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Статус</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Действия</th>
                            </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse($bookings as $booking)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $booking->id }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $booking->user->name }} ({{ $booking->user->email }})</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $booking->performance->title }}<br><span class="text-xs text-gray-500">{{ $booking->performance->date->format('d.m.Y H:i') }}</span></td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $booking->booking_date->format('d.m.Y H:i') }}</td>
                                    <td class="px-6 py-4">
                                        @foreach($booking->seats as $seat)
                                            <span class="inline-block bg-gray-200 dark:bg-gray-700 rounded-full px-2 py-1 text-xs mr-1 mb-1">
                                                Ряд {{ $seat->row }} / Место {{ $seat->number }}
                                            </span>
                                        @endforeach
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $booking->total_price }} ₽</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($booking->status == 'active')
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                                Активно
                                            </span>
                                        @else
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300">
                                                Отменено
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        @if($booking->status == 'active')
                                            <form method="POST" action="{{ route('admin.bookings.cancel', $booking) }}">
                                                @csrf
                                                <button type="submit" onclick="return confirm('Отменить бронь?')" class="text-red-600 hover:text-red-900">
                                                    Отменить
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">Бронирований нет.</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
