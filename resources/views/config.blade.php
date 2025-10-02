<script>
    window.appUrl = `{{ url('/') }}`;
    window.appRoutes = {
        submitApi: "{{ route('url.create') }}",
        loadUrlsApi: "{{ route('url.load') }}",
        deleteUrlApi: "{{ url('api/delete_url') }}"
    };
</script>