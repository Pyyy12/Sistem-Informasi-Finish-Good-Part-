@extends('layout')

@section('content')
<div class="card">

    <h2>Edit Data FG Child Part</h2>

    <form action="{{ route('fg-childpart.update', $row->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>FG Part</label>
        <input type="text" name="fg_part" value="{{ $row->fg_part }}" required>

        <label>FG Name</label>
        <input type="text" name="fg_name" value="{{ $row->fg_name }}">

        <label>Child Part</label>
        <input type="text" name="child_part" value="{{ $row->child_part }}" required>

        <label>Child Name</label>
        <input type="text" name="child_name" value="{{ $row->child_name }}">

        <label>Qty Per FG</label>
        <input type="number" name="qty_per_fg" value="{{ $row->qty_per_fg }}" required>

        <label>Stock Child</label>
        <input type="number" name="stock_child" value="{{ $row->stock_child }}" required>

        <label>Minimum Stock</label>
        <input type="number" name="minimum_stock" value="{{ $row->minimum_stock }}" required>

        <button type="submit" class="btn btn-save">Update</button>
        <a href="{{ route('fg-childpart.index') }}" class="btn btn-delete">Kembali</a>
    </form>

</div>
@endsection