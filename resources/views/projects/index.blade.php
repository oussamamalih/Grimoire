<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Liste des Projets') }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('projects.archived') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                    Projets Archivés
                </a>
                <a href="{{ route('projects.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                    + Nouveau Projet
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if ($projects->isEmpty())
                        <p class="text-gray-500 italic">Aucun projet trouvé.</p>
                    @else
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            @foreach ($projects as $project)
                                <div class="border rounded-lg p-5 bg-white shadow-sm flex flex-col justify-between">
                                    <div>
                                        <div class="flex justify-between items-start mb-2">
                                            <h3 class="text-lg font-bold text-gray-900">
                                                <a href="{{ route('projects.show', $project) }}" class="hover:underline text-indigo-600">
                                                    {{ $project->title }}
                                                </a>
                                            </h3>
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $project->status === 'encours' ? 'bg-green-100 text-green-800' : 'bg-gray-200 text-gray-800' }}">
                                                {{ ucfirst($project->status) }}
                                            </span>
                                        </div>
                                        <p class="text-gray-600 text-sm mb-4">{{ Str::limit($project->description, 120) }}</p>
                                    </div>

                                    <div>
                                        <div class="mb-4">
                                            <div class="flex justify-between text-xs text-gray-600 mb-1">
                                                <span>Avancement</span>
                                                <span>{{ $project->avancement }}%</span>
                                            </div>
                                            <div class="w-full bg-gray-200 rounded-full h-2">
                                                <div class="bg-indigo-600 h-2 rounded-full" style="width: {{ $project->avancement }}%"></div>
                                            </div>
                                        </div>

                                        <div class="flex justify-between items-center border-t pt-3 text-xs text-gray-500">
                                            <span>Membres : {{ $project->users->count() }}</span>
                                            <a href="{{ route('projects.show', $project) }}" class="text-indigo-600 font-semibold hover:underline">
                                                Consulter &rarr;
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
