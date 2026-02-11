<x-nav>
<x-slot:heading>job description</x-slot:heading>
</x-nav>

<ul>
@foreach ($jobs as $job)
<li>
    <a href="/jobs/{{ $job['id'] }}">
    <strong>{{ $job['title'] }}:</strong> pays {{ $job['salary'] }} per year
    </a>
</li>
@endforeach
</ul>