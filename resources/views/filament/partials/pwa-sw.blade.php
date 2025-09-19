<script>
if ('serviceWorker' in navigator) {
    navigator.serviceWorker.register('{{ asset("serviceworker.js") }}')
        .then(function(reg) { console.log('Service Worker registered', reg); })
        .catch(function(err) { console.log('Service Worker failed', err); });
}
</script>
