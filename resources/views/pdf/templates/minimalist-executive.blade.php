@php
    $accent = $cv['design']['accent_color'];
    $p = $cv['personal'];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        @page { margin: 0; }
        body {
            font-family: '{{ $fontFamily }}', DejaVu Sans, sans-serif;
            font-size: 9.2pt;
            line-height: 1.48;
            color: #1e293b;
            margin: 0;
            padding: 0;
        }
        .top-bar { height: 7px; background-color: {{ $accent }}; width: 100%; }
        .container { padding: 26px 34px 28px 34px; }
        table { width: 100%; border-collapse: collapse; }
        .header {
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 14px;
            margin-bottom: 14px;
        }
        .photo {
            width: 56px;
            height: 56px;
            border-radius: 28px;
            border: 1px solid #cbd5e1;
            object-fit: cover;
        }
        .name { font-size: 19pt; font-weight: bold; color: #0f172a; line-height: 1.15; }
        .headline { font-size: 10pt; font-weight: bold; color: {{ $accent }}; margin-top: 2px; }
        .contact-col { text-align: right; font-size: 8.2pt; color: #475569; line-height: 1.5; vertical-align: middle; }
        .summary-box {
            border-left: 3px solid {{ $accent }};
            padding-left: 11px;
            margin-bottom: 15px;
            color: #334155;
            font-size: 9.1pt;
        }
        .section { margin-top: 14px; }
        .section-title {
            font-size: 8pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1.6px;
            color: {{ $accent }};
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 3px;
            margin-bottom: 9px;
        }
        .col-date { width: 25%; vertical-align: top; font-size: 8.3pt; color: #64748b; padding-right: 10px; }
        .col-body { width: 75%; vertical-align: top; }
        .row-item { margin-bottom: 10px; page-break-inside: avoid; }
        .item-title { font-size: 9.6pt; font-weight: bold; color: #0f172a; }
        .item-sub { font-size: 8.6pt; color: #475569; margin-top: 1px; }
        ul.bullets { margin: 4px 0 0 0; padding-left: 15px; }
        ul.bullets li { margin-bottom: 2px; font-size: 8.7pt; color: #334155; }
        .skill-chip {
            display: inline-block;
            border: 1px solid #cbd5e1;
            border-radius: 3px;
            padding: 2px 7px;
            font-size: 8.2pt;
            color: #334155;
            margin: 0 4px 4px 0;
        }
        .footer-grid {
            border-top: 1px solid #e2e8f0;
            padding-top: 12px;
            margin-top: 16px;
        }
    </style>
</head>
<body>
    <div class="top-bar"></div>
    <div class="container">
        <div class="header">
            <table>
                <tr>
                    @if ($p['photo'] !== '')
                        <td style="width: 68px; vertical-align: middle;">
                            <img src="{{ $p['photo'] }}" class="photo" alt="Foto">
                        </td>
                    @endif
                    <td style="vertical-align: middle;">
                        <div class="name">{{ $p['full_name'] }}</div>
                        @if ($p['headline'] !== '')
                            <div class="headline">{{ $p['headline'] }}</div>
                        @endif
                    </td>
                    <td class="contact-col">
                        @if ($p['email'] !== '') <div>{{ $p['email'] }}</div> @endif
                        @if ($p['phone'] !== '') <div>{{ $p['phone'] }}</div> @endif
                        @if ($p['location'] !== '') <div>{{ $p['location'] }}</div> @endif
                        @if ($p['linkedin'] !== '' || $p['website'] !== '')
                            <div>
                                {{ $p['linkedin'] }}@if ($p['linkedin'] !== '' && $p['website'] !== '') | @endif{{ $p['website'] }}
                            </div>
                        @endif
                    </td>
                </tr>
            </table>
        </div>

        @if ($p['summary'] !== '')
            <div class="summary-box">{!! nl2br(e($p['summary'])) !!}</div>
        @endif

        @if (count($cv['experiences']) > 0)
            <div class="section">
                <div class="section-title">Pengalaman</div>
                @foreach ($cv['experiences'] as $exp)
                    <div class="row-item">
                        <table>
                            <tr>
                                <td class="col-date">
                                    <div style="font-weight: bold;">{{ $exp['period'] }}</div>
                                    @if ($exp['location'] !== '')
                                        <div style="font-size: 7.8pt; color: #94a3b8; margin-top: 1px;">{{ $exp['location'] }}</div>
                                    @endif
                                </td>
                                <td class="col-body">
                                    <div class="item-title">{{ $exp['position'] }}</div>
                                    @if ($exp['company'] !== '')
                                        <div class="item-sub">{{ $exp['company'] }}</div>
                                    @endif
                                    @if (count($exp['bullets']) > 0)
                                        <ul class="bullets">
                                            @foreach ($exp['bullets'] as $line)
                                                <li>{{ $line }}</li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                @endforeach
            </div>
        @endif

        @if (count($cv['educations']) > 0)
            <div class="section">
                <div class="section-title">Pendidikan</div>
                @foreach ($cv['educations'] as $edu)
                    <div class="row-item">
                        <table>
                            <tr>
                                <td class="col-date">{{ $edu['period'] }}</td>
                                <td class="col-body">
                                    <div class="item-title">{{ $edu['degree'] }}</div>
                                    <div class="item-sub">
                                        {{ $edu['institution'] }}@if ($edu['gpa'] !== '') • {{ $edu['gpa'] }}@endif
                                    </div>
                                    @if ($edu['notes'] !== '')
                                        <div style="font-size: 8.3pt; color: #64748b; margin-top: 2px;">{{ $edu['notes'] }}</div>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                @endforeach
            </div>
        @endif

        @if (count($cv['projects']) > 0)
            <div class="section">
                <div class="section-title">Proyek</div>
                @foreach ($cv['projects'] as $proj)
                    <div class="row-item">
                        <table>
                            <tr>
                                <td class="col-date">{{ $proj['period'] }}</td>
                                <td class="col-body">
                                    <div class="item-title">
                                        {{ $proj['name'] }}
                                        @if ($proj['role'] !== '')
                                            <span style="font-weight: normal; color: #64748b;"> — {{ $proj['role'] }}</span>
                                        @endif
                                    </div>
                                    @if ($proj['link'] !== '')
                                        <div style="font-size: 8.1pt; color: {{ $accent }};">{{ $proj['link'] }}</div>
                                    @endif
                                    @if ($proj['description'] !== '')
                                        <div style="font-size: 8.6pt; color: #334155; margin-top: 2px;">{{ $proj['description'] }}</div>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                @endforeach
            </div>
        @endif

        @if (count($cv['skills']) > 0 || count($cv['certifications']) > 0 || count($cv['languages']) > 0)
            <div class="footer-grid">
                <table>
                    <tr>
                        <td style="width: 58%; vertical-align: top; padding-right: 16px;">
                            @if (count($cv['skills']) > 0)
                                <div class="section-title" style="border-bottom: none; margin-bottom: 5px;">Keahlian</div>
                                <div>
                                    @foreach ($cv['skills'] as $skill)
                                        <span class="skill-chip">{{ $skill['name'] }}</span>
                                    @endforeach
                                </div>
                            @endif
                        </td>
                        <td style="width: 42%; vertical-align: top;">
                            @if (count($cv['certifications']) > 0)
                                <div class="section-title" style="border-bottom: none; margin-bottom: 4px;">Sertifikasi</div>
                                @foreach ($cv['certifications'] as $cert)
                                    <div style="font-size: 8.4pt; margin-bottom: 3px;">
                                        <strong>{{ $cert['name'] }}</strong>
                                        @if ($cert['year'] !== '') <span style="color: #64748b;">({{ $cert['year'] }})</span>@endif
                                    </div>
                                @endforeach
                            @endif

                            @if (count($cv['languages']) > 0)
                                <div class="section-title" style="border-bottom: none; margin-top: 9px; margin-bottom: 4px;">Bahasa</div>
                                @foreach ($cv['languages'] as $lang)
                                    <div style="font-size: 8.4pt; margin-bottom: 2px;">
                                        <strong>{{ $lang['name'] }}</strong>
                                        @if ($lang['level'] !== '') <span style="color: #64748b;"> — {{ $lang['level'] }}</span>@endif
                                    </div>
                                @endforeach
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        @endif
    </div>
</body>
</html>
