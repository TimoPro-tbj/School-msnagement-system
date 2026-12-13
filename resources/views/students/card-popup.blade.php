@php
    $badgePath = $school?->badge_path;
    $hasBadge = $badgePath && \Illuminate\Support\Facades\Storage::disk('public')->exists($badgePath);
    $badgeUrl = $hasBadge ? asset('storage/' . $badgePath) : asset('images/default-badge.png');
    $autoPopupCard = session('popup_student_card');
@endphp

<style>
    .card-overlay-backdrop {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(2, 6, 23, 0.78);
        backdrop-filter: blur(5px);
        z-index: 2500;
        align-items: center;
        justify-content: center;
        padding: 1rem;
    }

    .card-overlay-backdrop.open {
        display: flex;
    }

    .card-overlay-panel {
        background: var(--surface-card, #111827);
        color: var(--text-primary, #f8fafc);
        border: 1px solid var(--border-color, rgba(255, 255, 255, 0.15));
        border-radius: 16px;
        padding: 1.35rem 1.5rem;
        width: 100%;
        max-width: 490px;
        box-shadow: 0 24px 55px rgba(0, 0, 0, 0.55);
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 1rem;
    }

    .card-overlay-top {
        width: 100%;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 0.5rem;
    }

    .card-overlay-top h3 {
        margin: 0;
        font-size: 1.05rem;
        font-weight: 700;
    }

    .overlay-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.6rem;
        justify-content: center;
        width: 100%;
    }

    .ov-btn {
        border: none;
        border-radius: 8px;
        padding: 0.55rem 0.95rem;
        font-size: 0.84rem;
        font-weight: 700;
        cursor: pointer;
    }

    .ov-btn-flip {
        background: #1d70b8;
        color: #ffffff;
    }

    .ov-btn-print {
        background: #0f766e;
        color: #ffffff;
    }

    .ov-btn-close {
        background: transparent;
        color: var(--text-primary, #f8fafc);
        border: 1px solid var(--border-color, rgba(255, 255, 255, 0.22));
    }

    .ov-scene {
        width: 420px;
        max-width: 100%;
        height: 255px;
        perspective: 1100px;
        cursor: pointer;
    }

    .ov-3d {
        width: 100%;
        height: 100%;
        position: relative;
        transform-style: preserve-3d;
        transition: transform 0.65s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .ov-scene.is-flipped .ov-3d {
        transform: rotateY(180deg);
    }

    .ov-face {
        position: absolute;
        inset: 0;
        backface-visibility: hidden;
        -webkit-backface-visibility: hidden;
        border-radius: 14px;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.16);
    }

    .ov-front {
        background: linear-gradient(135deg, #16233b 0%, #0b1324 100%);
        color: #ffffff;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 0.95rem 1.15rem;
    }

    .ov-front-head {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        border-bottom: 1px solid rgba(255, 255, 255, 0.16);
        padding-bottom: 0.55rem;
    }

    .ov-badge {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        object-fit: cover;
        background: #ffffff;
    }

    .ov-front-body {
        display: flex;
        align-items: center;
        gap: 0.9rem;
        margin: 0.45rem 0;
    }

    .ov-photo {
        width: 76px;
        height: 88px;
        border-radius: 9px;
        object-fit: cover;
        border: 2px solid rgba(255, 255, 255, 0.4);
        background: #1e293b;
        flex-shrink: 0;
    }

    .ov-photo-fallback {
        width: 76px;
        height: 88px;
        border-radius: 9px;
        border: 2px dashed rgba(255, 255, 255, 0.35);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        font-weight: 800;
        flex-shrink: 0;
    }

    .ov-details {
        flex: 1;
        min-width: 0;
        font-size: 0.78rem;
        line-height: 1.45;
    }

    .ov-student-name {
        font-size: 1rem;
        font-weight: 800;
        margin-bottom: 0.2rem;
    }

    .ov-front-foot {
        display: flex;
        justify-content: space-between;
        font-size: 0.7rem;
        color: #cbd5e1;
        border-top: 1px solid rgba(255, 255, 255, 0.14);
        padding-top: 0.4rem;
    }

    .ov-back {
        background: linear-gradient(160deg, #f8fafc 0%, #e2e8f0 100%);
        color: #0f172a;
        transform: rotateY(180deg);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 0.95rem 1.15rem;
    }

    .ov-stripe {
        height: 24px;
        background: #0f172a;
        margin: 0 -1.15rem 0.55rem -1.15rem;
    }

    .ov-return-box {
        background: #fef3c7;
        border: 1px solid #f59e0b;
        color: #78350f;
        border-radius: 8px;
        padding: 0.5rem 0.7rem;
        font-size: 0.78rem;
        font-weight: 700;
        text-align: center;
    }

    .ov-back-foot {
        display: flex;
        justify-content: space-between;
        font-size: 0.7rem;
        color: #475569;
        border-top: 1px solid #cbd5e1;
        padding-top: 0.35rem;
    }

    @media print {
        body * {
            visibility: hidden !important;
        }
        #studentCardOverlay.open,
        #studentCardOverlay.open * {
            visibility: visible !important;
        }
        #studentCardOverlay.open {
            position: static !important;
            background: #ffffff !important;
            padding: 0 !important;
        }
        .card-overlay-top,
        .overlay-actions {
            display: none !important;
        }
        .card-overlay-panel {
            box-shadow: none !important;
            border: none !important;
            background: #ffffff !important;
            padding: 0 !important;
        }
        .ov-scene,
        .ov-3d {
            transform: none !important;
            perspective: none !important;
            height: auto !important;
            display: flex !important;
            flex-direction: column !important;
            gap: 12px !important;
        }
        .ov-face,
        .ov-back {
            position: relative !important;
            transform: none !important;
            backface-visibility: visible !important;
            -webkit-backface-visibility: visible !important;
            width: 85.6mm !important;
            height: 54mm !important;
            border: 1px solid #334155 !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
    }
</style>

<div id="studentCardOverlay" class="card-overlay-backdrop" onclick="if (event.target === this) closeCardOverlay()">
    <div class="card-overlay-panel">
        <div class="card-overlay-top">
            <h3>Student ID Card</h3>
            <button type="button" class="ov-btn ov-btn-close" onclick="closeCardOverlay()">Back</button>
        </div>

        <div id="ovCardScene" class="ov-scene" tabindex="0" title="Click to flip Front / Back">
            <div class="ov-3d">
                <div class="ov-face ov-front">
                    <div class="ov-front-head">
                        <img src="{{ $badgeUrl }}" alt="Badge" class="ov-badge">
                        <div>
                            <div style="font-size:0.88rem; font-weight:800;">{{ $school?->school_name ?? $school?->schoolname ?? 'School' }}</div>
                            <div style="font-size:0.65rem; color:#93c5fd; text-transform:uppercase; font-weight:700;">Student Identity Card</div>
                        </div>
                    </div>

                    <div class="ov-front-body">
                        <img id="ovPhotoImg" src="" alt="Student" class="ov-photo" style="display:none;">
                        <div id="ovPhotoFallback" class="ov-photo-fallback">ST</div>

                        <div class="ov-details">
                            <div id="ovName" class="ov-student-name">-</div>
                            <div><strong>ID No:</strong> <span id="ovCardNumber">-</span></div>
                            <div><strong>Course / Class:</strong> <span id="ovCourse">-</span></div>
                            <div><strong>Term:</strong> <span id="ovTerm">-</span></div>
                        </div>
                    </div>

                    <div class="ov-front-foot">
                        <span id="ovStatus">ACTIVE</span>
                        <span id="ovIssued"></span>
                    </div>
                </div>

                <div class="ov-face ov-back">
                    <div>
                        <div class="ov-stripe"></div>
                        <div style="font-size:0.78rem; line-height:1.4; color:#1e293b;">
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
                        </div>
                    </div>

                    <div class="ov-return-box">
                        Return to the above address if found.
                    </div>

                    <div class="ov-back-foot">
                        <span id="ovBackCard">-</span>
                        <span id="ovBackStudentId">-</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="overlay-actions">
            <button type="button" id="ovFlipBtn" class="ov-btn ov-btn-flip">Flip Card</button>
            <button type="button" id="ovPrintBtn" class="ov-btn ov-btn-print">Print ID Card</button>
            <button type="button" class="ov-btn ov-btn-close" onclick="closeCardOverlay()">Back to Page</button>
        </div>
    </div>
</div>

<script>
    function openCardOverlayFromData(data) {
        if (!data) return;

        const overlay = document.getElementById('studentCardOverlay');
        const scene = document.getElementById('ovCardScene');
        const photoImg = document.getElementById('ovPhotoImg');
        const photoFallback = document.getElementById('ovPhotoFallback');

        scene?.classList.remove('is-flipped');

        document.getElementById('ovName').textContent = data.name || '-';
        document.getElementById('ovCardNumber').textContent = data.card_number || '-';
        document.getElementById('ovCourse').textContent = data.course || 'General';
        document.getElementById('ovTerm').textContent = data.term || 'Current';
        document.getElementById('ovStatus').textContent = 'STATUS: ' + (data.status || 'ACTIVE');
        document.getElementById('ovIssued').textContent = data.issued_at ? ('ISSUED: ' + data.issued_at) : '';
        document.getElementById('ovBackCard').textContent = 'Card: ' + (data.card_number || '-');
        document.getElementById('ovBackStudentId').textContent = data.id ? ('Student #' + data.id) : '';

        const initial = (data.name || 'S').trim().charAt(0).toUpperCase() || 'S';
        if (photoFallback) photoFallback.textContent = initial;

        if (data.photo && photoImg && photoFallback) {
            photoImg.src = data.photo;
            photoImg.style.display = 'block';
            photoFallback.style.display = 'none';
        } else if (photoImg && photoFallback) {
            photoImg.removeAttribute('src');
            photoImg.style.display = 'none';
            photoFallback.style.display = 'flex';
        }

        overlay?.classList.add('open');
    }

    function openCardOverlay(btn) {
        openCardOverlayFromData({
            id: btn.dataset.id || '',
            name: btn.dataset.name || '',
            course: btn.dataset.course || '',
            term: btn.dataset.term || '',
            photo: btn.dataset.photo || '',
            card_number: btn.dataset.card || '',
            status: btn.dataset.status || 'ACTIVE',
            issued_at: btn.dataset.issued || ''
        });
    }

    function closeCardOverlay() {
        document.getElementById('studentCardOverlay')?.classList.remove('open');
    }

    document.addEventListener('DOMContentLoaded', () => {
        const scene = document.getElementById('ovCardScene');
        const flipBtn = document.getElementById('ovFlipBtn');
        const printBtn = document.getElementById('ovPrintBtn');

        const toggleFlip = () => scene?.classList.toggle('is-flipped');

        flipBtn?.addEventListener('click', toggleFlip);
        scene?.addEventListener('click', toggleFlip);
        printBtn?.addEventListener('click', () => window.print());

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeCardOverlay();
        });

        @if($autoPopupCard)
            openCardOverlayFromData(@json($autoPopupCard));
        @endif
    });
</script>