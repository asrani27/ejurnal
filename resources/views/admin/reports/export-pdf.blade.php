<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan E-Jurnal</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 11px;
            line-height: 1.4;
            color: #1e293b;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #0f2057;
        }
        .header h1 {
            font-size: 20px;
            color: #0f2057;
            margin-bottom: 5px;
        }
        .header p {
            font-size: 10px;
            color: #64748b;
        }
        .section {
            margin-bottom: 20px;
        }
        .section-title {
            font-size: 13px;
            font-weight: bold;
            color: #0f2057;
            background: #f0f3fa;
            padding: 8px 12px;
            border-left: 4px solid #2563eb;
            margin-bottom: 10px;
        }
        .stats-grid {
            display: table;
            width: 100%;
            margin-bottom: 15px;
        }
        .stats-row {
            display: table-row;
        }
        .stats-cell {
            display: table-cell;
            width: 25%;
            padding: 8px;
            border: 1px solid #e2e8f0;
            text-align: center;
        }
        .stats-cell .label {
            font-size: 9px;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .stats-cell .value {
            font-size: 18px;
            font-weight: bold;
            color: #0f2057;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            font-size: 10px;
        }
        th {
            background: #0f2057;
            color: white;
            padding: 8px 10px;
            text-align: left;
            font-weight: bold;
        }
        td {
            padding: 7px 10px;
            border-bottom: 1px solid #e2e8f0;
        }
        tr:nth-child(even) {
            background: #f8fafc;
        }
        .status-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 9px;
            font-weight: bold;
        }
        .status-submitted { background: #dbeafe; color: #1d4ed8; }
        .status-under_review { background: #ede9fe; color: #7c3aed; }
        .status-revision_required { background: #fef3c7; color: #d97706; }
        .status-approved { background: #d1fae5; color: #059669; }
        .status-rejected { background: #fee2e2; color: #dc2626; }
        .status-published { background: #ccfbf1; color: #0d9488; }
        .chart-bar {
            display: flex;
            align-items: flex-end;
            gap: 4px;
            height: 80px;
            margin-bottom: 8px;
        }
        .bar {
            flex: 1;
            background: linear-gradient(to top, #2563eb, #60a5fa);
            border-radius: 3px 3px 0 0;
            min-height: 5px;
        }
        .bar-labels {
            display: flex;
            gap: 4px;
        }
        .bar-label {
            flex: 1;
            text-align: center;
            font-size: 8px;
            color: #64748b;
        }
        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            font-size: 9px;
            color: #64748b;
        }
        .two-col {
            display: table;
            width: 100%;
            gap: 15px;
        }
        .two-col > div {
            display: table-cell;
            width: 50%;
            vertical-align: top;
        }
        .progress-item {
            margin-bottom: 8px;
        }
        .progress-label {
            display: flex;
            justify-content: space-between;
            margin-bottom: 3px;
            font-size: 10px;
        }
        .progress-bar {
            height: 8px;
            background: #e2e8f0;
            border-radius: 4px;
            overflow: hidden;
        }
        .progress-fill {
            height: 100%;
            border-radius: 4px;
        }
        .user-dist {
            display: flex;
            justify-content: space-around;
            padding: 15px 0;
        }
        .user-item {
            text-align: center;
        }
        .user-circle {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 8px;
            font-size: 16px;
            font-weight: bold;
        }
        .user-circle.authors { background: #dbeafe; color: #1d4ed8; }
        .user-circle.editors { background: #ede9fe; color: #7c3aed; }
        .user-circle.admins { background: #d1fae5; color: #059669; }
        .user-label {
            font-size: 9px;
            color: #64748b;
        }
        .category-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .category-item {
            background: #f8fafc;
            padding: 8px 12px;
            border-radius: 6px;
            text-align: center;
            min-width: 100px;
        }
        .category-count {
            font-size: 14px;
            font-weight: bold;
            color: #0f2057;
        }
        .category-name {
            font-size: 9px;
            color: #64748b;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN E-JURNAL</h1>
        <p>Periode: {{ ucfirst($period) }} | Generated: {{ $generatedAt->format('d M Y H:i:s') }}</p>
    </div>

    <!-- Statistics Overview -->
    <div class="section">
        <div class="section-title">STATISTIK NASKAH</div>
        <div class="stats-grid">
            <div class="stats-row">
                <div class="stats-cell">
                    <div class="value">{{ $manuscriptStats['total'] }}</div>
                    <div class="label">Total Naskah</div>
                </div>
                <div class="stats-cell">
                    <div class="value">{{ $manuscriptStats['submitted'] }}</div>
                    <div class="label">Submitted</div>
                </div>
                <div class="stats-cell">
                    <div class="value">{{ $manuscriptStats['under_review'] }}</div>
                    <div class="label">Under Review</div>
                </div>
                <div class="stats-cell">
                    <div class="value">{{ $manuscriptStats['published'] }}</div>
                    <div class="label">Published</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Manuscript Status Distribution -->
    <div class="section">
        <div class="section-title">DISTRIBUSI STATUS NASKAH</div>
        @php
            $statuses = [
                'submitted' => ['label' => 'Submitted', 'color' => '#2563eb'],
                'under_review' => ['label' => 'Under Review', 'color' => '#7c3aed'],
                'revision_required' => ['label' => 'Revisi', 'color' => '#d97706'],
                'approved' => ['label' => 'Approved', 'color' => '#059669'],
                'rejected' => ['label' => 'Rejected', 'color' => '#dc2626'],
                'published' => ['label' => 'Published', 'color' => '#0d9488'],
            ];
        @endphp
        @foreach($statuses as $key => $status)
            @php
                $count = $manuscriptStats[$key] ?? 0;
                $percentage = $manuscriptStats['total'] > 0 ? ($count / $manuscriptStats['total']) * 100 : 0;
            @endphp
            <div class="progress-item">
                <div class="progress-label">
                    <span>{{ $status['label'] }}</span>
                    <span>{{ $count }} ({{ number_format($percentage, 1) }}%)</span>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: {{ $percentage }}%; background: {{ $status['color'] }};"></div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- User Statistics -->
    <div class="section">
        <div class="section-title">STATISTIK USER</div>
        <div class="stats-grid">
            <div class="stats-row">
                <div class="stats-cell">
                    <div class="value">{{ $userStats['total'] }}</div>
                    <div class="label">Total User</div>
                </div>
                <div class="stats-cell">
                    <div class="value">{{ $userStats['authors'] }}</div>
                    <div class="label">Authors</div>
                </div>
                <div class="stats-cell">
                    <div class="value">{{ $userStats['editors'] }}</div>
                    <div class="label">Editors</div>
                </div>
                <div class="stats-cell">
                    <div class="value">{{ $userStats['admins'] }}</div>
                    <div class="label">Admins</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Monthly Submissions Chart -->
    <div class="section">
        <div class="section-title">SUBMISSION BULANAN (12 BULAN TERAKHIR)</div>
        @php
            $maxCount = max(array_column($monthlySubmissions, 'count')) ?: 1;
        @endphp
        <div class="chart-bar">
            @foreach($monthlySubmissions as $submission)
                <div class="bar" style="height: {{ max(($submission['count'] / $maxCount) * 100, 5) }}%;" title="{{ $submission['month'] }}: {{ $submission['count'] }}"></div>
            @endforeach
        </div>
        <div class="bar-labels">
            @foreach($monthlySubmissions as $submission)
                <div class="bar-label">{{ $submission['month'] }}</div>
            @endforeach
        </div>
    </div>

    <!-- Category Distribution -->
    @if($categoryDistribution->count() > 0)
    <div class="section">
        <div class="section-title">DISTRIBUSI KATEGORI</div>
        <div class="category-grid">
            @foreach($categoryDistribution as $category)
                <div class="category-item">
                    <div class="category-count">{{ $category->manuscripts_count }}</div>
                    <div class="category-name">{{ $category->name }}</div>
                </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- Recent Submissions -->
    <div class="section">
        <div class="section-title">SUBMISSION TERBARU</div>
        @if($recentSubmissions->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Author</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentSubmissions as $manuscript)
                        <tr>
                            <td>{{ Str::limit($manuscript->title, 40) }}</td>
                            <td>{{ $manuscript->author->name ?? '-' }}</td>
                            <td>{{ $manuscript->category->name ?? '-' }}</td>
                            <td>
                                <span class="status-badge status-{{ $manuscript->status }}">
                                    {{ ucfirst(str_replace('_', ' ', $manuscript->status)) }}
                                </span>
                            </td>
                            <td>{{ $manuscript->created_at->format('d M Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p>Tidak ada submission pada periode ini.</p>
        @endif
    </div>

    <div class="footer">
<p>E-Jurnal System | Generated automatically</p>
    </div>
</body>
</html>
