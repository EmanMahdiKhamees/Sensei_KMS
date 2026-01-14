<h2>🚨 Role جديد تم إنشاؤه</h2>

<p>
    <strong>اسم الدور:</strong> {{ $role->name }}
</p>

<p>
    <strong>تم إنشاؤه بواسطة:</strong> {{ $createdBy->name }}
    <br>
    <small>{{ $createdBy->email }}</small>
</p>

<p>
    <strong>الوقت:</strong> {{ now() }}
</p>
