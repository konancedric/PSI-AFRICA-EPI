@extends('layouts.sidebar')

@section('content')
<div class="max-w-4xl mx-auto">
    <h1 class="text-2xl font-bold mb-2">Ajouter un nouvel  etudiant</h1>
    <p class="text-gray-500 mb-6 text-sm md:text-base">Entrez les informations de base pour la création d'un etudiant</p>

    <form class="bg-white rounded-lg shadow p-6" method="POST" enctype="multipart/form-data">
    @csrf
        <!-- Personal Information -->
        <div class="mb-8">
            <h2 class="text-lg font-semibold mb-4 border-b pb-2">Personnelles Informations</h2>
            <div class="mb-4">
    <label class="block text-sm font-medium text-gray-700 mb-2">Photo</label>
    <div class="flex items-center space-x-4">
        <div class="h-32 w-32 rounded-full bg-gray-200 flex items-center justify-center overflow-hidden">
            <img id="photoPreview" class="h-full w-full object-cover" style="display: none;" />
            <i id="defaultIcon" class="fas fa-user text-gray-400 text-2xl"></i>
        </div>
        <input type="file" id="photoInput" accept="image/*" class="hidden" />
        <button type="button"
                onclick="document.getElementById('photoInput').click();"
                class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
            Ajouter la Photo
        </button>
    </div>
</div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nom</label>
                    <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500" placeholder="Entrer le nom">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Prénoms</label>
                    <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500" placeholder="Entrer les prénoms">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date de Naissance</label>
                    <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500" placeholder="dd/mm/yyyy">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Genre</label>
                    <select class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Selectionner le genre</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Contact Details -->
        <div class="mb-8">
            <h2 class="text-lg font-semibold mb-4 border-b pb-2">Contacts</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Adresse Email</label>
                    <input type="email" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500" placeholder="Entrer l'adresse mail">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Numero de telephone </label>
                    <input type="tel" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500" placeholder="Entrer le numéro de téléphone">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Domicile</label>
                <textarea class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500" rows="3" placeholder="Entrer le domicile"></textarea>
            </div>
        </div>

        <!-- Academic Information -->
        <div class="mb-8">
            <h2 class="text-lg font-semibold mb-4 border-b pb-2">Informations Academiques </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Matricule etudiant</label>
                    <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500" placeholder="Entrer le matricule">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Filière</label>
                    <select class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Choisir la filière</option>
                        <option value="cs">Computer Science</option>
                        <option value="math">Mathematics</option>
                        <option value="physics">Physics</option>
                        <option value="chemistry">Chemistry</option>
                        <option value="biology">Biology</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">D'enregistrement Date</label>
                    <input type="text" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500" placeholder="dd/mm/yyyy">
                </div>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="flex justify-end space-x-3">
            <button type="button" class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                Annuler
            </button>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md text-sm font-medium hover:bg-blue-700">
                Ajouter l'etudiant
            </button>
        </div>
    </form>
</div>

<script>
     document.getElementById('photoInput').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                const preview = document.getElementById('photoPreview');
                const defaultIcon = document.getElementById('defaultIcon');
                preview.src = event.target.result;
                preview.style.display = 'block';
                defaultIcon.style.display = 'none';
            };
            reader.readAsDataURL(file);
        }
    });
</script>


@endsection
