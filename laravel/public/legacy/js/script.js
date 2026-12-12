/* =========================================
   1. HEADER INTERACTION (Menu, User Box, Notification Box)
   ========================================= */
let userBox = document.querySelector('.header .header-2 .user-box');
let navbar = document.querySelector('.header .header-2 .navbar');
let notifBox = document.querySelector('.header .header-2 .notification-dropdown'); // Select the new notification box

// Toggle User Box
if (document.querySelector('#user-btn')) {
    document.querySelector('#user-btn').onclick = () => {
        userBox.classList.toggle('active');
        // Close others
        navbar.classList.remove('active');
        if (notifBox) notifBox.classList.remove('active');
    }
}

// Toggle Notification Box (NEW)
if (document.querySelector('#notification-btn')) {
    document.querySelector('#notification-btn').onclick = () => {
        if (notifBox) notifBox.classList.toggle('active');
        // Close others
        userBox.classList.remove('active');
        navbar.classList.remove('active');
    }
}

// Toggle Mobile Menu
if (document.querySelector('#menu-btn')) {
    document.querySelector('#menu-btn').onclick = () => {
        navbar.classList.toggle('active');
        // Close others
        userBox.classList.remove('active');
        if (notifBox) notifBox.classList.remove('active');
    }
}

// Close everything on scroll
window.onscroll = () => {
    if (userBox) userBox.classList.remove('active');
    if (navbar) navbar.classList.remove('active');
    if (notifBox) notifBox.classList.remove('active');

    if (window.scrollY > 60) {
        document.querySelector('.header .header-2').classList.add('active');
    } else {
        document.querySelector('.header .header-2').classList.remove('active');
    }
}


/* =========================================
   2. DATE DISPLAY (Dashboard)
   ========================================= */
function updateDateOnly() {
    const dtEl = document.querySelector('.dashboard-card .date-time');
    if (!dtEl) return;

    const now = new Date();
    const options = { weekday: 'short', day: 'numeric', month: 'long' };
    let formatted = now.toLocaleDateString('en-US', options).toUpperCase();

    dtEl.textContent = formatted;
}


/* =========================================
   3. REAL-TIME UPDATER (Donut Charts, Status & Notifications)
   ========================================= */
let lastNotifCount = 0; // Track previous count to detect NEW alerts

function startRealTimeUpdates() {
    
    // Run this loop every 1000ms (1 second)
    setInterval(async () => {
        try {
            const response = await fetch('fetch_stats.php');
            const data = await response.json();

            // --- A. Update Notification Bell Badge ---
            const badge = document.getElementById('notif-badge');
            const bellIcon = document.querySelector('.notification-box i');
            
            // Check if notif_count exists in the response
            if (data.notif_count !== undefined) {
                const currentCount = parseInt(data.notif_count);

                if (badge) {
                    if (currentCount > 0) {
                        badge.style.display = 'block'; // Show badge
                        badge.textContent = currentCount;

                        // If count INCREASED (New Alert), shake the bell
                        if (currentCount > lastNotifCount) {
                            if(bellIcon) {
                                bellIcon.classList.add('shake');
                                // Remove class after animation (0.5s)
                                setTimeout(() => bellIcon.classList.remove('shake'), 500);
                            }
                        }
                    } else {
                        badge.style.display = 'none'; // Hide if 0
                    }
                    lastNotifCount = currentCount; // Update tracker
                }
            }

            // --- B. Update Dashboard Elements (Only if they exist) ---
            
            // 1. IoT Status Text and Color
            const statusSpan = document.getElementById('iot-status');
            if (statusSpan && data.status) {
                if (data.status === 'READY' || data.status === 'ACTIVE') {
                    statusSpan.textContent = "Connected";
                    statusSpan.style.color = "#4CAF50"; // Green
                } else {
                    statusSpan.textContent = "Disconnected";
                    statusSpan.style.color = "red";
                }
            }

            // 2. Safety Score Donut (Green Donut)
            const safetyDonut = document.getElementById('safety-donut');
            const safetyText = document.getElementById('safety-text');

            if (safetyDonut && safetyText && data.safety_score !== undefined) {
                safetyDonut.style.setProperty('--ratio', data.safety_score);
                safetyText.textContent = data.safety_score + "%";
            }

            // 3. Fatigue Level Donut (Yellow/Red Donut)
            const fatigueDonut = document.getElementById('fatigue-donut');
            const fatigueText = document.getElementById('fatigue-text');

            if (fatigueDonut && fatigueText && data.fatigue_level !== undefined) {
                fatigueDonut.style.setProperty('--ratio', data.fatigue_level);
                fatigueText.textContent = data.fatigue_level + "%";
            }

        } catch (error) {
            console.error("Error fetching real-time stats:", error);
        }
    }, 1000);
}


