<table width="100%" style="font-size:8pt; color:#666; border-top:1px solid #ccc; padding-top:6px;" role="presentation">
    <tr>
        <!-- Column 1: Company info -->
        <td width="33%" style="text-align:left; vertical-align:top;">
            <strong>{{ $invoice->company_name ?? 'Meine GmbH' }}</strong><br>
            Steuernr.: {{ $invoice->company_tax ?? '123/4567/8901' }}<br>
            USt-IdNr.: {{ $invoice->company_vat ?? 'DE123456789' }}
        </td>

        <!-- Column 2: Contact -->
        <td width="33%" style="text-align:left; vertical-align:top;">
            Email: {{ $invoice->company_email ?? 'info@meinefirma.de' }}<br>
            Web: {{ $invoice->company_website ?? 'www.meinefirma.de' }}<br>
            Tel: {{ $invoice->company_phone ?? '+49 731 123456' }}
        </td>

        <!-- Column 3: Bank data -->
        <td width="33%" style="text-align:left; vertical-align:top;">
            Bank:<br>
            IBAN: {{ $invoice->company_iban ?? 'DE00 1234 5678 9012 3456 78' }}<br>
            BIC: {{ $invoice->company_bic ?? 'ABCDDEFFXXX' }}
        </td>
    </tr>
</table>
