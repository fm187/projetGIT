<div class="space-y-6">
    <div>
        <label for="name" class="block text-sm font-medium text-gray-700">Nom</label>
        <input id="name" name="name" type="text" value="{{ old('name', $product->name ?? '') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="category_id" class="block text-sm font-medium text-gray-700">Catégorie</label>
        <select id="category_id" name="category_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            <option value="">Sélectionnez une catégorie</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id ?? '') == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        @error('category_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
        <textarea id="description" name="description" rows="5" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $product->description ?? '') }}</textarea>
        @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="photo" class="block text-sm font-medium text-gray-700">Photo</label>
        <input id="photo" name="photo" type="file" accept="image/*" class="mt-1 block w-full text-sm text-gray-700">
        <p class="mt-1 text-sm text-gray-500">JPG, PNG, GIF ou WebP — 2 Mo maximum.</p>
        @if (! empty($product?->photo))
            <img src="{{ Storage::url($product->photo) }}" alt="Photo actuelle de {{ $product->name }}" class="mt-3 h-24 w-24 rounded object-cover">
        @endif
        @error('photo') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>
    <div class="flex items-center gap-4">
        <button type="submit" class="rounded-md px-4 py-2 font-semibold text-white" style="background-color: #059669; color: #ffffff;">{{ $submitLabel }}</button>
        <a href="{{ route('products.index') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">Annuler</a>
    </div>
</div>
