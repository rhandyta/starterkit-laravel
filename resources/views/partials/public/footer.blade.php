<footer>
    <h4>Ini footer</h4>
</footer>
<script src="{{ asset('assets/js/globals.js') }}?v={{ file_exists(public_path('assets/js/globals.js')) ? filemtime(public_path('assets/js/globals.js')) : config('app.asset_version', '1') }}"></script>
@stack('scripts')
</body>
</html>