/* =========================================
   4. CHART.JS INITIALIZATION (Line Graphs)
   ========================================= */
function initCharts() {
    // Check if we are on the dashboard and have data
    const eyeCanvas = document.getElementById('eyeChart');
    const mouthCanvas = document.getElementById('mouthChart');

    if (eyeCanvas && mouthCanvas && typeof chartData !== 'undefined') {

        const commonOptions = {
            responsive: true,
            maintainAspectRatio: false, 
            scales: {
                y: {
                    grid: { color: '#333' },
                    ticks: { color: '#ccc' },
                    beginAtZero: true
                },
                x: {
                    grid: { color: '#333' },
                    ticks: { color: '#ccc' }
                }
            },
            plugins: { legend: { display: false } }
        };

        // Draw Eye Chart
        new Chart(eyeCanvas.getContext('2d'), {
            type: 'line',
            data: {
                labels: chartData.times,
                datasets: [{
                    label: 'EAR',
                    data: chartData.ear,
                    borderColor: '#4CAF50',
                    backgroundColor: 'rgba(76, 175, 80, 0.2)',
                    borderWidth: 2,
                    tension: 0.4,
                    fill: true
                }]
            },
            options: commonOptions
        });

        // Draw Mouth Chart
        new Chart(mouthCanvas.getContext('2d'), {
            type: 'line',
            data: {
                labels: chartData.times,
                datasets: [{
                    label: 'MAR',
                    data: chartData.mar,
                    borderColor: '#F39C12',
                    backgroundColor: 'rgba(243, 156, 18, 0.2)',
                    borderWidth: 2,
                    tension: 0.4,
                    fill: true
                }]
            },
            options: commonOptions
        });
    }
}


/* =========================================
   5. HISTORY LOAD MORE BUTTON
   ========================================= */
function setupHistoryLoadMore() {
    const loadMoreBtn = document.querySelector('.load-more-btn');
    const historyList = document.getElementById('historyList');

    if (loadMoreBtn) {
        loadMoreBtn.addEventListener('click', async () => {
            let currentOffset = parseInt(loadMoreBtn.getAttribute('data-offset'));
            const limit = 10;

            loadMoreBtn.textContent = 'Loading...';
            loadMoreBtn.disabled = true;

            try {
                const response = await fetch('history.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `offset=${currentOffset}&limit=${limit}`
                });

                const html = await response.text();

                if (html.trim() !== '') {
                    // Append new records
                    historyList.insertAdjacentHTML('beforeend', html);
                    // Update offset
                    currentOffset += limit;
                    loadMoreBtn.setAttribute('data-offset', currentOffset);
                    loadMoreBtn.textContent = 'Load More';
                } else {
                    // No more records
                    loadMoreBtn.style.display = 'none';
                    const endMsg = document.createElement('p');
                    endMsg.className = 'empty';
                    endMsg.textContent = 'No more history to load.';
                    historyList.insertAdjacentElement('afterend', endMsg);
                }
            } catch (error) {
                console.error('Error loading more history:', error);
                loadMoreBtn.textContent = 'Error Loading';
            } finally {
                loadMoreBtn.disabled = false;
            }
        });
    }
}

/* =========================================
   6. IMAGE MODAL (UPDATED FOR BASE64)
   ========================================= */

// New function: Accepts the BUTTON element, reads 'data-src'
window.showImage = function(button) {
    var modal = document.getElementById("myModal");
    var modalImg = document.getElementById("img01");
    
    // Get the image path OR base64 string from data attribute
    var src = button.getAttribute("data-src");
    
    if (modal && modalImg && src) {
        modal.style.display = "block";
        modalImg.src = src;
    }
};

// Keeps legacy support just in case
window.openModal = function(src) {
    var modal = document.getElementById("myModal");
    var modalImg = document.getElementById("img01");
    if (modal && modalImg) {
        modal.style.display = "block";
        modalImg.src = src;
    }
};

