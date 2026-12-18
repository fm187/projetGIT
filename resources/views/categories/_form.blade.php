<div class="space-y-6">
    <div>
        <label for="name" class="block text-sm font-medium text-gray-700">Nom</label>
        <input id="name" name="name" type="text" value="{{ old('name', $category->name ?? '') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
        <textarea id="description" name="description" rows="5" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $category->description ?? '') }}</textarea>
        @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
    <div class="flex items-center gap-4">
        <button type="submit" class="rounded-md px-4 py-2 font-semibold text-white" style="background-color: #4f46e5; color: #ffffff;">{{ $submitLabel }}</button>
        <a href="{{ route('categories.index') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">Annuler</a>
    </div>
</div>
