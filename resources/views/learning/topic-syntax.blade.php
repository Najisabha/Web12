<section class="topic-panel" id="topic-syntax" aria-labelledby="topic-syntax-heading">
    <h2 id="topic-syntax-heading"><span class="topic-icon indigo"><i class="bi bi-braces" aria-hidden="true"></i></span> الصيغة ولماذا نكتبها</h2>
    @foreach ($syntaxGuides as $term => [$syntax, $parts, $why, $example])
        <details class="topic-syntax-guide" @if ($loop->first) open @endif>
            <summary><x-learning.data-type-text :text="$term" /></summary>
            <div class="topic-syntax-body">
                <h3>الصيغة</h3>
                <pre dir="ltr" tabindex="0"><code>{{ $syntax }}</code></pre>

                <h3>ماذا يعني كل جزء؟</h3>
                <dl class="topic-syntax-parts">
                    @foreach ($parts as $part => $meaning)
                        <div>
                            <dt><code dir="ltr">{{ $part }}</code></dt>
                            <dd><x-learning.data-type-text :text="$meaning" /></dd>
                        </div>
                    @endforeach
                </dl>

                <h3>لماذا نكتبها هكذا؟</h3>
                <p class="topic-reading"><x-learning.data-type-text :text="$why" /></p>

                <h3>مثال قصير</h3>
                <pre dir="ltr" tabindex="0"><code>{{ $example }}</code></pre>
            </div>
        </details>
    @endforeach
</section>
