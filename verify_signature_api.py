import sys
import json
import os
import numpy as np
import cv2

# Suppress TensorFlow warnings
os.environ['TF_CPP_MIN_LOG_LEVEL'] = '3' 

try:
    from tensorflow.keras.applications.resnet50 import ResNet50, preprocess_input
    from tensorflow.keras.preprocessing import image
    from tensorflow.keras.models import Model
    from scipy.spatial.distance import cosine
except ImportError as e:
    print(json.dumps({"error": f"Missing library: {str(e)}"}))
    sys.exit(0)

# Load the Brain
model = ResNet50(weights='imagenet', include_top=False, pooling='avg')

def preprocess_image_opencv(img_path):
    try:
        # Load in Grayscale
        img = cv2.imread(img_path, cv2.IMREAD_GRAYSCALE)
        if img is None: return None

        # Apply OTSU Thresholding (Removes background/shadows)
        _, img_clean = cv2.threshold(img, 0, 255, cv2.THRESH_BINARY + cv2.THRESH_OTSU)

        # Convert back to BGR (3 channels) because ResNet expects color
        img_color = cv2.cvtColor(img_clean, cv2.COLOR_GRAY2BGR)
        img_resized = cv2.resize(img_color, (224, 224))
        return img_resized
    except Exception:
        return None

def extract_features(img_path):
    try:
        clean_img = preprocess_image_opencv(img_path)
        if clean_img is None:
            # Fallback
            img = image.load_img(img_path, target_size=(224, 224))
            x = image.img_to_array(img)
        else:
            x = image.img_to_array(clean_img)

        x = np.expand_dims(x, axis=0)
        x = preprocess_input(x)
        features = model.predict(x, verbose=0)
        return features.flatten()
    except Exception as e:
        return None

def main():
    if len(sys.argv) < 4:
        print(json.dumps({"error": "Not enough arguments"}))
        return

    target_path = sys.argv[1]
    refs_csv = sys.argv[3]

    if not os.path.exists(target_path):
        print(json.dumps({"error": f"Target file not found: {target_path}"}))
        return

    target_vector = extract_features(target_path)
    if target_vector is None:
        print(json.dumps({"error": "Could not process target image"}))
        return

    ref_paths = [p for p in refs_csv.split(",") if p.strip()]
    if not ref_paths:
        print(json.dumps({"result": "Pending", "confidence": 0, "error": "No Reference Signatures Found."}))
        return

    similarities = []
    for ref in ref_paths:
        if os.path.exists(ref):
            ref_vector = extract_features(ref)
            if ref_vector is not None:
                # Calculate Similarity (1 - Cosine Distance)
                sim = 1 - cosine(target_vector, ref_vector)
                similarities.append(sim)

    if not similarities:
        print(json.dumps({"error": "Could not process references"}))
        return

    # === THE LOGIC UPDATE ===
    max_similarity = max(similarities)
    
    # NEW STRICTER THRESHOLD (Was 0.92, Now 0.96)
    # If the match is not 96% perfect, it is marked Forged.
    THRESHOLD = 0.96
    
    result = "Genuine" if max_similarity >= THRESHOLD else "Forged"
    
    # Output Debug info so you can see the score
    final_confidence = float(round(max_similarity * 100, 2))
    
    print(json.dumps({
        "result": result,
        "confidence": final_confidence,
        "refs_used": len(similarities)
    }))

if __name__ == "__main__":
    main()