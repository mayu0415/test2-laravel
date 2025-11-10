<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>商品詳細 | mogitate</title>
  <style>
    body {
      font-family: "Hiragino Kaku Gothic ProN", "Yu Gothic", sans-serif;
      background-color: #fafafa;
      color: #333;
      margin: 0;
      padding: 0;
    }
    header {
      background-color: #fff;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
      padding: 16px 40px;
    }
    .logo {
      font-family: 'Georgia', serif;
      font-size: 1.6rem;
      font-style: italic;
      color: #e6c84f;
      letter-spacing: 1px;
    }
    .container {
      max-width: 900px;
      margin: 40px auto;
      background: #fafafa;
      display: flex;
      flex-direction: column;
      gap: 20px;
    }
    a {
      color: #3b82f6;
      text-decoration: none;
    }
    a:hover {
      text-decoration: underline;
    }
    .form-wrapper {
      display: flex;
      flex-direction: row;
      gap: 40px;
      background-color: #fff;
      padding: 40px;
      border-radius: 10px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }
    .image-section {
      width: 45%;
      display: flex;
      flex-direction: column;
      align-items: flex-start;
    }
    .image-section img {
      width: 100%;
      height: auto;
      border-radius: 8px;
      margin-bottom: 10px;
      border: 1px solid #ddd;
      object-fit: cover;
    }
    .form-section {
      width: 55%;
    }
    label {
      display: block;
      font-weight: bold;
      margin-bottom: 6px;
      margin-top: 16px;
    }
    input[type="text"],
    input[type="number"],
    textarea {
      width: 100%;
      padding: 8px;
      border: 1px solid #ccc;
      border-radius: 5px;
      box-sizing: border-box;
    }
    input[type="file"] {
      margin-top: 6px;
      margin-bottom: 8px;
    }
    textarea {
      height: 100px;
      resize: none;
    }
    .seasons {
      display: flex;
      gap: 10px;
      margin-top: 8px;
    }
    .error {
      color: red;
      font-size: 0.9rem;
      margin-top: 4px;
    }
    .button-group {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 20px;
      margin-top: 30px;
    }
    .btn-back {
      background-color: #e0e0e0;
      border: none;
      padding: 10px 30px;
      border-radius: 5px;
      font-weight: bold;
      cursor: pointer;
      color: #333;
      transition: 0.3s;
    }
    .btn-back:hover {
      background-color: #ccc;
    }
    .btn-save {
      background-color: #ffca28;
      border: none;
      padding: 10px 40px;
      border-radius: 5px;
      font-weight: bold;
      cursor: pointer;
      color: #333;
      transition: 0.3s;
    }
    .btn-save:hover {
      background-color: #ffd95e;
    }
    .btn-delete {
      background: none;
      border: none;
      cursor: pointer;
    }
    .btn-delete img {
      width: 60px;
      height: 60px;
    }
  </style>
</head>
<body>
  <header>
    <div class="logo">mogitate</div>
  </header>
  <div class="container">
    <div>
        <a href="{{ url('/products') }}">商品一覧</a> > {{ $product->name }}
    </div>
    {{-- 商品更新フォーム --}}
    <form action="{{ url('/products/' . $product->id . '/update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="form-wrapper">
            <!-- 左：画像 -->
            <div class="image-section">
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                <input type="file" name="image">
                @error('image')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>
            <!-- 右：入力欄 -->
            <div class="form-section">
                <label>商品名</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}">
                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror
                <label>値段</label>
                <input type="text" name="price" value="{{ old('price', $product->price) }}">
                @error('price')
                    <div class="error">{{ $message }}</div>
                @enderror
                <label>季節</label>
                <div class="seasons">
                    @foreach ($seasons as $season)
                        <label>
                            <input type="checkbox" name="seasons[]" value="{{ $season->id }}"
                                {{ $product->seasons->contains($season->id) ? 'checked' : '' }}>
                            {{ $season->name }}
                        </label>
                    @endforeach
                </div>
                @error('seasons')
                    <div class="error">{{ $message }}</div>
                @enderror
                <label>商品説明</label>
                <textarea name="description">{{ old('description', $product->description) }}</textarea>
                @error('description')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <div class="button-group">
            <button type="button" class="btn-back" onclick="window.location='{{ url('/products') }}'">戻る</button>
            <button type="submit" class="btn-save">変更を保存</button>
        </div>
    </form>
    {{-- 商品削除フォーム --}}
    <form action="{{ url('/products/' . $product->id . '/delete') }}" method="POST" onsubmit="return confirm('本当に削除しますか？');">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn-delete">
            <img src="{{ asset('storage/icons/trash.jpg') }}" alt="削除">
        </button>
    </form>
</div>