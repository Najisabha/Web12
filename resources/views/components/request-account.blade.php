<a {{ $attributes->class(['btn', 'request-account']) }}
   href="https://wa.me/{{ DB::table('platform_settings')->value('whatsapp') }}" target="_blank" rel="noopener noreferrer"
   aria-label="اطلب حسابًا عبر واتساب (يفتح في نافذة جديدة)">
    <i class="bi bi-whatsapp" aria-hidden="true"></i> اطلب حسابًا
</a>
