<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Producto</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow-md">
        <h1 class="text-2xl font-bold mb-6">📦 Actualizar Producto</h1>

        <form action="{{ route('products.update', $product) }}" method="POST">
            @csrf
            @method('PUT') <div class="grid grid-cols-1 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nombre</label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}" 
                           class="w-full p-2 border rounded @error('name') border-red-500 @enderror">
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">SKU (Código único)</label>
                    <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" 
                           class="w-full p-2 border rounded @error('sku') border-red-500 @enderror">
                    @error('sku') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="flex gap-4">
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700">Precio (S/)</label>
                        <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" class="w-full p-2 border rounded">
                    </div>
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700">Stock</label>
                        <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" class="w-full p-2 border rounded">
                    </div>
                </div>
                
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded mt-4">
                    Actualizar Cambios
                </button>
            </div>
        </form>
    </div>
</body>
</html>