<form method="POST" action="{{ route('children.measurements.destroy', [$child, $measurement]) }}"
    x-data @submit="if (!confirm('Hapus pengukuran tanggal {{ $measurement->measured_at->translatedFormat('j M Y') }}?')) $event.preventDefault()">
    @csrf
    @method('DELETE')
    <button type="submit" class="inline-flex size-11 cursor-pointer items-center justify-center rounded-md text-status-referral-fg hover:bg-status-referral-bg">
        <x-icon name="trash-2" size="18" />
        <span class="sr-only">Hapus pengukuran {{ $measurement->measured_at->translatedFormat('j M Y') }}</span>
    </button>
</form>
