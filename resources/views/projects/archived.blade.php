<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Projets Archivés') }}
            </h2>
            <a href="{{ route('projects.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded text-xs font-semibold hover:bg-gray-700">
                &larr; Projets Actifs
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                @if ($projects->isEmpty())
                    <p class="text-gray-500 italic">Aucun projet archivé.</p>
                @else
                    <div class="space-y-4">
                        @foreach ($projects as $project)
                            <div class="border rounded-lg p-4 bg-gray-50 flex justify-between items-center">
                                <div>
                                    <h4 class="text-lg font-bold text-gray-700 line-through">{{ $project->title }}</h4>
                                    <p class="text-sm text-gray-500">{{ Str::limit($project->description, 100) }}</p>
                                    <span class="text-xs text-gray-400">Archivé le {{ $project->deleted_at->format('d/m/Y H:i') }}</span>
                                </div>
                                <span class="px-3 py-1 rounded bg-gray-200 text-gray-700 text-xs font-semibold">
                                    Archivé
                                </span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
