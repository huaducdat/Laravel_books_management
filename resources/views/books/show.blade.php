@extends('layouts.admin')
@section('title', $book->title)

@section('content')
<div class="card p-4">
  <h3>{{ $book->title }}</h3>
  <p><strong>Tác giả:</strong> {{ $book->author }}</p>
  <p><strong>Năm xuất bản:</strong> {{ $book->year }}</p>
  <p><strong>Mô tả:</strong></p>
  <p>{{ $book->description ?? 'Không có mô tả' }}</p>

  <a href="{{ route('books.index') }}" class="btn btn-secondary mt-3">Quay lại danh sách</a>
</div>
@endsection
