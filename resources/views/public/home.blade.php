@extends('layouts.public.app')

@section("title", __('app.home.title'))
@section("description", __('app.home.description'))
@section("keywords", __('app.home.keywords'))
@section("og:title", __('app.home.title'))
@section("og:description", __('app.home.description'))

@section('content')
    <button id="btn-halo" class="px-4 py-2 bg-blue-600 text-white rounded">
        {{ __('app.home.button') }}
    </button>
@endsection

@push("css")
    <style>
        #btn-halo {
            border: 5px solid #482822;
        }
    </style>
@endpush

@push('scripts')
<script type="module">
    $(function () {
        $('#btn-halo').on('click', function () {
            alert({{ Js::from(__('app.home.alert')) }});
        });
    });
</script>
@endpush
