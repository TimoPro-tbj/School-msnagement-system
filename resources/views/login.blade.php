<x-nav></x-nav>

<div class="login-wrapper">
    <div class="login-card">
        <div class="login-form">
            <div class="form-box">
                <h2>Sign In</h2>

                <div class="login-tabs" role="tablist" aria-label="Login mode">
                    <button type="button" class="tab-btn active" id="tabStandard" onclick="switchLoginMode('standard')">
                        Account
                    </button>
                    <button type="button" class="tab-btn" id="tabTeacher" onclick="switchLoginMode('teacher')">
                        Teacher
                    </button>
                    <button type="button" class="tab-btn" id="tabGuardian" onclick="switchLoginMode('guardian')">
                        Guardian
                    </button>
                </div>

                <form id="standardLoginForm" action="/login" method="POST" autocomplete="off">
                    @csrf

                    @if ($errors->account->any())
                        <div class="error-banner" role="alert">
                            <strong>Account Login Failed:</strong>
                            <ul>
                                @foreach ($errors->account->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <label class="label" for="email">Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ $errors->account->any() ? old('email') : '' }}"
                        class="input {{ $errors->account->has('email') ? 'input-error' : '' }}"
                        placeholder="Enter Email..."
                        required
                    >
                    @if ($errors->account->has('email'))
                        <p class="field-error">{{ $errors->account->first('email') }}</p>
                    @endif

                    <label class="label" for="password">Password</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        class="input {{ $errors->account->has('password') ? 'input-error' : '' }}"
                        placeholder="Enter Password..."
                        required
                    >
                    @if ($errors->account->has('password'))
                        <p class="field-error">{{ $errors->account->first('password') }}</p>
                    @endif

                    <label class="label" for="standardSchoolCode">School Code</label>
                    <input
                        id="standardSchoolCode"
                        type="text"
                        name="school_code"
                        value="{{ $errors->account->any() ? old('school_code') : '' }}"
                        class="input {{ $errors->account->has('school_code') ? 'input-error' : '' }}"
                        placeholder="Enter School Code..."
                        required
                    >
                    @if ($errors->account->has('school_code'))
                        <p class="field-error">{{ $errors->account->first('school_code') }}</p>
                    @endif

                    <button type="submit" class="btn-login">Login</button>
                </form>

                <!-- 2. Teacher Login by Staff ID + School Code -->
                <form id="teacherLoginForm" action="{{ route('login.teacher') }}" method="POST" autocomplete="off" style="display: none;">
                    @csrf

                    @if ($errors->teacher->any())
                        <div class="error-banner" role="alert">
                            <strong>Teacher Login Failed:</strong>
                            <ul>
                                @foreach ($errors->teacher->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <label class="label" for="staffId">Staff ID</label>
                    <input
                        id="staffId"
                        type="text"
                        name="staff_id"
                        value="{{ $errors->teacher->any() ? old('staff_id') : '' }}"
                        class="input {{ $errors->teacher->has('staff_id') ? 'input-error' : '' }}"
                        placeholder="Enter Staff ID..."
                        required
                    >
                    @if ($errors->teacher->has('staff_id'))
                        <p class="field-error">{{ $errors->teacher->first('staff_id') }}</p>
                    @endif

                    <label class="label" for="teacherSchoolCode">School Code</label>
                    <input
                        id="teacherSchoolCode"
                        type="text"
                        name="school_code"
                        value="{{ $errors->teacher->any() ? old('school_code') : '' }}"
                        class="input {{ $errors->teacher->has('school_code') ? 'input-error' : '' }}"
                        placeholder="Enter School Code..."
                        required
                    >
                    @if ($errors->teacher->has('school_code'))
                        <p class="field-error">{{ $errors->teacher->first('school_code') }}</p>
                    @endif

                    <button type="submit" class="btn-login">Teacher Login</button>
                </form>

                <!-- 3. Guardian Login by Email + School Code + Student Card Number -->
                <form id="guardianLoginForm" action="{{ route('login.guardian') }}" method="POST" autocomplete="off" style="display: none;">
                    @csrf

                    @if ($errors->guardian->any())
                        <div class="error-banner" role="alert">
                            <strong>Guardian Login Failed:</strong>
                            <ul>
                                @foreach ($errors->guardian->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <label class="label" for="guardianEmail">Guardian Email</label>
                    <input
                        id="guardianEmail"
                        type="email"
                        name="email"
                        value="{{ $errors->guardian->any() ? old('email') : '' }}"
                        class="input {{ $errors->guardian->has('email') ? 'input-error' : '' }}"
                        placeholder="Enter Guardian Email..."
                        required
                    >
                    @if ($errors->guardian->has('email'))
                        <p class="field-error">{{ $errors->guardian->first('email') }}</p>
                    @endif

                    <label class="label" for="guardianSchoolCode">School Code</label>
                    <input
                        id="guardianSchoolCode"
                        type="text"
                        name="school_code"
                        value="{{ $errors->guardian->any() ? old('school_code') : '' }}"
                        class="input {{ $errors->guardian->has('school_code') ? 'input-error' : '' }}"
                        placeholder="Enter School Code..."
                        required
                    >
                    @if ($errors->guardian->has('school_code'))
                        <p class="field-error">{{ $errors->guardian->first('school_code') }}</p>
                    @endif

                    <label class="label" for="guardianCardNumber">Student Card Number</label>
                    <input
                        id="guardianCardNumber"
                        type="text"
                        name="card_number"
                        value="{{ $errors->guardian->any() ? old('card_number') : '' }}"
                        class="input {{ $errors->guardian->has('card_number') ? 'input-error' : '' }}"
                        placeholder="e.g. SCH5-STU0011-BXN"
                        required
                    >
                    @if ($errors->guardian->has('card_number'))
                        <p class="field-error">{{ $errors->guardian->first('card_number') }}</p>
                    @endif

                    <button type="submit" class="btn-login">Guardian Login</button>
                </form>

                @if ($errors->default->any())
                    <div class="error-banner" role="alert" style="margin-top: 0.9rem;">
                        <ul>
                            @foreach ($errors->default->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </div>

        <div class="login-image"></div>
    </div>
</div>

<style>
    :root {
        --color-background: #f4f6f9;
        --color-card: #ffffff;
        --color-primary: #2563eb;
        --color-border: #d1d5db;
        --color-foreground: #1e293b;
        --color-muted: #64748b;
        --radius-md: 12px;
    }

    .login-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: calc(100vh - 64px);
        padding: 1.5rem;
        background: var(--color-background);
        box-sizing: border-box;
    }

    .login-card {
        display: flex;
        border-radius: var(--radius-md);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        overflow: hidden;
        max-width: 900px;
        width: 100%;
        min-height: 520px;
    }

    .login-form {
        flex: 1;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 2rem;
        background: var(--color-card);
        color: var(--color-foreground);
        box-sizing: border-box;
    }

    .form-box {
        width: 100%;
        max-width: 350px;
    }

    .form-box h2 {
        text-align: center;
        margin: 0 0 1rem 0;
        color: var(--color-primary);
    }

    .login-tabs {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 0.35rem;
        background: #f1f5f9;
        padding: 0.25rem;
        border-radius: 10px;
        margin-bottom: 1.25rem;
        border: 1px solid var(--color-border);
    }

    .tab-btn {
        border: none;
        background: transparent;
        color: var(--color-muted);
        padding: 0.5rem 0.45rem;
        border-radius: 8px;
        font-size: 0.8rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .tab-btn.active {
        background: var(--color-card);
        color: var(--color-primary);
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.08);
    }

    .label {
        display: block;
        margin-bottom: 0.4rem;
        font-size: 0.88rem;
        font-weight: 600;
        color: var(--color-muted);
    }

    .input {
        width: 100%;
        padding: 0.72rem 0.8rem;
        border-radius: var(--radius-md);
        border: 1px solid var(--color-border);
        background: #f9fafb;
        color: var(--color-foreground);
        margin-bottom: 0.85rem;
        box-sizing: border-box;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .input:focus {
        border-color: var(--color-primary);
        outline: none;
        box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.2);
    }

    .input.input-error {
        border-color: #dc2626;
        background: #fef2f2;
        margin-bottom: 0.25rem;
    }

    .field-error {
        color: #dc2626;
        font-size: 0.78rem;
        font-weight: 600;
        margin: 0 0 0.75rem 0;
    }

    .error-banner {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #b91c1c;
        border-radius: 10px;
        padding: 0.65rem 0.85rem;
        font-size: 0.81rem;
        margin-bottom: 1rem;
    }

    .error-banner ul {
        margin: 0.3rem 0 0 1.1rem;
        padding: 0;
    }

    .error-banner li {
        margin: 0.15rem 0;
    }

    .btn-login {
        width: 100%;
        padding: 0.75rem;
        margin-top: 0.2rem;
        background: var(--color-primary);
        color: #fff;
        border: none;
        border-radius: var(--radius-md);
        font-weight: 600;
        cursor: pointer;
        transition: opacity 0.2s, transform 0.2s;
    }

    .btn-login:hover {
        opacity: 0.92;
        transform: scale(1.01);
    }

    .login-image {
        flex: 1;
        background: url('/image.png') no-repeat center center;
        background-size: cover;
        border-radius: 0 var(--radius-md) var(--radius-md) 0;
    }

    @media (max-width: 768px) {
        .login-card {
            flex-direction: column;
            min-height: auto;
        }
        .login-image {
            min-height: 180px;
            border-radius: 0 0 var(--radius-md) var(--radius-md);
        }
    }
</style>

<script>
    function switchLoginMode(mode) {
        const standardForm = document.getElementById('standardLoginForm');
        const teacherForm = document.getElementById('teacherLoginForm');
        const guardianForm = document.getElementById('guardianLoginForm');

        const tabStandard = document.getElementById('tabStandard');
        const tabTeacher = document.getElementById('tabTeacher');
        const tabGuardian = document.getElementById('tabGuardian');

        standardForm.style.display = mode === 'standard' ? 'block' : 'none';
        teacherForm.style.display = mode === 'teacher' ? 'block' : 'none';
        guardianForm.style.display = mode === 'guardian' ? 'block' : 'none';

        tabStandard.classList.toggle('active', mode === 'standard');
        tabTeacher.classList.toggle('active', mode === 'teacher');
        tabGuardian.classList.toggle('active', mode === 'guardian');
    }

    document.addEventListener('DOMContentLoaded', () => {
        @if ($errors->teacher->any() || old('staff_id'))
            switchLoginMode('teacher');
        @elseif ($errors->guardian->any() || old('card_number'))
            switchLoginMode('guardian');
        @else
            switchLoginMode('standard');
        @endif
    });
</script>