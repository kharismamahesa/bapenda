<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Balasan Pengaduan</title>
</head>
<body style="margin:0;padding:0;background:#f4f7f5;font-family:Arial,Helvetica,sans-serif;color:#1f2937;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f4f7f5;padding:24px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:640px;background:#ffffff;border:1px solid #e5e7eb;border-radius:10px;overflow:hidden;">
                    <tr>
                        <td style="background:#168447;padding:20px 24px;color:#ffffff;">
                            <div style="font-size:12px;letter-spacing:1px;text-transform:uppercase;opacity:.9;">Badan Pendapatan Daerah Provinsi Riau</div>
                            <div style="font-size:20px;font-weight:700;margin-top:6px;">Balasan Pengaduan Masyarakat</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:24px;">
                            <p style="margin:0 0 14px;">Yth. <strong>{{ $pengaduan->nama }}</strong>,</p>
                            <p style="margin:0 0 14px;line-height:1.6;">Terima kasih telah menyampaikan pengaduan kepada Bapenda Provinsi Riau. Berikut kami sampaikan balasan atas pengaduan Anda.</p>

                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:18px 0;border-collapse:collapse;">
                                <tr>
                                    <td style="padding:8px 0;color:#6b7280;width:140px;vertical-align:top;">Kode Pengaduan</td>
                                    <td style="padding:8px 0;font-weight:700;vertical-align:top;">{{ $pengaduan->kode ?: '-' }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:8px 0;color:#6b7280;vertical-align:top;">Tanggal Pengaduan</td>
                                    <td style="padding:8px 0;vertical-align:top;">{{ optional($pengaduan->created_datetime)->format('d M Y, H:i') ?: '-' }}</td>
                                </tr>
                            </table>

                            <div style="margin:18px 0 8px;font-weight:700;color:#153126;">Isi Pengaduan Anda</div>
                            <div style="background:#f9fafb;border:1px solid #e5e7eb;border-radius:8px;padding:14px;line-height:1.7;white-space:pre-wrap;">{{ $pengaduan->aduan }}</div>

                            <div style="margin:20px 0 8px;font-weight:700;color:#153126;">Balasan Bapenda</div>
                            <div style="background:#ecfdf3;border:1px solid #b7e4c7;border-left:4px solid #168447;border-radius:8px;padding:14px;line-height:1.7;white-space:pre-wrap;">{{ $balasan }}</div>

                            <p style="margin:22px 0 0;line-height:1.6;">Hormat kami,<br><strong>Badan Pendapatan Daerah Provinsi Riau</strong></p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:14px 24px;background:#f9fafb;border-top:1px solid #e5e7eb;color:#6b7280;font-size:12px;line-height:1.6;">
                            Email ini dikirim otomatis oleh sistem Bapenda Provinsi Riau. Mohon tidak membalas email ini.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
