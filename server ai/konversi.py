from pathlib import Path
import zipfile

import tensorflow as tf
import torch


BASE_DIR = Path(__file__).resolve().parent


def convert_efficientnet() -> None:
    extracted_dir = BASE_DIR / "temp_model_folder"
    with zipfile.ZipFile(BASE_DIR / "best_model_efficientnetb0.keras.zip", "r") as zip_ref:
        zip_ref.extractall(extracted_dir)

    model = tf.keras.models.load_model(extracted_dir)
    model.save(BASE_DIR / "model_baru.keras")


def convert_mobilenet() -> None:
    source = BASE_DIR / "best_model_mobilenetv3.pth.zip"
    destination = BASE_DIR / "best_model_mobilenetv3.pth"

    checkpoint = torch.load(source, map_location="cpu", weights_only=False)
    torch.save(checkpoint, destination)


if __name__ == "__main__":
    convert_efficientnet()
    convert_mobilenet()
    print("Model EfficientNetB0 dan MobileNetV3 berhasil dikonversi.")