from pathlib import Path

import cv2
from ultralytics import YOLO


# Set the model and image paths directly in this script.
MODEL_PATH = Path("runs/detect/fruit_yolo/weights/best.pt")
IMAGE_PATH = Path("sample_images/fruit.jpg")

CONFIDENCE_THRESHOLD = 0.25
IMAGE_SIZE = 640
WINDOW_NAME = "Fruit Detection Preview"


def main() -> None:
    if not MODEL_PATH.exists():
        raise FileNotFoundError(
            f"Model file not found: {MODEL_PATH}. Train first or update MODEL_PATH."
        )

    if not IMAGE_PATH.exists():
        raise FileNotFoundError(f"Image file not found: {IMAGE_PATH}. Update IMAGE_PATH.")

    model = YOLO(str(MODEL_PATH))
    results = model.predict(
        source=str(IMAGE_PATH),
        conf=CONFIDENCE_THRESHOLD,
        imgsz=IMAGE_SIZE,
        verbose=False,
    )

    annotated_image = results[0].plot()

    cv2.namedWindow(WINDOW_NAME, cv2.WINDOW_NORMAL)
    cv2.imshow(WINDOW_NAME, annotated_image)
    cv2.waitKey(0)
    cv2.destroyAllWindows()


if __name__ == "__main__":
    main()
