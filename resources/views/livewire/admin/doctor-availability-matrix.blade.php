<div>
    @if (session()->has('message'))
        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline">{{ session('message') }}</span>
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y border divide-gray-200 shadow-sm rounded-lg overflow-hidden">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-3 py-3 text-left border-r text-xs font-medium text-gray-500 uppercase tracking-wider bg-gray-100">
                        Días \ Horas
                    </th>
                    @foreach($hours as $hourLabel)
                        <th class="px-3 py-3 text-center border-r text-xs font-semibold text-gray-700 uppercase tracking-wider">
                            {{ $hourLabel }}
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($days as $dayKey => $dayName)
                    <tr>
                        <td class="px-3 py-4 whitespace-nowrap text-sm font-bold text-gray-700 border-r bg-gray-50">
                            {{ $dayName }}
                        </td>
                        @foreach($hours as $hourKey => $hourLabel)
                            <td class="px-2 py-4 whitespace-nowrap border-r align-top">
                                <div class="flex flex-col gap-2">
                                    {{-- Botón para seleccionar todo --}}
                                    <button 
                                        wire:click="toggleAll({{ $dayKey }}, '{{ $hourKey }}')"
                                        class="text-xs w-full py-1 rounded bg-blue-50 hover:bg-blue-100 text-blue-600 font-semibold border border-blue-200 transition">
                                        Todos
                                    </button>

                                    {{-- Iteración de los 15 minutos --}}
                                    <div class="grid grid-cols-2 gap-1 mt-1">
                                        @foreach($intervals as $minKey => $minLabel)
                                            <label class="flex flex-col items-center justify-center p-1 rounded border cursor-pointer hover:bg-gray-50 transition 
                                            {{ $selected[$dayKey][$hourKey][$minKey] ? 'bg-green-50 border-green-400' : 'bg-white border-gray-200' }}">
                                                <input 
                                                    type="checkbox" 
                                                    wire:model.live="selected.{{ $dayKey }}.{{ $hourKey }}.{{ $minKey }}" 
                                                    class="hidden"
                                                >
                                                <span class="text-[10px] text-gray-500 font-medium">
                                                    {{ $hourKey }}:{{ $minLabel }}
                                                </span>
                                                <div class="mt-1 w-3 h-3 rounded-full border {{ $selected[$dayKey][$hourKey][$minKey] ? 'bg-green-500 border-green-500' : 'bg-white border-gray-300' }}"></div>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6 flex justify-end">
        <x-wire-button wire:click="save" blue spinner="save" class="px-6 py-2 shadow-md">
            <i class="fa-solid fa-save mr-2"></i> Guardar Horarios
        </x-wire-button>
    </div>
</div>
