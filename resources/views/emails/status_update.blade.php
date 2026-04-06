<!DOCTYPE html>
<html>

<head>
  <title>Update Status Pendaftaran</title>
</head>

<body style="font-family: Arial, sans-serif; color: #333;">
  <h2>Halo, {{ $registration->parent_name }}!</h2>

  @if ($registration->status == 'accepted')
    {{-- ISI EMAIL JIKA DITERIMA --}}
    <div style="border-left: 4px solid #22c55e; padding-left: 15px; margin: 20px 0;">
      <h3 style="color: #15803d; margin-top: 0;">Selamat! Pendaftaran Diterima 🎉</h3>
      <p>Putra/putri Anda, <strong>{{ $registration->student_name }}</strong>, telah resmi diterima di kelas
        <strong>{{ $registration->program->title }}</strong>.</p>
    </div>

    <p>Silakan bergabung ke Grup WhatsApp Orang Tua melalui link berikut untuk informasi jadwal:</p>
    <a href="https://chat.whatsapp.com/LINK_GRUP_KAMU"
      style="background-color: #22c55e; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold;">Gabung
      Grup WhatsApp</a>
  @elseif($registration->status == 'rejected')
    {{-- ISI EMAIL JIKA DITOLAK --}}
    <div style="border-left: 4px solid #ef4444; padding-left: 15px; margin: 20px 0;">
      <h3 style="color: #b91c1c; margin-top: 0;">Mohon Maaf</h3>
      <p>Pendaftaran untuk <strong>{{ $registration->student_name }}</strong> belum dapat kami terima saat ini.</p>
    </div>

    <p><strong>Alasan:</strong><br>
      {{ $registration->rejection_note }}</p>

    <p>Silakan hubungi admin kami jika ada pertanyaan atau ingin memperbaiki data.</p>
  @endif

  <br>
  <hr>
  <p style="font-size: 12px; color: #888;">Ini adalah email otomatis, mohon jangan dibalas.</p>
</body>

</html>
