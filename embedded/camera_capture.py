from pathlib import Path
from time import time

import cv2


CAMERA_INDEX = 0
OUTPUT_DIR = Path("captures")
WINDOW_NAME = "Python OpenCV Camera"

FRAME_WIDTH = 1920
FRAME_HEIGHT = 1080
FRAME_FPS = 30
VIDEO_CODEC = "MJPG"
JPEG_QUALITY = 95

# Most webcam preview apps mirror the image so right/left movement feels natural.
MIRROR_IMAGE = True

# Lightweight enhancement for clearer saved images and preview.
ENHANCE_IMAGE = True
CONTRAST_ALPHA = 1.08
BRIGHTNESS_BETA = 4
SHARPEN_AMOUNT = 0.35

# Camera support depends on the webcam driver. Use None to keep auto settings.
EXPOSURE = None
GAIN_OR_ISO = None

CAPTURE_KEY = ord("c")
BURST_KEY = ord("b")
QUIT_KEY = 27
BURST_INTERVAL_SECONDS = 0.15
BURST_RELEASE_TIMEOUT_SECONDS = 0.25


def configure_camera(camera: cv2.VideoCapture) -> None:
    if VIDEO_CODEC:
        fourcc = cv2.VideoWriter_fourcc(*VIDEO_CODEC)
        camera.set(cv2.CAP_PROP_FOURCC, fourcc)

    camera.set(cv2.CAP_PROP_FRAME_WIDTH, FRAME_WIDTH)
    camera.set(cv2.CAP_PROP_FRAME_HEIGHT, FRAME_HEIGHT)
    camera.set(cv2.CAP_PROP_FPS, FRAME_FPS)
    camera.set(cv2.CAP_PROP_BUFFERSIZE, 1)

    if EXPOSURE is not None:
        camera.set(cv2.CAP_PROP_EXPOSURE, EXPOSURE)

    if GAIN_OR_ISO is not None:
        camera.set(cv2.CAP_PROP_GAIN, GAIN_OR_ISO)


def prepare_frame(frame):
    if MIRROR_IMAGE:
        frame = cv2.flip(frame, 1)

    if ENHANCE_IMAGE:
        frame = cv2.convertScaleAbs(
            frame,
            alpha=CONTRAST_ALPHA,
            beta=BRIGHTNESS_BETA,
        )
        blurred = cv2.GaussianBlur(frame, (0, 0), 1.0)
        frame = cv2.addWeighted(
            frame,
            1.0 + SHARPEN_AMOUNT,
            blurred,
            -SHARPEN_AMOUNT,
            0,
        )

    return frame


def save_frame(frame, prefix: str) -> None:
    OUTPUT_DIR.mkdir(parents=True, exist_ok=True)
    filename = OUTPUT_DIR / f"{prefix}_{int(time() * 1000)}.jpg"
    cv2.imwrite(str(filename), frame, [cv2.IMWRITE_JPEG_QUALITY, JPEG_QUALITY])
    print(f"saved {filename}")


def main() -> None:
    camera = cv2.VideoCapture(CAMERA_INDEX)
    if not camera.isOpened():
        raise RuntimeError(f"camera index {CAMERA_INDEX} cannot be opened")

    configure_camera(camera)

    cv2.namedWindow(WINDOW_NAME, cv2.WINDOW_NORMAL)
    cv2.resizeWindow(WINDOW_NAME, FRAME_WIDTH, FRAME_HEIGHT)

    last_burst_capture = 0.0
    last_burst_key_seen = None

    print("Controls: C = capture, hold B = burst capture, Esc = quit")

    try:
        while True:
            ok, frame = camera.read()
            if not ok:
                continue

            frame = prepare_frame(frame)
            cv2.imshow(WINDOW_NAME, frame)
            key = cv2.waitKey(1) & 0xFF

            if key == QUIT_KEY:
                break

            if key == CAPTURE_KEY:
                save_frame(frame, "capture")

            now = time()
            if key == BURST_KEY:
                last_burst_key_seen = now

            burst_active = (
                last_burst_key_seen is not None
                and now - last_burst_key_seen <= BURST_RELEASE_TIMEOUT_SECONDS
            )

            if burst_active and now - last_burst_capture >= BURST_INTERVAL_SECONDS:
                save_frame(frame, "burst")
                last_burst_capture = now
    finally:
        camera.release()
        cv2.destroyAllWindows()


if __name__ == "__main__":
    main()
