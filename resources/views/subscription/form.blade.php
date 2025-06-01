@extends('layouts.app')

@section('content')
<div class="container">
    <h1>طلب الاشتراك</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('subscription.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <p>
        @if(auth()->user()->role === 'supplier')
            سعر الاشتراك الشهري: 1000 أوقية <br>
            سعر الاشتراك السنوي: 12000 أوقية
        @else
            سعر الاشتراك الشهري: 500 أوقية <br>
            سعر الاشتراك السنوي: 6000 أوقية
        @endif
        </p>

        <div class="form-group">
            <label for="type">نوع الاشتراك</label>
            <select name="type" id="type" class="form-control @error('type') is-invalid @enderror" required>
                <option value="">اختر نوع الاشتراك</option>
                <option value="monthly" {{ old('type') == 'monthly' ? 'selected' : '' }}>
                    شهري ({{ auth()->user()->role === 'supplier' ? '1000' : '500' }} أوقية)
                </option>
                <option value="yearly" {{ old('type') == 'yearly' ? 'selected' : '' }}>
                    سنوي ({{ auth()->user()->role === 'supplier' ? '12000' : '6000' }} أوقية)
                </option>
            </select>
            @error('type')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="start_date">تاريخ بداية الاشتراك</label>
            <input type="date" name="start_date" id="start_date" class="form-control @error('start_date') is-invalid @enderror" value="{{ old('start_date') }}" required>
            @error('start_date')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="payment_proof">إثبات الدفع (صورة)</label>
            <input type="file" name="payment_proof" id="payment_proof" class="form-control @error('payment_proof') is-invalid @enderror" required accept="image/*">
            @error('payment_proof')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">إرسال الطلب</button>
    </form>
</div>
@endsection
