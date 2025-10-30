<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pilih Kursi - RuelCine Premium</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body {
      background: linear-gradient(135deg, #0B0C2A 0%, #1a1a3e 100%);
      min-height: 100vh;
      overflow-x: hidden;
      font-family: 'Inter', sans-serif;
    }

    .neon-text {
      color: #E50914;
      text-shadow: 0 0 10px #E50914, 0 0 20px #E50914;
      animation: pulse 2s ease-in-out infinite;
    }
    @keyframes pulse {
      0%, 100% { opacity: 1; }
      50% { opacity: 0.8; }
    }

    .glow-bg {
      position: fixed;
      width: 400px;
      height: 400px;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      background: radial-gradient(circle, rgba(229,9,20,0.15) 0%, transparent 70%);
      filter: blur(60px);
      z-index: 0;
      animation: glow-pulse 3s ease-in-out infinite;
    }
    @keyframes glow-pulse {
      0%, 100% { opacity: 0.5; }
      50% { opacity: 1; }
    }

    .seat {
      width: 45px;
      height: 45px;
      margin: 4px;
      border-radius: 8px 8px 12px 12px;
      background: linear-gradient(135deg, #1E1F3B 0%, #2a2b4d 100%);
      border: 2px solid #E50914;
      transition: all 0.3s ease;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 10px;
      font-weight: bold;
      color: #888;
    }
    .seat:hover:not(.occupied) {
      transform: scale(1.1);
      box-shadow: 0 0 20px #E50914, 0 0 30px rgba(229,9,20,0.5);
      border-color: #ff1a2a;
    }
    .seat.selected {
      background: linear-gradient(135deg, #E50914 0%, #b10810 100%);
      box-shadow: 0 0 20px #E50914, 0 0 40px rgba(229,9,20,0.6);
      transform: scale(1.05);
      color: white;
    }
    .seat.occupied {
      background: linear-gradient(135deg, #555 0%, #444 100%);
      border-color: #666;
      cursor: not-allowed;
      opacity: 0.5;
    }

    .screen {
      width: 90%;
      max-width: 500px;
      height: 8px;
      background: linear-gradient(to bottom, rgba(255,255,255,0.3), rgba(255,255,255,0.05));
      border-radius: 0 0 50% 50%;
      box-shadow: 0 10px 40px rgba(255,255,255,0.2);
      position: relative;
      margin-bottom: 60px;
    }
    .screen::after {
      content: 'LAYAR';
      position: absolute;
      bottom: -30px;
      left: 50%;
      transform: translateX(-50%);
      color: #888;
      font-size: 12px;
      letter-spacing: 4px;
      font-weight: 600;
    }

    .row-label {
      width: 45px;
      height: 45px;
      margin: 4px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #E50914;
      font-weight: bold;
      font-size: 12px;
    }

    .info-card {
      background: rgba(16, 18, 51, 0.8);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(229, 9, 20, 0.3);
      border-radius: 12px;
      padding: 20px;
      box-shadow: 0 8px 32px rgba(229, 9, 20, 0.2);
    }

    .btn-confirm {
      background: linear-gradient(135deg, #E50914 0%, #b10810 100%);
      box-shadow: 0 0 30px rgba(229, 9, 20, 0.5);
      transition: all 0.3s ease;
    }
    .btn-confirm:hover:not(:disabled) {
      box-shadow: 0 0 40px rgba(229, 9, 20, 0.8);
      transform: translateY(-2px);
    }
    .btn-confirm:disabled {
      opacity: 0.5;
      cursor: not-allowed;
    }

    @media (max-width: 640px) {
      .seat, .row-label {
        width: 35px;
        height: 35px;
        font-size: 9px;
      }
    }

    .popup {
      position: fixed;
      inset: 0;
      display: none;
      align-items: center;
      justify-content: center;
      background: rgba(0,0,0,0.6);
      z-index: 50;
    }
    .popup.active {
      display: flex;
    }
  </style>
</head>

<body class="relative flex flex-col items-center py-8 px-4 text-gray-300">
  <div class="glow-bg"></div>

  <div class="z-10 text-center mb-8">
    <h1 class="text-5xl font-bold neon-text mb-2">Pilih Kursi Anda</h1>
    <p class="text-gray-400 text-sm">Film: <span class="text-white font-semibold">{{ $film->judul }}</span></p>
    <p class="text-gray-400 text-sm">
      Studio {{ $studio->nama }} | 
      {{ \Carbon\Carbon::parse($jadwal->jam_tayang)->format('H:i') }} WIB | 
      {{ \Carbon\Carbon::parse($jadwal->tanggal)->translatedFormat('d F Y') }}
    </p>
  </div>

  <div class="screen z-10"></div>

  <div class="z-10 info-card mb-6 flex flex-col items-center">
    <div id="seatContainer" class="flex flex-col items-center gap-1 max-w-[600px]">
      @php
        $rows = $kursis->groupBy(fn($item) => substr($item->nama, 0, 1));
      @endphp
      @foreach ($rows as $row => $seats)
        @php
          $sortedSeats = $seats->sortBy(fn($seat) => intval(substr($seat->nama, 1)))->values();
          $half = ceil($sortedSeats->count() / 2);
          $left = $sortedSeats->slice(0, $half);
          $right = $sortedSeats->slice($half);
        @endphp
        <div class="flex items-center justify-center">
          <div class="row-label">{{ $row }}</div>
          @foreach ($left as $kursi)
            <div class="seat {{ in_array($kursi->status, ['reserved', 'disabled']) ? 'occupied' : '' }}" data-seat-id="{{ $kursi->nama }}">{{ substr($kursi->nama, 1) }}</div>
          @endforeach
          <div class="w-8"></div>
          @foreach ($right as $kursi)
            <div class="seat {{ in_array($kursi->status, ['reserved', 'disabled']) ? 'occupied' : '' }}" data-seat-id="{{ $kursi->nama }}">{{ substr($kursi->nama, 1) }}</div>
          @endforeach
          <div class="row-label">{{ $row }}</div>
        </div>
      @endforeach
    </div>
  </div>

  <div class="z-10 info-card max-w-md w-full mb-6">
    <h3 class="text-lg font-bold text-white mb-4">Detail Pemesanan</h3>
    <div class="space-y-3">
      <div class="flex justify-between items-center">
        <span class="text-gray-400">Jumlah Kursi:</span>
        <span class="text-white font-semibold"><span id="seatCount">0</span> kursi</span>
      </div>
      <div class="flex justify-between items-center">
        <span class="text-gray-400">Harga per Kursi:</span>
        <span class="text-white font-semibold">Rp 50.000</span>
      </div>
      <div class="border-t border-gray-700 pt-3 flex justify-between items-center">
        <span class="text-lg font-bold text-white">Total:</span>
        <span class="text-2xl font-bold neon-text">Rp <span id="totalPrice">0</span></span>
      </div>
      <div class="text-sm text-gray-400">
        Kursi dipilih: <span id="selectedSeats" class="text-white font-semibold">-</span>
      </div>
    </div>
  </div>

  <div class="z-10 flex justify-center items-center gap-6 mb-6 text-sm flex-wrap">
    <div class="flex items-center gap-2">
      <div class="w-6 h-6 rounded bg-gradient-to-br from-[#1E1F3B] to-[#2a2b4d] border-2 border-[#E50914]"></div>
      <span class="text-gray-300">Kosong</span>
    </div>
    <div class="flex items-center gap-2">
      <div class="w-6 h-6 rounded bg-gradient-to-br from-[#E50914] to-[#b10810] shadow-[0_0_10px_rgba(229,9,20,0.6)]"></div>
      <span class="text-gray-300">Dipilih</span>
    </div>
    <div class="flex items-center gap-2">
      <div class="w-6 h-6 rounded bg-gradient-to-br from-[#555] to-[#444] border-2 border-[#666] opacity-50"></div>
      <span class="text-gray-400">Sudah Dipesan</span>
    </div>
  </div>

  <button id="confirmBtn" disabled class="z-10 btn-confirm px-8 py-3 rounded-xl text-white font-bold text-lg mb-4">
    Lanjutkan ke Pembayaran
  </button>

  <div id="popupConfirm" class="popup">
    <div class="info-card text-center max-w-sm w-[90%]">
      <h3 class="text-xl font-bold text-white mb-4">Lanjutkan pembayaran?</h3>
      <div class="flex justify-center gap-4">
        <button id="yesBtn" class="btn-confirm px-5 py-2 rounded-lg text-white font-semibold">Ya</button>
        <button id="cancelBtn" class="bg-gray-600 hover:bg-gray-700 px-5 py-2 rounded-lg text-white font-semibold">Batal</button>
      </div>
    </div>
  </div>

  <!-- 🧾 Form transaksi tersembunyi -->
  <form id="paymentForm" action="{{ route('transaksi') }}" method="POST">
  @csrf
  <input type="hidden" name="jadwal_id" value="{{ $jadwal->id }}">
  <input type="hidden" id="inputKursiTerpilih" name="kursi" value="">
  <input type="hidden" id="inputTotalHarga" name="total_harga" value="">
  </form>

  <script 
    type="text/javascript" 
    src="https://app.sandbox.midtrans.com/snap/snap.js" 
    data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}">
</script>

  <script>
  const seatPrice = 50000;
  let selectedSeats = [];

  // Klik kursi
  document.querySelectorAll('.seat:not(.occupied)').forEach(seat => {
    seat.addEventListener('click', () => {
      const seatId = seat.dataset.seatId;
      seat.classList.toggle('selected');
      if (selectedSeats.includes(seatId)) {
        selectedSeats = selectedSeats.filter(id => id !== seatId);
      } else {
        selectedSeats.push(seatId);
      }
      updateBookingInfo();
    });
  });

  function updateBookingInfo() {
    const total = selectedSeats.length * seatPrice;
    document.getElementById('seatCount').textContent = selectedSeats.length;
    document.getElementById('totalPrice').textContent = total.toLocaleString('id-ID');
    document.getElementById('selectedSeats').textContent =
      selectedSeats.length > 0 ? selectedSeats.join(', ') : '-';
    document.getElementById('confirmBtn').disabled = selectedSeats.length === 0;
  }

  // Popup konfirmasi
  const confirmBtn = document.getElementById('confirmBtn');
  const popup = document.getElementById('popupConfirm');
  const yesBtn = document.getElementById('yesBtn');
  const cancelBtn = document.getElementById('cancelBtn');

  confirmBtn.addEventListener('click', () => popup.classList.add('active'));
  cancelBtn.addEventListener('click', () => popup.classList.remove('active'));

  // ✅ Saat klik "Ya" → langsung minta Snap Token ke backend
  yesBtn.addEventListener('click', async () => {
    const totalHarga = selectedSeats.length * seatPrice;
    const kursiTerpilih = selectedSeats.join(',');
    document.getElementById('inputTotalHarga').value = totalHarga;
    document.getElementById('inputKursiTerpilih').value = kursiTerpilih;

    // ambil data form
    const form = document.getElementById('paymentForm');
    const formData = new FormData(form);

    try {
      // kirim ke backend buat minta Snap Token
      const response = await fetch(form.action, {
        method: "POST",
        headers: {
          "X-CSRF-TOKEN": document.querySelector('input[name="_token"]').value,
          "Accept": "application/json"
        },
        body: formData
      });

      const data = await response.json();

      if (data.snap_token) {
        // ✅ Langsung buka popup pembayaran Midtrans
        snap.pay(data.snap_token, {
          onSuccess: function(result) {
            window.location.href = '/payments/success';
          },
          onPending: function(result) {
            window.location.href = '/payments/pending';
          },
          onError: function(result) {
            window.location.href = '/payments/failed';
          },
          onClose: function() {
            alert('Kamu menutup halaman pembayaran sebelum selesai.');
          }
        });
      } else {
        alert("Gagal memuat pembayaran. Token tidak ditemukan.");
      }

    } catch (error) {
      console.error("Error:", error);
      alert("Terjadi kesalahan saat memproses pembayaran.");
    }
  });
</script>
</body>
</html>
