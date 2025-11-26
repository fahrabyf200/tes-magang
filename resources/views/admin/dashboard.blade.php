<h1>DASHBOARD ADMIN</h1>

<table border="1" cellpadding="10">
    <tr>
        <th>Nama</th>
        <th>Email</th>
        <th>Lowongan</th>
        <th>Departemen</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>

    @foreach($data as $a)
    <tr>
        <td>{{ $a->name }}</td>
        <td>{{ $a->email }}</td>
        <td>{{ $a->job->title ?? 'Belum ada lowongan' }}</td>
        <td>{{ $a->job->department->name ?? '-' }}</td>
        <td>{{ $a->status }}</td>
        <td>
            <a href="/approve/{{ $a->id }}">✔</a>
            <a href="/reject/{{ $a->id }}">✖</a>
        </td>
    </tr>
    @endforeach
</table>
