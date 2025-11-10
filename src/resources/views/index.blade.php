<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>商品一覧 | mogitate</title>
    <style>
        /* 全体レイアウト */
        body {
            font-family: "Hiragino Kaku Gothic ProN", "Yu Gothic", sans-serif;
            background-color: #fafafa;
            color: #333;
            margin: 0;
            padding: 0;
        }
        /* ヘッダー */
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
            display: flex;
            justify-content: center;
            align-items: flex-start;
            gap: 40px;
            max-width: 1200px;
            margin: 40px auto;
        }
        /* サイドバー（検索・並び替え） */
        .sidebar {
            width: 260px;
        }
        .sidebar h2 {
            font-size: 1.6rem;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .sidebar input[type="text"] {
            width: 100%;
            padding: 8px 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            margin-bottom: 10px;
        }
        .sidebar button {
            width: 100%;
            background-color: #ffca28;
            border: none;
            color: #333;
            font-weight: bold;
            padding: 8px;
            border-radius: 5px;
            cursor: pointer;
            margin-bottom: 20px;
            transition: 0.3s;
        }
        .sidebar button:hover {
            background-color: #ffd95e;
        }
        .sidebar select {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 5px;
            margin-bottom: 10px;
        }
        .sort-tag {
            display: inline-flex;
            align-items: center;
            background-color: #fff3cd;
            color: #856404;
            padding: 4px 10px;
            border-radius: 15px;
            font-size: 0.9rem;
            margin-top: 5px;
        }
        .sort-tag button {
            background: none;
            border: none;
            color: #856404;
            margin-left: 6px;
            cursor: pointer;
        }
        /* メイン（右側） */
        .main {
            flex: 1;
        }
        .main-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .main-header h2 {
            font-size: 1.6rem;
            font-weight: bold;
            color: #333;
        }
        .btn-add {
            background-color: #ffa726;
            color: #000000ff;
            border: none;
            border-radius: 5px;
            padding: 8px 16px;
            font-weight: bold;
            text-decoration: none;
            transition: 0.3s;
        }
        .btn-add:hover {
            background-color: #fb8c00;
        }
        /* 商品カードグリッド */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }
        .product-card {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: transform 0.2s ease, box-shadow 0.3s ease;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 12px rgba(0, 0, 0, 0.15);
        }
        .product-card img {
            width: 100%;
            height: 200px;
            object-fit: cover; 
        }
        .product-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 16px;
        }
        .product-info h5 {
            font-size: 1.1rem;
            font-weight: bold;
            margin: 0;
            color: #333;
        }
        .product-info p {
            font-weight: bold;
            color: #333;
            margin: 0;
        }
        /* ページネーション */
        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 40px;
            gap: 6px;
            align-items: center;
        }
        .pagination nav {
            display: flex;
            justify-content: center;
        }
        .pagination .flex {
            display: flex;
            justify-content: center;
            list-style: none;
            padding: 0;
            margin: 0;
            gap: 8px;
        }
        .pagination .flex li {
            display: inline-block;
        }
        .pagination .flex li a,
        .pagination .flex li span {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background-color: #fff;
            border: 1px solid #ddd;
            color: #555;
            text-decoration: none;
            font-weight: bold;
            transition: 0.2s;
        }
        .pagination .flex li a:hover {
            background-color: #f5f5f5;
        }
        .pagination .flex li.active span {
            background-color: #ffca28;
            border-color: #ffca28;
            color: #333;
        }
        .pagination .flex li:first-child a,
        .pagination .flex li:last-child a {
            color: #ffca28;
            border: none;
            background: transparent;
            font-size: 24px;
            line-height: 1;
        }
        .pagination .flex li:first-child span,
        .pagination .flex li:last-child span {
            display: none; /* 非活性時の矢印を非表示 */
        }
        /* Laravelの "Showing 1 to 6..." テキストを非表示 */
        .pagination p {
            display: none;
        }
    </style>
</head>
<body>
    <!--  ヘッダー -->
    <header>
        <div class="logo">mogitate</div>
    </header>

    <div class="container">
        <!-- 左：検索フォーム -->
        <div class="sidebar">
            <h2>商品一覧</h2>
            <form action="{{ url('/products/search') }}" method="GET">
                <input type="text" name="keyword" placeholder="商品名で検索" value="{{ request('keyword') }}">
                <button type="submit">検索</button>
                <select name="sort" onchange="this.form.submit()">
                    <option value="">価格で並べ替え</option>
                    <option value="high" {{ request('sort') === 'high' ? 'selected' : '' }}>高い順に表示</option>
                    <option value="low" {{ request('sort') === 'low' ? 'selected' : '' }}>低い順に表示</option>
                </select>
                @if(request('sort'))
                    <div class="sort-tag">
                        {{ request('sort') === 'high' ? '高い順に表示中' : '低い順に表示中' }}
                        <button type="button" onclick="window.location='{{ url('/products') }}'">×</button>
                    </div>
                @endif
            </form>
        </div>
        <!-- 右：商品一覧 -->
        <div class="main">
            <div class="main-header">
                <h2></h2>
                <a href="{{ url('/products/register') }}" class="btn-add">＋ 商品を追加</a>
            </div>
            <div class="product-grid">
                @foreach ($products as $product)
                <div class="product-card">
                    <a href="{{ url('/products/' . $product->id) }}" class="text-decoration-none text-dark">
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                        <div class="product-info">
                            <h5>{{ $product->name }}</h5>
                            <p>¥{{ number_format($product->price) }}</p>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
            <div class="pagination">
                {{ $products->links() }}
            </div>
        </div>
    </div>
</body>
</html>