@extends('errors.layout')
@section('title', 'Something went wrong')
@section('code', '500')
@section('headline', 'Something went wrong on our side')
@section('message', 'We are sorry about that. The problem has been recorded and will be fixed. Please try again in a few minutes.')
@section('actions')
    <button type="button" onclick="location.reload()" class="btn btn-ghost">Try again</button>
@endsection
