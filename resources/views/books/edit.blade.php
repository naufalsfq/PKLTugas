<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Buku</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f5f7fa; padding: 30px; }
        h1 { text-align: center; color: #2b3d63; }
        form {
            width: 50%;
            margin: 0 auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 0 6px rgba(0,0,0,0.1);
        }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input, textarea {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        button {
            background-color: #2ecc71;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 6px;
            margin-top: 15px;
            cursor: pointer;
            transition: 0.3s;
        }
        button:hover {
            background-color: #27ae60;
        }
        a {
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            color: #3498db;
        }
    </style>
</head>
<body>
    <h1>Edit Data Buku</h1>

    <form action="{{ route('books.update', $book->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Judul</label>
        <input type="text" name="title" value="{{ $book->title }}" required>

        <label>Penulis</label>
        <input type="text" name="author" value="{{ $book->author }}" required>

        <label>Deskripsi</label>
        <textarea name="description" rows="4">{{ $book->description }}</textarea>

        <button type="submit">🔄 Perbarui</button>
    </form>

    <div style="text-align:center;">
        <a href="{{ route('books.index') }}">← Kembali ke Daftar</a>
    </div>
</body>
</html>
