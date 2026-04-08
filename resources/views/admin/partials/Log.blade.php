@forelse($logs as $log)
    <div class="log-item">
        <div>
            <span>{{ $log->user->name ?? 'Admin' }}:</span>
            {{ $log->aktivitas }}
        </div>

        <div>
            {{ \Carbon\Carbon::parse($log->waktu)->format('d M Y H:i:s') }}
        </div>
    </div>
@empty
    <p>Belum ada aktivitas</p>
@endforelse