window.closeModal = function() {
    var modal = document.getElementById("myModal");
    if (modal) {
        modal.style.display = "none";
    }
};

/* =========================================
   7. CAMERA CALIBRATION (100% MATCH TO PYTHON)
   ========================================= */
let camera = null;
let faceMesh = null;
let calibrationState = 0; 
let earReadings = [];
let maxMarReading = 0;

window.startCalibration = function() {
    const videoElement = document.getElementById('input_video');
    const modal = document.getElementById('calibrationModal');
    const instructionText = document.getElementById('instruction-text');
    const progressBar = document.getElementById('progress-bar');
    const progressContainer = document.getElementById('progress-bar-container');
    
    if (!videoElement || !modal) return;

    modal.style.display = 'block';
    instructionText.textContent = "Step 1: Keep eyes open and look at camera.";
    instructionText.style.color = "#ffffffff";
    progressContainer.style.display = 'block';
    progressBar.style.width = '0%';
    progressBar.style.background = '#4CAF50';
    
    earReadings = [];
    maxMarReading = 0;
    calibrationState = 1;

    if(typeof FaceMesh === 'undefined') {
        alert("FaceMesh library not loaded. Check internet connection.");
        return;
    }

    faceMesh = new FaceMesh({locateFile: (file) => `https://cdn.jsdelivr.net/npm/@mediapipe/face_mesh/${file}`});
    faceMesh.setOptions({
        maxNumFaces: 1, refineLandmarks: true, minDetectionConfidence: 0.5, minTrackingConfidence: 0.5
    });
    faceMesh.onResults(onCalibrationResults);

    camera = new Camera(videoElement, {
        onFrame: async () => { await faceMesh.send({image: videoElement}); },
        width: 480, height: 360
    });
    camera.start();
}

window.stopCalibration = function() {
    const modal = document.getElementById('calibrationModal');
    if (modal) modal.style.display = 'none';
    
    calibrationState = 0;
    if (camera) {
        camera.stop();
        const videoElement = document.getElementById('input_video');
        if(videoElement && videoElement.srcObject){
            videoElement.srcObject.getTracks().forEach(track => track.stop());
        }
    }
}

// MediaPipe Loop
function onCalibrationResults(results) {
    const canvasElement = document.getElementById('output_canvas');
    if(!canvasElement) return;
    
    const canvasCtx = canvasElement.getContext('2d');
    const progressBar = document.getElementById('progress-bar');
    const instructionText = document.getElementById('instruction-text');

    canvasCtx.save();
    canvasCtx.clearRect(0, 0, canvasElement.width, canvasElement.height);
    canvasCtx.drawImage(results.image, 0, 0, canvasElement.width, canvasElement.height);

    if (results.multiFaceLandmarks && results.multiFaceLandmarks.length > 0) {
        const landmarks = results.multiFaceLandmarks[0];
        
        // --- EXACT PYTHON DLIB MAPPING ---

        // 1. EAR INDICES (Matches dlib 6-point eye)
        const RIGHT_EYE = [33, 160, 158, 133, 153, 144]; 
        const LEFT_EYE = [362, 385, 387, 263, 373, 380];
        
        // 2. MAR INDICES (Matches your Python 8-point outer lip formula)
        // Python: A(51,59), B(52,58), C(53,57), D(49,55)
        // MediaPipe Mapping:
        // 51->37, 59->84 (Left Vert)
        // 52->0,  58->17 (Center Vert)
        // 53->267,57->314 (Right Vert)
        // 49->61, 55->291 (Horizontal)
        const MOUTH_PYTHON = [37, 84, 0, 17, 267, 314, 61, 291];

        const rightEar = calculateEAR(landmarks, RIGHT_EYE);
        const leftEar = calculateEAR(landmarks, LEFT_EYE);
        const avgEar = (rightEar + leftEar) / 2.0;
        
        // Use the EXACT Python math function
        const mar = calculateMAR_PythonStyle(landmarks, MOUTH_PYTHON);

        // State Machine
        if (calibrationState === 1) {
            // Step 1: Eye Calibration
            earReadings.push(avgEar);
            let progress = (earReadings.length / 60) * 100; 
            if(progressBar) progressBar.style.width = progress + "%";

            if (earReadings.length >= 60) {
                calibrationState = 2; // Transition
                let sum = earReadings.reduce((a, b) => a + b, 0);
                let avgOpenEar = sum / earReadings.length;
                
                // Set EAR input (75% Sensitivity)
                const earInput = document.getElementById('input_ear');
                if(earInput) earInput.value = (avgOpenEar * 0.75).toFixed(2);

                if(instructionText) instructionText.textContent = "Step 2: Please YAWN now!";
                if(progressBar) {
                    progressBar.style.width = "0%";
                    progressBar.style.background = "#FFC107"; 
                }
                setTimeout(() => { startYawnTimer(progressBar, instructionText) }, 1000);
            }
        } 
        else if (calibrationState === 3) {
            // Step 3: Yawn Max Detection
            if (mar > maxMarReading) maxMarReading = mar;
        }
    }
    canvasCtx.restore();
}

