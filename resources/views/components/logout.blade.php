<form action="{{ route('logout') }}" method="POST" class="d-inline">
    @csrf
    <button type="submit" class="btn btn-outline-danger btn-sm d-inline-flex align-items-center gap-1">
        <i class="bi bi-box-arrow-right"></i>
        <span>Salir</span>
    </button>
</form>