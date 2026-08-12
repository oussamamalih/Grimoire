<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Projet : {{ $project->title }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('projects.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded text-xs font-semibold hover:bg-gray-700">
                    &larr; Retour aux projets
                </a>

                @can('update', $project)
                    <a href="{{ route('projects.edit', $project) }}" class="px-4 py-2 bg-amber-600 text-white rounded text-xs font-semibold hover:bg-amber-700">
                        Modifier le projet
                    </a>
                @endcan

                @can('manageMembers', $project)
                    <a href="{{ route('projects.members.create', $project) }}" class="px-4 py-2 bg-indigo-600 text-white rounded text-xs font-semibold hover:bg-indigo-700">
                        + Ajouter un membre
                    </a>
                @endcan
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

            @if (session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Informations du Projet -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h3 class="text-2xl font-bold text-gray-900">{{ $project->title }}</h3>
                        <p class="text-gray-500 text-sm mt-1">Créé le {{ $project->created_at->format('d/m/Y') }}</p>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $project->status === 'encours' ? 'bg-green-100 text-green-800' : 'bg-gray-200 text-gray-800' }}">
                        Statut : {{ ucfirst($project->status) }}
                    </span>
                </div>

                <p class="text-gray-700 mb-6 whitespace-pre-line">{{ $project->description }}</p>

                <div class="mb-4">
                    <div class="flex justify-between text-sm font-medium text-gray-700 mb-1">
                        <span>Avancement du projet</span>
                        <span class="font-bold text-indigo-600">{{ $project->avancement }}%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-3">
                        <div class="bg-indigo-600 h-3 rounded-full transition-all duration-300" style="width: {{ $project->avancement }}%"></div>
                    </div>
                </div>

                @can('updateProgress', $project)
                    <div class="mt-6 pt-4 border-t border-gray-100 bg-gray-50 p-4 rounded-lg">
                        <h4 class="text-sm font-semibold text-gray-800 mb-2">Mettre à jour l'avancement (Chercheurs / Responsables)</h4>
                        <form method="POST" action="{{ route('projects.update-progress', $project) }}" class="flex items-center space-x-4">
                            @csrf
                            @method('PATCH')
                            <div class="flex-1 max-w-xs">
                                <input type="number" name="avancement" min="0" max="100" value="{{ old('avancement', $project->avancement) }}" class="w-full text-sm border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                            </div>
                            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded text-xs font-semibold hover:bg-indigo-700">
                                Enregistrer l'avancement
                            </button>
                        </form>
                    </div>
                @endcan
            </div>

            <!-- Liste des Membres -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex justify-between items-center mb-4">
                    <h4 class="text-lg font-bold text-gray-900">Membres du projet ({{ $project->users->count() }})</h4>

                    @can('manageMembers', $project)
                        <a href="{{ route('projects.members.create', $project) }}" class="inline-flex items-center px-3 py-1.5 bg-indigo-600 text-white text-xs font-semibold rounded hover:bg-indigo-700">
                            Ajouter un membre
                        </a>
                    @endcan
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 bg-white border">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nom</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Rôle</th>
                                @can('manageMembers', $project)
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                @endcan
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 text-sm">
                            @foreach ($project->users as $member)
                                <tr>
                                    <td class="px-6 py-4 font-medium text-gray-900">{{ $member->name }}</td>
                                    <td class="px-6 py-4 text-gray-600">{{ $member->email }}</td>
                                    <td class="px-6 py-4">
                                        <span class="px-2.5 py-1 rounded text-xs font-semibold
                                            {{ $member->pivot->role === 'responsable' ? 'bg-purple-100 text-purple-800' : '' }}
                                            {{ $member->pivot->role === 'chercheur' ? 'bg-blue-100 text-blue-800' : '' }}
                                            {{ $member->pivot->role === 'etudiant_assistant' ? 'bg-yellow-100 text-yellow-800' : '' }}">
                                            {{ Str::headline($member->pivot->role) }}
                                        </span>
                                    </td>
                                    @can('manageMembers', $project)
                                        <td class="px-6 py-4 text-right">
                                            <div class="flex items-center justify-end space-x-3">
                                                <form method="POST" action="{{ route('projects.members.update', [$project, $member]) }}" class="flex items-center space-x-2">
                                                    @csrf
                                                    @method('PUT')

                                                    <select name="role" class="text-xs py-1 px-2 border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500">
                                                        <option value="responsable" {{ $member->pivot->role === 'responsable' ? 'selected' : '' }}>Responsable</option>
                                                        <option value="chercheur" {{ $member->pivot->role === 'chercheur' ? 'selected' : '' }}>Chercheur</option>
                                                        <option value="etudiant_assistant" {{ $member->pivot->role === 'etudiant_assistant' ? 'selected' : '' }}>Étudiant Assistant</option>
                                                    </select>

                                                    <button type="submit" class="px-3 py-1 bg-gray-700 text-white text-xs font-semibold rounded hover:bg-gray-800">
                                                        Modifier
                                                    </button>
                                                </form>

                                                <form method="POST" action="{{ route('projects.members.destroy', [$project, $member]) }}" onsubmit="return confirm('Voulez-vous vraiment retirer ce membre du projet ?');">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="px-3 py-1 bg-red-600 text-white text-xs font-semibold rounded hover:bg-red-700">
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

            @can('close', $project)
                <div class="bg-gray-50 border border-gray-200 rounded-lg p-6 flex justify-between items-center">
                    <div>
                        <h4 class="text-md font-bold text-gray-800">Clôturer ce projet</h4>
                        <p class="text-xs text-gray-600">La clôture déclenche la génération asynchrone du rapport de synthèse et l'archivage du projet.</p>
                    </div>
                    <form method="POST" action="{{ route('projects.close', $project) }}" onsubmit="return confirm('Êtes-vous sûr de vouloir clôturer ce projet et générer le rapport de synthèse ?');">
                        @csrf
                        <button type="submit" class="px-4 py-2 bg-purple-600 text-white text-xs font-semibold rounded hover:bg-purple-700">
                            Clôturer & Générer Rapport
                        </button>
                    </form>
                </div>
            @endcan

            @can('delete', $project)
                <div class="bg-red-50 border border-red-200 rounded-lg p-6 flex justify-between items-center">
                    <div>
                        <h4 class="text-md font-bold text-red-800">Archiver ce projet</h4>
                        <p class="text-xs text-red-600">Le projet sera placé dans la corbeille d'archivage (SoftDeletes).</p>
                    </div>
                    <form method="POST" action="{{ route('projects.destroy', $project) }}" onsubmit="return confirm('Êtes-vous sûr de vouloir archiver ce projet ?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 bg-red-600 text-white text-xs font-semibold rounded hover:bg-red-700">
                            Archiver le projet
                        </button>
                    </form>
                </div>
            @endcan

        </div>
    </div>
</x-app-layout>
