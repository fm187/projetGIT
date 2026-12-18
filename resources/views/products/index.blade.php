<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Produits</h2>
            <div class="flex items-center gap-3">
                <a href="{{ route('products.export') }}" class="rounded-md border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">Exporter CSV</a>
                <a href="{{ route('products.create') }}" class="rounded-md px-4 py-2 text-sm font-semibold text-white" style="background-color: #059669; color: #ffffff;">Nouveau produit</a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 rounded-md bg-green-100 p-4 text-green-800">{{ session('success') }}</div>
            @endif

            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="overflow-x-auto p-6">
                    @if ($products->isEmpty())
                        <p class="text-gray-600">Aucun produit. Créez une catégorie, puis ajoutez votre premier produit.</p>
                    @else
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                <tr><th class="px-4 py-3">Photo</th><th class="px-4 py-3">Produit</th><th class="px-4 py-3">Catégorie</th><th class="px-4 py-3">Description</th><th class="px-4 py-3 text-right">Actions</th></tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 text-sm text-gray-700">
                                @foreach ($products as $product)
                                    <tr>
                                        <td class="px-4 py-3">
                                            @if ($product->photo)
                                                <img src="{{ Storage::url($product->photo) }}" alt="{{ $product->name }}" class="h-12 w-12 rounded object-cover">
                                            @else
                                                <span class="text-gray-400">Aucune</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 font-medium">{{ $product->name }}</td>
                                        <td class="px-4 py-3">{{ $product->category->name }}</td>
                                        <td class="max-w-xs truncate px-4 py-3">{{ $product->description ?: '—' }}</td>
                                        <td class="px-4 py-3 text-right whitespace-nowrap">
                                            <a class="font-medium text-indigo-600 hover:text-indigo-900" href="{{ route('products.edit', $product) }}">Modifier</a>
                                            <form class="inline" action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Supprimer ce produit ?');">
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
