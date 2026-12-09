<style>
    .flash-wrap {
        position: fixed; top: 100px; left: 50%; transform: translateX(-50%);
        z-index: 1080; width: min(560px, 92vw); pointer-events: none;
    }
    .flash-wrap .alert { pointer-events: auto; margin-bottom: .5rem; }
</style>

<div class="flash-wrap">
    @foreach (['success' => 'success', 'error' => 'danger'] as $key => $type)
        @if (session($key))
            <div class="alert alert-{{ $type }} alert-dismissible fade show shadow flash-alert" role="alert">
                {{ session($key) }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif
    @endforeach
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.flash-alert').forEach(function (el) {
        setTimeout(function () {
            if (document.body.contains(el)) {
                bootstrap.Alert.getOrCreateInstance(el).close();
            }
        }, 5000);
    });
});
</script>