<?php
$token = $_GET['token'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="icon" type="image/png" href="assets/img/wafid-gamca-favicon.png">
    <meta charset="UTF-8">
    <title>Booking Submitted | Wafid GAMCA Pakistan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Your GAMCA medical appointment booking has been submitted successfully. Our team will contact you shortly.">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap & Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <style>
        :root {
            --primary-green: #28a745;
            --dark-green: #1e7e34;
            --light-green: #d4edda;
            --sky-blue: #6bb6d6;
            --btn-green: #4cc173;
            --dark-bg: #2e2e2e;
            --gold: #d4af37;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Outfit', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .success-container {
            width: 100%;
            max-width: 600px;
        }
        
        .success-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            padding: 50px 40px;
            box-shadow: 0 25px 80px rgba(0, 0, 0, 0.15), 
                        0 0 0 1px rgba(255, 255, 255, 0.2);
            text-align: center;
            position: relative;
            overflow: hidden;
            animation: slideUp 0.6s ease;
        }
        
        .success-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, var(--primary-green), var(--btn-green), var(--sky-blue));
        }
        
        .success-icon {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, var(--primary-green) 0%, var(--btn-green) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
            box-shadow: 0 10px 40px rgba(40, 167, 69, 0.3);
            animation: scaleIn 0.5s ease 0.3s both;
        }
        
        .success-icon i {
            font-size: 45px;
            color: #fff;
            animation: checkmark 0.5s ease 0.6s both;
        }
        
        .success-title {
            font-size: 36px;
            font-weight: 800;
            color: #1a1a1a;
            margin-bottom: 15px;
            background: linear-gradient(135deg, #1a1a1a 0%, var(--dark-bg) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .success-message {
            font-size: 18px;
            color: #666;
            line-height: 1.7;
            margin-bottom: 30px;
            font-weight: 400;
        }
        
        .token-box {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border: 2px dashed var(--primary-green);
            border-radius: 16px;
            padding: 25px;
            margin: 30px 0;
            position: relative;
        }
        
        .token-label {
            font-size: 13px;
            font-weight: 600;
            color: #888;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 10px;
            display: block;
        }
        
        .token-value {
            font-size: 28px;
            font-weight: 800;
            color: var(--primary-green);
            font-family: 'Courier New', monospace;
            letter-spacing: 2px;
            word-break: break-all;
        }
        
        .token-hint {
            font-size: 14px;
            color: #888;
            margin-top: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        
        .copy-btn {
            background: #fff;
            border: 2px solid var(--primary-green);
            color: var(--primary-green);
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 15px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        
        .copy-btn:hover {
            background: var(--primary-green);
            color: #fff;
            transform: translateY(-2px);
        }
        
        .copy-btn.copied {
            background: var(--primary-green);
            color: #fff;
        }
        
        .action-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 30px;
        }
        
        .btn-home {
            background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%);
            color: #fff;
            padding: 15px 40px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 16px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s;
            border: none;
            box-shadow: 0 4px 20px rgba(40, 167, 69, 0.3);
        }
        
        .btn-home:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(40, 167, 69, 0.4);
            color: #fff;
        }
        
        .btn-whatsapp {
            background: #25d366;
            color: #fff;
            padding: 15px 40px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 16px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s;
            border: none;
            box-shadow: 0 4px 20px rgba(37, 211, 102, 0.3);
        }
        
        .btn-whatsapp:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(37, 211, 102, 0.4);
            color: #fff;
        }
        
        .support-info {
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid #e0e0e0;
        }
        
        .support-info p {
            font-size: 14px;
            color: #888;
            margin-bottom: 8px;
        }
        
        .support-info a {
            color: var(--primary-green);
            text-decoration: none;
            font-weight: 600;
        }
        
        .support-info a:hover {
            text-decoration: underline;
        }
        
        /* Floating particles background */
        .particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: -1;
            pointer-events: none;
        }
        
        .particle {
            position: absolute;
            width: 10px;
            height: 10px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 15s infinite;
        }
        
        .particle:nth-child(1) { left: 10%; animation-delay: 0s; }
        .particle:nth-child(2) { left: 20%; animation-delay: 2s; }
        .particle:nth-child(3) { left: 30%; animation-delay: 4s; }
        .particle:nth-child(4) { left: 40%; animation-delay: 0s; }
        .particle:nth-child(5) { left: 50%; animation-delay: 2s; }
        .particle:nth-child(6) { left: 60%; animation-delay: 6s; }
        .particle:nth-child(7) { left: 70%; animation-delay: 3s; }
        .particle:nth-child(8) { left: 80%; animation-delay: 1s; }
        .particle:nth-child(9) { left: 90%; animation-delay: 5s; }
        
        @keyframes float {
            0%, 100% {
                transform: translateY(100vh) rotate(0deg);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            90% {
                opacity: 1;
            }
            100% {
                transform: translateY(-100vh) rotate(720deg);
                opacity: 0;
            }
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes scaleIn {
            from {
                transform: scale(0);
            }
            to {
                transform: scale(1);
            }
        }
        
        @keyframes checkmark {
            0% {
                transform: scale(0) rotate(-45deg);
            }
            50% {
                transform: scale(1.2) rotate(-45deg);
            }
            100% {
                transform: scale(1) rotate(0deg);
            }
        }
        
        /* Confetti animation */
        .confetti {
            position: fixed;
            width: 10px;
            height: 10px;
            top: -10px;
            animation: confetti-fall 3s ease-out forwards;
        }
        
        @keyframes confetti-fall {
            0% {
                transform: translateY(0) rotate(0deg);
                opacity: 1;
            }
            100% {
                transform: translateY(100vh) rotate(720deg);
                opacity: 0;
            }
        }
        
        @media (max-width: 576px) {
            .success-card {
                padding: 35px 25px;
            }
            
            .success-title {
                font-size: 28px;
            }
            
            .success-icon {
                width: 80px;
                height: 80px;
            }
            
            .success-icon i {
                font-size: 35px;
            }
            
            .token-value {
                font-size: 22px;
            }
            
            .action-buttons {
                flex-direction: column;
                width: 100%;
            }
            
            .btn-home, .btn-whatsapp {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>

<!-- Floating particles -->
<div class="particles">
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
</div>

<div class="success-container">
    <div class="success-card">
        <div class="success-icon">
            <i class="fas fa-check"></i>
        </div>
        
        <h1 class="success-title">Thank You!</h1>
        
        <p class="success-message">
            Your booking has been received successfully.<br>
            Our team will contact you shortly to confirm your appointment.
        </p>
        
        <?php if ($token): ?>
        <div class="token-box">
            <span class="token-label">Your Reference Token</span>
            <div class="token-value" id="tokenValue"><?php echo htmlspecialchars($token); ?></div>
            <button class="copy-btn" onclick="copyToken()">
                <i class="fas fa-copy"></i> <span id="copyText">Copy Token</span>
            </button>
            <div class="token-hint">
                <i class="fas fa-info-circle"></i>
                Save this token and share it with our support team if needed
            </div>
        </div>
        <?php endif; ?>
        
        <div class="action-buttons">
            <a href="index.php" class="btn-home">
                <i class="fas fa-home"></i> Back to Home
            </a>
            <a href="https://wa.me/923344133379?text=Hello%20I%20have%20booked%20and%20my%20token%20is%20<?php echo urlencode($token); ?>" class="btn-whatsapp" target="_blank">
                <i class="fab fa-whatsapp"></i> Contact on WhatsApp
            </a>
        </div>
        
        <div class="support-info">
            <p>Need immediate assistance?</p>
            <p>Call us at <a href="tel:+923344133379">+92 334 4133379</a> or <a href="tel:+923244163162">+92 324 4163162</a></p>
            <p>Email: <a href="mailto:wafidgamaca@gmail.com">wafidgamaca@gmail.com</a></p>
        </div>
    </div>
</div>

<script>
    // Copy token functionality
    function copyToken() {
        const token = document.getElementById('tokenValue').innerText;
        const copyBtn = document.querySelector('.copy-btn');
        const copyText = document.getElementById('copyText');
        
        navigator.clipboard.writeText(token).then(() => {
            copyBtn.classList.add('copied');
            copyText.innerText = 'Copied!';
            
            setTimeout(() => {
                copyBtn.classList.remove('copied');
                copyText.innerText = 'Copy Token';
            }, 2000);
        }).catch(err => {
            // Fallback for older browsers
            const textArea = document.createElement('textarea');
            textArea.value = token;
            document.body.appendChild(textArea);
            textArea.select();
            document.execCommand('copy');
            document.body.removeChild(textArea);
            
            copyBtn.classList.add('copied');
            copyText.innerText = 'Copied!';
            
            setTimeout(() => {
                copyBtn.classList.remove('copied');
                copyText.innerText = 'Copy Token';
            }, 2000);
        });
    }
    
    // Confetti effect on load
    window.addEventListener('load', () => {
        const colors = ['#28a745', '#4cc173', '#6bb6d6', '#d4af37', '#764ba2'];
        
        for (let i = 0; i < 50; i++) {
            setTimeout(() => {
                const confetti = document.createElement('div');
                confetti.className = 'confetti';
                confetti.style.left = Math.random() * 100 + 'vw';
                confetti.style.background = colors[Math.floor(Math.random() * colors.length)];
                confetti.style.animationDuration = (Math.random() * 2 + 2) + 's';
                confetti.style.borderRadius = Math.random() > 0.5 ? '50%' : '0';
                document.body.appendChild(confetti);
                
                setTimeout(() => confetti.remove(), 4000);
            }, i * 50);
        }
    });
</script>

</body>
</html>