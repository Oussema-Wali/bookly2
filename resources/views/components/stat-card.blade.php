@props(['icon', 'label', 'value'])

<div class="dashboard-card">

    <div class="stat-icon">
        <i class="bi {{ $icon }}"></i>
    </div>

    <div class="stat-label">
        {{ $label }}
    </div>

    <div class="stat-value">
        {{ $value }}
    </div>

</div>