<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Ajouter un membre au projet : {{ $project->title }}
            </h2>
            <a href="{{ route('projects.show', $project) }}" class="px-4 py-2 bg-gray-600 text-white rounded text-xs font-semibold hover:bg-gray-700">
                &larr; Annuler
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                @if ($errors->any())
                    <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                        <strong class="font-bold">Erreur(s) :</strong>
                        <ul class="mt-2 list-disc list-inside text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('projects.members.store', $project) }}" class="space-y-6">
                    @csrf

                    <div>
                        <x-input-label for="user_id" :value="__('Utilisateur')" />
                        @if ($availableUsers->isEmpty())
                            <p class="text-sm text-gray-500 italic mt-1">Tous les utilisateurs enregistrés font déjà partie de ce projet.</p>
                        @else
                            <select id="user_id" name="user_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                <option value="">-- Sélectionner un utilisateur --</option>
                                @foreach ($availableUsers as $availableUser)
                                    <option value="{{ $availableUser->id }}" {{ old('user_id') == $availableUser->id ? 'selected' : '' }}>
                                        {{ $availableUser->name }} ({{ $availableUser->email }})
                                    </option>
                                @endforeach
                            </select>
                        @endif
                        <x-input-error :messages="$errors->get('user_id')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="role" :value="__('Rôle dans le projet')" />
                        <select id="role" name="role" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                            <option value="">-- Sélectionner un rôle --</option>
                            <option value="responsable" {{ old('role') === 'responsable' ? 'selected' : '' }}>Responsable</option>
                            <option value="chercheur" {{ old('role') === 'chercheur' ? 'selected' : '' }}>Chercheur</option>
                            <option value="etudiant_assistant" {{ old('role') === 'etudiant_assistant' ? 'selected' : '' }}>Étudiant Assistant</option>
                        </select>
                        <x-input-error :messages="$errors->get('role')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-end space-x-3 pt-4 border-t">
                        <a href="{{ route('projects.show', $project) }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded text-sm font-semibold hover:bg-gray-300">
                            Annuler
                        </a>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded text-sm font-semibold hover:bg-indigo-700" {{ $availableUsers->isEmpty() ? 'disabled' : '' }}>
                            Ajouter le membre
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
