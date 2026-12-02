@extends('layouts.app')

@section('title', 'Stockdesk')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Lagos</p>
        <h1>Stockdesk</h1>
        <p>Stockdesk is an item, the quantity on hand, the reorder point, and the bin.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Stock</a>
        </div>
        <ul><li><strong>Item</strong> — stored on each Inventory Manager record.</li><li><strong>On hand</strong> — stored on each Inventory Manager record.</li><li><strong>Reorder at</strong> — stored on each Inventory Manager record.</li><li><strong>Bin</strong> — stored on each Inventory Manager record.</li></ul>
    </div>
</section>
@endsection
