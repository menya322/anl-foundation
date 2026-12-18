<x-mail::message>
# New donation pledge

<x-mail::table>
| | |
|:--|:--|
| **Name** | {{ $pledge->name }} |
| **Email** | {{ $pledge->email }} |
| **Phone** | {{ $pledge->phone }} |
| **Amount** | {{ ugx($pledge->amount) }} |
| **Method** | {{ $pledge->method->label() }} |
| **Campaign** | {{ $pledge->campaign['title'] ?? 'General fund' }} |
</x-mail::table>

@if ($pledge->message)
**Message**

{{ $pledge->message }}
@endif

Pledge #{{ $pledge->id }}, received {{ $pledge->created_at->format('j M Y, H:i') }}.
</x-mail::message>
