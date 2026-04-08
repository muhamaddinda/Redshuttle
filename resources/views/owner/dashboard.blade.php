@extends('layouts.owner')

@section('title', 'Data Lapang Owner')
@section('header', 'Data Lapang')

@push('style')
<style>
    /* ================= WRAPPER ================= */
    .owner-page{
        width: 100%;
    }

    /* ================= TOOLBAR ================= */
    .toolbar{
        display: flex;
        justify-content: flex-start;
        align-items: center;
        gap: 12px;
        margin-bottom: 18px;
        flex-wrap: wrap;
    }

    /* SEARCH DIBUAT LEBIH PUTIH BIAR KELIATAN */
    .tool-box{
        display: flex;
        align-items: center;
        gap: 10px;
        background: #ffffff;
        border: 1px solid #ececec;
        border-radius: 8px;
        padding: 10px 14px;
        width: 100%;
        max-width: 260px;
        box-shadow: 0 3px 10px rgba(0,0,0,0.04);
    }

    .tool-box i{
        color: #777;
        font-size: 13px;
    }

    .tool-box input{
        border: none;
        outline: none;
        width: 100%;
        font-size: 13px;
        background: transparent;
        color: #444;
        font-weight: 500;
    }

    .tool-box input::placeholder{
        color: #666;
    }

    /* ================= GRID ================= */
    .lapang-grid{
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-top: 6px;
    }

    /* ================= CARD (LEBIH PUTIH & KELIATAN) ================= */
    .lapang-card{
        background: #ffffff;
        padding: 10px;
        border-radius: 10px;
        border: 1px solid #ececec;
        box-shadow: 0 4px 14px rgba(0,0,0,0.05);
        transition: all 0.2s ease;
        overflow: hidden;
        min-height: 295px;
        display: flex;
        flex-direction: column;
    }

    .lapang-card:hover{
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    }

    .lapang-img{
        width: 100%;
        height: 120px;
        object-fit: cover;
        border-radius: 8px;
        display: block;
        background: #f1f1f1;
        margin-bottom: 10px;
    }

    .lapang-title{
        font-size: 13px;
        font-weight: 800;
        color: #111;
        line-height: 1.35;
        margin-bottom: 6px;
        word-break: break-word;
    }

    .lapang-title .harga{
        color: #d84315;
        font-weight: 800;
        margin-left: 4px;
        display: inline;
    }

    .lapang-desc{
        font-size: 10px;
        color: #555;
        line-height: 1.45;
        min-height: 58px;
        max-height: 58px;
        overflow: hidden;
        margin-bottom: 8px;
        white-space: pre-line;
    }

    .card-actions{
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        margin-top: auto;
    }

    .detail-btn{
        flex: 1;
        text-align: center;
        padding: 6px 8px;
        font-size: 10px;
        font-weight: 700;
        color: #c62828;
        background: #fff;
        border: 1px solid #c62828;
        border-radius: 6px;
        cursor: pointer;
        transition: 0.2s ease;
    }

    .detail-btn:hover{
        background: #c62828;
        color: #fff;
    }

    .status-btn{
        min-width: 85px;
        text-align: center;
        padding: 6px 10px;
        font-size: 10px;
        font-weight: 700;
        color: #fff;
        border: none;
        border-radius: 6px;
        cursor: default;
        line-height: 1;
    }

    .status-aktif{
        background: #c62828;
    }

    .status-nonaktif{
        background: #9e9e9e;
    }

    /* ================= EMPTY ================= */
    .empty-state{
        grid-column: 1 / -1;
        background: #ffffff;
        padding: 35px 20px;
        text-align: center;
        border-radius: 10px;
        border: 1px solid #ececec;
        color: #777;
        box-shadow: 0 4px 14px rgba(0,0,0,0.04);
    }

    .empty-state i{
        font-size: 32px;
        color: #c62828;
        margin-bottom: 10px;
        display: block;
    }

    .empty-state strong{
        color: #c62828;
        display: block;
        margin-bottom: 4px;
    }

    /* ================= BOTTOM AREA ================= */
    .bottom-area{
        margin-top: 18px;
        display: grid;
        grid-template-columns: 1fr auto 1fr;
        align-items: center;
        gap: 10px;
    }

    .small-note{
        font-size: 12px;
        color: #c62828;
        font-style: italic;
        font-weight: 500;
        text-align: center;
        justify-self: center;
    }

    /* ================= DOTS ================= */
    .dots{
        display: flex;
        gap: 10px;
        align-items: center;
        justify-content: center;
    }

    .dot{
        width: 11px;
        height: 11px;
        border-radius: 50%;
        background: #e6b6b6;
    }

    .dot.active{
        background: #c62828;
    }

    /* ================= PAGINATION KECIL ================= */
    .pagination-side{
        justify-self: end;
        display: flex;
        align-items: center;
    }

    .pagination-box{
        display: inline-flex;
        align-items: center;
        border: 1px solid #999;
        border-radius: 6px;
        overflow: hidden;
        height: 26px;
        background: #ffffff;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    }

    .pagination-box a,
    .pagination-box span{
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 24px;
        height: 24px;
        text-decoration: none;
        color: #333;
        font-size: 11px;
        font-weight: 600;
        padding: 0 6px;
        border-right: 1px solid #ddd;
    }

    .pagination-box a:last-child,
    .pagination-box span:last-child{
        border-right: none;
    }

    .pagination-box a:hover{
        background: #f5f5f5;
    }

    .pagination-wrap{
        display: none;
    }

    /* ================= MODAL ================= */
    .modal-overlay{
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.45);
        display: none;
        justify-content: center;
        align-items: center;
        z-index: 9999;
        padding: 20px;
    }

    .modal-overlay.active{
        display: flex;
    }

    .detail-modal{
        width: 100%;
        max-width: 520px;
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 15px 35px rgba(0,0,0,0.18);
        animation: modalFade 0.2s ease;
    }

    @keyframes modalFade{
        from{
            transform: translateY(10px);
            opacity: 0;
        }
        to{
            transform: translateY(0);
            opacity: 1;
        }
    }

    .modal-header{
        background: #c62828;
        color: #fff;
        padding: 14px 16px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-title{
        font-size: 16px;
        font-weight: 700;
        margin: 0;
    }

    .modal-close{
        background: transparent;
        border: none;
        color: #fff;
        font-size: 20px;
        cursor: pointer;
        line-height: 1;
    }

    .modal-body{
        padding: 16px;
    }

    .modal-image{
        width: 100%;
        height: 220px;
        object-fit: cover;
        border-radius: 8px;
        margin-bottom: 14px;
        background: #f1f1f1;
    }

    .modal-price{
        font-size: 18px;
        font-weight: 800;
        color: #d84315;
        margin-bottom: 10px;
    }

    .modal-status{
        display: inline-block;
        padding: 6px 12px;
        font-size: 12px;
        font-weight: 700;
        color: #fff;
        margin-bottom: 14px;
        border-radius: 6px;
    }

    .modal-status.aktif{
        background: #c62828;
    }

    .modal-status.nonaktif{
        background: #9e9e9e;
    }

    .modal-section-title{
        font-size: 13px;
        font-weight: 700;
        color: #222;
        margin-bottom: 6px;
    }

    .modal-desc{
        font-size: 13px;
        color: #555;
        line-height: 1.6;
        white-space: pre-line;
    }

    .modal-footer{
        padding: 0 16px 16px;
        display: flex;
        justify-content: flex-end;
    }

    .close-btn{
        padding: 8px 16px;
        border: none;
        background: #c62828;
        color: #fff;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        border-radius: 6px;
    }

    /* ================= RESPONSIVE ================= */
    @media (max-width: 1200px){
        .lapang-grid{
            grid-template-columns: repeat(3, 1fr);
        }
    }

    @media (max-width: 992px){
        .lapang-grid{
            grid-template-columns: repeat(2, 1fr);
        }

        .bottom-area{
            grid-template-columns: 1fr;
            gap: 12px;
        }

        .pagination-side{
            justify-self: center;
        }
    }

    @media (max-width: 576px){
        .lapang-grid{
            grid-template-columns: 1fr;
        }

        .tool-box{
            max-width: 100%;
        }

        .modal-image{
            height: 180px;
        }
    }
</style>
@endpush

@section('content')

<div class="owner-page">

    {{-- ================= SEARCH ONLY (AUTO TANPA ENTER) ================= --}}
    <form method="GET" action="{{ route('owner.dashboard') }}" id="searchForm">
        <div class="toolbar">
            <div class="tool-box">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input
                    type="text"
                    id="searchInput"
                    name="search"
                    placeholder="Cari Lapang"
                    value="{{ request('search') }}"
                    autocomplete="off"
                >
            </div>
        </div>
    </form>

    {{-- ================= GRID LAPANG ================= --}}
    <div class="lapang-grid">
        @forelse($lapangans as $lapang)
            <div class="lapang-card">

                <img
                    src="{{ $lapang->foto ? asset('storage/' . $lapang->foto) : asset('images/default-lapangan.jpg') }}"
                    class="lapang-img"
                    alt="{{ $lapang->nama_arena ?? 'Lapang' }}"
                >

                <div class="lapang-title">
                    {{ $lapang->nama_arena ?? $lapang->nama_lapang ?? 'Nama Lapang Belum Ada' }}
                    <span class="harga">| Rp. {{ number_format($lapang->harga_per_jam ?? 0, 0, ',', '.') }}</span>
                </div>

                <div class="lapang-desc">
Include:
-{{ \Illuminate\Support\Str::limit(str_replace([',', ';'], "\n-", $lapang->deskripsi ?? 'Fasilitas belum diisi'), 75) }}
                </div>

                <div class="card-actions">
                    <button
                        type="button"
                        class="detail-btn"
                        data-nama="{{ $lapang->nama_arena ?? $lapang->nama_lapang ?? 'Nama Lapang Belum Ada' }}"
                        data-harga="Rp. {{ number_format($lapang->harga_per_jam ?? 0, 0, ',', '.') }}"
                        data-status="{{ strtolower($lapang->status ?? 'aktif') }}"
                        data-deskripsi="Include:
-{{ str_replace([',', ';'], "\n-", $lapang->deskripsi ?? 'Fasilitas belum diisi') }}"
                        data-foto="{{ $lapang->foto ? asset('storage/' . $lapang->foto) : asset('images/default-lapangan.jpg') }}"
                    >
                        Detail
                    </button>

                    @if(strtolower($lapang->status ?? 'aktif') == 'nonaktif')
                        <button type="button" class="status-btn status-nonaktif">Perbaikan</button>
                    @else
                        <button type="button" class="status-btn status-aktif">Tersedia</button>
                    @endif
                </div>

            </div>
        @empty
            <div class="empty-state">
                <i class="fa-solid fa-futbol"></i>
                <strong>Data Lapang Belum Ada</strong>
                <p>Belum ada data lapang yang aktif untuk ditampilkan.</p>
            </div>
        @endforelse
    </div>

    {{-- ================= BOTTOM ================= --}}
    <div class="bottom-area">

        <div class="small-note">
            Menampilkan {{ $lapangans->firstItem() ?? 0 }} sampai {{ $lapangans->lastItem() ?? 0 }} dari {{ $lapangans->total() }} Data Lapang
        </div>

        <div class="dots">
            <span class="dot"></span>
            <span class="dot active"></span>
            <span class="dot"></span>
        </div>

        <div class="pagination-side">
            <div class="pagination-box">
                @if ($lapangans->onFirstPage())
                    <span>&lt;</span>
                @else
                    <a href="{{ $lapangans->previousPageUrl() }}">&lt;</a>
                @endif

                <span>
                    {{ $lapangans->firstItem() ?? 0 }}-{{ $lapangans->lastItem() ?? 0 }}
                </span>

                @if ($lapangans->hasMorePages())
                    <a href="{{ $lapangans->nextPageUrl() }}">&gt;</a>
                @else
                    <span>&gt;</span>
                @endif
            </div>
        </div>

    </div>

    {{-- Default pagination hidden --}}
    <div class="pagination-wrap">
        {{ $lapangans->withQueryString()->links() }}
    </div>

</div>

{{-- ================= MODAL DETAIL ================= --}}
<div class="modal-overlay" id="detailModal">
    <div class="detail-modal">
        <div class="modal-header">
            <h3 class="modal-title" id="modalNama">Detail Arena</h3>
            <button type="button" class="modal-close" id="closeModal">&times;</button>
        </div>

        <div class="modal-body">
            <img src="" alt="Detail Arena" class="modal-image" id="modalFoto">

            <div class="modal-price" id="modalHarga">Rp. 0</div>

            <div class="modal-status aktif" id="modalStatus">Tersedia</div>

            <div class="modal-section-title">Fasilitas / Detail:</div>
            <div class="modal-desc" id="modalDeskripsi">-</div>
        </div>

        <div class="modal-footer">
            <button type="button" class="close-btn" id="closeModalBtn">Tutup</button>
        </div>
    </div>
</div>

{{-- ================= SCRIPT ================= --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        /* ================= AUTO SEARCH TANPA ENTER ================= */
        const searchInput = document.getElementById('searchInput');
        const searchForm = document.getElementById('searchForm');
        let searchTimer;

        if (searchInput && searchForm) {
            searchInput.addEventListener('input', function () {
                clearTimeout(searchTimer);

                searchTimer = setTimeout(() => {
                    searchForm.submit();
                }, 500); // delay 500ms biar halus
            });
        }

        /* ================= MODAL DETAIL ================= */
        const modal = document.getElementById('detailModal');
        const modalNama = document.getElementById('modalNama');
        const modalFoto = document.getElementById('modalFoto');
        const modalHarga = document.getElementById('modalHarga');
        const modalStatus = document.getElementById('modalStatus');
        const modalDeskripsi = document.getElementById('modalDeskripsi');
        const closeModal = document.getElementById('closeModal');
        const closeModalBtn = document.getElementById('closeModalBtn');

        document.querySelectorAll('.detail-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                const nama = this.getAttribute('data-nama');
                const harga = this.getAttribute('data-harga');
                const status = this.getAttribute('data-status');
                const deskripsi = this.getAttribute('data-deskripsi');
                const foto = this.getAttribute('data-foto');

                modalNama.textContent = nama;
                modalFoto.src = foto;
                modalHarga.textContent = harga;
                modalDeskripsi.textContent = deskripsi;

                if (status === 'nonaktif') {
                    modalStatus.textContent = 'Perbaikan';
                    modalStatus.classList.remove('aktif');
                    modalStatus.classList.add('nonaktif');
                } else {
                    modalStatus.textContent = 'Tersedia';
                    modalStatus.classList.remove('nonaktif');
                    modalStatus.classList.add('aktif');
                }

                modal.classList.add('active');
            });
        });

        function closeDetailModal() {
            modal.classList.remove('active');
        }

        closeModal.addEventListener('click', closeDetailModal);
        closeModalBtn.addEventListener('click', closeDetailModal);

        modal.addEventListener('click', function (e) {
            if (e.target === modal) {
                closeDetailModal();
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeDetailModal();
            }
        });
    });
</script>

@endsection