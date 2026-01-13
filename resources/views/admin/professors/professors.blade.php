@extends('layouts.app')
@section('content')
    <!-- Header -->
    <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
        <div class="min-w-0 flex-1">
            <h1 class="text-2xl md:text-3xl font-bold text-gray-900 truncate">Gestion des proffesseurs</h1>
            <p class="text-gray-500 text-sm md:text-base">Gerer les proffesseurs et leurs informations</p>
        </div>
        <button
            class="flex items-center justify-center rounded-lg h-10 px-4 md:px-5 bg-primary text-white text-sm font-bold leading-normal tracking-[0.015em] shadow-sm hover:bg-primary/90 transition-colors whitespace-nowrap">
            <span class="material-symbols-outlined mr-2">add</span>
            <span class="hidden sm:inline">Ajouter un proffesseur </span>
            <span class="sm:hidden">Add</span>
        </button>
    </div>

    <!-- Search Bar -->
    <div class="mb-6 w-full max-w-full">
        <label class="flex flex-col min-w-40 h-12 w-full">
            <div class="flex w-full flex-1 items-stretch rounded-lg h-full">
                <div
                    class="text-gray-500 flex bg-white items-center justify-center pl-4 rounded-l-lg border border-gray-200 border-r-0">
                    <span class="material-symbols-outlined">search</span>
                </div>
                <input
                    class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-r-lg text-gray-900 focus:outline-none focus:ring-2 focus:ring-primary/50 border border-gray-200 bg-white h-full placeholder:text-gray-500 px-4 text-base font-normal leading-normal"
                    placeholder="Rechercher des  professeurs..." value="" />
            </div>
        </label>
    </div>
    <!-- Professors Table Container with Horizontal Scroll -->
    <div class="overflow-x-auto bg-white rounded-xl shadow-md">
        <div class="min-w-[800px]"> <!-- Minimum width for table -->
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th
                            class="px-4 py-3 md:px-6 md:py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Matricule</th>
                        <th
                            class="px-4 py-3 md:px-6 md:py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Nom Complet</th>
                        <th
                            class="px-4 py-3 md:px-6 md:py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Department</th>
                        <th
                            class="px-4 py-3 md:px-6 md:py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Email</th>
                        <th
                            class="px-4 py-3 md:px-6 md:py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Numero</th>
                        <th
                            class="px-4 py-3 md:px-6 md:py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <!-- Table rows remain the same -->
                    <tr>
                        <td class="px-4 py-3 md:px-6 md:py-4 whitespace-nowrap text-sm text-gray-500">
                            #12345</td>
                        <td
                            class="px-4 py-3 md:px-6 md:py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            Dr. John Doe</td>
                        <td class="px-4 py-3 md:px-6 md:py-4 whitespace-nowrap text-sm text-gray-500">
                            Computer Science</td>
                        <td
                            class="px-4 py-3 md:px-6 md:py-4 whitespace-nowrap text-sm text-gray-500 truncate max-w-[150px]">
                            john.doe@university.edu</td>
                        <td class="px-4 py-3 md:px-6 md:py-4 whitespace-nowrap text-sm text-gray-500">
                            +1 234 567 890</td>
                        <td class="px-4 py-3 md:px-6 md:py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex items-center gap-2 md:gap-4">
                                <button class="text-primary hover:text-primary/80" title="Edit">
                                    <span class="material-symbols-outlined text-base">edit</span>
                                </button>
                                <button class="text-red-500 hover:text-red-400" title="Delete">
                                    <span class="material-symbols-outlined text-base">delete</span>
                                </button>
                                <button class="text-gray-500 hover:text-gray-400" title="View">
                                    <span class="material-symbols-outlined text-base">visibility</span>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="px-4 py-3 md:px-6 md:py-4 whitespace-nowrap text-sm text-gray-500">
                            #12345</td>
                        <td
                            class="px-4 py-3 md:px-6 md:py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            Dr. John Doe</td>
                        <td class="px-4 py-3 md:px-6 md:py-4 whitespace-nowrap text-sm text-gray-500">
                            Computer Science</td>
                        <td
                            class="px-4 py-3 md:px-6 md:py-4 whitespace-nowrap text-sm text-gray-500 truncate max-w-[150px]">
                            john.doe@university.edu</td>
                        <td class="px-4 py-3 md:px-6 md:py-4 whitespace-nowrap text-sm text-gray-500">
                            +1 234 567 890</td>
                        <td class="px-4 py-3 md:px-6 md:py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex items-center gap-2 md:gap-4">
                                <button class="text-primary hover:text-primary/80" title="Edit">
                                    <span class="material-symbols-outlined text-base">edit</span>
                                </button>
                                <button class="text-red-500 hover:text-red-400" title="Delete">
                                    <span class="material-symbols-outlined text-base">delete</span>
                                </button>
                                <button class="text-gray-500 hover:text-gray-400" title="View">
                                    <span class="material-symbols-outlined text-base">visibility</span>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="px-4 py-3 md:px-6 md:py-4 whitespace-nowrap text-sm text-gray-500">
                            #12345</td>
                        <td
                            class="px-4 py-3 md:px-6 md:py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            Dr. John Doe</td>
                        <td class="px-4 py-3 md:px-6 md:py-4 whitespace-nowrap text-sm text-gray-500">
                            Computer Science</td>
                        <td
                            class="px-4 py-3 md:px-6 md:py-4 whitespace-nowrap text-sm text-gray-500 truncate max-w-[150px]">
                            john.doe@university.edu</td>
                        <td class="px-4 py-3 md:px-6 md:py-4 whitespace-nowrap text-sm text-gray-500">
                            +1 234 567 890</td>
                        <td class="px-4 py-3 md:px-6 md:py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex items-center gap-2 md:gap-4">
                                <button class="text-primary hover:text-primary/80" title="Edit">
                                    <span class="material-symbols-outlined text-base">edit</span>
                                </button>
                                <button class="text-red-500 hover:text-red-400" title="Delete">
                                    <span class="material-symbols-outlined text-base">delete</span>
                                </button>
                                <button class="text-gray-500 hover:text-gray-400" title="View">
                                    <span class="material-symbols-outlined text-base">visibility</span>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="px-4 py-3 md:px-6 md:py-4 whitespace-nowrap text-sm text-gray-500">
                            #12345</td>
                        <td
                            class="px-4 py-3 md:px-6 md:py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                            Dr. John Doe</td>
                        <td class="px-4 py-3 md:px-6 md:py-4 whitespace-nowrap text-sm text-gray-500">
                            Computer Science</td>
                        <td
                            class="px-4 py-3 md:px-6 md:py-4 whitespace-nowrap text-sm text-gray-500 truncate max-w-[150px]">
                            john.doe@university.edu</td>
                        <td class="px-4 py-3 md:px-6 md:py-4 whitespace-nowrap text-sm text-gray-500">
                            +1 234 567 890</td>
                        <td class="px-4 py-3 md:px-6 md:py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex items-center gap-2 md:gap-4">
                                <button class="text-primary hover:text-primary/80" title="Edit">
                                    <span class="material-symbols-outlined text-base">edit</span>
                                </button>
                                <button class="text-red-500 hover:text-red-400" title="Delete">
                                    <span class="material-symbols-outlined text-base">delete</span>
                                </button>
                                <button class="text-gray-500 hover:text-gray-400" title="View">
                                    <span class="material-symbols-outlined text-base">visibility</span>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <!-- Repeat for other rows... -->
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="flex flex-col sm:flex-row items-center justify-between mt-6 gap-4">
        <span class="text-sm text-gray-600">Showing 1 to 5 of 50 results</span>
        <div class="flex items-center gap-2">
            <div class="flex items-center justify-center">
                <a class="flex size-10 items-center justify-center text-gray-500 hover:text-primary"
                    href="#">
                    <span class="material-symbols-outlined">chevron_left</span>
                </a>
                <a class="text-sm font-bold flex size-10 items-center justify-center text-white bg-primary rounded-full"
                    href="#">1</a>
                <a class="text-sm font-normal flex size-10 items-center justify-center text-[#111418] rounded-full hover:bg-gray-200"
                    href="#">2</a>
                <a class="text-sm font-normal flex size-10 items-center justify-center text-[#111418] rounded-full hover:bg-gray-200"
                    href="#">3</a>
                <span
                    class="text-sm font-normal flex size-10 items-center justify-center text-[#111418] rounded-full">...</span>
                <a class="text-sm font-normal flex size-10 items-center justify-center text-[#111418] rounded-full hover:bg-gray-200"
                    href="#">10</a>
                <a class="flex size-10 items-center justify-center text-gray-500 hover:text-primary"
                    href="#">
                    <span class="material-symbols-outlined">chevron_right</span>
                </a>
            </div>
            <!-- Pagination buttons remain the same -->
        </div>
    </div>
@endsection
