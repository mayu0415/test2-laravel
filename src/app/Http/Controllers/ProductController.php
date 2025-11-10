<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Season;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Requests\StoreProductRequest;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    //商品一覧
    public function index(Request $request)
    {
        $query = Product::query();

        //検索機能（部分一致）
        if ($request->filled('keyword')) {
            $query->where('name', 'like', '%' . $request->keyword . '%');
        }

        //並び替え機能
        $sort = $request->input('sort');
        if ($sort === 'high') {
            $query->orderBy('price', 'desc');
        } elseif ($sort === 'low') {
            $query->orderBy('price', 'asc');
        } else {
            $query->orderBy('id', 'asc');
        }

        //ページネーション（1ページ6件）
        $products = $query->paginate(6);

        return view('index', compact('products', 'sort'));
    }

   //商品詳細
    public function show(Product $product)
    {
        $seasons = Season::all();
        return view('show', compact('product', 'seasons'));
    }

    //商品編集ページ（追加ボタンから）
    public function edit(Product $product)
    {
        $seasons = Season::all();
        return view('edit', compact('product', 'seasons'));
    }

    //商品更新処理
    public function update(UpdateProductRequest $request, Product $product)
    {
        //フォームの入力値を取得
        $data = $request->validated();

        //画像の更新処理
        if ($request->hasFile('image')) {
            //古い画像があれば削除
            if ($product->image && Storage::exists('public/' . $product->image)) {
                Storage::disk('public')->delete($product->image);
            }

            //新しい画像を保存
            $path = $request->file('image')->store('fruits', 'public');
            $data['image'] = $path;
        } else {
            // 画像がアップロードされていない場合は現行のまま
            $data['image'] = $product->image;
        }

        //季節（配列）をカンマ区切り文字列に変換
        if (isset($data['seasons'])) {
            $data['seasons'] = implode(',', $data['seasons']);
        }

        //季節を同期
        $product->seasons()->sync($request->input('seasons', []));

        //データベース更新
        $product->update($data);

        //一覧画面へリダイレクト
        return redirect('/products')->with('success', '商品情報を更新しました');
    }

    //商品削除処理
    public function destroy(Product $product)
    {
        //画像削除
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        //DBから削除
        $product->delete();

        return redirect('/products')->with('success', '商品を削除しました');
    }

    //商品登録ページ表示
    public function create()
    {
        $seasons = Season::all();
        return view('register', compact('seasons'));
    }

    public function store(\App\Http\Requests\StoreProductRequest $request)
    {
    // バリデーション済みデータを取得
    $data = $request->validated();

    // 画像の保存処理
    if ($request->hasFile('image')) {
        $path = $request->file('image')->store('fruits', 'public');
        $data['image'] = $path;
    }

    // 季節（配列）をカンマ区切り文字列に変換
    if (isset($data['seasons'])) {
        $data['seasons'] = implode(',', $data['seasons']);
    }

    // 商品をDBに登録
    $product = Product::create($data);

    // 季節を同期（中間テーブル用）
    $product->seasons()->sync($request->input('seasons', []));

    // 登録後、一覧ページにリダイレクト
    return redirect('/products')->with('success', '商品を登録しました');
    }

}