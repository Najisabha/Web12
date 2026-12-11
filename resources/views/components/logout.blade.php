<form action="{{ route('logout') }}" method="post">
    @csrf
    <button class="btn btn-outline-primary" type="submit"><i class="bi bi-box-arrow-right" aria-hidden="true"></i> تسجيل الخروج</button>
</form>