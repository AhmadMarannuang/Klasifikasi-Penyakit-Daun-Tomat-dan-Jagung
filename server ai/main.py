import io
import os
from pathlib import Path

from fastapi import FastAPI, File, HTTPException, UploadFile
from fastapi.responses import RedirectResponse
import keras
import numpy as np
from PIL import Image, UnidentifiedImageError
import torch
from torchvision.models import mobilenet_v3_large

app = FastAPI()
BASE_DIR = Path(__file__).resolve().parent
PLANTAI_WEB_URL = os.environ.get(
    "PLANTAI_WEB_URL",
    "http://localhost/Proyek%20Prosada/deteksi-penyakit-daun-tanaman/public/",
)

print("Sedang memuat model AI...")
efficientnet_model = keras.models.load_model(BASE_DIR / "model_baru.keras")

MOBILENET_FILE = BASE_DIR / "best_model_mobilenetv3.pth"
mobilenet_checkpoint = torch.load(
    MOBILENET_FILE,
    map_location="cpu",
    weights_only=False,
)
MOBILENET_CLASS_NAMES = mobilenet_checkpoint["class_names"]
mobilenet_model = mobilenet_v3_large(num_classes=len(MOBILENET_CLASS_NAMES))
mobilenet_model.load_state_dict(mobilenet_checkpoint["model_state_dict"])
mobilenet_model.eval()
mobilenet_mean = torch.tensor(mobilenet_checkpoint["mean"]).view(1, 3, 1, 1)
mobilenet_std = torch.tensor(mobilenet_checkpoint["std"]).view(1, 3, 1, 1)

# 🚀 Warm-up model agar prediksi pertama langsung kencang & tidak timeout
dummy_input = np.zeros((1, 224, 224, 3))
efficientnet_model.predict(dummy_input, verbose=0)
with torch.inference_mode():
    mobilenet_model(torch.zeros((1, 3, 224, 224)))
print("Model EfficientNetB0 dan MobileNetV3 berhasil dimuat dan warm-up selesai.")

# Daftar nama kelas/label sesuai urutan model PlantVillage 14 kelas
CLASS_NAMES = [
    "Corn_(maize)___Cercospora_leaf_spot Gray_leaf_spot",
    "Corn_(maize)___Common_rust_",
    "Corn_(maize)___Northern_Leaf_Blight",
    "Corn_(maize)___healthy",
    "Tomato___Bacterial_spot",
    "Tomato___Early_blight",
    "Tomato___Late_blight",
    "Tomato___Leaf_Mold",
    "Tomato___Septoria_leaf_spot",
    "Tomato___Spider_mites Two-spotted_spider_mite",
    "Tomato___Target_Spot",
    "Tomato___Tomato_Yellow_Leaf_Curl_Virus",
    "Tomato___Tomato_mosaic_virus",
    "Tomato___healthy",
]


@app.get("/")
def home():
    return RedirectResponse(url=PLANTAI_WEB_URL, status_code=302)


@app.get("/health")
def health():
    return {"message": "Server AI EfficientNetB0 dan MobileNetV3 Aktif!"}


@app.post("/predict")
async def predict(file: UploadFile | None = File(default=None)):
    if file is None:
        raise HTTPException(
            status_code=400,
            detail="Pilih file gambar pada field 'file' (multipart/form-data).",
        )

    # 1. Baca file gambar yang dikirim dari Laravel
    contents = await file.read()
    try:
        image = Image.open(io.BytesIO(contents)).convert("RGB")
    except (OSError, UnidentifiedImageError) as error:
        raise HTTPException(
            status_code=400,
            detail="File yang dikirim bukan gambar yang valid.",
        ) from error

    # 2. Preprocessing gambar sesuai standar EfficientNetB0
    image = image.resize((224, 224))
    img_array = np.array(image)
    img_array = np.expand_dims(img_array, axis=0)

    # 3. Prediksi menggunakan EfficientNetB0
    efficientnet_predictions = efficientnet_model.predict(img_array, verbose=0)
    efficientnet_class_index = int(np.argmax(efficientnet_predictions[0]))
    efficientnet_confidence = float(np.max(efficientnet_predictions[0]))

    # 4. Prediksi menggunakan MobileNetV3 dengan normalisasi ImageNet
    mobilenet_input = torch.from_numpy(img_array.transpose(0, 3, 1, 2)).float() / 255.0
    mobilenet_input = (mobilenet_input - mobilenet_mean) / mobilenet_std
    with torch.inference_mode():
        mobilenet_predictions = torch.softmax(mobilenet_model(mobilenet_input), dim=1)
    mobilenet_class_index = int(torch.argmax(mobilenet_predictions[0]).item())
    mobilenet_confidence = float(torch.max(mobilenet_predictions[0]).item())

    return {
        "status": "success",
        "label": (
            CLASS_NAMES[efficientnet_class_index]
            if efficientnet_class_index < len(CLASS_NAMES)
            else str(efficientnet_class_index)
        ),
        "confidence": round(efficientnet_confidence * 100, 2),
        "raw_predictions": efficientnet_predictions.tolist()[0],
        "models": {
            "efficientnetb0": {
                "label": (
                    CLASS_NAMES[efficientnet_class_index]
                    if efficientnet_class_index < len(CLASS_NAMES)
                    else str(efficientnet_class_index)
                ),
                "confidence": round(efficientnet_confidence * 100, 2),
                "raw_predictions": efficientnet_predictions.tolist()[0],
            },
            "mobilenetv3": {
                "label": MOBILENET_CLASS_NAMES[mobilenet_class_index],
                "confidence": round(mobilenet_confidence * 100, 2),
                "raw_predictions": mobilenet_predictions.tolist()[0],
            },
        },
    }