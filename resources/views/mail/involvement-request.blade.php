<x-mail::message>
# New {{ strtolower($involvementRequest->type->label()) }}

<x-mail::table>
| | |
|:--|:--|
| **Name** | {{ $involvementRequest->name }} |
| **Email** | {{ $involvementRequest->email }} |
| **Phone** | {{ $involvementRequest->phone }} |
| **Type** | {{ $involvementRequest->type->label() }} |
| **District** | {{ $involvementRequest->district ?? '—' }} |
@if ($involvementRequest->organisation)
| **Organisation** | {{ $involvementRequest->organisation }} |
@endif
</x-mail::table>

@if ($involvementRequest->message)
**Message**

{{ $involvementRequest->message }}
@endif

Request #{{ $involvementRequest->id }}, received {{ $involvementRequest->created_at->format('j M Y, H:i') }}.
</x-mail::message>
