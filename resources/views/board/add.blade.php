@extends('layouts.helloapp')

@section('title', 'Board.Add')

@section('menber')
  @parent
  投稿ページ
@endsection

@section('content')
  <form action="/board/add" method="post">
    @csrf
    <label>Person id：<label>
    <div>
      <input type="number" name="person_id">
    </div>
    <label>title：<label>
    <div>
      <input type="text" name="title">
    </div>
    <label>message：<label>
    <div>
      <input type="text" name="message">
    </div>
    <div>
      <input type="submit" value="send">
    </div>
  </form>
@endsection

@section('footer')
  copyright 2025 tuyano.
@endsection