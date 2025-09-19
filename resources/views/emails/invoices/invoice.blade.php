@component('mail::message')
# Ihre Rechnung

Sehr geehrte/r {{ $invoice->client->name }},

anbei erhalten Sie Ihre Rechnung **{{ $invoice->number }}** vom **{{ $invoice->date->format('d.m.Y') }}**.

**Gesamtbetrag:** €{{ number_format($invoice->amount, 2, ',', '.') }}

@component('mail::button', ['url' => $invoicePdfUrl ?? '#'])
Rechnung herunterladen
@endcomponent

Vielen Dank für Ihr Vertrauen und die gute Zusammenarbeit!

Mit freundlichen Grüßen,  

**Digital Media X**

*Ihr Partner für innovative digitale Lösungen, die Ihr Unternehmen nachhaltig stärken.*

@endcomponent
