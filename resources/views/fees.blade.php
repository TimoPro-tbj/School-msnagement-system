<x-layout>
    <style>
        .fees-shell {
            --surface: var(--bg-surface, var(--card-bg, var(--surface-1, #ffffff)));
            --surface-subtle: var(--bg-subtle, var(--surface-2, #f8fafc));
            --surface-header: var(--table-header-bg, var(--bg-muted, #f1f5f9));
            --text-main: var(--text-primary, var(--text-color, #0f172a));
            --text-body: var(--text-secondary, var(--text-color, #1e293b));
            --text-muted: var(--text-muted, #64748b);
            --border-subtle: var(--border-color, var(--border, #e2e8f0));
            --border-input: var(--input-border, var(--border-color, #cbd5e1));
            --accent-color: var(--accent, var(--primary, #2563eb));
            --accent-ring: color-mix(in srgb, var(--accent-color) 18%, transparent);
            --primary-btn-text: var(--btn-primary-text, #ffffff);
            --secondary-btn-bg: var(--btn-secondary-bg, #0f172a);
            --secondary-btn-text: var(--btn-secondary-text, #ffffff);
            --positive-text: #15803d;
            --warning-text: #b45309;
            --danger-text: #b91c1c;

            max-width: 1280px;
            margin: 2rem auto;
            padding: 2rem;
            background: var(--surface);
            color: var(--text-body);
            border-radius: 18px;
            border: 1px solid var(--border-subtle);
            box-shadow: var(--shadow-md, 0 14px 36px rgba(15, 23, 42, 0.08));
        }

        :root[data-theme="dark"] .fees-shell,
        :root.dark .fees-shell,
        body.dark .fees-shell,
        body[data-theme="dark"] .fees-shell,
        .dark .fees-shell,
        [data-theme="dark"] .fees-shell {
            --surface: #0b1120;
            --surface-subtle: #111827;
            --surface-header: #1e293b;
            --text-main: #f8fafc;
            --text-body: #e2e8f0;
            --text-muted: #94a3b8;
            --border-subtle: #1e293b;
            --border-input: #334155;
            --secondary-btn-bg: #1e293b;
            --secondary-btn-text: #f8fafc;
            --positive-text: #4ade80;
            --warning-text: #fbbf24;
            --danger-text: #f87171;
        }

        .fees-shell input,
        .fees-shell select,
        .fees-shell option {
            background-color: var(--surface);
            color: var(--text-main);
        }

        .fees-shell input::placeholder {
            color: var(--text-muted);
            opacity: 1;
        }

        .fees-top {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            padding-bottom: 1.25rem;
            margin-bottom: 1.5rem;
            border-bottom: 1px solid var(--border-subtle);
        }

        .fees-title {
            margin: 0;
            font-size: 1.65rem;
            font-weight: 800;
            color: var(--text-main);
        }

        .fees-subtitle {
            font-size: 0.85rem;
            color: var(--text-muted);
            margin-top: 0.2rem;
        }

        .term-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.45rem 0.9rem;
            border-radius: 999px;
            font-size: 0.82rem;
            font-weight: 700;
            background: color-mix(in srgb, var(--accent-color) 14%, transparent);
            color: var(--accent-color);
            border: 1px solid color-mix(in srgb, var(--accent-color) 32%, transparent);
        }

        .term-pill.expired {
            background: rgba(220, 38, 38, 0.14);
            color: var(--danger-text);
            border-color: rgba(220, 38, 38, 0.35);
        }

        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 1rem;
            margin-bottom: 1.75rem;
        }

        .kpi-card {
            background: linear-gradient(135deg, var(--surface-subtle) 0%, var(--surface-header) 100%);
            border: 1px solid var(--border-subtle);
            border-radius: 12px;
            padding: 1.1rem 1.25rem;
        }

        .kpi-label {
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text-muted);
        }

        .kpi-value {
            margin-top: 0.35rem;
            font-size: 1.4rem;
            font-weight: 800;
            color: var(--text-main);
        }

        .kpi-value.positive {
            color: var(--positive-text);
        }

        .kpi-value.warning {
            color: var(--warning-text);
        }

        .alert-success {
            background: rgba(22, 163, 74, 0.14);
            border: 1px solid rgba(22, 163, 74, 0.35);
            color: var(--positive-text);
            padding: 0.85rem 1rem;
            border-radius: 10px;
            margin-bottom: 1.25rem;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .alert-error {
            background: rgba(220, 38, 38, 0.14);
            border: 1px solid rgba(220, 38, 38, 0.35);
            color: var(--danger-text);
            padding: 0.85rem 1rem;
            border-radius: 10px;
            margin-bottom: 1.25rem;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .fees-grid {
            display: grid;
            grid-template-columns: 360px 1fr;
            gap: 2rem;
            align-items: start;
        }

        .invoice-panel {
            background: var(--surface-subtle);
            border: 1px solid var(--border-subtle);
            border-radius: 14px;
            padding: 1.5rem;
        }

        .invoice-panel h3 {
            margin: 0 0 1rem 0;
            font-size: 1.1rem;
            font-weight: 800;
            color: var(--text-main);
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 0.4rem;
            margin-bottom: 1rem;
        }

        .field label {
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--text-muted);
        }

        .field input,
        .field select {
            padding: 0.7rem 0.9rem;
            border: 1px solid var(--border-input);
            border-radius: 8px;
            font-size: 0.92rem;
            background: var(--surface);
            color: var(--text-main);
            outline: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .field input:focus,
        .field select:focus {
            border-color: var(--accent-color);
            box-shadow: 0 0 0 3px var(--accent-ring);
        }

        .btn-issue {
            width: 100%;
            background: var(--accent-color);
            color: var(--primary-btn-text);
            border: none;
            border-radius: 9px;
            padding: 0.8rem 1.2rem;
            font-weight: 700;
            font-size: 0.92rem;
            cursor: pointer;
            transition: opacity 0.15s ease;
        }

        .btn-issue:hover {
            opacity: 0.92;
        }

        .ledger-card {
            background: var(--surface);
            border: 1px solid var(--border-subtle);
            border-radius: 14px;
            overflow: hidden;
        }

        .ledger-toolbar {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 0.75rem;
            padding: 1rem 1.25rem;
            background: var(--surface-subtle);
            border-bottom: 1px solid var(--border-subtle);
        }

        .ledger-toolbar label {
            font-size: 0.78rem;
            font-weight: 700;
            color: var(--text-muted);
        }

        .ledger-toolbar select,
        .ledger-toolbar input {
            padding: 0.5rem 0.75rem;
            border: 1px solid var(--border-input);
            border-radius: 8px;
            font-size: 0.85rem;
            background: var(--surface);
            color: var(--text-main);
            outline: none;
        }

        .ledger-toolbar select:focus,
        .ledger-toolbar input:focus {
            border-color: var(--accent-color);
            box-shadow: 0 0 0 3px var(--accent-ring);
        }

        .fees-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.88rem;
        }

        .fees-table th {
            text-align: left;
            padding: 0.85rem 1.1rem;
            font-size: 0.74rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text-muted);
            background: var(--surface-header);
            border-bottom: 1px solid var(--border-subtle);
        }

        .fees-table td {
            padding: 0.95rem 1.1rem;
            border-bottom: 1px solid var(--border-subtle);
            color: var(--text-body);
            vertical-align: middle;
        }

        .fees-table tbody tr:last-child td {
            border-bottom: none;
        }

        .sub-meta {
            font-size: 0.76rem;
            color: var(--text-muted);
        }

        .amt-paid {
            font-size: 0.78rem;
            color: var(--positive-text);
            font-weight: 600;
        }

        .amt-bal {
            font-size: 0.76rem;
            color: var(--warning-text);
            font-weight: 600;
        }

        .status-badge {
            display: inline-block;
            padding: 0.22rem 0.65rem;
            border-radius: 999px;
            font-size: 0.72rem;
            font-weight: 800;
            text-transform: uppercase;
        }

        .status-paid {
            background: rgba(22, 163, 74, 0.15);
            color: var(--positive-text);
        }

        .status-partial {
            background: color-mix(in srgb, var(--accent-color) 16%, transparent);
            color: var(--accent-color);
        }

        .status-pending {
            background: rgba(217, 119, 6, 0.16);
            color: var(--warning-text);
        }

        .pay-form {
            display: flex;
            gap: 0.45rem;
            align-items: center;
        }

        .pay-form input {
            width: 105px;
            padding: 0.4rem 0.55rem;
            border: 1px solid var(--border-input);
            border-radius: 7px;
            font-size: 0.82rem;
            background: var(--surface);
            color: var(--text-main);
        }

        .btn-pay {
            background: var(--secondary-btn-bg);
            color: var(--secondary-btn-text);
            border: 1px solid var(--border-subtle);
            border-radius: 7px;
            padding: 0.42rem 0.75rem;
            font-size: 0.78rem;
            font-weight: 700;
            cursor: pointer;
        }

        .receipt-link {
            display: inline-block;
            margin-top: 0.35rem;
            font-size: 0.78rem;
            font-weight: 700;
            color: var(--accent-color);
            text-decoration: none;
        }

        .receipt-link:hover {
            text-decoration: underline;
        }

        @media (max-width: 960px) {
            .fees-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="fees-shell">
        <div class="fees-top">
            <div>
                <h2 class="fees-title">Term-Linked Fee Ledger &amp; Auto Top-Up</h2>
                <div class="fees-subtitle">
                    Excess payments automatically top up or carry over into the next academic term.
                </div>
            </div>

            @if($activeTerm)
                <span class="term-pill {{ $activeTerm->isExpired() ? 'expired' : '' }}">
                    Active Term: {{ $activeTerm->name }} ({{ $activeTerm->year }})
                    @if($activeTerm->ends_at)
                        - Ends {{ $activeTerm->ends_at->format('M d, Y') }}
                        {{ $activeTerm->isExpired() ? '(Expired)' : '' }}
                    @endif
                </span>
            @endif
        </div>

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert-error">{{ $errors->first() }}</div>
        @endif

        <div class="kpi-grid">
            <div class="kpi-card">
                <div class="kpi-label">Total Billed</div>
                <div class="kpi-value">{{ number_format($totalBilled, 2) }}</div>
            </div>
            <div class="kpi-card">
                <div class="kpi-label">Total Collected</div>
                <div class="kpi-value positive">{{ number_format($totalCollected, 2) }}</div>
            </div>
            <div class="kpi-card">
                <div class="kpi-label">Outstanding Balance</div>
                <div class="kpi-value warning">{{ number_format($totalBalance, 2) }}</div>
            </div>
        </div>

        <div class="fees-grid">
            <div class="invoice-panel">
                <h3>Issue Term Invoice</h3>
                <form action="{{ route('fees.store') }}" method="POST">
                    @csrf

                    <div class="field">
                        <label>Academic Term</label>
                        <select name="academic_term_id" required>
                            @foreach($terms as $t)
                                <option value="{{ $t->id }}" {{ (old('academic_term_id', $activeTerm?->id) == $t->id) ? 'selected' : '' }}>
                                    {{ $t->name }} ({{ $t->year }}) {{ $t->isExpired() ? '[Expired]' : ($t->is_active ? '[Active]' : '') }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field">
                        <label>Student</label>
                        <select name="student_id" required>
                            <option value="">Choose student...</option>
                            @foreach($students as $st)
                                <option value="{{ $st->id }}" {{ old('student_id') == $st->id ? 'selected' : '' }}>
                                    {{ $st->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field">
                        <label>Fee Title</label>
                        <input type="text" name="title" value="{{ old('title') }}" required placeholder="e.g. Tuition & Lab Fee">
                    </div>

                    <div class="field">
                        <label>Amount Due</label>
                        <input type="number" step="0.01" min="0.01" name="amount" value="{{ old('amount') }}" required placeholder="0.00">
                    </div>

                    <div class="field">
                        <label>Due Date</label>
                        <input type="date" name="due_date" value="{{ old('due_date', now()->addDays(14)->toDateString()) }}" required>
                    </div>

                    <button type="submit" class="btn-issue">Issue Invoice</button>
                </form>
            </div>

            <div class="ledger-card">
                <form method="GET" action="{{ route('fees.index') }}" class="ledger-toolbar">
                    <div style="display:flex; gap:0.6rem; flex-wrap:wrap; align-items:center;">
                        <label>Term:</label>
                        <select name="term_id" onchange="this.form.submit()">
                            <option value="all" {{ (string) $selectedTermId === 'all' ? 'selected' : '' }}>All Terms</option>
                            @foreach($terms as $t)
                                <option value="{{ $t->id }}" {{ (string) $selectedTermId === (string) $t->id ? 'selected' : '' }}>
                                    {{ $t->name }} ({{ $t->year }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <input type="text" id="feeSearch" placeholder="Filter by student or title...">
                </form>

                <div style="overflow-x:auto;">
                    <table class="fees-table" id="feesTable">
                        <thead>
                            <tr>
                                <th>Student &amp; Term</th>
                                <th>Fee Title</th>
                                <th>Billed / Paid</th>
                                <th>Status</th>
                                <th>Record Payment / Top-Up</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($fees as $fee)
                                @php
                                    $balance = max(0, (float) $fee->amount - (float) $fee->amount_paid);
                                @endphp
                                <tr class="fee-row">
                                    <td>
                                        <strong>{{ $fee->student->name ?? 'Unknown' }}</strong><br>
                                        <span class="sub-meta">
                                            {{ $fee->term?->name ?? 'Unassigned Term' }} {{ $fee->term?->year ? "({$fee->term->year})" : '' }}
                                        </span>
                                    </td>
                                    <td class="fee-title-cell">
                                        {{ $fee->title }}<br>
                                        <span class="sub-meta">Due: {{ $fee->due_date }}</span>
                                    </td>
                                    <td>
                                        <strong>{{ number_format($fee->amount, 2) }}</strong><br>
                                        <span class="amt-paid">Paid: {{ number_format($fee->amount_paid, 2) }}</span><br>
                                        <span class="amt-bal">Bal: {{ number_format($balance, 2) }}</span>
                                    </td>
                                    <td>
                                        <span class="status-badge status-{{ $fee->status }}">{{ $fee->status }}</span>
                                    </td>
                                    <td>
                                        <form action="{{ route('fees.update', $fee->id) }}" method="POST" class="pay-form">
                                            @csrf
                                            @method('PATCH')
                                            <input
                                                type="number"
                                                step="0.01"
                                                min="0.01"
                                                name="payment_amount"
                                                placeholder="Add amt"
                                                required
                                            >
                                            <button type="submit" class="btn-pay">Pay / Top-Up</button>
                                        </form>
                                        @if($fee->amount_paid > 0)
                                            <a href="{{ route('fees.receipt', $fee->id) }}" class="receipt-link">Download Receipt</a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="sub-meta" style="text-align:center; padding:2rem;">
                                        No fee records found for this filter.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('feeSearch')?.addEventListener('keyup', function () {
            const q = this.value.toLowerCase();
            document.querySelectorAll('#feesTable tbody tr.fee-row').forEach((row) => {
                row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
            });
        });
    </script>
</x-layout>
