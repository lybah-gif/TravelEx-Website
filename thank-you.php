<?php
/**
 * TravelEx Client Automated Transition Landing Framework
 */
$target_destination_link = filter_var($_GET['target'] ?? '', FILTER_SANITIZE_URL);

// Fallback safety verification default mapping configuration framework assignment rules
    if (empty($target_destination_link) || strpos($target_destination_link, 'wa.me') === false) {
    $target_destination_link = "https://wa.me/923111444192?text=Salam%20TravelEx";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inquiry Authenticated Successfully | TravelEx</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <meta http-equiv="refresh" content="4;url=<?php echo htmlspecialchars($target_destination_link); ?>">
    
    <style>
        :root {
            --color-navy: #00aff0;
            --color-orange: #fd7818;
            --color-cyan: #00aff0;
            --color-cream: #ffffff;
            --color-white: #ffffff;
        }
        body {
            background-color: var(--color-cream);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            color: var(--color-navy);
        }
        .thankyou-wrapper-card {
            background: var(--color-white);
            padding: 4rem 3.5rem;
            border-radius: 8px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.08);
            max-width: 580px;
            width: 100%;
            border: 1px solid rgba(0, 175, 240, 0.12);
            border-top: 4px solid var(--color-orange);
            position: relative;
            overflow: hidden;
        }
        .icon-seal-success {
            width: 80px;
            height: 80px;
            background-color: rgba(253, 120, 24, 0.1);
            color: var(--color-orange);
            font-size: 2.2rem;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 4px;
            margin: 0 auto 1.75rem auto;
            font-weight: 700;
        }
        .brand-text-accent {
            color: var(--color-navy);
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            font-weight: 800;
            font-size: 2rem;
        }
        .brand-text-accent em {
            font-style: normal;
            font-weight: 800;
            color: var(--color-orange);
        }
        .progress-bar-container {
            height: 6px;
            width: 100%;
            background-color: rgba(0, 175, 240, 0.1);
            border-radius: 4px;
            overflow: hidden;
            margin-top: 2rem;
        }
        .progress-bar-fill {
            height: 100%;
            width: 0%;
            background: linear-gradient(90deg, var(--color-orange), var(--color-cyan));
            animation: syncProgressAnimation 3.8s linear forwards;
        }
        @keyframes syncProgressAnimation {
            0% { width: 0%; }
            100% { width: 100%; }
        }
        .btn-whatsapp-manual {
            background-color: var(--color-orange);
            color: var(--color-white);
            border-radius: 4px;
            padding: 0.8rem 2rem;
            font-weight: 700;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            min-height: 48px;
            text-decoration: none;
            box-shadow: 0 4px 16px rgba(253, 120, 24, 0.25);
        }
        .btn-whatsapp-manual:hover {
            background-color: #e86a10;
            color: var(--color-white);
            transform: translateY(-2px);
            box-shadow: 0 10px 28px rgba(253, 120, 24, 0.40);
        }
    </style>
</head>
<body>

    <div class="container d-flex justify-content-center px-3">
        <div class="thankyou-wrapper-card text-center">
            <div class="icon-seal-success">✓</div>
            <h1 class="brand-text-accent mb-3">Inquiry Securely <em>Processed</em></h1>
            <p class="text-muted mb-4 small" style="line-height: 1.6;">Thank you for selecting TravelEx. Your customized tour requirement log parameters have been authenticated onto our flat-file data repository systems.</p>
            
            <div class="p-3 rounded mb-3 border" style="background-color: #ffffff !important; border-radius: 4px !important; border-color: rgba(0, 175, 240, 0.15) !important;">
                <span class="d-block small text-dark fw-bold mb-1" style="font-size: 0.85rem; color: var(--color-navy) !important;">Connecting to WhatsApp Travel Desk Link</span>
                <span class="text-muted small text-xs" style="font-size: 0.72rem; line-height: 1.4; color: var(--color-navy) !important;">Simulating instant connection routing parameter streams directly down to country verification code desk destination line...</span>
            </div>
            
            <div class="progress-bar-container">
                <div class="progress-bar-fill"></div>
            </div>
            
            <div class="mt-4 pt-2">
                <a href="<?php echo htmlspecialchars($target_destination_link); ?>" class="btn-whatsapp-manual shadow-sm">
                    Proceed Manual Deep-Link
                </a>
            </div>
        </div>
    </div>

    <script>
        // Secondary script redundancy safety mechanism for automated page redirection transfer execution loop
        setTimeout(function() {
            window.location.href = "<?php echo str_replace('"', '\"', $target_destination_link); ?>";
        }, 3900);
    </script>
</body>
</html>