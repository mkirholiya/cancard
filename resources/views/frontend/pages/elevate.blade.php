@extends('layouts.frontend')

@section('title', 'Elevate - Cancard AI')

@section('content')
<style>
    .elevate-iframe-container {
        width: 100%;
        min-height: calc(100vh - 120px);
        background-color: #0f172a;
        position: relative;
        overflow: hidden;
    }
    .elevate-iframe {
        width: 100%;
        height: calc(100vh - 120px);
        min-height: 800px;
        border: none;
        display: block;
    }
    @media (max-width: 768px) {
        .elevate-iframe-container,
        .elevate-iframe {
            min-height: 650px;
            height: calc(100vh - 80px);
        }
    }
</style>

<div class="elevate-iframe-container">
    <iframe 
        src="https://cancard.ai/iframe" 
        class="elevate-iframe"
        title="Cancard AI - Elevate" 
        allow="fullscreen; accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
        loading="lazy">
    </iframe>
</div>
@endsection
