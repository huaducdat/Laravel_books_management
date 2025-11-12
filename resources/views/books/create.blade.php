@extends('layouts.admin')
@section('title', 'Thêm Sách')

@section('content')
<form action="{{ route('books.store') }}" method="POST">
  @csrf
  <div class="mb-3">
    <label>Tên sách</label>
    <input type="text" name="title" class="form-control" value="{{ old('title') }}">
  </div>
  <div class="mb-3">
    <label>Tác giả</label>
    <input type="text" name="author" class="form-control" value="{{ old('author') }}">
  </div>
  <div class="mb-3">
    <label>Năm xuất bản</label>
    <input type="number" name="year" class="form-control" value="{{ old('year') }}">
  </div>
  <div class="mb-3">
    <label>Mô tả</label>
    <textarea name="description" class="form-control">{{ old('description') }}</textarea>
  </div>
  <button type="submit" class="btn btn-success">Lưu</button>
  <a href="{{ route('books.index') }}" class="btn btn-secondary">Hủy</a>
</form>
@endsection
