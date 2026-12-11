@props(['title', 'icon', 'tone'])
<article class="subject-card h-100">
    <span class="subject-icon {{ $tone }}"><i class="bi bi-{{ $icon }}" aria-hidden="true"></i></span>
    <h3><bdi>{{ $title }}</bdi></h3>
    <p>{{ $slot }}</p>
</article>