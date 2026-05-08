@extends('backend.layouts.master')
@section('title', 'Review Duplicate')
@section('content')
    <div class="container-fluid">
        @include('partial.vue_load')
    </div>
    <script>
        @auth
        window.authPermissions = {!! json_encode(Auth::user()->getPermissionsViaRoles()->pluck('name') ?: 0) !!};
        @endauth
    </script>
@endsection
