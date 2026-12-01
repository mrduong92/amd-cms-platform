@extends('admin.layouts.app')
@section('title', 'Sửa người dùng')
@section('breadcrumb')<li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}">Người dùng</a></li><li class="breadcrumb-item active">Sửa</li>@endsection

@section('content')
@include('admin.users._form', ['user' => $user])
@endsection
