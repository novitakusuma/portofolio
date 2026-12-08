<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scan Stok Barang</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    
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
                    Data Input Stok 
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
                        <label for="nomor_permintaan" class="block text-sm font-medium text-gray-700 mb-1">Nomor Permintaan</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <select name="nomor_permintaan" id="nomor_permintaan" style="width:100%" class="select2 w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl focus:ring-primary focus:border-primary text-gray-900 text-lg font-medium" required>
                                <option value="">Pilih Nomor Permintaan</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label for="qty_input" class="block text-sm font-medium text-gray-700 mb-1">Jumlah Barang Masuk (QTY)</label>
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
                            Tambah Stok Barang
                        </button>
                    </div>
                </div>
            </div>

        </div>

        <div class="mt-12 bg-indigo-50 p-6 rounded-2xl border border-indigo-100 flex items-start gap-4">
            <svg class="w-10 h-10 text-primary mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <div>
                <h3 class="font-semibold text-primary">Instruksi Cara Penggunaan</h3>
                <ul class="text-sm text-indigo-900 mt-2 list-decimal list-inside space-y-1">
                    <li>Pastikan browser kamu mengizinkan penggunaan kamera.</li>
                    <li>Arahkan kamera tepat pada gambar barcode barang.</li>
                    <!-- <li>Setelah terdeteksi, periksa *Quantity* pengambilan.</li>
                    <li>Klik tombol "Kurangi Stok" untuk memproses data.</li> -->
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

    <script src="https://unpkg.com/html5-qrcode"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <script>
        document.getElementById('barcode_result').addEventListener('keypress', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                const manualValue = this.value.trim();
                if (manualValue) {
                    console.log("Input Manual:", manualValue);
                    handleBarcodeEntry(manualValue); // Panggil fungsi pusat
                }
            }
        });

        function onScanSuccess(decodedText) {
            console.log("Scan Berhasil:", decodedText);
            document.getElementById('barcode_result').value = decodedText;
            handleBarcodeEntry(decodedText); // Panggil fungsi pusat
        }

        let html5QrcodeScanner = new Html5QrcodeScanner(
            "reader", { fps: 10, qrbox: {width: 250, height: 150} }
        );

        html5QrcodeScanner.render(onScanSuccess, (errorMessage) => {
            document.getElementById('camera-placeholder').style.display = 'none';
        });

        let selectNomor = document.getElementById('nomor_permintaan');
        selectNomor.innerHTML = '<option value="">Mencari data...</option>';

        function handleBarcodeEntry(barcode) {
            const selectNomor = document.getElementById('nomor_permintaan');
            
            // Tampilkan loading sederhana jika perlu
            selectNomor.innerHTML = '<option value="">Cari Data...</option>';

            fetch(`{{ url('get-nomor-permintaan') }}?barcode=${barcode}`)
                .then(response => response.json())
                .then(data => {
                    selectNomor.innerHTML = '<option value="">-- Pilih Nomor Permintaan --</option>';
                    
                    if (data && data.length > 0) {
                        data.forEach(item => {
                            let option = document.createElement('option');
                            option.value = item.id;
                            option.text = item.no_permintaan;
                            selectNomor.appendChild(option);
                        });

                        // Jika cuma ada 1 data, langsung pilih dan fokus ke QTY
                        if (data.length === 1) {
                            selectNomor.selectedIndex = 1;
                            document.getElementById('qty_input').focus();
                            document.getElementById('qty_input').select();
                        }
                    } else {
                        alert("Data permintaan untuk barcode " + barcode + " tidak ditemukan!");
                    }
                })
                .catch(err => {
                    console.error("Fetch Error:", err);
                    alert("Terjadi kesalahan saat mencari data.");
                });
        }

        async function submitStock() {
            try {
                const barcode = document.getElementById('barcode_result').value;
                const qty = document.getElementById('qty_input').value;
                const permintaan_id = document.getElementById('nomor_permintaan').value;

                // Cek apakah data lengkap
                if (!barcode || !permintaan_id) {
                    alert("Lengkapi Barcode dan Nomor Permintaan!");
                    return;
                }

                const response = await fetch("{{ url('tambah-stock') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json' // Memaksa server kirim JSON
                    },
                    body: JSON.stringify({
                        barcode: barcode,
                        qty: qty,
                        permintaan_id: permintaan_id
                    })
                });

                const data = await response.json();

                if (response.ok) {
                    alert("SUKSES: " + data.message);
                    location.reload(); // Refresh halaman setelah sukses
                } else {
                    alert("Gagal: " + (data.message || "Terjadi kesalahan server"));
                }

            } catch (error) {
                // Jika kodenya error sebelum sampai server, pesan ini akan muncul di HP
                alert("CRITICAL ERROR: " + error.message);
                console.error(error);
            }
        }

        function showNotify(type, message) {
            let bgColor = type === 'success' ? "#16a34a" : "#dc2626"; // Green atau Red
            
            Toastify({
                text: message,
                duration: 4000,
                close: true,
                gravity: "top", // `top` or `bottom`
                position: "right", // `left`, `center` or `right`
                backgroundColor: bgColor,
                stopOnFocus: true, // Prevents dismissing of toast on hover
            }).showToast();
        }    

        if (window.jQuery && $('.select2').length) {
            $('#nomor_permintaan').val(null).trigger('change');
        }
</script>
<script src="https://cdn.jsdelivr.net/npm/eruda"></script>
<script>eruda.init();</script>
</body>
</html>