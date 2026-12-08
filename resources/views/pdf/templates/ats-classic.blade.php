@php
    $accent = $cv['design']['accent_color'];
    $p = $cv['personal'];
    $contacts = array_values(array_filter([
        $p['email'],
        $p['phone'],
        $p['location'],
        $p['linkedin'],
        $p['website'],
    ]));
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        @page { margin: 14mm 15mm; }
        body {
            font-family: '{{ $fontFamily }}', DejaVu Sans, sans-serif;
            font-size: 9.5pt;
            line-height: 1.48;
            color: #1e293b;
            margin: 0;
            padding: 0;
        }
        table { width: 100%; border-collapse: collapse; }
        .header {
            border-bottom: 2px solid {{ $accent }};
            padding-bottom: 10px;
            margin-bottom: 14px;
        }
        .name {
            font-size: 20pt;
            font-weight: bold;
            color: #0f172a;
            margin: 0;
            line-height: 1.15;
        }
        .headline {
            font-size: 11pt;
            font-weight: bold;
            color: {{ $accent }};
            margin: 3px 0 6px 0;
        }
        .contacts {
            font-size: 8.5pt;
            color: #475569;
        }
        .photo {
            width: 64px;
            height: 64px;
            border-radius: 6px;
            border: 1px solid #cbd5e1;
            object-fit: cover;
        }
        .section { margin-top: 13px; }
        .section-title {
            font-size: 8.5pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: {{ $accent }};
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 3px;
            margin: 0 0 7px 0;
        }
        .item { margin-bottom: 9px; page-break-inside: avoid; }
        .item-title { font-size: 10pt; font-weight: bold; color: #0f172a; }
        .item-period { font-size: 8.5pt; color: #64748b; text-align: right; white-space: nowrap; }
        .item-sub { font-size: 9pt; color: #475569; font-weight: bold; margin-top: 1px; }
        ul.bullets { margin: 4px 0 0 0; padding-left: 16px; }
        ul.bullets li { margin-bottom: 2px; color: #334155; font-size: 9pt; }
        .skill-tag {
            display: inline-block;
            background-color: #f1f5f9;
            color: #1e293b;
            padding: 3px 7px;
            margin: 0 4px 4px 0;
            border-radius: 3px;
            font-size: 8.5pt;
        }
        .muted { color: #64748b; font-size: 8.5pt; }
        .link-text { color: {{ $accent }}; font-size: 8.5pt; }
    </style>
</head>
<body>
    <div class="header">
        <table>
            <tr>
                <td style="vertical-align: top;">
                    <div class="name">{{ $p['full_name'] }}</div>
                    @if ($p['headline'] !== '')
                        <div class="headline">{{ $p['headline'] }}</div>
                    @endif
                    @if (count($contacts) > 0)
                        <div class="contacts">{{ implode('  •  ', $contacts) }}</div>
                    @endif
                </td>
                @if ($p['photo'] !== '')
                    <td style="width: 74px; text-align: right; vertical-align: top;">
                        <img src="{{ $p['photo'] }}" class="photo" alt="Foto">
                    </td>
                @endif
            </tr>
        </table>
    </div>

    @if ($p['summary'] !== '')
        <div class="section" style="margin-top: 0;">
            <div class="section-title">Ringkasan Profil</div>
            <div style="text-align: justify; color: #334155;">{!! nl2br(e($p['summary'])) !!}</div>
        </div>
    @endif

    @if (count($cv['experiences']) > 0)
        <div class="section">
            <div class="section-title">Pengalaman Kerja</div>
            @foreach ($cv['experiences'] as $exp)
                <div class="item">
                    <table>
                        <tr>
                            <td class="item-title">{{ $exp['position'] }}</td>
                            <td class="item-period">{{ $exp['period'] }}</td>
                        </tr>
                    </table>
                    @if ($exp['company'] !== '' || $exp['location'] !== '')
                        <div class="item-sub">
                            {{ $exp['company'] }}@if ($exp['company'] !== '' && $exp['location'] !== '') — @endif{{ $exp['location'] }}
                        </div>
                    @endif
                    @if (count($exp['bullets']) > 0)
                        <ul class="bullets">
                            @foreach ($exp['bullets'] as $line)
                                <li>{{ $line }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    @if (count($cv['educations']) > 0)
        <div class="section">
            <div class="section-title">Pendidikan</div>
            @foreach ($cv['educations'] as $edu)
                <div class="item">
                    <table>
                        <tr>
                            <td class="item-title">{{ $edu['degree'] }}</td>
                            <td class="item-period">{{ $edu['period'] }}</td>
                        </tr>
                    </table>
                    <div class="muted">
                        <strong>{{ $edu['institution'] }}</strong>
                        @if ($edu['gpa'] !== '') • {{ $edu['gpa'] }} @endif
                    </div>
                    @if ($edu['notes'] !== '')
                        <div class="muted" style="margin-top: 2px;">{{ $edu['notes'] }}</div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    @if (count($cv['skills']) > 0)
        <div class="section">
            <div class="section-title">Keahlian</div>
            <div>
                @foreach ($cv['skills'] as $skill)
                    <span class="skill-tag">
                        {{ $skill['name'] }}@if ($skill['level'] !== '') <span style="color: #64748b;">({{ $skill['level'] }})</span>@endif
                    </span>
                @endforeach
            </div>
        </div>
    @endif

    @if (count($cv['projects']) > 0)
        <div class="section">
            <div class="section-title">Proyek Pilihan</div>
            @foreach ($cv['projects'] as $proj)
                <div class="item">
                    <table>
                        <tr>
                            <td class="item-title">
                                {{ $proj['name'] }}
                                @if ($proj['role'] !== '')
                                    <span style="font-weight: normal; color: #64748b;"> — {{ $proj['role'] }}</span>
                                @endif
                            </td>
                            <td class="item-period">{{ $proj['period'] }}</td>
                        </tr>
                    </table>
                    @if ($proj['link'] !== '')
                        <div class="link-text">{{ $proj['link'] }}</div>
                    @endif
                    @if ($proj['description'] !== '')
                        <div style="margin-top: 2px; color: #334155;">{{ $proj['description'] }}</div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    @if (count($cv['certifications']) > 0 || count($cv['languages']) > 0)
        <div class="section">
            <table>
                <tr>
                    @if (count($cv['certifications']) > 0)
                        <td style="width: 50%; vertical-align: top; padding-right: 12px;">
                            <div class="section-title">Sertifikasi</div>
                            @foreach ($cv['certifications'] as $cert)
                                <div style="margin-bottom: 5px;">
                                    <div style="font-weight: bold; font-size: 9pt;">{{ $cert['name'] }}</div>
                                    <div class="muted">
                                        {{ $cert['issuer'] }}@if ($cert['issuer'] !== '' && $cert['year'] !== '') • @endif{{ $cert['year'] }}
                                    </div>
                                </div>
                            @endforeach
                        </td>
                    @endif
                    @if (count($cv['languages']) > 0)
                        <td style="width: 50%; vertical-align: top; padding-left: {{ count($cv['certifications']) > 0 ? '12px' : '0' }};">
                            <div class="section-title">Bahasa</div>
                            @foreach ($cv['languages'] as $lang)
                                <div style="margin-bottom: 4px; font-size: 9pt;">
                                    <strong>{{ $lang['name'] }}</strong>
                                    @if ($lang['level'] !== '')
                                        <span class="muted"> — {{ $lang['level'] }}</span>
                                    @endif
                                </div>
                            @endforeach
                        </td>
                    @endif
                </tr>
            </table>
        </div>
    @endif
</body>
</html>
