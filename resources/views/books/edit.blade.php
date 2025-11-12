@extends('layouts.admin')
@section('title', 'Chỉnh sửa Sách')

@section('content')
<form action="{{ route('books.update', $book->id) }}" method="POST">
  @csrf @method('PUT')
  <div class="mb-3">
    <label>Tên sách</label>
    <input type="text" name="title" class="form-control" value="{{ old('title', $book->title) }}">
  </div>
  <div class="mb-3">
    <label>Tác giả</label>
    <input type="text" name="author" class="form-control" value="{{ old('author', $book->author) }}">
  </div>
  <div class="mb-3">
    <label>Năm xuất bản</label>
    <input type="number" name="year" class="form-control" value="{{ old('year', $book->year) }}">
  </div>
  <div class="mb-3">
    <label>Mô tả</label>
    <textarea name="description" class="form-control">{{ old('description', $book->description) }}</textarea>
  </div>
  <button type="submit" class="btn btn-primary">Cập nhật</button>
  <a href="{{ route('books.index') }}" class="btn btn-secondary">Quay lại</a>
</form>
@endsection
