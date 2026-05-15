import csv
import shutil
from pathlib import Path

import yaml
from ultralytics import YOLO


# Put the extracted Kaggle dataset folder here.
# Expected examples:
# - datasets/fruits-by-yolo-fruits-detection/data.yaml
# - datasets/fruits-by-yolo-fruits-detection/train/images
DATASET_DIR = Path("datasets/fruits-by-yolo-fruits-detection")

# Training output. The best model is written to runs/detect/fruit_yolo/weights/best.pt.
PROJECT_DIR = Path("runs/detect")
RUN_NAME = "fruit_yolo"

# Change these values if your machine has different capacity.
BASE_MODEL = "yolov8n.pt"
EPOCHS = 50
IMAGE_SIZE = 640
BATCH_SIZE = 16
DEVICE = "cpu"

CLASS_NAMES = [
    "Apple",
    "Banana",
    "Grapes",
    "Kiwi",
    "Mango",
    "Orange",
    "Pineapple",
    "Sugerapple",
    "Watermelon",
]

IMAGE_EXTENSIONS = {".jpg", ".jpeg", ".png", ".bmp", ".webp"}


def find_data_yaml(dataset_dir: Path) -> Path | None:
    candidates = [
        dataset_dir / "data.yaml",
        dataset_dir / "dataset.yaml",
        dataset_dir / "data.yml",
    ]
    for candidate in candidates:
        if candidate.exists():
            return candidate

    yaml_files = sorted(dataset_dir.rglob("*.yaml")) + sorted(dataset_dir.rglob("*.yml"))
    return yaml_files[0] if yaml_files else None


def has_yolo_split(dataset_dir: Path) -> bool:
    train_images = dataset_dir / "train" / "images"
    train_labels = dataset_dir / "train" / "labels"
    return train_images.exists() and train_labels.exists()


def find_classification_root(dataset_dir: Path) -> Path | None:
    for csv_file in sorted(dataset_dir.rglob("_classes.csv")):
        split_root = csv_file.parent
        parent = split_root.parent
        if (parent / "train" / "_classes.csv").exists() and (
            parent / "valid" / "_classes.csv"
        ).exists():
            return parent
    return None


def link_or_copy_image(source: Path, destination: Path) -> None:
    if destination.exists():
        return

    try:
        destination.symlink_to(source.resolve())
    except OSError:
        shutil.copy2(source, destination)


def prepare_yolo_from_classification(dataset_dir: Path, source_root: Path) -> Path:
    prepared_dir = dataset_dir / "yolo_prepared"
    prepared_dir.mkdir(parents=True, exist_ok=True)

    split_map = {
        "train": "train",
        "valid": "valid",
        "test": "test",
    }

    for source_split, target_split in split_map.items():
        csv_path = source_root / source_split / "_classes.csv"
        if not csv_path.exists():
            continue

        image_dir = prepared_dir / target_split / "images"
        label_dir = prepared_dir / target_split / "labels"
        image_dir.mkdir(parents=True, exist_ok=True)
        label_dir.mkdir(parents=True, exist_ok=True)

        with csv_path.open(newline="", encoding="utf-8") as csv_file:
            reader = csv.DictReader(csv_file)
            class_columns = [field.strip() for field in reader.fieldnames[1:]]

            for row in reader:
                filename = row["filename"].strip()
                source_image = source_root / source_split / filename
                if not source_image.exists() or source_image.suffix.lower() not in IMAGE_EXTENSIONS:
                    continue

                target_image = image_dir / source_image.name
                link_or_copy_image(source_image, target_image)

                labels = []
                for class_index, class_name in enumerate(class_columns):
                    if row.get(class_name, "").strip() == "1":
                        labels.append(f"{class_index} 0.5 0.5 1.0 1.0")

                label_path = label_dir / f"{source_image.stem}.txt"
                label_path.write_text("\n".join(labels) + ("\n" if labels else ""), encoding="utf-8")

    data = {
        "path": str(prepared_dir.resolve()),
        "train": "train/images",
        "val": "valid/images",
        "names": {index: name for index, name in enumerate(CLASS_NAMES)},
    }

    if (prepared_dir / "test" / "images").exists():
        data["test"] = "test/images"

    generated_yaml = prepared_dir / "data.yaml"
    with generated_yaml.open("w", encoding="utf-8") as file:
        yaml.safe_dump(data, file, sort_keys=False)

    return generated_yaml


def build_data_yaml(dataset_dir: Path) -> Path:
    if has_yolo_split(dataset_dir):
        data_yaml = find_data_yaml(dataset_dir)
        if data_yaml is not None:
            return data_yaml

    classification_root = find_classification_root(dataset_dir)
    if classification_root is not None:
        print(f"Preparing YOLO dataset from classification CSV files in {classification_root}")
        return prepare_yolo_from_classification(dataset_dir, classification_root)

    data_yaml = find_data_yaml(dataset_dir)
    if data_yaml is not None:
        return data_yaml

    train_images = dataset_dir / "train" / "images"
    valid_images = dataset_dir / "valid" / "images"
    val_images = dataset_dir / "val" / "images"
    test_images = dataset_dir / "test" / "images"

    if not train_images.exists():
        raise FileNotFoundError(
            "Dataset belum ditemukan dalam format YOLO.\n"
            f"Path yang dicari: {train_images}\n"
            "Ekstrak dataset Kaggle ke folder:\n"
            "  datasets/fruits-by-yolo-fruits-detection\n"
            "Folder tersebut harus berisi data.yaml atau train/images dan train/labels."
        )

    data = {
        "path": str(dataset_dir.resolve()),
        "train": "train/images",
        "val": "valid/images" if valid_images.exists() else "val/images",
        "names": {index: name for index, name in enumerate(CLASS_NAMES)},
    }

    if not valid_images.exists() and not val_images.exists():
        raise FileNotFoundError(
            "Validation image folder not found. Expected valid/images or val/images."
        )

    if test_images.exists():
        data["test"] = "test/images"

    generated_yaml = dataset_dir / "data.yaml"
    with generated_yaml.open("w", encoding="utf-8") as file:
        yaml.safe_dump(data, file, sort_keys=False)

    return generated_yaml


def main() -> None:
    data_yaml = build_data_yaml(DATASET_DIR)
    model = YOLO(BASE_MODEL)

    model.train(
        data=str(data_yaml),
        epochs=EPOCHS,
        imgsz=IMAGE_SIZE,
        batch=BATCH_SIZE,
        device=DEVICE,
        project=str(PROJECT_DIR),
        name=RUN_NAME,
        exist_ok=True,
    )


if __name__ == "__main__":
    main()
