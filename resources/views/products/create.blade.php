<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Nouveau produit</h2></x-slot>
    <div class="py-12"><div class="mx-auto max-w-3xl sm:px-6 lg:px-8"><div class="bg-white p-6 shadow-sm sm:rounded-lg">
        @if ($categories->isEmpty())
            <p class="text-gray-700">Créez d’abord une <a href="{{ route('categories.create') }}" class="font-medium text-indigo-600 hover:underline">catégorie</a>.</p>
        @else
            <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">@csrf @include('products._form', ['submitLabel' => 'Créer le produit'])</form>
        @endif
    </div></div></div>
</x-app-layout>
