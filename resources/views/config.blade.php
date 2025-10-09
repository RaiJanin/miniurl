<script>
    window.appUrl = '127.0.0.1:8000';
    window.appRoutes = {
        submitApi: "{{ route('url.create') }}",
        loadUrlsApi: "{{ route('url.load') }}",
        deleteUrlApi: "{{ url('api/delete_url') }}"
    };
</script>