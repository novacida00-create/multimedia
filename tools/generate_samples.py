"""Generate sample multimedia files used to seed Nova Media Library."""
import math
import os
import struct
import wave

import cv2
import numpy as np

OUT = os.path.join(os.path.dirname(os.path.dirname(os.path.abspath(__file__))), 'public', 'samples')
os.makedirs(OUT, exist_ok=True)

POSTER = '''<svg xmlns="http://www.w3.org/2000/svg" width="800" height="1000" viewBox="0 0 800 1000">
  <defs>
    <linearGradient id="bg" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0%" stop-color="#1e1b4b"/>
      <stop offset="55%" stop-color="#4338ca"/>
      <stop offset="100%" stop-color="#6366f1"/>
    </linearGradient>
    <linearGradient id="accent" x1="0" y1="0" x2="1" y2="0">
      <stop offset="0%" stop-color="#38bdf8"/>
      <stop offset="100%" stop-color="#f472b6"/>
    </linearGradient>
  </defs>
  <rect width="800" height="1000" fill="url(#bg)"/>
  <circle cx="660" cy="180" r="130" fill="#ffffff" opacity="0.07"/>
  <circle cx="140" cy="820" r="190" fill="#ffffff" opacity="0.06"/>
  <rect x="60" y="60" width="680" height="880" rx="28" fill="none" stroke="#ffffff" stroke-opacity="0.25" stroke-width="2"/>
  <text x="100" y="170" fill="#c7d2fe" font-family="Segoe UI, Arial, sans-serif" font-size="24" letter-spacing="6">PRAKTIKUM SISTEM MULTIMEDIA</text>
  <text x="100" y="300" fill="#ffffff" font-family="Segoe UI, Arial, sans-serif" font-size="76" font-weight="bold">Nova</text>
  <text x="100" y="390" fill="url(#accent)" font-family="Segoe UI, Arial, sans-serif" font-size="76" font-weight="bold">Media Library</text>
  <rect x="100" y="450" width="140" height="8" rx="4" fill="url(#accent)"/>
  <text x="100" y="530" fill="#e0e7ff" font-family="Segoe UI, Arial, sans-serif" font-size="28">Gambar  •  Audio  •  Video  •  Animasi</text>
  <text x="100" y="580" fill="#c7d2fe" font-family="Segoe UI, Arial, sans-serif" font-size="22">Kelola seluruh karya multimedia dalam satu web CRUD.</text>
  <rect x="100" y="760" width="320" height="90" rx="16" fill="#ffffff" fill-opacity="0.12"/>
  <text x="130" y="805" fill="#ffffff" font-family="Segoe UI, Arial, sans-serif" font-size="22" font-weight="bold">Universitas Gunadarma</text>
  <text x="130" y="832" fill="#c7d2fe" font-family="Segoe UI, Arial, sans-serif" font-size="16">Novacida Haqs · 51423115 · 4IA02</text>
</svg>
'''

LANDSCAPE = '''<svg xmlns="http://www.w3.org/2000/svg" width="1000" height="625" viewBox="0 0 1000 625">
  <defs>
    <linearGradient id="sky" x1="0" y1="0" x2="0" y2="1">
      <stop offset="0%" stop-color="#1e3a8a"/>
      <stop offset="45%" stop-color="#db2777"/>
      <stop offset="80%" stop-color="#fb923c"/>
      <stop offset="100%" stop-color="#fde68a"/>
    </linearGradient>
  </defs>
  <rect width="1000" height="625" fill="url(#sky)"/>
  <circle cx="730" cy="390" r="72" fill="#fef3c7" opacity="0.95"/>
  <path d="M0 430 L160 330 L310 420 L470 300 L640 430 L820 340 L1000 440 L1000 625 L0 625 Z" fill="#4c1d95" opacity="0.75"/>
  <path d="M0 480 L190 410 L360 490 L560 390 L760 485 L1000 420 L1000 625 L0 625 Z" fill="#312e81" opacity="0.9"/>
  <rect y="520" width="1000" height="105" fill="#0f172a" opacity="0.8"/>
  <ellipse cx="730" cy="540" rx="90" ry="12" fill="#fbbf24" opacity="0.45"/>
  <text x="36" y="58" fill="#ffffff" fill-opacity="0.85" font-family="Segoe UI, Arial, sans-serif" font-size="22">Ilustrasi Lanskap Senja — Sample Gambar</text>
</svg>
'''

