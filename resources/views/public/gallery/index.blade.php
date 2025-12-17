@extends('layouts.app')

@section('content')
<h1>Galeri</h1>

@if($items->count())
  <div style="display:flex;gap:12px;flex-wrap:wrap">
    @foreach($items as $it)
      <div style="width:200px">
        <img src="{{ asset('storage/'.$it->image) }}" style="width:100%;height:140px;object-fit:cover" alt="{{ $it->title }}">
        <div class="small">{{ $it->title }}</div>
      </div>
    @endforeach
  </div>

  <div style="margin-top:12px">{{ $items->links() }}</div>
@else
  <p>Tidak ada foto di galeri.</p>
@endif
@endsection
