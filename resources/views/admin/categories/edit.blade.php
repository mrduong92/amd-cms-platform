@extends('admin.layouts.app')
@section('title', 'Sửa danh mục')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.categories.index') }}">Danh mục</a></li><li class="breadcrumb-item active">Sửa</li>@endsection

@section('content')
@include('admin.categories._form', ['category' => $category, 'parents' => $parents])
@endsection
