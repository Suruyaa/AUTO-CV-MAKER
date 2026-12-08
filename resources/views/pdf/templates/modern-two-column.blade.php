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
            line-height: 1.45;
            color: #1e293b;
            margin: 0;
            padding: 0;
        }
        table.layout {
            width: 100%;
            height: 297mm;
            border-collapse: collapse;
        }
        td.sidebar {
            width: 33%;
            background-color: {{ $accent }};
            color: #ffffff;
            vertical-align: top;
            padding: 24px 18px;
        }
        td.main {
            width: 67%;
            background-color: #ffffff;
            vertical-align: top;
            padding: 24px 24px;
        }
        .photo-wrap { text-align: center; margin-bottom: 16px; }
        .photo {
            width: 82px;
            height: 82px;
            border-radius: 41px;
            border: 3px solid rgba(255, 255, 255, 0.35);
            object-fit: cover;
        }
        .sb-section { margin-top: 16px; }
        .sb-title {
            font-size: 8pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1.3px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.28);
            padding-bottom: 3px;
            margin-bottom: 8px;
            color: #ffffff;
        }
        .sb-label { font-size: 7.2pt; text-transform: uppercase; color: rgba(255, 255, 255, 0.72); }
        .sb-val { font-size: 8.5pt; color: #ffffff; margin-bottom: 6px; word-wrap: break-word; }
        .sb-skill {
            background-color: rgba(255, 255, 255, 0.14);
            padding: 4px 7px;
            border-radius: 3px;
            margin-bottom: 5px;
        }
        .sb-skill-name { font-size: 8.5pt; font-weight: bold; color: #ffffff; }
        .sb-skill-lvl { font-size: 7.4pt; color: rgba(255, 255, 255, 0.78); }

        .name {
            font-size: 20pt;
            font-weight: bold;
            color: {{ $accent }};
            line-height: 1.15;
            margin: 0;
        }
        .headline {
            font-size: 10.5pt;
            font-weight: bold;
            color: #475569;
            margin-top: 3px;
        }
        .main-header {
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 11px;
            margin-bottom: 14px;
        }
        .section { margin-top: 13px; }
        .section-title {
            font-size: 8.5pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1.3px;
            color: {{ $accent }};
            margin: 0 0 7px 0;
        }
        .exp-item {
            border-left: 2px solid #e2e8f0;
            padding-left: 10px;
            margin-bottom: 10px;
            page-break-inside: avoid;
        }
        table.row-head { width: 100%; border-collapse: collapse; }
        .item-title { font-size: 9.6pt; font-weight: bold; color: #0f172a; }
        .item-period { font-size: 8pt; font-weight: bold; color: #64748b; text-align: right; white-space: nowrap; }
        .item-sub { font-size: 8.6pt; font-weight: bold; color: #475569; margin-top: 1px; }
        ul.bullets { margin: 4px 0 0 0; padding-left: 15px; }
        ul.bullets li { margin-bottom: 2px; font-size: 8.6pt; color: #334155; }
        .muted { font-size: 8.4pt; color: #64748b; }
    </style>
</head>
<body>
    <table class="layout">
        <tr>
            <td class="sidebar">
                @if ($p['photo'] !== '')
                    <div class="photo-wrap">
                        <img src="{{ $p['photo'] }}" class="photo" alt="Foto">
                    </div>
                @endif

                <div class="sb-section" style="margin-top: 0;">
                    <div class="sb-title">Kontak</div>
                    @if ($p['email'] !== '')
                        <div class="sb-label">Email</div>
                        <div class="sb-val">{{ $p['email'] }}</div>
                    @endif
                    @if ($p['phone'] !== '')
                        <div class="sb-label">Telepon</div>
                        <div class="sb-val">{{ $p['phone'] }}</div>
                    @endif
                    @if ($p['location'] !== '')
                        <div class="sb-label">Domisili</div>
                        <div class="sb-val">{{ $p['location'] }}</div>
                    @endif
                    @if ($p['linkedin'] !== '')
                        <div class="sb-label">LinkedIn</div>
                        <div class="sb-val">{{ $p['linkedin'] }}</div>
                    @endif
                    @if ($p['website'] !== '')
                        <div class="sb-label">Portfolio</div>
                        <div class="sb-val">{{ $p['website'] }}</div>
                    @endif
                </div>

                @if (count($cv['skills']) > 0)
                    <div class="sb-section">
                        <div class="sb-title">Keahlian</div>
                        @foreach ($cv['skills'] as $skill)
                            <div class="sb-skill">
                                <div class="sb-skill-name">{{ $skill['name'] }}</div>
                                @if ($skill['level'] !== '')
                                    <div class="sb-skill-lvl">{{ $skill['level'] }}</div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif

                @if (count($cv['languages']) > 0)
                    <div class="sb-section">
                        <div class="sb-title">Bahasa</div>
                        @foreach ($cv['languages'] as $lang)
                            <div style="margin-bottom: 5px;">
                                <div style="font-size: 8.6pt; font-weight: bold;">{{ $lang['name'] }}</div>
                                @if ($lang['level'] !== '')
                                    <div class="sb-skill-lvl">{{ $lang['level'] }}</div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif

                @if (count($cv['certifications']) > 0)
                    <div class="sb-section">
                        <div class="sb-title">Sertifikasi</div>
                        @foreach ($cv['certifications'] as $cert)
                            <div style="margin-bottom: 6px;">
                                <div style="font-size: 8.5pt; font-weight: bold;">{{ $cert['name'] }}</div>
                                <div class="sb-skill-lvl">
                                    {{ $cert['issuer'] }}@if ($cert['issuer'] !== '' && $cert['year'] !== '') • @endif{{ $cert['year'] }}
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </td>

            <td class="main">
                <div class="main-header">
                    <div class="name">{{ $p['full_name'] }}</div>
                    @if ($p['headline'] !== '')
                        <div class="headline">{{ $p['headline'] }}</div>
                    @endif
                </div>

                @if ($p['summary'] !== '')
                    <div class="section" style="margin-top: 0;">
                        <div class="section-title">Tentang Saya</div>
                        <div style="font-size: 8.9pt; color: #334155;">{!! nl2br(e($p['summary'])) !!}</div>
                    </div>
                @endif

                @if (count($cv['experiences']) > 0)
                    <div class="section">
                        <div class="section-title">Pengalaman Kerja</div>
                        @foreach ($cv['experiences'] as $exp)
                            <div class="exp-item">
                                <table class="row-head">
                                    <tr>
                                        <td class="item-title">{{ $exp['position'] }}</td>
                                        <td class="item-period">{{ $exp['period'] }}</td>
                                    </tr>
                                </table>
                                @if ($exp['company'] !== '' || $exp['location'] !== '')
                                    <div class="item-sub">
                                        {{ $exp['company'] }}@if ($exp['company'] !== '' && $exp['location'] !== '') • @endif{{ $exp['location'] }}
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
                            <div style="margin-bottom: 8px; page-break-inside: avoid;">
                                <table class="row-head">
                                    <tr>
                                        <td class="item-title">{{ $edu['degree'] }}</td>
                                        <td class="item-period">{{ $edu['period'] }}</td>
                                    </tr>
                                </table>
                                <div class="muted">
                                    <strong>{{ $edu['institution'] }}</strong>@if ($edu['gpa'] !== '') • {{ $edu['gpa'] }}@endif
                                </div>
                                @if ($edu['notes'] !== '')
                                    <div class="muted" style="margin-top: 2px;">{{ $edu['notes'] }}</div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif

                @if (count($cv['projects']) > 0)
                    <div class="section">
                        <div class="section-title">Proyek Pilihan</div>
                        @foreach ($cv['projects'] as $proj)
                            <div style="margin-bottom: 8px; page-break-inside: avoid;">
                                <table class="row-head">
                                    <tr>
                                        <td class="item-title">
                                            {{ $proj['name'] }}
                                            @if ($proj['role'] !== '')
                                                <span style="font-weight: normal; color: #64748b;"> ({{ $proj['role'] }})</span>
                                            @endif
                                        </td>
                                        <td class="item-period">{{ $proj['period'] }}</td>
                                    </tr>
                                </table>
                                @if ($proj['link'] !== '')
                                    <div style="font-size: 8.2pt; color: {{ $accent }};">{{ $proj['link'] }}</div>
                                @endif
                                @if ($proj['description'] !== '')
                                    <div style="font-size: 8.7pt; color: #334155; margin-top: 2px;">{{ $proj['description'] }}</div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </td>
        </tr>
    </table>
</body>
</html>
