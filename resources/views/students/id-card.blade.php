<x-layout>
    <style>
        .id-card-page {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1.25rem;
            padding: 1rem 0 2.5rem;
        }

        .id-toolbar {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            justify-content: center;
            align-items: center;
        }

        .id-btn {
            border: none;
            border-radius: 8px;
            padding: 0.65rem 1.15rem;
            font-size: 0.88rem;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
        }

        .id-btn-flip {
            background: #1d70b8;
            color: #ffffff;
        }

        .id-btn-print {
            background: #0f766e;
            color: #ffffff;
        }

        .id-btn-back {
            background: var(--surface-card, #ffffff);
            color: var(--text-primary, #111827);
            border: 1px solid var(--border-color, #d1d5db);
        }

        .flash-banner {
            background: rgba(16, 185, 129, 0.14);
            border: 1px solid rgba(16, 185, 129, 0.45);
            color: #047857;
            padding: 0.7rem 1.1rem;
            border-radius: 8px;
            font-size: 0.88rem;
            font-weight: 600;
        }

        .card-scene {
            width: 430px;
            max-width: 95vw;
            height: 265px;
            perspective: 1100px;
            cursor: pointer;
        }

        .card-3d {
            width: 100%;
            height: 100%;
            position: relative;
            transform-style: preserve-3d;
            transition: transform 0.65s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .card-scene.is-flipped .card-3d {
            transform: rotateY(180deg);
        }

        .card-face {
            position: absolute;
            inset: 0;
            backface-visibility: hidden;
            -webkit-backface-visibility: hidden;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 14px 32px rgba(15, 23, 42, 0.24);
            border: 1px solid rgba(255, 255, 255, 0.16);
        }

        .card-front {
            background: linear-gradient(135deg, #16233b 0%, #0b1324 100%);
            color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 1rem 1.2rem;
        }

        .card-front-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.16);
            padding-bottom: 0.65rem;
        }

        .card-school-meta {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            min-width: 0;
        }

        .card-badge {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            object-fit: cover;
            background: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.3);
            flex-shrink: 0;
        }

        .card-school-title {
            font-size: 0.92rem;
            font-weight: 800;
            line-height: 1.2;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .card-tag {
            font-size: 0.66rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #93c5fd;
            font-weight: 700;
        }

        .card-front-body {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin: 0.5rem 0;
        }

        .card-photo {
            width: 82px;
            height: 94px;
            border-radius: 10px;
            object-fit: cover;
            border: 2px solid rgba(255, 255, 255, 0.45);
            background: #1e293b;
            flex-shrink: 0;
        }

        .card-photo-placeholder {
            width: 82px;
            height: 94px;
            border-radius: 10px;
            border: 2px dashed rgba(255, 255, 255, 0.35);
            background: rgba(255, 255, 255, 0.06);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: 800;
            color: #e2e8f0;
            flex-shrink: 0;
        }

        .card-student-details {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            gap: 0.28rem;
        }

        .card-student-name {
            font-size: 1.05rem;
            font-weight: 800;
            color: #ffffff;
            line-height: 1.2;
        }

        .card-row-line {
            font-size: 0.78rem;
            color: #e2e8f0;
        }

        .card-row-line span {
            color: #94a3b8;
            font-weight: 600;
        }

        .card-front-foot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.72rem;
            color: #cbd5e1;
            border-top: 1px solid rgba(255, 255, 255, 0.14);
            padding-top: 0.45rem;
        }

        .card-back {
            background: linear-gradient(160deg, #f8fafc 0%, #e2e8f0 100%);
            color: #0f172a;
            transform: rotateY(180deg);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 1rem 1.2rem;
        }

        .card-stripe {
            height: 28px;
            background: #0f172a;
            margin: 0 -1.2rem 0.6rem -1.2rem;
        }

        .card-back-address {
            font-size: 0.8rem;
            line-height: 1.45;
            color: #1e293b;
        }

        .card-return-notice {
            background: #fef3c7;
            border: 1px solid #f59e0b;
            color: #78350f;
            border-radius: 8px;
            padding: 0.55rem 0.75rem;
            font-size: 0.8rem;
            font-weight: 700;
            text-align: center;
        }

        .card-back-foot {
            display: flex;
            justify-content: space-between;
            font-size: 0.72rem;
            color: #475569;
            border-top: 1px solid #cbd5e1;
            padding-top: 0.4rem;
        }

        @media print {
            .sidebar,
            #sidebar,
            #sidebarOverlay,
            .id-toolbar,
            .flash-banner,
            header,
            nav {
                display: none !important;
            }

            body,
            .id-card-page {
                background: #ffffff !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            .print-cards-stack {
                display: flex !important;
                flex-direction: column !important;
                gap: 16px !important;
                align-items: center !important;
            }

            .card-scene {
                perspective: none !important;
                cursor: default !important;
                height: auto !important;
            }

            .card-scene.is-flipped .card-3d,
            .card-3d {
                transform: none !important;
                display: flex !important;
                flex-direction: column !important;
                gap: 14px !important;
            }

            .card-face,
            .card-back {
                position: relative !important;
                transform: none !important;
                backface-visibility: visible !important;
                -webkit-backface-visibility: visible !important;
                width: 85.6mm !important;
                height: 54mm !important;
                box-shadow: none !important;
                border: 1px solid #334155 !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
    </style>

    @php
        $badgePath = $school?->badge_path;
        $hasBadge = $badgePath && \Illuminate\Support\Facades\Storage::disk('public')->exists($badgePath);
        $photoPath = $student->image_path;
        $hasPhoto = $photoPath && \Illuminate\Support\Facades\Storage::disk('public')->exists($photoPath);
        $courseLabel = $student->course?->course_name ?? $student->course?->name ?? $idCard->class_name ?? 'General';
    @endphp

    <div class="id-card-page">
        @if(session('success'))
            <div class="flash-banner">{{ session('success') }}</div>
        @endif

        <div class="id-toolbar">
            <button type="button" id="flipCardBtn" class="id-btn id-btn-flip">Flip Card (Front / Back)</button>
            <button type="button" id="printCardBtn" class="id-btn id-btn-print">Print ID Card</button>
            <a href="/students/show" class="id-btn id-btn-back">Back to Students</a>
        </div>

        <div class="print-cards-stack">
            <div id="studentCardScene" class="card-scene" tabindex="0" title="Click to flip between Front and Back">
                <div class="card-3d">
                    <div class="card-face card-front">
                        <div class="card-front-top">
                            <div class="card-school-meta">
                                <img
                                    src="{{ $hasBadge ? asset('storage/' . $badgePath) : asset('images/default-badge.png') }}"
                                    alt="School Badge"
                                    class="card-badge"
                                >
                                <div>
                                    <div class="card-school-title">{{ $school?->school_name ?? $school?->schoolname ?? 'School' }}</div>
                                    <div class="card-tag">Official Student Identity Card</div>
                                </div>
                            </div>
                        </div>

                        <div class="card-front-body">
                            @if($hasPhoto)
                                <img src="{{ asset('storage/' . $photoPath) }}" alt="{{ $student->name }}" class="card-photo">
                            @else
                                <div class="card-photo-placeholder">{{ strtoupper(substr($student->name, 0, 1)) }}</div>
                            @endif

                            <div class="card-student-details">
                                <div class="card-student-name">{{ $student->name }}</div>
                                <div class="card-row-line"><span>ID No:</span> <strong>{{ $idCard->card_number }}</strong></div>
                                <div class="card-row-line"><span>Class / Course:</span> {{ $courseLabel }}</div>
                                <div class="card-row-line"><span>Term:</span> {{ $student->term ?? $student->admission_term ?? 'Current' }}</div>
                            </div>
                        </div>

                        <div class="card-front-foot">
                            <span>Status: {{ strtoupper($idCard->status ?? 'ACTIVE') }}</span>
                            <span>Issued: {{ optional($idCard->issued_at)->format('M d, Y') ?? now()->format('M d, Y') }}</span>
                        </div>
                    </div>

                    <div class="card-face card-back">
                        <div>
                            <div class="card-stripe"></div>
                            <div class="card-back-address">
                                <strong>{{ $school?->school_name ?? $school?->schoolname ?? 'School' }}</strong><br>
                                @if(!empty($school?->address))
                                    {{ $school->address }}<br>
                                @endif
                                @if(!empty($school?->phone))
                                    Tel: {{ $school->phone }}
                                @endif
                                @if(!empty($school?->email))
                                    • {{ $school->email }}
                                @endif
                                @if(!empty($school?->motto))
                                    <div style="margin-top: 0.35rem; font-style: italic;">"{{ $school->motto }}"</div>
                                @endif
                            </div>
                        </div>

                        <div class="card-return-notice">
                            Return to the above address if found.
                        </div>

                        <div class="card-back-foot">
                            <span>Card: {{ $idCard->card_number }}</span>
                            <span>Student ID: #{{ $student->id }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const scene = document.getElementById('studentCardScene');
            const flipBtn = document.getElementById('flipCardBtn');
            const printBtn = document.getElementById('printCardBtn');

            const toggleFlip = () => {
                scene?.classList.toggle('is-flipped');
            };

            flipBtn?.addEventListener('click', toggleFlip);
            scene?.addEventListener('click', toggleFlip);

            scene?.addEventListener('keydown', (e) => {
                if (e.key === ' ' || e.key === 'Enter') {
                    e.preventDefault();
                    toggleFlip();
                }
            });

            printBtn?.addEventListener('click', () => {
                window.print();
            });
        });
    </script>
</x-layout>