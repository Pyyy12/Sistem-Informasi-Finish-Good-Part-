@extends('layout')

@section('content')
<div class="card">

    <h2>Tambah Data FG Child Part</h2>

    <form action="{{ route('fg-childpart.store') }}" method="POST">
        @csrf

        <label>FG Part</label>
        <input type="text" name="fg_part" required>

        <label>FG Name</label>
        <input type="text" name="fg_name">

        <label>Child Part</label>
        <input type="text" name="child_part" required>

        <label>Child Name</label>
        <input type="text" name="child_name">

        <label>Qty Per FG</label>
        <input type="number" name="qty_per_fg" required>

        <label>Stock Child</label>
        <input type="number" name="stock_child" required>

        <label>Minimum Stock</label>
        <input type="number" name="minimum_stock" required>

        <button type="submit" class="btn btn-save">Simpan</button>
        <a href="{{ route('fg-childpart.index') }}" class="btn btn-delete">Kembali</a>
    </form>

</div>
@endsection