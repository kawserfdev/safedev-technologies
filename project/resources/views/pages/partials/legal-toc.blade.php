<nav class="iq-card no-hover h-auto iq-legal-toc" aria-label="Table of contents">
    <h4>On this page</h4>
    <ol>
        @foreach ($sections as $id => $label)
            <li><a href="#{{ $id }}">{{ $label }}</a></li>
        @endforeach
    </ol>
</nav>
