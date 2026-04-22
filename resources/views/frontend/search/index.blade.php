@extends('frontend.layouts.app')
@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100 dark:from-gray-950 dark:via-slate-900 dark:to-indigo-950">
    <section class="py-20 relative">
        <div class="mx-auto">
           @include('partial.frontend_vue_load')
        </div>
    </section>

</div>

@endsection

