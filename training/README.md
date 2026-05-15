# Cara Menjalankan Training

Dataset yang digunakan:
https://www.kaggle.com/datasets/kapturovalexander/fruits-by-yolo-fruits-detection

Ekstrak dataset ke folder berikut:

```text
training/datasets/fruits-by-yolo-fruits-detection
```

Struktur minimal setelah diekstrak harus seperti ini:

```text
training/datasets/fruits-by-yolo-fruits-detection/data.yaml
```

atau:

```text
training/datasets/fruits-by-yolo-fruits-detection/train/images
training/datasets/fruits-by-yolo-fruits-detection/train/labels
training/datasets/fruits-by-yolo-fruits-detection/valid/images
training/datasets/fruits-by-yolo-fruits-detection/valid/labels
```

Jika dataset hasil ekstrak berisi folder `Fruits by YOLO/Fruits by YOLO` dan file `_classes.csv`, script akan membuat folder `yolo_prepared` otomatis agar bisa dibaca oleh YOLO.

Catatan: format `_classes.csv` hanya berisi kelas gambar, bukan bounding box presisi. Untuk tetap menjalankan object detection training, script membuat bounding box penuh pada gambar. Jika tersedia dataset dengan label YOLO asli, gunakan struktur `images` dan `labels` agar hasil deteksi lebih akurat.

Jika file hasil download masih `.zip`, buat folder dataset lalu ekstrak:

```bash
mkdir -p datasets/fruits-by-yolo-fruits-detection
unzip nama-file-dataset.zip -d datasets/fruits-by-yolo-fruits-detection
```

## Dengan venv

```bash
sudo apt update
sudo apt install python3-venv
python3 -m venv .venv
source .venv/bin/activate
pip install --upgrade pip
pip install torch torchvision --index-url https://download.pytorch.org/whl/cpu --timeout 100
pip install -r requirements.txt --timeout 100
python train.py
```

## Tanpa venv

```bash
sudo apt update
sudo apt install python3-opencv python3-yaml
pip install torch torchvision --index-url https://download.pytorch.org/whl/cpu --timeout 100 --break-system-packages
pip install ultralytics --timeout 100 --break-system-packages
python3 train.py
```

Catatan: install `torch` dari PyPI default bisa mengunduh paket CUDA/NVIDIA yang sangat besar. Command di atas memakai PyTorch CPU-only agar instalasi lebih ringan dan tidak mudah timeout.

Model hasil training akan tersimpan di:

```text
runs/detect/fruit_yolo/weights/best.pt
```

Default training memakai CPU:

```python
DEVICE = "cpu"
```

Jika komputer memiliki GPU NVIDIA dan PyTorch CUDA sudah terinstall, ubah nilai tersebut di `train.py` menjadi:

```python
DEVICE = 0
```

## Menjalankan Inference

Edit `IMAGE_PATH` di `inference.py`, lalu jalankan:

```bash
python inference.py
```
