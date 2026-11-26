@extends('errors.layout')
@section('title', 'Page expired')
@section('code', '419')
@section('headline', 'This page has expired')
@section('message', 'For your safety the page timed out. Please go back, refresh it and try again.')
@section('actions')
    <button type="button" onclick="history.back()" class="btn btn-ghost">Go back</button>
@endsection
