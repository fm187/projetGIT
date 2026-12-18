<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Catégories</h2>
            <div class="flex items-center gap-3">
                <a href="{{ route('categories.export') }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">Exporter CSV</a>
                <a href="{{ route('categories.create') }}" class="rounded-md px-4 py-2 text-sm font-semibold text-white" style="background-color: #4f46e5; color: #ffffff;">Nouvelle catégorie</a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 rounded-md bg-green-100 p-4 text-green-800">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-4 rounded-md bg-red-100 p-4 text-red-800">{{ session('error') }}</div>
            @endif

            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="overflow-x-auto p-6">
                    @if ($categories->isEmpty())
                        <p class="text-gray-600">Aucune catégorie. Créez-en une pour pouvoir ajouter un produit.</p>
                    @else
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                <tr><th class="px-4 py-3">Nom</th><th class="px-4 py-3">Description</th><th class="px-4 py-3">Produits</th><th class="px-4 py-3 text-right">Actions</th></tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 text-sm text-gray-700">
                                @foreach ($categories as $category)
                                    <tr>
                                        <td class="px-4 py-3 font-medium">{{ $category->name }}</td>
                                        <td class="px-4 py-3">{{ $category->description ?: '—' }}</td>
                                        <td class="px-4 py-3">{{ $category->products_count }}</td>
                                        <td class="px-4 py-3 text-right whitespace-nowrap">
                                            <a class="font-medium text-indigo-600 hover:text-indigo-900" href="{{ route('categories.edit', $category) }}">Modifier</a>
                                            <form class="inline" action="{{ route('categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Supprimer cette catégorie ?');">
                                                @csrf @method('DELETE')
                                                <button class="ml-3 font-medium text-red-600 hover:text-red-900" type="submit">Supprimer</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
