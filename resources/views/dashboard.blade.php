<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Dashboard') }}
            </h2>
            <a href="{{ route('projects.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                + Nouveau Projet
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-bold mb-4">Mes Projets</h3>

                    @if ($projects->isEmpty())
                        <p class="text-gray-500 italic">Vous n'êtes membre d'aucun projet pour le moment.</p>
                    @else
                        <div class="space-y-8">
                            @foreach ($projects as $project)
                                @php
                                    $userRole = $project->getUserRole(auth()->user());
                                @endphp
                                <div class="border rounded-lg p-6 bg-gray-50 shadow-sm">
                                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-4">
                                        <div>
                                            <div class="flex items-center space-x-3">
                                                <h4 class="text-xl font-bold text-gray-900">
                                                    <a href="{{ route('projects.show', $project) }}" class="hover:underline text-indigo-600">
                                                        {{ $project->title }}
                                                    </a>
                                                </h4>
                                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium {{ $project->status === 'encours' ? 'bg-green-100 text-green-800' : 'bg-gray-200 text-gray-800' }}">
                                                    {{ ucfirst($project->status) }}
                                                </span>
                                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-100 text-blue-800">
                                                    Votre rôle : {{ Str::headline($userRole) }}
                                                </span>
                                            </div>
                                            <p class="text-gray-600 text-sm mt-1">{{ Str::limit($project->description, 150) }}</p>
                                        </div>
                                        <div class="mt-4 md:mt-0 flex items-center space-x-2">
                                            <a href="{{ route('projects.show', $project) }}" class="px-3 py-1.5 bg-gray-800 text-white text-xs font-semibold rounded hover:bg-gray-700">
                                                Voir détails
                                            </a>

                                            @can('manageMembers', $project)
                                                <a href="{{ route('projects.members.create', $project) }}" class="px-3 py-1.5 bg-indigo-600 text-white text-xs font-semibold rounded hover:bg-indigo-700">
                                                    Ajouter un membre
                                                </a>
                                            @endcan
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <div class="flex justify-between text-sm font-medium text-gray-700 mb-1">
                                            <span>Avancement du projet</span>
                                            <span>{{ $project->avancement }}%</span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-2.5">
                                            <div class="bg-indigo-600 h-2.5 rounded-full" style="width: {{ $project->avancement }}%"></div>
                                        </div>
                                    </div>

                                    <div>
                                        <h5 class="text-sm font-semibold text-gray-700 mb-2">Membres du projet ({{ $project->users->count() }})</h5>
                                        <div class="overflow-x-auto">
                                            <table class="min-w-full divide-y divide-gray-200 bg-white rounded border">
                                                <thead class="bg-gray-100">
                                                    <tr>
                                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nom</th>
                                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Rôle</th>
                                                        @can('manageMembers', $project)
                                                            <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                                                        @endcan
                                                    </tr>
                                                </thead>
                                                <tbody class="divide-y divide-gray-200 text-sm">
                                                    @foreach ($project->users as $member)
                                                        <tr>
                                                            <td class="px-4 py-2 font-medium text-gray-900">{{ $member->name }}</td>
                                                            <td class="px-4 py-2 text-gray-600">{{ $member->email }}</td>
                                                            <td class="px-4 py-2">
                                                                <span class="px-2 py-0.5 rounded text-xs font-semibold
                                                                    {{ $member->pivot->role === 'responsable' ? 'bg-purple-100 text-purple-800' : '' }}
                                                                    {{ $member->pivot->role === 'chercheur' ? 'bg-blue-100 text-blue-800' : '' }}
                                                                    {{ $member->pivot->role === 'etudiant_assistant' ? 'bg-yellow-100 text-yellow-800' : '' }}">
                                                                    {{ Str::headline($member->pivot->role) }}
                                                                </span>
                                                            </td>
                                                            @can('manageMembers', $project)
                                                                <td class="px-4 py-2 text-right">
                                                                    <div class="flex items-center justify-end space-x-2">
                                                                        <form method="POST" action="{{ route('projects.members.update', [$project, $member]) }}" class="flex items-center space-x-1">
                                                                            @csrf
                                                                            @method('PUT')
                                                                            <select name="role" class="text-xs py-1 px-2 border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500">
                                                                                <option value="responsable" {{ $member->pivot->role === 'responsable' ? 'selected' : '' }}>Responsable</option>
                                                                                <option value="chercheur" {{ $member->pivot->role === 'chercheur' ? 'selected' : '' }}>Chercheur</option>
                                                                                <option value="etudiant_assistant" {{ $member->pivot->role === 'etudiant_assistant' ? 'selected' : '' }}>Étudiant Assistant</option>
                                                                            </select>
                                                                            <button type="submit" class="px-2 py-1 bg-gray-600 text-white text-xs font-semibold rounded hover:bg-gray-700">
                                                                                Modifier
                                                                            </button>
                                                                        </form>

                                                                        <form method="POST" action="{{ route('projects.members.destroy', [$project, $member]) }}" onsubmit="return confirm('Êtes-vous sûr de vouloir retirer ce membre du projet ?');">
                                                                            @csrf
                                                                            @method('DELETE')
                                                                            <button type="submit" class="px-2 py-1 bg-red-600 text-white text-xs font-semibold rounded hover:bg-red-700">
                                                                                Supprimer
                                                                            </button>
                                                                        </form>
                                                                    </div>
                                                                </td>
                                                            @endcan
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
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
