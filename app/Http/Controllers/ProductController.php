<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{


    public function CreateProduct()
    {
        return view('lista');
    }

    public function storeProduct(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'description' => 'nullable|string',
            'category' => 'nullable|string',
            'stock' => 'required|integer',

        ]);

        Product::create($data);
        return redirect()->route('product.lista')
            ->with('success', 'Product created successfully');
    }

    public function showProducts(Request $request)
    {
        $q   = $request->query('q');
        $cat = $request->query('cat');
        $min = $request->query('min');
        $max = $request->query('max');

        $query = Product::query();

        if ($q)   $query->where('name', 'like', "%{$q}%");
        if ($cat) $query->where('category', $cat);
        if ($min !== null && $min !== '') $query->where('price', '>=', $min);
        if ($max !== null && $max !== '') $query->where('price', '<=', $max);

        // si todavía no usas paginación, deja get()
        $post = $query->get();

        // para que el select tenga categorías disponibles
        $categories = Product::query()->select('category')->distinct()->pluck('category');

        return view('listaproductos', compact('post', 'categories', 'q', 'cat', 'min', 'max'));
    }


    public function destroy($id)
    {
        $post = Product::findOrFail($id);
        $post->delete();
        return redirect()
            ->route('product.lista');
    }

    public function producto($id)
    {
        $post = Product::findOrFail($id);
        return view('producto', compact('post'));
    }

    public function editar(Request $request, $id)
    {
        $post = Product::findOrFail($id);
        return view('editarproducto', compact('post'));
    }
    public function update(Request $request, $id)
    {
        $post = Product::findOrFail($id);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'description' => 'nullable|string',
            'category' => 'nullable|string',
            'stock' => 'required|integer',

        ]);
        $post->update($data);
        return redirect()->route('post.producto', ['id' => $post->id])
            ->with('success', 'Product updated successfully');
    }
}
