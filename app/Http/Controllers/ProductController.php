<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    public function getList()
    {
        $products = Product::all();
        return view('admin.product.list', compact('products'));
    }

    public function getAdd()
    {
        $categories = Category::all();
        return view('admin.product.add', compact('categories'));
    }

    public function postAdd(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'id_type' => 'required',
            'unit_price' => 'required|numeric',
            'promotion_price' => 'nullable|numeric',
            'unit' => 'required'
        ]);

        $product = new Product();
        $product->name = $request->name;
        $product->id_type = $request->id_type;
        $product->description = $request->description;
        $product->unit_price = $request->unit_price;
        $product->promotion_price = $request->promotion_price;
        $product->unit = $request->unit;
        $product->new = $request->new;
        $product->top = $request->top;
        
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('source/image/product'), $filename);
            $product->image = $filename;
        } else {
            $product->image = "";
        }
        $product->save();

        return redirect()->route('admin.productList')->with('thongbao', 'Thêm sản phẩm thành công');
    }

    public function getEdit($id)
    {
        $product = Product::find($id);
        $categories = Category::all();
        return view('admin.product.edit', compact('product', 'categories'));
    }

    public function postEdit(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'id_type' => 'required',
            'unit_price' => 'required|numeric',
            'promotion_price' => 'nullable|numeric',
            'unit' => 'required'
        ]);

        $product = Product::find($id);
        $product->name = $request->name;
        $product->id_type = $request->id_type;
        $product->description = $request->description;
        $product->unit_price = $request->unit_price;
        $product->promotion_price = $request->promotion_price;
        $product->unit = $request->unit;
        $product->new = $request->new;
        $product->top = $request->top;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('source/image/product'), $filename);
            $product->image = $filename;
        }
        $product->save();

        return redirect()->route('admin.productList')->with('thongbao', 'Sửa sản phẩm thành công');
    }

    public function getDelete($id)
    {
        $product = Product::find($id);
        $product->delete();
        return redirect()->route('admin.productList')->with('thongbao', 'Xóa sản phẩm thành công');
    }
}
