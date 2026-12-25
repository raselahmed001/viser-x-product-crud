<x-mail::message>
# Product {{ $action }}

A product was {{ $action }}.

- **Name:** {{ $product->name }}
- **Category:** {{ $product->category->name }}
- **Price:** {{ $product->price }}

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