function startYawnTimer(progressBar, instructionText) {
    calibrationState = 3;
    let timeLeft = 3000; 
    let interval = 50;
    let elapsed = 0;

    let timer = setInterval(() => {
        elapsed += interval;
        if(progressBar) progressBar.style.width = (elapsed / timeLeft) * 100 + "%";

        if (elapsed >= timeLeft) {
            clearInterval(timer);
            
            // 1. Calculate and Set MAR input
            let finalMar = (maxMarReading > 0.4) ? (maxMarReading * 0.75).toFixed(2) : 0.60;
            const marInput = document.getElementById('input_mar');
            if(marInput) marInput.value = finalMar;

            // 2. Close the Camera Modal
            window.stopCalibration();

            // 3. SHOW THE NEW SUCCESS POPOUT
            const successModal = document.getElementById('successModal');
            if(successModal) {
                successModal.style.display = 'flex'; // Use flex to center if your CSS supports it, or 'block'
            }

            // 4. Highlight the "Save Changes" button
            const saveBtn = document.querySelector('button[name="update_thresholds"]');
            if(saveBtn) {
                saveBtn.style.backgroundColor = "#28a745"; 
                saveBtn.style.transform = "scale(1.05)";
                saveBtn.style.transition = "0.3s";
                saveBtn.innerHTML = "Save Changes <i class='fas fa-check'></i>";
                saveBtn.scrollIntoView({behavior: "smooth", block: "center"});
            }
        }
    }, interval);
}

// Function to close the success modal
window.closeSuccessModal = function() {
    document.getElementById('successModal').style.display = 'none';
}

// --- MATH FUNCTIONS ---

function euclideanDist(p1, p2) {
    return Math.sqrt(Math.pow(p1.x - p2.x, 2) + Math.pow(p1.y - p2.y, 2));
}

function calculateEAR(landmarks, indices) {
    const p = indices.map(i => landmarks[i]);
    const A = euclideanDist(p[1], p[5]);
    const B = euclideanDist(p[2], p[4]);
    const C = euclideanDist(p[0], p[3]);
    return (A + B) / (2.0 * C);
}

// 100% MATCH FOR PYTHON FORMULA: (A + B + C) / (3.0 * D)
function calculateMAR_PythonStyle(landmarks, indices) {
    // indices mapping: [0,1]=Line A, [2,3]=Line B, [4,5]=Line C, [6,7]=Line D
    
    // Vertical Line 1 (Left-ish)
    const A = euclideanDist(landmarks[indices[0]], landmarks[indices[1]]);
    
    // Vertical Line 2 (Center)
    const B = euclideanDist(landmarks[indices[2]], landmarks[indices[3]]);
    
    // Vertical Line 3 (Right-ish)
    const C = euclideanDist(landmarks[indices[4]], landmarks[indices[5]]);
    
    // Horizontal Line (Width)
    const D = euclideanDist(landmarks[indices[6]], landmarks[indices[7]]);

    return (A + B + C) / (3.0 * D);
}

/* =========================================
   9. INFO MODAL LOGIC 
   ========================================= */
