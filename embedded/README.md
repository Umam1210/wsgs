# Cara Menjalankan

## Dengan venv

```bash
# jika belum install venv
sudo apt update
sudo apt install python3-venv

# 
python3 -m venv .venv
source .venv/bin/activate
pip install -r requirements.txt
python camera_capture.py
```

## Tanpa venv

```bash
sudo apt update
sudo apt install python3-opencv
python3 camera_capture.py
```
