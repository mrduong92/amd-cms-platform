@extends('admin.layouts.app')
@section('title', 'Thêm người dùng')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}">Người dùng</a></li><li class="breadcrumb-item active">Thêm mới</li>@endsection

@section('content')
@include('admin.users._form', ['user' => new \App\Models\User])
@endsection
