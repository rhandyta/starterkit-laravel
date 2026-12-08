@extends('public.layouts.app')

@section("title", "Beranda")
@section("description", "description")
@section("keywords", "keywords")
@section("og:title", "og:title")
@section("og:description", "og:description")

@section('content')
    <button id="btn-halo" class="px-4 py-2 bg-blue-600 text-white rounded">
        Klik Saya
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
            alert('jQuery dan Tailwind jalan!');
        });
    });
</script>
@endpush