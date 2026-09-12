<!DOCTYPE html>
<html lang="en">
<head>
    <?php include './headsource.php'; ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Policy | Varkly Global</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #FF6B00;
            --text-dark: #1e293b;
            --text-body: #334155;
            --bg: #f8fafc;
            --border: #e2e8f0;
        }

        body {
            margin: 0;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--bg);
            color: var(--text-dark);
            line-height: 1.8;
        }

        .policy-wrapper {
            padding: 120px 20px 80px;
            min-height: 75vh;
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }

        .policy-container {
            max-width: 1140px;
            width: 100%;
            background: #ffffff;
            border-radius: 20px;
            padding: 48px 44px;
            box-shadow: 0 12px 35px rgba(15, 23, 42, 0.06);
            border: 1px solid var(--border);
        }

        .policy-header {
            margin-bottom: 35px;
            padding-bottom: 18px;
            border-bottom: 2px solid #f1f5f9;
            position: relative;
        }

        .policy-header::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 60px;
            height: 2px;
            background: var(--primary);
        }

        .policy-header h1 {
            font-family: 'Poppins', sans-serif;
            font-size: 32px;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
        }

        .policy-grid {
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            gap: 40px;
            align-items: center;
        }

        .policy-content p {
            font-size: 15.5px;
            line-height: 1.85;
            color: var(--text-body);
            margin-bottom: 22px;
            text-align: justify;
        }

        .policy-content p:last-child {
            margin-bottom: 0;
        }

        .policy-image-box {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .policy-img-card {
            background: #ffffff;
            padding: 10px;
            border-radius: 18px;
            border: 1px solid var(--border);
            box-shadow: 0 14px 34px rgba(15, 23, 42, 0.07);
            transition: all 0.3s ease;
            width: 100%;
            max-width: 460px;
            position: relative;
            overflow: hidden;
        }

        .policy-img-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 42px rgba(15, 23, 42, 0.11);
            border-color: rgba(255, 107, 0, 0.35);
        }

        .policy-img {
            width: 100%;
            height: auto;
            border-radius: 12px;
            display: block;
            object-fit: cover;
        }

        @media (max-width: 991px) {
            .policy-grid {
                grid-template-columns: 1fr;
                gap: 32px;
            }

            .policy-image-box {
                order: -1;
            }

            .policy-img-card {
                max-width: 520px;
            }
        }

        @media (max-width: 768px) {
            .policy-wrapper {
                padding: 95px 15px 50px;
            }

            .policy-container {
                padding: 30px 20px;
            }

            .policy-header h1 {
                font-size: 26px;
            }

            .policy-content p {
                font-size: 15px;
                line-height: 1.75;
            }
        }
    </style>
</head>
<body id="home">
    <?php include './headerSource.php'; ?>

    <main class="policy-wrapper">
        <div class="policy-container">
            <div class="policy-header">
                <h1>Policy</h1>
            </div>
            <div class="policy-grid">
                <div class="policy-content">
                    <p>VGPL, as an independent and impartial organization for providing management systems certification will not have any business relationship, direct or indirect, with its related bodies. It will not interfere with the policies and decisions related to administrative/ technical/ commercial operations of the related bodies or let them interfere with the same in VGPL.</p>

                    <p>VGPL, as a Certification body, will ensure that the ownership/ governance/ management / personnel / shared resources/ finances / contracts / marketing and payment of sales commission or other inducement for referring new client etc., of its related bodies do not pose a threat to the impartiality of VGPL in carrying out its certification activities.</p>

                    <p>VGPL will also ensure that it will not engage itself in providing consultancy, training or internal audit services on management system to its clients and the same policy applies to VGPL related bodies too.  It also ensures that none of its personnel, auditors or those in the related body state or imply that certification would be simpler, easier, faster or less expensive, if a specified consultancy organization were used.</p>
                </div>
                <div class="policy-image-box">
                    <div class="policy-img-card">
                        <img src="illusimage/policy.jpg" alt="VGPL Policy" class="policy-img">
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php include './footer.php'; ?>
</body>
</html>
