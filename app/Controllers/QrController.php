<?php

namespace App\Controllers;

use chillerlan\QRCode\QRCode;

class QrController extends BaseController
{
    public function index()
    {
        $vcard = $this->buildVCard($this->request->getPost());

        $qrImage = (new QRCode())->render($vcard);

        return $this->response->setBody('<img src="' . $qrImage . '" alt="Código QR de la vCard">');
    }

    /**
     * Builds a vCard 3.0 (RFC 2426) string from the form data.
     * Only non-empty fields are included.
     */
    private function buildVCard(array $data): string
    {
        $get = static fn (string $key): string => trim((string) ($data[$key] ?? ''));

        $firstname = $get('firstname');
        $lastname  = $get('lastname');
        $prefix    = $get('prefix');
        $jobtitle  = $get('jobtitle');
        $company   = $get('company');
        $office    = $get('office');
        $mobile    = $get('mobile');
        $email     = $get('email');
        $website   = $get('website');
        $address   = $get('address');

        $lines = [
            'BEGIN:VCARD',
            'VERSION:3.0',
        ];

        // N: Family;Given;Additional;Prefix;Suffix
        $lines[] = 'N:' . implode(';', [
            $this->escape($lastname),
            $this->escape($firstname),
            '',
            $this->escape($prefix),
            '',
        ]);

        // FN is required in vCard 3.0. Fall back to the company if there is no name.
        $fullname = trim(implode(' ', array_filter([$prefix, $firstname, $lastname])));
        $lines[]  = 'FN:' . $this->escape($fullname !== '' ? $fullname : $company);

        if ($jobtitle !== '') {
            $lines[] = 'TITLE:' . $this->escape($jobtitle);
        }

        if ($company !== '') {
            $lines[] = 'ORG:' . $this->escape($company);
        }

        if ($mobile !== '') {
            $lines[] = 'TEL;TYPE=CELL,VOICE:' . $this->escape($mobile);
        }

        if ($office !== '') {
            $lines[] = 'TEL;TYPE=WORK,VOICE:' . $this->escape($office);
        }

        if ($email !== '') {
            $lines[] = 'EMAIL;TYPE=INTERNET:' . $this->escape($email);
        }

        if ($website !== '') {
            // URI value: not text-escaped, but line breaks are removed.
            $lines[] = 'URL:' . preg_replace('/[\r\n]+/', '', $website);
        }

        if ($address !== '') {
            // ADR: PO Box;Extended;Street;Locality;Region;Postal code;Country
            $lines[] = 'ADR;TYPE=WORK:;;' . $this->escape($address) . ';;;;';
        }

        $lines[] = 'END:VCARD';

        return implode("\r\n", $lines);
    }

    /**
     * Escapes a text value according to RFC 2426 (backslash, comma, semicolon and newlines).
     */
    private function escape(string $value): string
    {
        $value = str_replace(['\\', ',', ';'], ['\\\\', '\\,', '\\;'], $value);

        return preg_replace('/\r\n|\r|\n/', '\\n', $value);
    }
}
