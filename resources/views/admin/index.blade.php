@extends('admin.layout')

@section('title', 'Data Registrasi')

@section('content')
    <div class="bar">
        <h1>Data Registrasi ({{ $total }})</h1>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Keluar</button>
        </form>
    </div>

    <div class="card scroll">
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Nama</th>
                    <th>Kontak</th>
                    <th>Alamat</th>
                    <th>Paket</th>
                    <th>Lainnya</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($registrations as $r)
                    <tr>
                        <td>{{ $r->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }}</td>
                        <td>{{ $r->first_name }} {{ $r->last_name }}</td>
                        <td>
                            {{ $r->email }}<br>
                            {{ $r->phone ? '+62'.$r->phone : '-' }}
                        </td>
                        <td>
                            {{ $r->apartment }}<br>
                            Tower {{ $r->tower }}, Lantai {{ $r->floor }}, Unit {{ $r->unit }}
                        </td>
                        <td>{{ $r->package }}</td>
                        <td>
                            <details>
                                <summary>Detail</summary>
                                <div>{{ $r->id_type }}: {{ $r->id_number }}</div>
                                <div>Cadangan: {{ $r->phone_alt ? '+62'.$r->phone_alt : '-' }}</div>
                                <div>Afiliator: {{ $r->affiliator_name ?? '-' }}</div>
                                <div>Catatan: {{ $r->notes ?? '-' }}</div>
                            </details>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6">Belum ada registrasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="bar" style="margin-top: 20px">
        <span>
            @if ($registrations->previousPageUrl())
                <a class="button" href="{{ $registrations->previousPageUrl() }}">Sebelumnya</a>
            @endif
        </span>
        <span>
            @if ($registrations->nextPageUrl())
                <a class="button" href="{{ $registrations->nextPageUrl() }}">Berikutnya</a>
            @endif
        </span>
    </div>
@endsection
