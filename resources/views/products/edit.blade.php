<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Modifier le produit</h2></x-slot>
    <div class="py-12"><div class="mx-auto max-w-3xl sm:px-6 lg:px-8"><div class="bg-white p-6 shadow-sm sm:rounded-lg">
        <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">@csrf @method('PUT') @include('products._form', ['submitLabel' => 'Enregistrer'])</form>
    </div></div></div>
</x-app-layout>
