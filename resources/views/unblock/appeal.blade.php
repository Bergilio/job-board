@extends('layouts.app')

@section('title', 'Appeal for Unblock')

@section('content')
<div style="max-width: 720px; margin: 0 auto; padding: 24px;">
    <h1 style="margin-bottom: 8px;">Appeal for Unblock</h1>
    <p style="margin-top: 0; color: #666;">
        Your account is currently blocked. You can submit an appeal request that will be reviewed by an administrator.
    </p>

    {{-- Flash messages --}}
    @if (session('success'))
        <div style="padding: 12px 14px; border: 1px solid #b7eb8f; background: #f6ffed; color: #135200; border-radius: 8px; margin: 16px 0;">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div style="padding: 12px 14px; border: 1px solid #ffa39e; background: #fff1f0; color: #a8071a; border-radius: 8px; margin: 16px 0;">
            {{ session('error') }}
        </div>
    @endif

    {{-- Validation errors --}}
    @if ($errors->any())
        <div style="padding: 12px 14px; border: 1px solid #ffa39e; background: #fff1f0; color: #a8071a; border-radius: 8px; margin: 16px 0;">
            <strong>Please fix the following:</strong>
            <ul style="margin: 8px 0 0 18px;">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- If controller passes a pending request --}}
    @isset($pendingRequest)
        <div style="padding: 12px 14px; border: 1px solid #91caff; background: #e6f4ff; color: #003a8c; border-radius: 8px; margin: 16px 0;">
            <div style="font-weight: 600; margin-bottom: 6px;">You already have an appeal submitted.</div>
            <div style="font-size: 14px;">
                <div><strong>Status:</strong> {{ $pendingRequest->status }}</div>
                <div><strong>Submitted at:</strong> {{ \Carbon\Carbon::parse($pendingRequest->created_at)->format('Y-m-d H:i') }}</div>
            </div>
        </div>
    @endisset

    {{-- Form (disable if pendingRequest exists) --}}
    <form method="POST" action="{{ route('unblock.store') }}" style="margin-top: 18px;">
        @csrf

        <label for="reason" style="display:block; font-weight:600; margin-bottom:6px;">
            Reason for appeal
        </label>

        <textarea
            id="reason"
            name="reason"
            rows="6"
            placeholder="Explain why your account should be unblocked (max 1000 chars)..."
            style="width: 100%; padding: 10px 12px; border: 1px solid #ddd; border-radius: 8px; resize: vertical;"
            @isset($pendingRequest) disabled @endisset
        >{{ old('reason') }}</textarea>

        <div style="margin-top: 12px; display:flex; gap: 10px; align-items:center;">
            <button
                type="submit"
                style="padding: 10px 14px; border: none; border-radius: 8px; cursor: pointer;"
                @isset($pendingRequest) disabled style="padding:10px 14px;border:none;border-radius:8px;cursor:not-allowed;opacity:.6;" @endisset
            >
                Submit appeal
            </button>

            <a href="{{ route('home') }}" style="color:#555; text-decoration:none;">
                Back to Home
            </a>
        </div>

        <p style="margin-top: 12px; font-size: 13px; color:#777;">
            Tip: Keep it short and objective. An admin will review your request.
        </p>
    </form>
</div>
@endsection
