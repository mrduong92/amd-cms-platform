@extends('admin.layouts.app')
@section('title', 'Thêm danh mục')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.categories.index') }}">Danh mục</a></li><li class="breadcrumb-item active">Thêm mới</li>@endsection

@section('content')
@include('admin.categories._form', ['category' => new \App\Models\Category, 'parents' => $parents])
@endsection
