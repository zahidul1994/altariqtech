<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
     {!! SEOMeta::generate() !!}
     <link  href="{{ asset('frontend/css/bootstrap.min.css') }}" rel="stylesheet" />
     <link  href="{{ asset('frontend/css/all.min.css') }}" rel="stylesheet" />
     <link  href="{{ asset('frontend/css/custom.css') }}" rel="stylesheet" />

    <link rel="apple-touch-icon" sizes="76x76" href="{{ Storage::url(Helper::setting()->favicon) }}">
    <link rel="icon" type="image/png" href="{{ Storage::url(Helper::setting()->favicon) }}">
    
    @stack('css')
    @laravelPWA


</head>