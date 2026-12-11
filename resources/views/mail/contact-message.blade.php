<x-mail::message>
# Contact message: {{ $contactMessage->subject }}

<x-mail::table>
| | |
|:--|:--|
| **Name** | {{ $contactMessage->name }} |
| **Email** | {{ $contactMessage->email }} |
| **Phone** | {{ $contactMessage->phone ?? '—' }} |
| **Subject** | {{ $contactMessage->subject }} |
</x-mail::table>

**Message**

{{ $contactMessage->message }}

Message #{{ $contactMessage->id }}, received {{ $contactMessage->created_at->format('j M Y, H:i') }}.
</x-mail::message>
