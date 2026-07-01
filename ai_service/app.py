import os
import base64
import json
import random
import math
from flask import Flask, request, jsonify

# Configure Flask app
app = Flask(__name__)

# Try to import computer vision libraries, enabling mock mode automatically if missing
try:
    import cv2
    import numpy as np
    import face_recognition
    HAS_CV_LIBS = True
    print("[AI SERVICE] Computer Vision libraries successfully loaded. Real face recognition active.")
except ImportError as e:
    HAS_CV_LIBS = False
    print(f"[AI SERVICE] Library load error: {e}")
    print("[AI SERVICE] Running in Mock Fallback Mode. All verification results will be simulated.")


def decode_base64_image(base64_str):
    """
    Decodes base64 image string into OpenCV BGR image.
    """
    if "data:image" in base64_str:
        base64_str = base64_str.split(",")[1]
    
    img_data = base64.b64decode(base64_str)
    nparr = np.frombuffer(img_data, np.uint8)
    img = cv2.imdecode(nparr, cv2.IMREAD_COLOR)
    return img


def calculate_distance(p1, p2):
    """
    Calculates Euclidean distance between two 2D points.
    """
    return math.sqrt((p1[0] - p2[0])**2 + (p1[1] - p2[1])**2)


def calculate_ear(eye_landmarks):
    """
    Calculates Eye Aspect Ratio (EAR) to check if eyes are open.
    Point index reference:
    0: left corner, 1: top-left, 2: top-right, 3: right corner, 4: bottom-right, 5: bottom-left
    """
    if len(eye_landmarks) < 6:
        return 0.0
    
    # Verticals
    v1 = calculate_distance(eye_landmarks[1], eye_landmarks[5])
    v2 = calculate_distance(eye_landmarks[2], eye_landmarks[4])
    
    # Horizontal
    h = calculate_distance(eye_landmarks[0], eye_landmarks[3])
    
    if h == 0:
        return 0.0
        
    return (v1 + v2) / (2.0 * h)


def check_liveness(img):
    """
    Check if image is live (not a printout or screen recaptured photo).
    Combines Laplacian variance check for blur and HSV color analysis.
    """
    # 1. Laplacian variance to detect printout blur
    gray = cv2.cvtColor(img, cv2.COLOR_BGR2GRAY)
    laplacian_var = cv2.Laplacian(gray, cv2.CV_64F).var()
    
    # Printed or screen recaptured photos often have low frequency distributions 
    # or extreme high-frequency noise. Safe default threshold is usually > 80.
    is_not_blurry = laplacian_var > 80.0
    
    # 2. HSV color variance to check reflection (specular highlights of screens)
    hsv = cv2.cvtColor(img, cv2.COLOR_BGR2HSV)
    v_channel = hsv[:, :, 2]
    v_std = np.std(v_channel)
    
    # Flat papers or screens lack natural depth and face illumination variance
    is_natural_contrast = v_std > 20.0
    
    is_live = is_not_blurry and is_natural_contrast
    score = min(1.0, max(0.0, (laplacian_var / 300.0) * 0.7 + (v_std / 80.0) * 0.3))
    
    return is_live, score


@app.route('/register', methods=['POST'])
def register():
    """
    Registers a face by processing multiple frames and outputting an average 128-float encoding.
    """
    data = request.json
    if not data or 'images' not in data:
        return jsonify({'success': False, 'message': 'Images parameter missing'}), 400
        
    images_base64 = data['images']
    
    if not HAS_CV_LIBS:
        # Return simulated mock encoding
        mock_encoding = [random.uniform(-0.15, 0.15) for _ in range(128)]
        return jsonify({
            'success': True,
            'message': 'Registered successfully (Mock Mode)',
            'encoding': mock_encoding
        })
        
    encodings = []
    
    for idx, base64_str in enumerate(images_base64):
        try:
            img = decode_base64_image(base64_str)
            if img is None:
                continue
                
            # Convert BGR to RGB (required by face_recognition)
            rgb_img = cv2.cvtColor(img, cv2.COLOR_BGR2RGB)
            
            # Find face locations
            face_locations = face_recognition.face_locations(rgb_img)
            if not face_locations:
                continue
                
            # Compute encoding
            face_encodings = face_recognition.face_encodings(rgb_img, face_locations)
            if face_encodings:
                encodings.append(face_encodings[0])
                
        except Exception as e:
            print(f"[AI SERVICE] Error processing registration frame {idx}: {e}")
            continue

    if not encodings:
        return jsonify({
            'success': False,
            'message': 'Rasmda yuz aniqlanmadi. Iltimos, kameraga to\'g\'ri qarang.'
        }), 422
        
    # Calculate average encoding vector
    avg_encoding = np.mean(encodings, axis=0).tolist()
    
    return jsonify({
        'success': True,
        'message': f'Yuz muvaffaqiyatli kodlandi ({len(encodings)} ta kadr tahlil qilindi).',
        'encoding': avg_encoding
    })


@app.route('/verify', methods=['POST'])
def verify():
    """
    Analyzes a single camera frame for check-in: verifies liveness, eye state, and returns encoding.
    """
    data = request.json
    if not data or 'image' not in data:
        return jsonify({'success': False, 'message': 'Image parameter missing'}), 400
        
    base64_str = data['image']
    
    if not HAS_CV_LIBS:
        # Mock mode responses
        mock_encoding = [random.uniform(-0.15, 0.15) for _ in range(128)]
        return jsonify({
            'success': True,
            'encoding': mock_encoding,
            'liveness': True,
            'eyes_open': True,
            'anti_spoofing_score': 0.98
        })
        
    try:
        img = decode_base64_image(base64_str)
        if img is None:
            return jsonify({'success': False, 'message': 'Rasm yuklashda xatolik'}), 400
            
        # Convert BGR to RGB
        rgb_img = cv2.cvtColor(img, cv2.COLOR_BGR2RGB)
        
        # 1. Find Face Locations
        face_locations = face_recognition.face_locations(rgb_img)
        if not face_locations:
            return jsonify({'success': False, 'message': 'Yuz aniqlanmadi'}), 422
            
        # 2. Check Liveness / Anti-spoofing
        liveness, spoof_score = check_liveness(img)
        
        # 3. Check eye state (Open vs Closed) using Landmarks
        landmarks_list = face_recognition.face_landmarks(rgb_img, face_locations)
        eyes_open = True
        
        if landmarks_list:
            landmarks = landmarks_list[0]
            left_eye = landmarks.get('left_eye', [])
            right_eye = landmarks.get('right_eye', [])
            
            left_ear = calculate_ear(left_eye)
            right_ear = calculate_ear(right_eye)
            avg_ear = (left_ear + right_ear) / 2.0
            
            # Standard threshold for open eyes is 0.20
            eyes_open = avg_ear >= 0.20
            
        # 4. Extract Face Encoding
        face_encodings = face_recognition.face_encodings(rgb_img, face_locations)
        if not face_encodings:
             return jsonify({'success': False, 'message': 'Yuz kodini chiqarib bo\'lmadi'}), 422
             
        return jsonify({
            'success': True,
            'encoding': face_encodings[0].tolist(),
            'liveness': bool(liveness),
            'eyes_open': bool(eyes_open),
            'anti_spoofing_score': float(spoof_score)
        })
        
    except Exception as e:
        print(f"[AI SERVICE] Error during verification processing: {e}")
        return jsonify({'success': False, 'message': f'Tahlil xatosi: {str(e)}'}), 500


if __name__ == '__main__':
    # Listen on localhost port 5000
    app.run(host='127.0.0.1', port=5000, debug=True)
