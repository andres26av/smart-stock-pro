<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Inventario SmartStock</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-6xl mx-auto">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">📦 Inventario de Productos</h1>
            <a href="{{ route('products.create') }}" 
                class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg shadow transition duration-200">
                + Nuevo Producto
            </a>
            <span class="bg-blue-100 text-blue-800 text-sm font-medium px-4 py-2 rounded">
                Total: {{ $products->count() }}
            </span>
        </div>
        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <strong class="font-bold">¡Realizado!</strong>
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif
        <div class="mb-4">
            <input type="text" id="searchInput" placeholder="Buscar por nombre o SKU..." 
                class="w-full p-3 rounded-lg border-gray-300 shadow-sm focus:ring-2 focus:ring-blue-500 outline-none"/>
            <div id="loadingSpinner" class="hidden flex justify-center my-4">
                <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
            </div>
        </div>

        <div class="bg-white shadow-md rounded-lg overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-800 text-white">
                    <tr>
                        <th class="px-6 py-3">Acciones</th>
                        <th class="px-6 py-3">SKU</th>
                        <th class="px-6 py-3">Nombre</th>
                        <th class="px-6 py-3">Precio</th>
                        <th class="px-6 py-3 text-center">Stock</th>
                        <th class="px-6 py-3">Última Actualización</th>
                    </tr>
                </thead>
                <tbody id="tableBody" class="divite-y divide-gray-200">
                    @foreach($products as $product)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4">
                            <a href="{{ route('products.edit', $product) }}" class="text-blue-600 hover:text-blue-900 font-medium">
                                Editar
                            </a>
                            <form action="{{ route('products.destroy', $product) }}" method="POST" 
                                onsubmit="return confirm('¿Estás seguro de eliminar este producto? Esta acción no se puede deshacer.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900 font-medium">
                                    Eliminar
                                </button>
                            </form>
                        </td>
                        <td class="px-6 py-4 font-mono text-sm text-blue-600">{{ $product->sku }}</td>
                        <td class="px-6 py-4 font-semibold text-gray-700">{{ $product->name }}</td>
                        <td class="px-6 py-4">{{ number_format($product->price, 2) }}</td>
                        <td class="px-6 py-4 text-center">
                            <span class="px-3 py-1 rounded-full text-xs {{ $product->stock < 10 ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700'  }}">
                            {{ $product->stock }} unids.
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            {{ $product->updated_at->diffForHumans() }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <script>
        const searchInput = document.getElementById('searchInput');
        const tableBody = document.getElementById('tableBody');
        const loadingSpinner = document.getElementById('loadingSpinner');

        let timeout = null;

        searchInput.addEventListener('keyup', function() {
            clearTimeout(timeout);
            const query = this.value;

            loadingSpinner.classList.remove('hidden');
            tableBody.style.opacity = '0.5';

            timeout = setTimeout( () => {
                fetch(`/?search=${query}`, {
                    headers: { "X-Requested-With": "XMLHttpRequest" }
                })
                .then(response => response.json())
                .then(data => {

                    loadingSpinner.classList.add('hidden');
                    tableBody.style.opacity = '1';

                    tableBody.innerHTML = '';

                    if (data.length === 0) {
                        tableBody.innerHTML = `
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-gray-500 italic">
                                    🔍 No se encontraron productos que coincidan con "${query}"
                                </td>
                            </tr>
                        `;
                    }

                    data.forEach(product => {

                        const editUrl = `/products/${product.id}/edit`;
                        const deleteUrl = `/products/${product.id}`;
                        tableBody.innerHTML += `
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 flex items-center space-x-4">
                                    <a href="${editUrl}" class="text-blue-600 hover:text-blue-900 font-medium">Editar</a>

                                    <form action="${deleteUrl}" method="POST" onsubmit="return confirm('¿Seguro?');">
                                        <input type="hidden" name="_token" value="${document.querySelector('meta[name="csrf-token"]').content}">
                                        <input type="hidden" name="_method" value="DELETE">
                                        <button type="submit" class="text-red-600 hover:text-red-900 font-medium">
                                            Eliminar
                                        </button>
                                    </form>
                                </td>
                                <td class="px-6 py-4 font-mono text-sm text-blue-600">${product.sku}</td>
                                <td class="px-6 py-4 font-semibold text-gray-700">${product.name}</td>
                                <td class="px-6 py-4">${parseFloat(product.price).toFixed(2)}</td>
                                <td class="px-6 py-4 text-center">
                                    <span class="px-3 py-1 rounded-full text-xs ${product.stock < 10 ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700'}">
                                    ${product.stock} unids.
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">
                                    Recién actualizado
                                </td>
                            </tr>
                        `;
                    })
                })
                .catch(error => {
                    loadingSpinner.classList.add('hidden');
                    tableBody.style.opacity = '1';
                    console.error("Error en la búsqueda:", error)
                })
            }, 300);
        });
    </script>
</body>
</html>