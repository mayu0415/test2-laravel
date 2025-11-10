<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>商品登録 | mogitate</title>
    <style>
        body {
            font-family: 'Hiragino Kaku Gothic ProN', Meiryo, sans-serif;
            background-color: #f9f9f9;
            margin: 0;
            padding: 0;
        }
        header {
            background-color: #fff;
            padding: 20px 40px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        header h1 {
            color: #f6d45c;
            font-style: italic;
            font-size: 20px;
            margin: 0;
            font-family: 'Georgia', serif;
        }
        .register-container {
            width: 600px;
            margin: 50px auto;
            background-color: #fff;
            padding: 40px 60px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        .register-container h2 {
            font-size: 26px;
            margin-bottom: 30px;
            color: #333;
        }
        .form-section {
            margin-bottom: 25px;
        }
        label {
            display: block;
            font-weight: bold;
            color: #333;
            margin-bottom: 6px;
        }
        .required {
            color: red;
            font-size: 13px;
            margin-left: 5px;
        }
        .note {
            color: #888;
            font-size: 12px;
            margin-left: 5px;
        }
        input[type="text"],
        input[type="number"],
        textarea {
            width: 100%;
            border: 1px solid #ccc;
            border-radius: 4px;
            padding: 10px;
            font-size: 14px;
            color: #333;
            box-sizing: border-box;
        }
        input::placeholder,
        textarea::placeholder {
            color: #bbb;
        }
        textarea {
            height: 100px;
            resize: none;
        }
        input[type="file"] {
            margin-top: 5px;
        }
        .error {
            color: red;
            font-size: 13px;
            margin-top: 5px;
        }
        .seasons label {
            margin-right: 15px;
            font-weight: normal;
        }
        .button-group {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 30px;
        }
        .btn-back {
            background-color: #ccc;
            color: #fff;
            border: none;
            padding: 10px 40px;
            border-radius: 5px;
            font-size: 15px;
            cursor: pointer;
        }
        .btn-submit {
            background-color: #FFD54F;
            color: #333;
            border: none;
            padding: 10px 40px;
            border-radius: 5px;
            font-size: 15px;
            cursor: pointer;
        }
        .btn-submit:hover {
            background-color: #FBC02D;
        }
    </style>
</head>
<body>
    <header>
        <h1>mogitate</h1>
    </header>
    <div class="register-container">
        <h2>商品登録</h2>
        <form action="{{ url('/products') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-section">
                <label>商品名 <span class="required">必須</span></label>
                <input type="text" name="name" placeholder="商品名を入力" value="{{ old('name') }}">
                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-section">
                <label>値段 <span class="required">必須</span></label>
                <input type="text" name="price" placeholder="値段を入力" value="{{ old('price') }}">
                @error('price')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-section">
                <label>商品画像 <span class="required">必須</span></label>
                <input type="file" name="image" accept=".png, .jpeg, .jpg">
                @error('image')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-section">
                <label>季節 <span class="required">必須</span> <span class="note">複数選択可</span></label>
                <div class="seasons">
                    @foreach ($seasons as $season)
                        <label>
                            <input type="checkbox" name="seasons[]" value="{{ $season->id }}" {{ in_array($season->id, old('seasons', [])) ? 'checked' : '' }}>
                            {{ $season->name }}
                        </label>
                    @endforeach
                </div>
                @error('seasons')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-section">
                <label>商品説明 <span class="required">必須</span></label>
                <textarea name="description" placeholder="商品の説明を入力">{{ old('description') }}</textarea>
                @error('description')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>
            <div class="button-group">
                <button type="button" class="btn-back" onclick="window.location='{{ url('/products') }}'">戻る</button>
                <button type="submit" class="btn-submit">登録</button>
            </div>
        </form>
    </div>
</body>
</html>
