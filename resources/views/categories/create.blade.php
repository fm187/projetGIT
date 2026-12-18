<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800 leading-tight">Nouvelle catégorie</h2></x-slot>
    <div class="py-12"><div class="mx-auto max-w-3xl sm:px-6 lg:px-8"><div class="bg-white p-6 shadow-sm sm:rounded-lg">
        <form action="{{ route('categories.store') }}" method="POST">@csrf @include('categories._form', ['submitLabel' => 'Créer la catégorie'])</form>
    </div></div></div>
</x-app-layout>
