@extends('layouts.admin')

@section('title', $user->title)

@section('content')
    <livewire:admin.users.user-details :user="$user"/>
@endsection
