@props(['title', 'message'])
<dialog id="admin-delete-dialog" aria-labelledby="admin-delete-title">
    <h2 id="admin-delete-title" class="h4">{{ $title }}</h2>
    <p class="text-break">{{ $message }} <bdi data-delete-name></bdi>؟</p>
    <div class="d-flex flex-wrap gap-2">
        <form method="dialog"><button class="btn btn-outline-secondary" autofocus>إلغاء</button></form>
        <form method="post" data-delete-form>
            @csrf
            @method('DELETE')
            <input type="hidden" name="confirmed" value="yes">
            <button type="submit" class="btn btn-danger">تأكيد الحذف</button>
        </form>
    </div>
</dialog>