BOUNCING = '''<svg xmlns="http://www.w3.org/2000/svg" width="600" height="400" viewBox="0 0 600 400">
  <rect width="600" height="400" fill="#0f172a"/>
  <line x1="40" y1="340" x2="560" y2="340" stroke="#475569" stroke-width="4" stroke-linecap="round"/>
  <text x="30" y="48" fill="#e2e8f0" font-family="Segoe UI, Arial, sans-serif" font-size="20">Animasi Bola Memantul (SVG)</text>
  <circle cx="300" cy="100" r="42" fill="#6366f1">
    <animate attributeName="cy" values="100;298;100;298;100" keyTimes="0;0.25;0.5;0.75;1" dur="2s" repeatCount="indefinite" calcMode="spline" keySplines="0.4 0 1 1; 0 0 0.6 1; 0.4 0 1 1; 0 0 0.6 1"/>
    <animate attributeName="cx" values="160;300;440;300;160" keyTimes="0;0.25;0.5;0.75;1" dur="2s" repeatCount="indefinite"/>
  </circle>
</svg>
'''

with open(os.path.join(OUT, 'poster-sample.svg'), 'w', encoding='utf-8') as f:
    f.write(POSTER)
with open(os.path.join(OUT, 'landscape-sample.svg'), 'w', encoding='utf-8') as f:
    f.write(LANDSCAPE)
with open(os.path.join(OUT, 'bouncing-ball.svg'), 'w', encoding='utf-8') as f:
    f.write(BOUNCING)

# Simple 4-second WAV melody (C major arpeggio)
sample_rate = 22050
duration = 4.0
notes = [261.63, 329.63, 392.00, 523.25]
frames = bytearray()
for i in range(int(sample_rate * duration)):
    t = i / sample_rate
    note = notes[int(t) % len(notes)]
    env = max(0.0, 1 - (t % 1.0)) * 0.35
    val = int(32767 * env * (math.sin(2 * math.pi * note * t) + 0.3 * math.sin(4 * math.pi * note * t)))
    frames += struct.pack('<h', max(-32767, min(32767, val)))
with wave.open(os.path.join(OUT, 'sample-audio.wav'), 'wb') as w:
    w.setnchannels(1)
    w.setsampwidth(2)
    w.setframerate(sample_rate)
    w.writeframes(bytes(frames))

# Simple 3-second MP4 animation
w, h, fps, sec = 640, 360, 20, 3
fourcc = cv2.VideoWriter_fourcc(*'mp4v')
writer = cv2.VideoWriter(os.path.join(OUT, 'sample-video.mp4'), fourcc, fps, (w, h))
for frame_idx in range(fps * sec):
    t = frame_idx / fps / sec
    img = np.zeros((h, w, 3), dtype=np.uint8)
    img[:] = (30, 27, 75)
    cx = int(80 + (w - 160) * t)
    cy = int(h / 2 + 60 * math.sin(t * 4 * math.pi))
    cv2.circle(img, (cx, cy), 36, (240, 130, 80), -1)
    cv2.putText(img, 'NOVA MEDIA LIBRARY - VIDEO DEMO', (40, 48), cv2.FONT_HERSHEY_SIMPLEX, 0.8, (235, 235, 255), 2)
    cv2.putText(img, 'Multimedia CRUD Sample', (40, 320), cv2.FONT_HERSHEY_SIMPLEX, 0.7, (180, 190, 240), 2)
    writer.write(img)
writer.release()

print('Generated samples in', OUT)
