@extends('layouts.app')

@section('content')
<div class="container">
    <div class="order-form-container">
        <h2>طلب دواء: {{ $medicine->name }}</h2>

        <form method="POST" action="{{ route('pharmacie.store') }}" enctype="multipart/form-data">
            @csrf

            <!-- Hidden inputs -->
            <input type="hidden" name="medicine_id" value="{{ $medicine->id }}">
            <input type="hidden" name="supplier_id" value="{{ optional($medicine->supplier)->id }}">
            <input type="hidden" id="medicine_price" value="{{ $medicine->prix }}">

            <!-- الكمية المطلوبة -->
            <div style="margin-top: 10px;">
                <label for="quantity">الكمية المطلوبة</label>
                <input type="number" name="quantite" id="quantity" min="1" value="1" required>
            </div>

            <!-- السعر الإجمالي -->
            <div style="margin-top: 10px;">
                <label>السعر الإجمالي</label>
                <input type="text" name="total_price" id="total_price" readonly>
            </div>

            <!-- طريقة الدفع -->
            <div style="margin-top: 10px;">
                <label for="payment_method">طريقة الدفع</label>
                <select name="payment_method" id="payment_method" required>
                    <option value="">اختر طريقة الدفع</option>
                    <option value="banquely">بنكيلي</option>
                    <option value="masrafi">مصرفي</option>
                    <option value="sedade">سداد</option>
                </select>
            </div>

            <!-- رقم الحساب -->
            <div style="margin-top: 10px;">
                <label>رقم حساب المورد</label>
                <input type="text" id="account_number" readonly>
            </div>

            <!-- صورة إثبات الدفع -->
            <div style="margin-top: 10px;">
                <label for="payment_proof">صورة إثبات الدفع</label>
                <input type="file" name="payment_proof" required>
            </div>

            <div style="margin-top: 20px;">
                <button type="submit">إرسال الطلب</button>
            </div>
        </form>
    </div>
</div>

<!-- Script JavaScript corrigé -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const quantityInput = document.getElementById('quantity');
        const pricePerUnit = parseFloat(document.getElementById('medicine_price').value);
        const totalPriceInput = document.getElementById('total_price');
        const paymentMethodSelect = document.getElementById('payment_method');
        const accountNumberInput = document.getElementById('account_number');

        const supplierAccounts = {
            banquely: "{{ optional($medicine->supplier)->banquely_account }}",
            masrafi: "{{ optional($medicine->supplier)->masrafi_account }}",
            sedade: "{{ optional($medicine->supplier)->sedade_account }}"
        };

        function updateTotalPrice() {
            const quantity = parseInt(quantityInput.value) || 0;
            const total = quantity * pricePerUnit;
            totalPriceInput.value = total.toFixed(2) + ' MRU';
        }

        function updateAccountNumber() {
            const method = paymentMethodSelect.value;
            accountNumberInput.value = supplierAccounts[method] || '';
        }

        quantityInput.addEventListener('input', updateTotalPrice);
        paymentMethodSelect.addEventListener('change', updateAccountNumber);

        // Initial calculation
        updateTotalPrice();
    });
</script>
@endsection

@section('styles')
<link rel="stylesheet" href="{{ asset('css/pharmacie.css') }}">
@endsection