window.openInfo = function(type) {
    const modal = document.getElementById("infoModal");
    const title = document.getElementById("info-title");
    const desc = document.getElementById("info-desc");
    const img = document.getElementById("info-img");
    
    if(!modal) return;

    if (type === 'ear') {
        // Title Text (No HTML tags here, styling is in CSS)
        title.textContent = "Eye Threshold (EAR)"; 
        
        desc.innerHTML = "<b>Eye Aspect Ratio (EAR) Threshold</b> measures how 'open' your eyes are.The system calculates the vertical distance between your eyelids. When you close your eyes (blink or microsleep), this number drops.<br><br>The alarm triggers if EAR value drops <b>BELOW</b> the set number.";
        img.src = "images/EAR.jpg"; 
    } else {
        // Title Text
        title.textContent = "Mouth Threshold (MAR)"; 
        
        desc.innerHTML = "<b>Mouth Aspect Ratio (MAR) Threshold</b> measures how 'wide' your mouth is open.The system calculates the height of your mouth opening compared to its width. When you yawn, this number increases drastically.<br><br>The alarm triggers if MAR value goes <b>ABOVE</b> the set number.";
        img.src = "images/MAR.jpg"; 
    }
    
    // IMPORTANT: Use 'flex' to keep the centering from your new CSS
    modal.style.display = "flex"; 
}

// 2. Close Info Modal (Attached to the 'X' button)
window.closeInfoModal = function() {
    const modal = document.getElementById("infoModal");
    if(modal) modal.style.display = "none";
}

// 3.Tap Anywhere Outside to Close
window.addEventListener('click', function(event) {
    const infoModal = document.getElementById("infoModal");
    const calibModal = document.getElementById("calibrationModal");
    const imgModal = document.getElementById("myModal"); 
    const warningModal = document.getElementById("warningModal"); // <--- ADDED THIS

    if (event.target === infoModal) {
        infoModal.style.display = "none";
    }
    
    if (event.target === calibModal) {
        if(window.stopCalibration) window.stopCalibration(); 
        calibModal.style.display = "none";
    }

    if (event.target === imgModal) {
        imgModal.style.display = "none";
    }

    if (event.target === warningModal) {
        warningModal.style.display = "none";
    }
});

window.openWarningModal = function() {
    const modal = document.getElementById('warningModal');
    if(modal) modal.style.display = 'flex'; // Uses flex to center
}

window.closeWarningModal = function() {
    const modal = document.getElementById('warningModal');
    if(modal) modal.style.display = 'none';
}

/* =========================================
   10. MAIN EXECUTION
   ========================================= */
document.addEventListener('DOMContentLoaded', () => {
    updateDateOnly();       // 1. Set Date
    startRealTimeUpdates(); // 2. Start Real-Time AJAX Loop (Notifications + Stats)
    initCharts();           // 3. Draw Static Line Charts
    setupHistoryLoadMore(); // 4. Setup History Button
  
    const toggleIcons = document.querySelectorAll('.password-toggle');

    toggleIcons.forEach(icon => {
        icon.addEventListener('click', function (e) {
            // Find the input field inside the same wrapper
            const wrapper = this.closest('.password-wrapper');
            const passwordInput = wrapper.querySelector('input');

            if (passwordInput) {
                // Toggle the type attribute
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);

                // Toggle the eye / eye-slash icon
                this.classList.toggle('fa-eye-slash');
            }
        });
    });
});

/* =========================================
   11. AI REPORT GENERATOR
   ========================================= */
async function generateReport() {
    const reportBox = document.getElementById('ai-report-content');
    
    // 1. Show Loading State
    reportBox.style.display = 'block';
    reportBox.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Connecting to Gemini AI...';
    reportBox.style.color = '#ccc';

    try {
        // 2. Call the PHP Backend
        const response = await fetch('generate_ai_report.php');
        const data = await response.json();

        // 3. Typewriter Effect for "Real AI" feel
        if (data.report) {
            reportBox.style.color = '#fff';
            reportBox.innerHTML = ''; // Clear loader
            let i = 0;
            const txt = data.report;
            const speed = 20; // Typing speed in ms

            function typeWriter() {
                if (i < txt.length) {
                    // Handle newlines for formatting
                    if(txt.charAt(i) === '\n') {
                        reportBox.innerHTML += '<br>';
                    } else {
                        reportBox.innerHTML += txt.charAt(i);
                    }
                    i++;
                    setTimeout(typeWriter, speed);
                }
            }
            typeWriter();
        } else {
            reportBox.innerHTML = '<span style="color:red">Error: Could not generate report.</span>';
        }

    } catch (error) {
        console.error("AI Report Error:", error);
        reportBox.innerHTML = '<span style="color:red">Connection Failed. Check your internet or API Key.</span>';
    }
}