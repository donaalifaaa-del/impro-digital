import os
import tempfile

from fastapi import FastAPI, UploadFile, File, HTTPException
from deepface import DeepFace

app = FastAPI(
    title="Face Recognition Service",
    description="Layanan pengenalan wajah untuk Sistem Presensi Magang",
    version="1.0.0"
)


@app.get("/")
def home():
    return {
        "status": "success",
        "message": "Face Recognition Service berhasil dijalankan"
    }


@app.get("/health")
def health():
    return {
        "status": "healthy",
        "service": "face-recognition",
        "model": "Facenet512",
        "framework": "DeepFace"
    }


@app.post("/verify")
async def verify_faces(
    registered_image: UploadFile = File(...),
    attendance_image: UploadFile = File(...)
):
    temporary_files = []

    allowed_types = {
        "image/jpeg": ".jpg",
        "image/png": ".png",
        "image/webp": ".webp"
    }

    try:
        images = [
            ("Foto pendaftaran", registered_image),
            ("Foto presensi", attendance_image)
        ]

        saved_images = []

        for image_name, image in images:

            if image.content_type not in allowed_types:
                raise HTTPException(
                    status_code=400,
                    detail=f"{image_name}: format foto tidak didukung."
                )

            image_data = await image.read()

            if not image_data:
                raise HTTPException(
                    status_code=400,
                    detail=f"{image_name}: foto kosong."
                )

            if len(image_data) > 5 * 1024 * 1024:
                raise HTTPException(
                    status_code=400,
                    detail=f"{image_name}: ukuran maksimal 5 MB."
                )

            temporary = tempfile.NamedTemporaryFile(
                delete=False,
                suffix=allowed_types[image.content_type]
            )

            temporary.write(image_data)
            temporary.close()

            temporary_files.append(temporary.name)
            saved_images.append(temporary.name)

        registered_path = saved_images[0]
        attendance_path = saved_images[1]

        # Memeriksa wajah pada setiap foto
        images_to_check = [
            ("Foto pendaftaran", registered_path),
            ("Foto presensi", attendance_path)
        ]

        for image_name, path in images_to_check:

            try:
                detected_faces = DeepFace.extract_faces(
                    img_path=path,
                    detector_backend="opencv",
                    enforce_detection=True
                )

                jumlah_wajah = len(detected_faces)

                if jumlah_wajah != 1:
                    raise HTTPException(
                        status_code=400,
                        detail=(
                            f"{image_name}: terdeteksi "
                            f"{jumlah_wajah} wajah. "
                            "Gunakan foto dengan tepat satu wajah."
                        )
                    )

            except HTTPException:
                raise

            except Exception:
                raise HTTPException(
                    status_code=400,
                    detail=(
                        f"{image_name}: wajah tidak dapat "
                        "dideteksi. Gunakan foto yang lebih jelas."
                    )
                )

        # Membandingkan kedua wajah
        result = DeepFace.verify(
            img1_path=registered_path,
            img2_path=attendance_path,
            model_name="Facenet512",
            detector_backend="opencv",
            distance_metric="cosine",
            enforce_detection=True
        )

        verified = bool(result["verified"])

        return {
            "status": "success",
            "verified": verified,
            "message": (
                "Wajah cocok."
                if verified
                else "Wajah tidak cocok."
            ),
            "distance": float(result["distance"]),
            "threshold": float(result["threshold"]),
            "model": "Facenet512"
        }

    except HTTPException:
        raise

    except Exception as error:
        raise HTTPException(
            status_code=500,
            detail=f"Gagal memproses wajah: {str(error)}"
        )

    finally:
        # Menghapus foto sementara
        for path in temporary_files:
            if os.path.exists(path):
                os.remove(path)
