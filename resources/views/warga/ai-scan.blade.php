<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">AI Scan Sampah (Deteksi Objek)</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <!-- Video dan canvas untuk deteksi -->
                <div class="relative">
                    <video id="webcam" autoplay playsinline class="w-full rounded-lg border bg-black"
                        style="max-height: 400px;"></video>
                    <canvas id="canvas" class="absolute top-0 left-0 w-full h-full" style="display: none;"></canvas>
                </div>

                <div class="flex justify-center gap-4 mt-4">
                    <button id="captureBtn" class="bg-blue-600 text-white px-6 py-2 rounded-md">Ambil Foto &
                        Deteksi</button>
                    <button id="startCamera" class="bg-gray-600 text-white px-6 py-2 rounded-md">Mulai Kamera</button>
                </div>

                <div id="resultArea" class="hidden mt-4 p-4 bg-gray-100 rounded-lg">
                    <p><strong>Objek Terdeteksi:</strong> <span id="detectedLabel">-</span></p>
                    <p><strong>Confidence:</strong> <span id="confidence">-</span></p>
                    <p><strong>Jenis Sampah:</strong> <span id="mappedWaste">-</span></p>
                    <p><strong>Rekomendasi:</strong> <span id="rekomendasi">-</span></p>
                </div>

                <form method="POST" action="{{ route('warga.deposits.store') }}" id="aiForm" class="mt-6">
                    @csrf
                    <input type="hidden" name="waste_type_id" id="aiWasteTypeId">
                    <input type="hidden" name="ai_scanned" value="1">
                    <div class="mb-4">
                        <label>Jenis Sampah (hasil AI)</label>
                        <input type="text" id="aiWasteName" class="w-full border rounded p-2 bg-gray-100" readonly
                            required>
                    </div>
                    <div class="mb-4">
                        <label>Berat (kg)</label>
                        <input type="number" step="0.1" name="weight_kg" id="aiWeight" required
                            class="w-full border rounded p-2">
                    </div>
                    <div class="mb-4">
                        <label>Tanggal Setor</label>
                        <input type="date" name="deposit_date" id="aiDate" required class="w-full border rounded p-2">
                    </div>
                    <div class="mb-4">
                        <label>Catatan</label>
                        <textarea name="notes" class="w-full border rounded p-2" placeholder="Hasil scan AI"></textarea>
                    </div>
                    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Simpan Setoran</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Load TensorFlow.js dan COCO-SSD -->
    <script src="https://cdn.jsdelivr.net/npm/@tensorflow/tfjs@4.15.0/dist/tf.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@tensorflow-models/coco-ssd@2.2.2/dist/coco-ssd.min.js"></script>

    <script>
        const video = document.getElementById('webcam');
        const canvas = document.getElementById('canvas');
        const ctx = canvas.getContext('2d');
        const captureBtn = document.getElementById('captureBtn');
        const startCameraBtn = document.getElementById('startCamera');
        const resultArea = document.getElementById('resultArea');
        let model = null;
        let stream = null;

        // Model mapping ke waste type (sesuaikan dengan waste_types di DB)
        const wasteMapping = {
            'bottle': { waste: 'Plastik', id: {{ $wasteTypes->where('name','Plastik')->first()->id ?? 1 }}, rec: 'Botol plastik, cuci bersih dan tekan' },
            'cup': { waste: 'Plastik', id: {{ $wasteTypes->where('name','Plastik')->first()->id ?? 1 }}, rec: 'Gelas plastik termasuk PP/LDPE' },
            'can': { waste: 'Logam', id: {{ $wasteTypes->where('name','Logam')->first()->id ?? 2 }}, rec: 'Kaleng aluminium, nilai ekonomis tinggi' },
            'paper': { waste: 'Kertas', id: {{ $wasteTypes->where('name','Kertas')->first()->id ?? 3 }}, rec: 'Kertas koran/HVS, jangan basah' },
            'cardboard': { waste: 'Kertas', id: {{ $wasteTypes->where('name','Kertas')->first()->id ?? 3 }}, rec: 'Kardus bekas, ratakan' },
            'banana': { waste: 'Organik', id: {{ $wasteTypes->where('name','Organik')->first()->id ?? 4 }}, rec: 'Sisa buah untuk kompos' },
            'apple': { waste: 'Organik', id: {{ $wasteTypes->where('name','Organik')->first()->id ?? 4 }}, rec: 'Sampah organik cepat terurai' },
            'orange': { waste: 'Organik', id: {{ $wasteTypes->where('name','Organik')->first()->id ?? 4 }}, rec: 'Kulit jeruk bisa eco-enzyme' },
            'glass': { waste: 'Kaca', id: {{ $wasteTypes->where('name','Kaca')->first()->id ?? 5 }}, rec: 'Kaca dapat dilebur ulang' },
            'wine glass': { waste: 'Kaca', id: {{ $wasteTypes->where('name','Kaca')->first()->id ?? 5 }}, rec: 'Kaca pecah hati-hati' },
        };

        async function loadModel() {
            model = await cocoSsd.load();
            console.log('Model loaded');
        }

        function startCamera() {
            if (stream) {
                stream.getTracks().forEach(track => track.stop());
            }
            navigator.mediaDevices.getUserMedia({ video: true })
                .then(s => {
                    stream = s;
                    video.srcObject = stream;
                })
                .catch(err => alert('Tidak bisa akses kamera: ' + err.message));
        }

        async function detectFrame() {
            if (!model || !video.videoWidth) return;
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
            const predictions = await model.detect(canvas);
            if (predictions.length > 0) {
                // Ambil prediksi dengan confidence tertinggi
                let best = predictions[0];
                for (let p of predictions) if (p.score > best.score) best = p;
                const label = best.class.toLowerCase();
                const confidence = (best.score * 100).toFixed(1);
                const mapping = wasteMapping[label] || { waste: 'Lainnya', id: null, rec: 'Jenis tidak dikenal, pilih manual' };
                document.getElementById('detectedLabel').innerText = best.class;
                document.getElementById('confidence').innerText = confidence + '%';
                document.getElementById('mappedWaste').innerText = mapping.waste;
                document.getElementById('rekomendasi').innerText = mapping.rec;
                document.getElementById('aiWasteName').value = mapping.waste;
                document.getElementById('aiWasteTypeId').value = mapping.id || '';
                resultArea.classList.remove('hidden');
            } else {
                alert('Tidak ada objek terdeteksi. Coba lagi dengan pencahayaan cukup.');
            }
        }

        captureBtn.onclick = detectFrame;
        startCameraBtn.onclick = startCamera;
        document.getElementById('aiDate').valueAsDate = new Date();

        loadModel();
        // Opsional: langsung mulai kamera saat halaman dimuat
        startCamera();
    </script>
</x-app-layout>