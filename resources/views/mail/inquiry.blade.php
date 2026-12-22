A new inquiry was submitted through your portfolio.

Service: {{ $inquiry->service }}

Open the administrator dashboard to read the message and respond:
{{ route('admin.content.edit', ['resource' => 'inquiries', 'record' => $inquiry->id]) }}
