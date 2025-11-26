<h1>LOWONGAN MAGANG</h1>

@foreach($jobs as $job)
<h3>{{ $job->title }} ({{ $job->department->name }})</h3>
<p>{{ $job->description }}</p>

<form method="POST" action="/apply/{{ $job->id }}">
    @csrf
    <input type="text" name="name" placeholder="Nama" required>
    <input type="email" name="email" placeholder="Email" required>
    <button>Daftar</button>
</form>
<hr>
@endforeach
