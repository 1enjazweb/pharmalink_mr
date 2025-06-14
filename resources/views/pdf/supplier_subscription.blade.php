<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>وثيقة الاشتراك</title>
    <style>
        body { font-family: DejaVu Sans; direction: rtl; text-align: right; }
        h2 { color: #2c3e50; }
        p { line-height: 1.8; }
    </style>
</head>
<body>
    <h2>وثيقة اشتراك المورد</h2>
    <p><strong>الاسم:</strong> {{ $supplier->name }}</p>
    <p><strong>البريد الإلكتروني:</strong> {{ $supplier->email }}</p>
    <p><strong>الهاتف:</strong> {{ $supplier->phone }}</p>
    <p><strong>تاريخ القبول:</strong> {{ $supplier->approved_at->format('Y-m-d') }}</p>
    <p><strong>رقم المورد:</strong> {{ $supplier->id }}</p>
</body>
</html>
