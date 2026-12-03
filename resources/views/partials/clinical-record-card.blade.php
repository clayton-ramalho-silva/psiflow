<div class="clinical-record-card" id="record-{{ $record->id }}">
    <div class="meta">
        <span class="date">{{ optional($record->session_date)->format('d/m/Y') }}</span>
        <span class="kind">{{ $record->kind }}</span>
    </div>
    <div class="content">{{ $content }}</div>
</div>
