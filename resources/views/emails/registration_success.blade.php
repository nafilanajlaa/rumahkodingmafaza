<!DOCTYPE html>
<html>

<head>
  <title>Pendaftaran Berhasil</title>
</head>

<body style="font-family: Arial, sans-serif; color: #333;">
  <h2>Halo, {{ $registration->parent_name }}!</h2>

  <p>Terima kasih telah mendaftarkan putra/putri Anda, <strong>{{ $registration->student_name }}</strong>, di Rumah
    Koding Mafaza.</p>

  <p>Data pendaftaran Anda telah kami terima dengan detail sebagai berikut:</p>

  <div style="background-color: #f3f4f6; padding: 15px; border-radius: 8px; margin: 20px 0;">
    <p><strong>Kode Registrasi:</strong> <span
        style="font-size: 20px; color: #4338ca; font-weight: bold;">{{ $registration->registration_code }}</span></p>
    <p><strong>Program:</strong> {{ $registration->program->title }}</p>
    <p><strong>Tanggal Daftar:</strong> {{ $registration->created_at->translatedFormat('d M Y') }}</p>
  </div>

  <p>Saat ini status pendaftaran Anda adalah: <strong style="color: #ca8a04;">MENUNGGU VERIFIKASI</strong>.</p>
  <p>Admin kami sedang memeriksa bukti pembayaran Anda. Anda akan menerima email balasan setelah status diperbarui.</p>

  <br>
  <p>Salam Hangat,<br>Tim Rumah Koding Mafaza</p>
</body>

</html>
