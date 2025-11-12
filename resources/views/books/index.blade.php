@extends('layouts.admin') @section('title', 'Danh sách Sách')
@section('content')
<a href="{{ route('books.create') }}" class="btn btn-primary mb-3"
    >+ Thêm Sách</a
>

@if(session('success'))
<div class="alert alert-success">{{ session("success") }}</div>
@endif

<table class="table table-striped table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Tên</th>
            <th>Tác giả</th>
            <th>Năm</th>
            <th>Hành động</th>
        </tr>
    </thead>
    <tbody>
        @foreach($books as $book)
        <tr>
            <td>{{ $book->id }}</td>
            <td>
                <a
                    href="{{ route('books.show', $book->id) }}"
                    >{{ $book->title }}</a
                >
            </td>
            <td>{{ $book->author }}</td>
            <td>{{ $book->year }}</td>
            <td>
                <a
                    href="{{ route('books.edit', $book->id) }}"
                    class="btn btn-sm btn-warning"
                    >Sửa</a
                >
                <form
                    action="{{ route('books.destroy', $book->id) }}"
                    method="POST"
                    class="d-inline"
                >
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger">Xóa</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $books->links() }}
@endsection
