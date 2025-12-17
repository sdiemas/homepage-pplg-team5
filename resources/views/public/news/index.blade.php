@extends('layouts.app')

@section('content')
<h1>Semua Berita</h1>

@foreach($items as $item)
    <div class="card" style="margin-bottom:12px">
        <h3><a href="{{ route('news.show', $item->slug) }}">{{ $item->title }}</a></h3>
        @if($item->cover_image)
            <img src="{{ asset('storage/'.$item->cover_image) }}" width="200">
        @endif
        <p>{{ $item->excerpt }}</p>
    </div>
@endforeach

{{ $items->links() }}
@endsection
