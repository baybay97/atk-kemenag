<!DOCTYPE html>
<html>
<head>
    <title>Form Pengajuan ATK</title>
    <style>
        body {
            font-family: "Times New Roman", serif;
            font-size: 12pt;
            margin: 25px 40px;
        }

        /* KOP SURAT */
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 3px double black;
            padding-bottom: 8px;
        }

        .judul-besar {
            font-size: 15pt;
            font-weight: bold;
            text-transform: uppercase;
        }

        .judul-kecil {
            font-size: 13pt;
            font-weight: bold;
        }

        .alamat {
            font-size: 11pt;
            font-style: italic;
        }

        /* JUDUL SURAT */
        .judul-surat {
            text-align: center;
            font-size: 14pt;
            font-weight: bold;
            text-decoration: underline;
            margin: 25px 0;
        }

        /* INFO */
        table.info {
            width: 100%;
            margin-bottom: 15px;
        }

        table.info td {
            padding: 3px 0;
        }

        /* TABEL BARANG */
        table.barang {
            width: 100%;
            border-collapse: collapse;
        }

        table.barang th,
        table.barang td {
            border: 1px solid black;
            padding: 6px;
        }

        table.barang th {
            text-align: center;
            background: #f0f0f0;
            font-weight: bold;
        }

        /* TTD PEGAWAI & KASI */
        .ttd-table {
            width: 100%;
            margin-top: 60px;
        }
        .ttd-table td {
            text-align: center;
            vertical-align: top;
        }

        /* TTD PPK (ADMIN) */
        .ttd-ppk {
            width: 100%;
            margin-top: 70px;
        }

        .ttd-ppk td {
            vertical-align: top;
            padding-top: 5px;
        }

        .nama-ttd {
            font-weight: bold;
            text-decoration: underline;
        }

        .space {
            height: 80px;
        }
    </style>
</head>
<body>

    <!-- KOP -->
    <div class="header">
        <div class="judul-besar">KEMENTERIAN AGAMA REPUBLIK INDONESIA</div>
        <div class="judul-kecil">KANTOR KOTA SURABAYA</div>
        <div class="alamat">Jl. Masjid Al-Akbar Timur No. 4 Surabaya</div>
    </div>

    <!-- JUDUL -->
    <div class="judul-surat">
        {{ $mode === 'admin' ? 'FORMULIR PENGAJUAN ATK' : 'FORMULIR PENGAJUAN ATK' }}
    </div>

    <p>Kepada Yth:</p>
    <p>Pejabat Pembuat Komitmen</p>

    <p>Dalam rangka melaksanakan RKAKL, maka dengan ini kami mengajukan untuk pengadaan 
    barang / ATK sebagai berikut:</p>

    <!-- INFORMASI -->
    <table class="info">
        <tr>
            <td width="150">Unit Kerja</td>
            <td>: {{ $pengajuan->unitKerja->nama_unit ?? '-' }}</td>
        </tr>
        <tr>
            <td>Kode Kegiatan</td>
            <td>: {{ $pengajuan->paguAnggaran->kode_kegiatan ?? '-' }}</td>
        </tr>
        <tr>
            <td>Kode Output Kegiatan</td>
            <td>: {{ $pengajuan->paguAnggaran->kode_output_kegiatan ?? '-' }}</td>
        </tr>
        <tr>
            <td>Kode Komponen Utama</td>
            <td>: {{ $pengajuan->paguAnggaran->kode_komponen_utama ?? '-' }}</td>
        </tr>
        <tr>
            <td>Kode Akun</td>
            <td>: {{ $pengajuan->paguAnggaran->kode_akun ?? '-' }}</td>
        </tr>
        <tr>
            <td>Nama Kegiatan</td>
            <td>: {{ $pengajuan->paguAnggaran->nama_kegiatan ?? '-' }}</td>
        </tr>
        <tr>
            <td>Jumlah Anggaran</td>
            <td>: <strong>Rp {{ number_format($pengajuan->paguAnggaran->total_pagu ?? 0, 0, ',', '.') }},-</strong></td>
        </tr>
    </table>


    <!-- TABEL BARANG -->
    <table class="barang">
        <thead>
            <tr>
                <th width="20">No</th>
                <th>Nama Barang</th>
                <th width="30">Vol</th>
                <th width="50">Satuan</th>
                <th width="80">Harga Satuan</th>
                <th width="100">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @php $total = 0; @endphp

            @foreach($pengajuan->details as $index => $item)
                @php 
                    $subtotal = $item->jumlah_diminta * $item->harga_satuan_saat_pengajuan;
                    $total += $subtotal;
                @endphp

                <tr>
                    <td style="text-align:center;">{{ $index + 1 }}</td>
                    <td>{{ $item->barangAtk->nama_barang }}</td>
                    <td style="text-align:center;">{{ $item->jumlah_diminta }}</td>
                    <td style="text-align:center;">{{ $item->barangAtk->satuan }}</td>
                    <td style="text-align:right;">Rp {{ number_format($item->harga_satuan_saat_pengajuan, 0, ',', '.') }}</td>
                    <td style="text-align:right;">Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach

            <tr>
                <td colspan="5" style="text-align:right; font-weight:bold;">TOTAL ESTIMASI</td>
                <td style="text-align:right; font-weight:bold;">Rp {{ number_format($total, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <!-- ======================================
         MODE PEGAWAI (2 TTD)
    ====================================== -->
    @if ($mode === 'pegawai')
        <table class="ttd-table">
            <tr>
                <td width="50%">
                    Surabaya, {{ date('d F Y') }}<br>
                    Yang Mengajukan<br><br><br><br><br>

                    <span class="nama-ttd">{{ $pengajuan->pegawai->nama_lengkap }}</span>
                </td>

                <td width="50%">
                    Mengetahui<br>
                    Kepala Seksi / Kasubag<br><br><br><br><br>

                    <span class="nama-ttd">
                        {{ $pengajuan->unitKerja->nama_kasi ?? '(..........................)' }}
                    </span><br>
                    NIP. {{ $pengajuan->unitKerja->nip_kasi ?? '-' }}
                </td>
            </tr>
        </table>

    <!-- ======================================
         MODE ADMIN (PPK SAJA, SUPER RAPI)
    ====================================== -->
    @else
        <table class="ttd-ppk">
            <tr>
                <td width="60%"></td>
                <td width="40%" style="text-align:left;">
                    Surabaya, {{ date('d F Y') }}<br>
                    Menyetujui<br>
                    Pejabat Pembuat Komitmen (PPK)
                </td>
            </tr>

            <!-- SPACE Tanda Tangan -->
            <tr>
                <td></td>
                <td class="space"></td>
            </tr>

            <!-- NAMA -->
            <tr>
                <td></td>
                <td style="text-align:left;">
                    <span class="nama-ttd">
                        {{ $pengajuan->paguAnggaran->ppk->nama_ppk ?? '(Belum Diisi PPK)' }}
                    </span>
                </td>
            </tr>

            <!-- NIP -->
            <tr>
                <td></td>
                <td style="text-align:left;">
                    NIP. {{ $pengajuan->paguAnggaran->ppk->nip_ppk ?? '-' }}
                </td>
            </tr>
        </table>
    @endif

</body>
</html>
