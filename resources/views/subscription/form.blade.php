@extends('layouts.app')

@section('content')
<div class="container">
    <h1>طلب الاشتراك</h1>
 <haid>
    <style>
    body {
    font-family: 'Cairo', sans-serif;
    direction: rtl;
    background-color: #f4f6f9;
    margin: 0;
    padding: 0;
}

.container {
    max-width: 700px;
    margin: 40px auto;
    background: #fff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 0 12px rgba(0,0,0,0.05);
}

h1 {
    font-size: 26px;
    margin-bottom: 20px;
    color: #2c3e50;
    text-align: center;
}

.alert-success {
    background-color: #d4edda;
    border: 1px solid #c3e6cb;
    padding: 15px;
    border-radius: 8px;
    color: #155724;
    margin-bottom: 20px;
    text-align: center;
}

.form-group {
    margin-bottom: 20px;
}

label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #34495e;
}

input[type="date"],
input[type="file"],
select,
input[type="text"],
input[type="email"],
input[type="password"] {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #ccc;
    border-radius: 6px;
    background-color: #fff;
    font-size: 15px;
    transition: border-color 0.3s;
}

input:focus,
select:focus {
    border-color: #1abc9c;
    outline: none;
}

.invalid-feedback {
    color: #e74c3c;
    font-size: 14px;
    margin-top: 5px;
}

.btn-primary {
    background-color: #1abc9c;
    color: white;
    border: none;
    padding: 12px 20px;
    font-size: 16px;
    border-radius: 6px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.btn-primary:hover {
    background-color: #16a085;
}
</style>
</haid>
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
