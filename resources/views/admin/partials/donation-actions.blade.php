<div class="d-flex flex-column gap-1">
    {{-- Status Badge --}}
    <div>
        @if ($donation->status === 'verified')
            <span class="badge bg-success">Terverifikasi</span>
        @elseif ($donation->status === 'rejected')
            <span class="badge bg-danger">Ditolak</span>
            @if ($donation->reject_reason)
                <small class="d-block text-danger mt-1">{{ $donation->reject_reason }}</small>
            @endif
        @else
            <span class="badge bg-warning text-dark">Pending</span>
        @endif
    </div>

    {{-- Link Lihat Bukti Transfer --}}
    @if ($donation->proof_image)
        <a href="{{ asset('storage/' . $donation->proof_image) }}"
           target="_blank"
           class="btn btn-sm btn-outline-primary mt-1">
            Lihat Bukti Transfer
        </a>
    @else
        <small class="text-muted">Tanpa bukti upload</small>
    @endif

    {{-- Tombol Aksi Verifikasi / Tolak --}}
    <div class="d-flex gap-1 mt-1">
        @if ($donation->status !== 'verified')
            <form action="{{ route('admin.donations.verify', $donation) }}" method="POST"
                  onsubmit="return confirm('Verifikasi donasi {{ $donation->donation_code }} sebesar Rp {{ number_format($donation->amount, 0, ',', '.') }}?')">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-sm btn-success">Verifikasi</button>
            </form>
        @endif

        @if ($donation->status !== 'rejected')
            <form action="{{ route('admin.donations.reject', $donation) }}" method="POST"
                  onsubmit="return confirm('Tolak donasi {{ $donation->donation_code }} atas nama {{ $donation->donor_name }}?')">
                @csrf
                @method('PATCH')
                <input type="hidden" name="reject_reason" value="Bukti transfer tidak sesuai / dana belum masuk">
                <button type="submit" class="btn btn-sm btn-outline-danger">Tolak</button>
            </form>
        @endif
    </div>
</div>