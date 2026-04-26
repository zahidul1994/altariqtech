@extends('backend.layouts.master')
@section('title', 'developer_link Invoice Create')
@section('content')
    <div class="container-fluid py-4">
        @include('partial.vue_load')
    </div>
    <script>
        @auth
        window.authPermissions = {!! json_encode(Auth::user()->getPermissionsViaRoles()->pluck('name') ?: 0) !!};
        @endauth
    </script>
@endsection
