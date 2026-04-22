@extends('backend.layouts.master')
@section('title', 'All Holiday Calendar List')
@push('css')
@endpush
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
