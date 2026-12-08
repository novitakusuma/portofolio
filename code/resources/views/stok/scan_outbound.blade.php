<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scan Pengambilan Barang</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Di dalam <head> -->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">

    <!-- Di bagian bawah sebelum closing </body> -->
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>

    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#4f46e5', // Indigo 600
                        success: '#16a34a', // Green 600
                        danger: '#dc2626'  // Red 600
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 min-h-screen">

    <div class="container mx-auto px-4 py-8">
        
        <div class="mb-8 border-b pb-4">
            <h1 class="text-3xl font-bold text-gray-800">Scan Barcode Barang</h1>
            <p class="text-gray-600 mt-1">Gunakan kamera untuk memindai barcode.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-xl font-semibold text-gray-800 flex items-center gap-2">
                        <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        Lensa Kamera
                    </h2>
                </div>
                
                <div class="reader-container rounded-xl overflow-hidden border-2 border-dashed border-gray-200 bg-gray-100 flex items-center justify-center min-h-[300px]" id="reader-wrapper">
                    <div id="reader"></div>
                    
                    <div id="camera-placeholder" class="text-center p-8 text-gray-400">
                        <svg class="w-16 h-16 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                        <p class="font-medium">Klik 'Request Camera Permissions'</p>
                        <p class="text-sm">untuk memulai pemindaian</p>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <h2 class="text-xl font-semibold text-gray-800 mb-6 flex items-center gap-2">
                    <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                    Data Pengambilan Barang 
                </h2>

                <div class="space-y-5">
                    <div>
                        <label for="barcode_result" class="block text-sm font-medium text-gray-700 mb-1">Barcode Terdeteksi</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                            </div>
                            <input type="text" id="barcode_result" 
                                class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl bg-gray-50 text-gray-800 font-mono text-lg focus:ring-primary focus:border-primary placeholder:text-gray-300"
                                placeholder="Scan barang...">
                        </div>
                    </div>
                    <div>
                        <label for="kode_line" class="block text-sm font-medium text-gray-700 mb-1">Line</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <select name="kode_line" id="kode_line" style="width:100%" class="select2 w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl focus:ring-primary focus:border-primary text-gray-900 text-lg font-medium" required>
                                <option value="">Pilih Line</option>
                                @foreach($kode_line as $kode)
                                <option value="{{ $kode['id'] }}">{{ $kode['division']['name']."-".$kode['description'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div>
                        <label for="qty_input" class="block text-sm font-medium text-gray-700 mb-1">Jumlah Barang Pengambilan (QTY)</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <input type="number" id="qty_input" value="1" min="1"
                                class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl focus:ring-primary focus:border-primary text-gray-900 text-lg font-medium">
                        </div>
                    </div>

                    <div class="pt-4">
                        <button onclick="submitStock()" id="btnSubmit"
                            class="w-full bg-primary hover:bg-indigo-700 text-white font-semibold py-3 px-6 rounded-xl transition duration-150 flex items-center justify-center gap-2 group disabled:bg-gray-300 disabled:cursor-not-allowed">
                            <svg class="w-5 h-5 group-disabled:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Masuk Ke List
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 mt-8">
            <h2 class="text-xl font-semibold text-gray-800 mb-4 flex items-center gap-2">
                <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                Daftar List Barang Pengambilan
            </h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-sm font-semibold text-gray-700">Barcode</th>
                            <th class="px-4 py-3 text-sm font-semibold text-gray-700">Line</th>
                            <th class="px-4 py-3 text-sm font-semibold text-gray-700">QTY</th>
                            <th class="px-4 py-3 text-sm font-semibold text-gray-700">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="scan-list" class="text-gray-600">
                        <!-- Data via JS -->
                    </tbody>
                </table>
            </div>
            
            <div class="mt-6 flex justify-end">
                <button type="button" id="btn-selesai" 
                    class="hidden bg-success hover:bg-green-700 text-white font-bold py-3 px-8 rounded-xl transition duration-150 shadow-lg">
                    Konfirmasi & Potong Semua Stok Sekarang
                </button>
            </div>
        </div>

        <div class="mt-12 bg-indigo-50 p-6 rounded-2xl border border-indigo-100 flex items-start gap-4">
            <svg class="w-10 h-10 text-primary mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <div>
                <h3 class="font-semibold text-primary">Instruksi Cara Penggunaan</h3>
                <ul class="text-sm text-indigo-900 mt-2 list-decimal list-inside space-y-1">
                    <li>Pastikan browser kamu mengizinkan penggunaan kamera.</li>
                    <li>Arahkan kamera tepat pada gambar barcode barang.</li>
                    <li>Setelah terdeteksi, periksa *Quantity* pengambilan.</li>
                    <li>Klik tombol "Kurangi Stok" untuk memproses data.</li>
                </ul>
            </div>
        </div>
    </div>

    <style>
        #reader {
            width: 100% !important;
            border: none !important;
        }
        /* Merapikan layout asli dari html5-qrcode */
        #reader__dashboard_section_csr button, 
        #reader__dashboard_section_fsr button {
            background-color: #f3f4f6 !important;
            border: 1px solid #d1d5db !important;
            border-radius: 0.5rem !important;
            padding: 0.5rem 1rem !important;
            font-weight: 600 !important;
            color: #374151 !important;
            margin-bottom: 10px !important;
        }
        #reader__dashboard_section_csr button:hover, 
        #reader__dashboard_section_fsr button:hover {
            background-color: #e5e7eb !important;
        }
        #reader__scan_region img {
            max-width: 150px !important;
            margin: auto !important;
        }
    </style>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://unpkg.com/html5-qrcode"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <script>

        document.addEventListener("DOMContentLoaded", function() {
            function onScanSuccess(decodedText) {
                // Masukkan text hasil scan ke input box
                document.getElementById('barcode_result').value = decodedText;
                // Panggil fungsi tambah ke tabel
                handleBarcodeEntry(decodedText);
            }

            function onScanFailure(error) {
                // Biarkan kosong agar tidak memenuhi console log
            }

            // Inisialisasi Scanner
            let html5QrcodeScanner = new Html5QrcodeScanner(
                "reader", 
                { 
                    fps: 10, 
                    qrbox: { width: 250, height: 150 },
                    rememberLastUsedCamera: true,
                    aspectRatio: 1.777778 // Memaksa rasio layar lebar agar lebih stabil
                }, 
                /* verbose= */ false
            );

            html5QrcodeScanner.render(onScanSuccess, onScanFailure);
        });

        $(`#kode_line`).select2({ width: '100%' });

        // Variable global untuk menampung item sementara
        let scannedItems = [];

        // Fungsi Pusat untuk menangani input barcode (Kamera atau Manual)
        function handleBarcodeEntry(decodedText) {
            const lineId = document.getElementById('kode_line').value;
            const lineText = $("#kode_line option:selected").text(); // Ambil teks dari Select2
            const qty = document.getElementById('qty_input').value;

            if (!lineId) {
                showNotify('error', "Pilih Line terlebih dahulu!");
                return;
            }

            if (!decodedText) {
                showNotify('error', "Barcode tidak terdeteksi!");
                return;
            }

            // Masukkan ke array
            scannedItems.push({
                barcode: decodedText,
                line_id: lineId,
                line_name: lineText,
                qty: qty
            });

            // Notifikasi sukses scan
            showNotify('success', `Item ${decodedText} ditambahkan ke daftar`);

            // Reset input barcode untuk scan berikutnya
            document.getElementById('barcode_result').value = '';
            
            renderTable();
        }

        // Handler untuk Scanner Kamera
        function onScanSuccess(decodedText) {
            // Masukkan text hasil scan ke input box agar user bisa melihatnya
            document.getElementById('barcode_result').value = decodedText;
            
            // Langsung masukkan ke tabel
            handleBarcodeEntry(decodedText);
        }

        // Fungsi Render Tabel
        function renderTable() {
            let html = '';
            scannedItems.forEach((item, index) => {
                html += `
                    <tr class="border-b">
                        <td class="px-4 py-2 font-mono">${item.barcode}</td>
                        <td class="px-4 py-2">${item.line_name}</td>
                        <td class="px-4 py-2">${item.qty}</td>
                        <td class="px-4 py-2">
                            <button onclick="removeItem(${index})" class="bg-danger text-white px-3 py-1 rounded-lg text-sm hover:opacity-80">
                                Batal
                            </button>
                        </td>
                    </tr>`;
            });
            
            document.getElementById('scan-list').innerHTML = html;
            
            // Tampilkan/Sembunyikan tombol konfirmasi akhir
            const btnSelesai = document.getElementById('btn-selesai');
            if (scannedItems.length > 0) {
                btnSelesai.style.display = 'block';
            } else {
                btnSelesai.style.display = 'none';
            }
        }

        // Fungsi Hapus Item dari Tabel
        function removeItem(index) {
            scannedItems.splice(index, 1);
            renderTable();
        }

        // Fungsi Kirim ke Database (Tombol Selesai)
        async function submitFinal() {
            if (scannedItems.length === 0) return;

            try {
                const response = await fetch("{{ url('reduce-stock') }}", { // Sesuaikan URL route Anda
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ items: scannedItems })
                });

                const data = await response.json();

                if (response.ok) {
                    showNotify('success', "Semua stok berhasil diperbarui!");
                    setTimeout(() => location.reload(), 2000);
                } else {
                    showNotify('error', "Gagal: " + (data.message || "Terjadi kesalahan"));
                }
            } catch (error) {
                showNotify('error', "Critical Error: " + error.message);
            }
        }

        // Event Listeners
        document.getElementById('btn-selesai').addEventListener('click', submitFinal);

        // Ubah fungsi tombol "Kurangi Stok Barang" menjadi "Tambah ke Tabel"
        document.getElementById('btnSubmit').onclick = function(e) {
            e.preventDefault();
            const val = document.getElementById('barcode_result').value;
            handleBarcodeEntry(val);
        };
        
        function showNotify(type, message) {
            let bgColor = type === 'success' ? "#16a34a" : "#dc2626"; // Hijau untuk sukses, Merah untuk error
            
            Toastify({
                text: message,
                duration: 4000,
                close: true,
                gravity: "top", // `top` or `bottom`
                position: "right", // `left`, `center` or `right`
                style: {
                    background: bgColor,
                },
                stopOnFocus: true, 
            }).showToast();
        }

    </script>
    <script src="https://cdn.jsdelivr.net/npm/eruda"></script>
    <script>eruda.init();</script>
</body>
</html>