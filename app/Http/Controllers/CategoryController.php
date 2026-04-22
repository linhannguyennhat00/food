<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Category;

class CategoryController extends Controller
{
    public function getCateList()
    {
        $cates = Category::all();
        return view('admin.category.cate_list', compact('cates'));
    }

    public function getCateAdd()
    {
        return view('admin.category.cate_add');
    }

    public function postCateAdd(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'required'
        ], [
            'name.required' => 'Vui lòng nhập tên loại',
            'description.required' => 'Vui lòng nhập mô tả'
        ]);

        $cate = new Category();
        $cate->name = $request->name;
        $cate->description = $request->description;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('source/image/product'), $filename);
            $cate->image = $filename;
        } else {
            $cate->image = "";
        }
        $cate->save();

        return redirect()->route('admin.getCateList')->with('thongbao', 'Thêm thành công');
    }

    public function getCateEdit($id)
    {
        $cate = Category::find($id);
        return view('admin.category.cate_edit', compact('cate'));
    }

    public function postCateEdit(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'required'
        ], [
            'name.required' => 'Vui lòng nhập tên loại',
            'description.required' => 'Vui lòng nhập mô tả'
        ]);

        $cate = Category::find($id);
        $cate->name = $request->name;
        $cate->description = $request->description;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('source/image/product'), $filename);
            $cate->image = $filename;
        }
        $cate->save();

        return redirect()->route('admin.getCateList')->with('thongbao', 'Sửa thành công');
    }

    public function getCateDelete($id)
    {
        $cate = Category::find($id);
        $cate->delete();
        return redirect()->route('admin.getCateList')->with('thongbao', 'Xóa thành công');
    }
}
