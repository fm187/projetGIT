<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Gestion du catalogue
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <p class="mb-6">Gérez les catégories et les produits de votre catalogue.</p>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <a class="rounded-lg bg-indigo-600 px-5 py-4 font-semibold text-white transition hover:bg-indigo-700" href="{{ route('categories.index') }}">
                            Gérer les catégories
                        </a>
                        <a class="rounded-lg bg-emerald-600 px-5 py-4 font-semibold text-white transition hover:bg-emerald-700" href="{{ route('products.index') }}">
                            Gérer les produits
                        </a>
                    </div>
                    <div class="mt-4 flex flex-wrap gap-3">
                        <a class="rounded-md border border-indigo-600 px-4 py-2 text-sm font-semibold text-indigo-700 hover:bg-indigo-50" href="{{ route('categories.create') }}">Créer une catégorie</a>
                        <a class="rounded-md border border-emerald-600 px-4 py-2 text-sm font-semibold text-emerald-700 hover:bg-emerald-50" href="{{ route('products.create') }}">Créer un produit</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
