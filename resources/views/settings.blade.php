<x-layout>
    @php
        $currentSchool = $school ?? auth()->user()->school;
        $badgePath = $currentSchool?->badge_path;
        $hasBadge = $badgePath && \Illuminate\Support\Facades\Storage::disk('public')->exists($badgePath);
    @endphp

    <style>
        .settings-page {
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
        }

        .settings-top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
            background: var(--surface-card);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 1rem 1.5rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        }

        .settings-heading {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            margin: 0;
            font-size: 1.25rem;
            font-weight: 800;
            color: var(--text-primary);
        }

        .settings-sub {
            margin: 0.2rem 0 0 0;
            font-size: 0.82rem;
            color: var(--text-muted);
        }

        .settings-tab-row {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .settings-tab-btn {
            padding: 0.5rem 0.9rem;
            border-radius: 8px;
            border: 1px solid var(--border-color);
            background: var(--surface-muted);
            color: var(--text-secondary);
            font-size: 0.82rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .settings-tab-btn:hover {
            color: var(--text-primary);
            background: var(--surface-hover);
        }

        .settings-tab-btn.active {
            background: var(--accent);
            border-color: var(--accent);
            color: #ffffff;
        }

        .settings-save-btn {
            background: #16a34a;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            padding: 0.65rem 1.25rem;
            font-size: 0.88rem;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(22, 163, 74, 0.25);
            transition: transform 0.15s ease, background 0.2s ease;
        }

        .settings-save-btn:hover {
            background: #15803d;
            transform: translateY(-1px);
        }

        .settings-panel {
            display: none;
        }

        .settings-panel.active {
            display: block;
        }

        .settings-two-col {
            display: grid;
            grid-template-columns: 1.25fr 1fr;
            gap: 1.25rem;
            align-items: start;
        }

        @media (max-width: 1024px) {
            .settings-two-col {
                grid-template-columns: 1fr;
            }
        }

        .panel-card {
            background: var(--surface-card);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 1.35rem 1.5rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
            margin-bottom: 1.25rem;
        }

        .panel-card-title {
            margin: 0 0 0.25rem 0;
            font-size: 1rem;
            font-weight: 700;
            color: var(--text-primary);
        }

        .panel-card-desc {
            margin: 0 0 1.1rem 0;
            font-size: 0.78rem;
            color: var(--text-muted);
        }

        .form-row-2 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.9rem;
        }

        @media (max-width: 640px) {
            .form-row-2 {
                grid-template-columns: 1fr;
            }
        }

        .field-group {
            margin-bottom: 0.9rem;
        }

        .field-group label {
            display: block;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text-secondary);
            margin-bottom: 0.35rem;
        }

        .field-group input[type="text"],
        .field-group input[type="email"],
        .field-group select,
        .field-group textarea {
            width: 100%;
            box-sizing: border-box;
            padding: 0.62rem 0.8rem;
            border-radius: 8px;
            border: 1px solid var(--border-color);
            background: var(--surface-muted);
            color: var(--text-primary);
            font-size: 0.88rem;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .field-group input:focus,
        .field-group select:focus,
        .field-group textarea:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px var(--accent-soft);
        }

        .field-group input[type="file"] {
            width: 100%;
            font-size: 0.8rem;
            color: var(--text-secondary);
            margin-top: 0.25rem;
        }

        .field-hint {
            display: block;
            font-size: 0.72rem;
            color: var(--text-muted);
            margin-top: 0.25rem;
        }

        .badge-upload-box {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.9rem;
            border-radius: 10px;
            background: var(--surface-muted);
            border: 1px dashed var(--border-color);
            margin-bottom: 0.9rem;
        }

        .badge-preview-img {
            width: 64px;
            height: 64px;
            border-radius: 12px;
            object-fit: cover;
            border: 1px solid var(--border-color);
            background: var(--surface-card);
            flex-shrink: 0;
        }

        .color-picker-row {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.9rem;
            margin-bottom: 0.9rem;
        }

        .color-swatch-input {
            display: flex;
            align-items: center;
            gap: 0.55rem;
            padding: 0.45rem 0.65rem;
            border-radius: 8px;
            border: 1px solid var(--border-color);
            background: var(--surface-muted);
        }

        .color-swatch-input input[type="color"] {
            width: 30px;
            height: 30px;
            padding: 0;
            border: none;
            background: transparent;
            cursor: pointer;
        }

        .color-swatch-input span {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--text-primary);
        }

        .preset-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        .preset-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.4rem 0.7rem;
            border-radius: 7px;
            border: 1px solid var(--border-color);
            background: var(--surface-muted);
            color: var(--text-primary);
            font-size: 0.76rem;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.15s ease, border-color 0.2s ease;
        }

        .preset-chip:hover {
            transform: translateY(-1px);
            border-color: var(--accent);
        }

        .preset-dot {
            width: 11px;
            height: 11px;
            border-radius: 3px;
            flex-shrink: 0;
        }

        .live-theme-preview {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0.85rem 1rem;
            border-radius: 10px;
            border: 1px solid var(--border-color);
            background: var(--surface-muted);
        }

        .preview-text {
            font-size: 0.82rem;
            color: var(--text-secondary);
        }

        .preview-sample-btn {
            background: var(--accent);
            color: #ffffff;
            border: none;
            border-radius: 7px;
            padding: 0.45rem 0.85rem;
            font-size: 0.78rem;
            font-weight: 700;
            cursor: pointer;
        }

        .alert-banner {
            padding: 0.8rem 1rem;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .alert-ok {
            background: rgba(22, 163, 74, 0.14);
            border: 1px solid rgba(22, 163, 74, 0.35);
            color: #16a34a;
        }

        .alert-err {
            background: rgba(239, 68, 68, 0.14);
            border: 1px solid rgba(239, 68, 68, 0.35);
            color: #ef4444;
        }
    </style>

    <div class="settings-page">
        @if(session('success'))
            <div class="alert-banner alert-ok">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert-banner alert-err">{{ $errors->first() }}</div>
        @endif

        <form id="schoolSettingsForm" action="{{ route('school.settings.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="settings-top-bar">
                <div>
                    <h1 class="settings-heading">Settings</h1>
                    <p class="settings-sub">Configure {{ $currentSchool?->school_name ?? 'your school' }}, official anthem & badge, and workspace appearance</p>
                </div>

                <div class="settings-tab-row">
                    <button type="button" class="settings-tab-btn active" onclick="switchSettingsTab('school-tab', this)">School & Branding</button>
                    <button type="button" class="settings-tab-btn" onclick="switchSettingsTab('account-tab', this)">Account & Access</button>
                </div>

                <button type="submit" class="settings-save-btn">Save Settings</button>
            </div>

            <div id="school-tab" class="settings-panel active">
                <div class="settings-two-col">
                    <div>
                        <div class="panel-card">
                            <h2 class="panel-card-title">School Information</h2>
                            <p class="panel-card-desc">Required institutional profile and official anthem details</p>

                            <div class="form-row-2">
                                <div class="field-group">
                                    <label for="school_name">School Name *</label>
                                    <input id="school_name" type="text" name="school_name" value="{{ old('school_name', $currentSchool?->school_name) }}" required>
                                </div>

                                <div class="field-group">
                                    <label for="school_code">School Code *</label>
                                    <input id="school_code" type="text" name="school_code" value="{{ old('school_code', $currentSchool?->school_code) }}" required>
                                </div>
                            </div>

                            <div class="field-group">
                                <label for="motto">Motto / Tagline *</label>
                                <input id="motto" type="text" name="motto" value="{{ old('motto', $currentSchool?->motto) }}" placeholder="Learn. Grow. Succeed." required>
                            </div>

                            <div class="field-group">
                                <label for="vision">School Vision *</label>
                                <textarea id="vision" name="vision" rows="2" placeholder="Enter school vision..." required>{{ old('vision', $currentSchool?->vision) }}</textarea>
                                <input type="file" name="vision_file" accept=".txt,.pdf">
                                <span class="field-hint">Optional .txt or .pdf reference file</span>
                            </div>

                            <div class="field-group">
                                <label for="anthem">School Anthem *</label>
                                <textarea id="anthem" name="anthem" rows="4" placeholder="Enter full school anthem lyrics..." required>{{ old('anthem', $currentSchool?->anthem) }}</textarea>
                                <input type="file" name="anthem_file" accept=".txt,.pdf">
                                <span class="field-hint">Required anthem text (or upload a .txt / .pdf file)</span>
                            </div>

                            <div class="form-row-2">
                                <div class="field-group">
                                    <label for="phone">Phone</label>
                                    <input id="phone" type="text" name="phone" value="{{ old('phone', $currentSchool?->phone) }}" placeholder="+256 700 000 000">
                                </div>

                                <div class="field-group">
                                    <label for="email">School Email</label>
                                    <input id="email" type="email" name="email" value="{{ old('email', $currentSchool?->email) }}" placeholder="info@school.edu">
                                </div>
                            </div>

                            <div class="form-row-2">
                                <div class="field-group">
                                    <label for="address">Address</label>
                                    <input id="address" type="text" name="address" value="{{ old('address', $currentSchool?->address) }}" placeholder="Campus location">
                                </div>

                                <div class="field-group">
                                    <label for="academic_year">Academic Year</label>
                                    <input id="academic_year" type="text" name="academic_year" value="{{ old('academic_year', $currentSchool?->academic_year ?? '2026') }}" placeholder="2026">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <div class="panel-card">
                            <h2 class="panel-card-title">School Badge & Crest</h2>
                            <p class="panel-card-desc">Shown on the sidebar, dashboard, and official receipts</p>

                            <div class="badge-upload-box">
                                <img id="badgePreview" src="{{ $hasBadge ? asset('storage/' . $badgePath) : asset('images/default-badge.png') }}" alt="School Badge" class="badge-preview-img">
                                <div style="flex:1; min-width:0;">
                                    <label for="badgeInput" style="display:block; font-size:0.75rem; font-weight:700; color:var(--text-secondary); margin-bottom:0.3rem;">Change Badge Image</label>
                                    <input id="badgeInput" type="file" name="badge" accept="image/*">
                                    <span class="field-hint">PNG, JPG, or WEBP</span>
                                </div>
                            </div>
                        </div>

                        <div class="panel-card">
                            <h2 class="panel-card-title">Theme & Colors</h2>
                            <p class="panel-card-desc">Customize accent and sidebar colors across your workspace</p>

                            <div class="color-picker-row">
                                <div>
                                    <label style="display:block; font-size:0.72rem; font-weight:700; text-transform:uppercase; color:var(--text-secondary); margin-bottom:0.35rem;">Sidebar Color</label>
                                    <div class="color-swatch-input">
                                        <input id="sidebarColorPicker" type="color" name="sidebar_color" value="{{ old('sidebar_color', $currentSchool?->sidebar_color ?? '#11162c') }}">
                                        <span id="sidebarColorHex">{{ old('sidebar_color', $currentSchool?->sidebar_color ?? '#11162c') }}</span>
                                    </div>
                                </div>

                                <div>
                                    <label style="display:block; font-size:0.72rem; font-weight:700; text-transform:uppercase; color:var(--text-secondary); margin-bottom:0.35rem;">Accent Color</label>
                                    <div class="color-swatch-input">
                                        <input id="accentColorPicker" type="color" name="accent_color" value="{{ old('accent_color', $currentSchool?->accent_color ?? '#5b5ce6') }}">
                                        <span id="accentColorHex">{{ old('accent_color', $currentSchool?->accent_color ?? '#5b5ce6') }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="preset-grid">
                                <button type="button" class="preset-chip" onclick="applyColorPreset('#11162c', '#5b5ce6')"><span class="preset-dot" style="background:#11162c"></span>Indigo Night</button>
                                <button type="button" class="preset-chip" onclick="applyColorPreset('#0f2942', '#2563eb')"><span class="preset-dot" style="background:#2563eb"></span>Royal Blue</button>
                                <button type="button" class="preset-chip" onclick="applyColorPreset('#0f2e24', '#16a34a')"><span class="preset-dot" style="background:#16a34a"></span>Forest</button>
                                <button type="button" class="preset-chip" onclick="applyColorPreset('#38121d', '#e11d48')"><span class="preset-dot" style="background:#e11d48"></span>Crimson</button>
                                <button type="button" class="preset-chip" onclick="applyColorPreset('#26143b', '#7c3aed')"><span class="preset-dot" style="background:#7c3aed"></span>Plum</button>
                            </div>

                            <div class="live-theme-preview">
                                <span class="preview-text">Active links &amp; buttons preview</span>
                                <button type="button" class="preview-sample-btn">Accent Button</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="account-tab" class="settings-panel">
                <div class="panel-card" style="max-width: 640px;">
                    <h2 class="panel-card-title">Logged-In Account Details</h2>
                    <p class="panel-card-desc">Update your profile name and sign-in email</p>

                    <div class="field-group">
                        <label for="user_name">Full Name</label>
                        <input id="user_name" type="text" name="user_name" value="{{ old('user_name', auth()->user()->name) }}">
                    </div>

                    <div class="field-group">
                        <label for="user_email">Email Address</label>
                        <input id="user_email" type="email" name="user_email" value="{{ old('user_email', auth()->user()->email) }}">
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>
        function switchSettingsTab(tabId, btnEl) {
            document.querySelectorAll('.settings-panel').forEach(p => p.classList.remove('active'));
            document.getElementById(tabId)?.classList.add('active');
            document.querySelectorAll('.settings-tab-btn').forEach(b => b.classList.remove('active'));
            btnEl?.classList.add('active');
        }

        function applyColorPreset(sidebarHex, accentHex) {
            const sidePicker = document.getElementById('sidebarColorPicker');
            const accPicker = document.getElementById('accentColorPicker');
            if (sidePicker) sidePicker.value = sidebarHex;
            if (accPicker) accPicker.value = accentHex;
            syncColors();
        }

        function syncColors() {
            const sidePicker = document.getElementById('sidebarColorPicker');
            const accPicker = document.getElementById('accentColorPicker');
            const sideHex = document.getElementById('sidebarColorHex');
            const accHex = document.getElementById('accentColorHex');

            if (sidePicker) {
                document.documentElement.style.setProperty('--sidebar-bg', sidePicker.value);
                if (sideHex) sideHex.textContent = sidePicker.value;
            }
            if (accPicker) {
                document.documentElement.style.setProperty('--accent', accPicker.value);
                if (accHex) accHex.textContent = accPicker.value;
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            document.getElementById('sidebarColorPicker')?.addEventListener('input', syncColors);
            document.getElementById('accentColorPicker')?.addEventListener('input', syncColors);

            document.getElementById('badgeInput')?.addEventListener('change', (e) => {
                const file = e.target.files?.[0];
                const preview = document.getElementById('badgePreview');
                if (file && preview) {
                    preview.src = URL.createObjectURL(file);
                }
            });
        });
    </script>
</x-layout>