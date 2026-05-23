@extends('layout')

@section('content')
<div class="card">

    <h2>Data Monitoring FG Part & Child Part</h2>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <a href="{{ route('fg-childpart.create') }}" class="btn btn-add">+ Tambah Data</a>

    <form method="GET" action="{{ route('fg-childpart.index') }}" style="margin-top:15px;">
        <div class="search-box">
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari FG Part / Child Part">
            <button class="btn btn-add" type="submit">Cari</button>
        </div>
    </form>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>FG Part</th>
                <th>FG Name</th>
                <th>Child Part</th>
                <th>Child Name</th>
                <th>Qty / FG</th>
                <th>Stock Child</th>
                <th>Min Stock</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($data as $row)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $row->fg_part }}</td>
                <td>{{ $row->fg_name }}</td>
                <td>{{ $row->child_part }}</td>
                <td>{{ $row->child_name }}</td>
                <td>{{ $row->qty_per_fg }}</td>
                <td>{{ $row->stock_child }}</td>
                <td>{{ $row->minimum_stock }}</td>

                <td class="{{ $row->status == 'LOW STOCK' ? 'status-low' : 'status-ok' }}">
                    {{ $row->status }}
                </td>

                <td>
                    <a href="{{ route('fg-childpart.edit', $row->id) }}" class="btn btn-edit">Edit</a>

                    <form action="{{ route('fg-childpart.destroy', $row->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Yakin hapus data ini?')" class="btn btn-delete">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="10" style="text-align:center;">Data belum ada</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top:15px;">
        {{ $data->links() }}
    </div>

</div>
@endsection