<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                    {{ __('Tableau de Bord') }} — Grimoire Lab
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Bienvenue, <span class="font-semibold text-indigo-600">{{ Auth::user()->name }}</span> 👋 — Suivi centralisé des projets de recherche
                </p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('projects.archived') }}" class="inline-flex items-center px-4 py-2 bg-gray-600 border border-transparent rounded-lg font-medium text-xs text-white uppercase tracking-wider hover:bg-gray-700 shadow-sm transition duration-150">
                    <svg class="w-4 h-4 me-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 012-2h10a2 2 0 012 2m-14 0v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                    </svg>
                    Projets Archivés
                </a>
                <a href="{{ route('projects.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-wider hover:bg-indigo-700 active:bg-indigo-800 shadow-md transition duration-150">
                    <svg class="w-4 h-4 me-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Nouveau Projet
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            @if (session('success'))
                <div class="bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-r-lg shadow-sm flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <svg class="w-5 h-5 text-emerald-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                        <span class="text-sm font-medium text-emerald-800">{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div class="bg-rose-50 border-l-4 border-rose-500 p-4 rounded-r-lg shadow-sm flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <svg class="w-5 h-5 text-rose-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        <span class="text-sm font-medium text-rose-800">{{ session('error') }}</span>
                    </div>
                </div>
            @endif

            <!-- Cards Statistiques -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center justify-between hover:shadow-md transition">
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Mes Projets Actifs</p>
                        <h3 class="text-3xl font-extrabold text-gray-900 mt-1">{{ $projects->count() }}</h3>
                    </div>
                    <div class="p-3 bg-indigo-50 text-indigo-600 rounded-xl">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center justify-between hover:shadow-md transition">
                    <div>
                        <p class="text-xs font-semibold text-purple-600 uppercase tracking-wider">Rôle Responsable</p>
                        <h3 class="text-3xl font-extrabold text-purple-900 mt-1">{{ $responsableCount }}</h3>
                    </div>
                    <div class="p-3 bg-purple-50 text-purple-600 rounded-xl">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center justify-between hover:shadow-md transition">
                    <div>
                        <p class="text-xs font-semibold text-blue-600 uppercase tracking-wider">Rôle Chercheur</p>
                        <h3 class="text-3xl font-extrabold text-blue-900 mt-1">{{ $chercheurCount }}</h3>
                    </div>
                    <div class="p-3 bg-blue-50 text-blue-600 rounded-xl">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                        </svg>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex items-center justify-between hover:shadow-md transition">
                    <div>
                        <p class="text-xs font-semibold text-amber-600 uppercase tracking-wider">Avancement Moyen</p>
                        <h3 class="text-3xl font-extrabold text-amber-900 mt-1">{{ $avgProgress }}%</h3>
                    </div>
                    <div class="p-3 bg-amber-50 text-amber-600 rounded-xl">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Section Projets -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-xl border border-gray-100">
                <div class="p-6 border-b border-gray-100 flex justify-between items-center bg-gray-50/50">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Projets de Recherche Affectés</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Liste des projets auxquels vous participez activement</p>
                    </div>
                    <span class="text-xs font-semibold px-3 py-1 bg-indigo-50 text-indigo-700 rounded-full">
                        {{ $projects->count() }} Projet(s)
                    </span>
                </div>

                <div class="p-6">
                    @if ($projects->isEmpty())
                        <div class="text-center py-12">
                            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-indigo-50 text-indigo-600 mb-4">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z" />
                                </svg>
                            </div>
                            <h4 class="text-lg font-bold text-gray-800">Aucun projet trouvé</h4>
                            <p class="text-sm text-gray-500 mt-1 max-w-sm mx-auto">Vous n'êtes membre d'aucun projet pour le moment. Vous pouvez créer un nouveau projet dès maintenant.</p>
                            <div class="mt-6">
                                <a href="{{ route('projects.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm font-semibold hover:bg-indigo-700 transition">
                                    + Créer un projet
                                </a>
                            </div>
                        </div>
                    @else
                        <div class="grid grid-cols-1 gap-6">
                            @foreach ($projects as $project)
                                @php
                                    $userRole = $project->getUserRole(auth()->user());
                                @endphp
                                <div class="border border-gray-200 rounded-xl p-6 bg-white shadow-sm hover:shadow-md transition-all duration-200">
                                    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4 mb-4 pb-4 border-b border-gray-100">
                                        <div>
                                            <div class="flex flex-wrap items-center gap-2">
                                                <h4 class="text-xl font-bold text-gray-900">
                                                    <a href="{{ route('projects.show', $project) }}" class="hover:text-indigo-600 transition">
                                                        {{ $project->title }}
                                                    </a>
                                                </h4>
                                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $project->status === 'encours' ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : 'bg-gray-100 text-gray-800' }}">
                                                    {{ ucfirst($project->status) }}
                                                </span>
                                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold uppercase tracking-wider
                                                    {{ $userRole === 'responsable' ? 'bg-purple-100 text-purple-800 border border-purple-200' : '' }}
                                                    {{ $userRole === 'chercheur' ? 'bg-blue-100 text-blue-800 border border-blue-200' : '' }}
                                                    {{ $userRole === 'etudiant_assistant' ? 'bg-amber-100 text-amber-800 border border-amber-200' : '' }}">
                                                    Rôle : {{ Str::headline($userRole) }}
                                                </span>
                                            </div>
                                            <p class="text-gray-600 text-sm mt-2 line-clamp-2 leading-relaxed">{{ $project->description }}</p>
                                        </div>

                                        <div class="flex items-center space-x-2 shrink-0">
                                            <a href="{{ route('projects.show', $project) }}" class="inline-flex items-center px-3.5 py-2 bg-gray-900 text-white text-xs font-semibold rounded-lg hover:bg-gray-800 transition">
                                                Voir la fiche
                                                <svg class="w-3.5 h-3.5 ms-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                                </svg>
                                            </a>

                                            @can('update', $project)
                                                <a href="{{ route('projects.edit', $project) }}" class="inline-flex items-center px-3.5 py-2 bg-amber-600 text-white text-xs font-semibold rounded-lg hover:bg-amber-700 transition">
                                                    Modifier
                                                </a>
                                            @endcan

                                            @can('manageMembers', $project)
                                                <a href="{{ route('projects.members.create', $project) }}" class="inline-flex items-center px-3.5 py-2 bg-indigo-600 text-white text-xs font-semibold rounded-lg hover:bg-indigo-700 transition">
                                                    + Membre
                                                </a>
                                            @endcan
                                        </div>
                                    </div>

                                    <!-- Barre d'avancement -->
                                    <div class="mb-5 bg-gray-50 p-4 rounded-xl border border-gray-100">
                                        <div class="flex justify-between items-center text-sm font-semibold text-gray-700 mb-2">
                                            <span>Progression de la recherche</span>
                                            <span class="text-indigo-600 font-bold text-base">{{ $project->avancement }}%</span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-3 overflow-hidden">
                                            <div class="bg-gradient-to-r from-indigo-500 via-purple-500 to-indigo-600 h-3 rounded-full transition-all duration-500 shadow-sm" style="width: {{ $project->avancement }}%"></div>
                                        </div>
                                    </div>

                                    <!-- Membres de l'équipe -->
                                    <div>
                                        <div class="flex items-center justify-between mb-3">
                                            <h5 class="text-xs font-bold text-gray-500 uppercase tracking-wider">
                                                Équipe Projet ({{ $project->users->count() }} membres)
                                            </h5>
                                        </div>
                                        <div class="flex flex-wrap gap-2">
                                            @foreach ($project->users as $member)
                                                <div class="inline-flex items-center space-x-2 px-3 py-1.5 bg-gray-50 border border-gray-200 rounded-lg text-xs">
                                                    <span class="font-semibold text-gray-800">{{ $member->name }}</span>
                                                    <span class="px-1.5 py-0.5 rounded text-[10px] font-bold uppercase
                                                        {{ $member->pivot->role === 'responsable' ? 'bg-purple-100 text-purple-700' : '' }}
                                                        {{ $member->pivot->role === 'chercheur' ? 'bg-blue-100 text-blue-700' : '' }}
                                                        {{ $member->pivot->role === 'etudiant_assistant' ? 'bg-amber-100 text-amber-700' : '' }}">
                                                        {{ Str::headline($member->pivot->role) }}
                                                    </span>
                                                </div>
                                            @endforeach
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
