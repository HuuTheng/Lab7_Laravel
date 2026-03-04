@extends('layouts.master')

@section('title', 'Liên hệ')

@section('content')
    <h2>Trang Liên hệ</h2>
    <form>
        <input type="text" placeholder="Tên của bạn"><br><br>
        <textarea placeholder="Tin nhắn"></textarea><br><br>
        <button type="submit">Gửi</button>
    </form>
@endsection