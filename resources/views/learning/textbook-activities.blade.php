<section class="topic-panel" id="textbook-activities" aria-labelledby="textbook-activities-heading">
    <h2 id="textbook-activities-heading"><span class="topic-icon blue"><i class="bi bi-pencil-square" aria-hidden="true"></i></span> أنشطة الكتاب</h2>
    @foreach ($textbookActivities as $number => $activity)
        <article class="border rounded-3 p-3 mb-3">
            <h3 class="h6 fw-bold mb-3">{{ $activity['title'] ?? "نشاط $number من الكتاب" }}</h3>
            @include('learning.textbook-sequence', ['sequence' => $activity['sequence']])
            @include('learning.textbook-page-links', ['pages' => $activity['pages']])
        </article>
    @endforeach
</section>
