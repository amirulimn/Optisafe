OptiSafe – AI-Powered Microsleep Detection System

📌 Project Overview

OptiSafe is an AI-powered Internet of Things (IoT) microsleep detection system designed to enhance driver safety by detecting signs of drowsiness in real time. The system utilises computer vision and facial landmark analysis through Eye Aspect Ratio (EAR) and Mouth Aspect Ratio (MAR) to monitor eye closure and yawning.

Integrated with a Raspberry Pi, OptiSafe provides immediate alerts upon detecting drowsiness while recording detection events in a database for monitoring and analysis through a web-based dashboard.

✨ Key Features

Real-Time Microsleep Detection – Monitors facial landmarks to identify signs of driver drowsiness.

Eye and Mouth Monitoring – Utilises EAR and MAR for eye closure and yawning detection.

Instant Alert System – Activates audible and visual alerts when drowsiness is detected.

IoT Integration – Implements a portable Raspberry Pi-based detection device.

Automated Data Logging – Records detection events in a database.

Web-Based Dashboard – Provides detection history, statistics, visualisations and configurable settings.

🛠️ Technologies Used

Category

Technologies

Programming Languages

Python, PHP, JavaScript

Frontend

HTML, CSS, JavaScript

Computer Vision

OpenCV, dlib

Detection Techniques

EAR, MAR, 68 Facial Landmarks

Database

MySQL / MariaDB

Hardware

Raspberry Pi 3 B+, USB Webcam, Buzzer, LED, LCD 16×2

⚙️ System Workflow

Capture the driver's facial image using a webcam.

Detect and extract 68 facial landmarks.

Calculate Eye Aspect Ratio (EAR) and Mouth Aspect Ratio (MAR).

Analyse drowsiness indicators using predefined thresholds.

Activate alerts when detection conditions are met.

Store detection events in the database.

Display detection records and analytics through the web dashboard.
