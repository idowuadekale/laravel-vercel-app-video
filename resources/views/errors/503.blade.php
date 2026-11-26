@extends('errors.layout')
@section('title', 'We will be right back')
@section('code', '503')
@section('headline', 'We are doing a little maintenance')
@section('message', 'The website is temporarily unavailable. Please come back in a few minutes.')
@section('actions')
    <button type="button" onclick="location.reload()" class="btn btn-ghost">Try again</button>
@endsection
