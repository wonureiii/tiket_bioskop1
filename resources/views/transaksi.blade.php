<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Pembayaran Tiket</title>

  <!-- ✅ Snap JS -->
  <script type="text/javascript"
    src="https://app.sandbox.midtrans.com/snap/snap.js"
    data-client-key="{{ config('midtrans.clientKey') }}"></script>

  <style>
    body {
      background: #0E0B1A;
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
      font-family: Poppins, sans-serif;
    }
    .msg { text-align: center; }
  </style>
</head>
<body>
  <div class="msg">
    <h2>Pembayaran Tiket</h2>
    <p>Order ID: {{ $transaksi->id }}</p>
    <p>Total: Rp{{ number_format($transaksi->total_harga,0,',','.') }}</p>
  </div>

  <script src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ config('midtrans.clientKey') }}"></script>

<script type="text/javascript">
    document.getElementById('pay-button').addEventListener('click', function (e) {
        e.preventDefault();
        window.snap.pay('{{ $snapToken }}', {
            onSuccess: function(result){ window.location.href = "/payments/success"; },
            onPending: function(result){ window.location.href = "/payments/pending"; },
            onError: function(result){ alert('Terjadi kesalahan saat memproses pembayaran'); },
            onClose: function(){ alert('Kamu menutup pop-up tanpa menyelesaikan pembayaran'); }
        });
    });
</script>
</body>
</html>